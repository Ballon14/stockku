<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SalePayment;
use App\Models\SaleReturn;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleService
{
    public function __construct(
        protected StockService $stockService
    ) {}

    public function createSale(
        array $items,
        float $diskon,
        float $bayar,
        ?string $catatan = null,
        string $paymentMethod = 'cash',
        ?int $customerId = null,
        ?string $dueDate = null
    ): Sale {
        if (! in_array($paymentMethod, ['cash', 'qris', 'bon'], true)) {
            throw ValidationException::withMessages(['payment_method' => 'Metode pembayaran tidak valid.']);
        }

        $sale = DB::transaction(function () use ($items, $diskon, $bayar, $catatan, $paymentMethod, $customerId, $dueDate) {
            if (empty($items)) {
                throw ValidationException::withMessages(['items' => 'Keranjang belanja kosong.']);
            }

            $customer = null;
            if ($paymentMethod === 'bon') {
                if (! $customerId) {
                    throw ValidationException::withMessages(['customer_id' => 'Pelanggan wajib dipilih untuk transaksi bon.']);
                }

                $customer = Customer::lockForUpdate()->find($customerId);
                if (! $customer || ! $customer->is_active) {
                    throw ValidationException::withMessages(['customer_id' => 'Pelanggan tidak ditemukan atau sedang nonaktif.']);
                }
            }

            $subtotal = 0;
            $preparedItems = [];

            foreach ($items as $item) {
                $product = Product::with(['category', 'activeDiscount'])->lockForUpdate()->find($item['product_id']);

                if (! $product || ! $product->is_active || ! $product->category?->is_active) {
                    throw ValidationException::withMessages(['items' => 'Produk tidak ditemukan atau tidak aktif.']);
                }

                $qty = max(1, (int) $item['qty']);

                if ($product->stok < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak mencukupi (tersisa {$product->stok}).",
                    ]);
                }

                $grossItemTotal = (float) $product->harga_jual * $qty;
                $itemDiskon = min(max(0, (float) ($item['diskon'] ?? 0)), $grossItemTotal);

                if ($product->activeDiscount && $qty < $product->activeDiscount->effectiveMinQty() && $itemDiskon > 0) {
                    throw ValidationException::withMessages([
                        'items' => "Diskon {$product->name} hanya berlaku untuk pembelian minimal {$product->activeDiscount->effectiveMinQty()} {$product->satuan}.",
                    ]);
                }

                $itemSubtotal = max(0, $grossItemTotal - $itemDiskon);

                $preparedItems[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'diskon' => $itemDiskon,
                    'harga' => (float) $product->harga_jual,
                    'subtotal' => $itemSubtotal,
                ];

                $subtotal += $itemSubtotal;
            }

            $diskon = max(0, $diskon);
            $diskon = min($diskon, $subtotal);
            $grandTotal = $subtotal - $diskon;
            $bayar = max(0, (float) $bayar);

            if ($paymentMethod === 'bon') {
                $paidAmount = min($bayar, $grandTotal);
                $kembalian = max(0, $bayar - $grandTotal);
                $paymentStatus = $paidAmount >= $grandTotal ? 'paid' : ($paidAmount > 0 ? 'partial' : 'unpaid');
                $newDebt = max(0, $grandTotal - $paidAmount);

                if ($customer && $customer->credit_limit !== null && $newDebt > 0) {
                    $existingDebt = (float) Sale::with('returns')
                        ->where('customer_id', $customer->id)
                        ->where('payment_method', 'bon')
                        ->where('payment_status', '!=', 'paid')
                        ->where('status', '!=', 'returned')
                        ->lockForUpdate()
                        ->get()
                        ->sum(fn (Sale $s) => $s->remaining_bon);

                    if (round($existingDebt + $newDebt, 2) > round((float) $customer->credit_limit, 2)) {
                        $limitStr = 'Rp '.number_format((float) $customer->credit_limit, 0, ',', '.');
                        $debtStr = 'Rp '.number_format($existingDebt, 0, ',', '.');
                        throw ValidationException::withMessages([
                            'customer_id' => "Limit bon {$customer->name} terlampaui (Limit: {$limitStr}, Hutang aktif: {$debtStr}).",
                        ]);
                    }
                }
            } else {
                if ($bayar < $grandTotal) {
                    throw ValidationException::withMessages(['bayar' => 'Jumlah bayar kurang dari total belanja.']);
                }

                $paidAmount = $grandTotal;
                $kembalian = $bayar - $grandTotal;
                $paymentStatus = 'paid';
                $dueDate = null;
            }

            $sale = $this->createSaleRecord(
                $subtotal,
                $diskon,
                $grandTotal,
                $bayar,
                $kembalian,
                $catatan,
                $paymentMethod,
                $customerId,
                $paymentStatus,
                $paidAmount,
                $dueDate
            );

            foreach ($preparedItems as $item) {
                $sale->items()->create([
                    'product_id' => $item['product']->id,
                    'qty' => $item['qty'],
                    'harga' => $item['harga'],
                    'harga_beli' => (float) $item['product']->harga_beli,
                    'diskon' => $item['diskon'],
                    'subtotal' => $item['subtotal'],
                ]);

                $this->stockService->recordMovement(
                    $item['product'],
                    'out',
                    $item['qty'],
                    Sale::class,
                    $sale->id,
                    'Penjualan '.$sale->invoice_number
                );
            }

            if ($paymentMethod === 'bon' && $paidAmount > 0 && $customerId) {
                SalePayment::create([
                    'sale_id' => $sale->id,
                    'customer_id' => $customerId,
                    'payment_number' => SalePayment::generatePaymentNumber(),
                    'tanggal_bayar' => now()->toDateString(),
                    'nominal' => $paidAmount,
                    'metode' => 'cash',
                    'catatan' => 'DP / Uang muka transaksi di Kasir',
                    'created_by' => Auth::id(),
                ]);
            }

            return $sale;
        });

        app(ActivityLogger::class)->log(
            'sale.create',
            ($sale->payment_method === 'bon' ? 'Penjualan Bon ' : 'Penjualan ').$sale->invoice_number.' dibuat (Total: Rp '.number_format($sale->grand_total, 0, ',', '.').')'
        );

        return $sale;
    }

    public function processReturn(Sale $sale, array $returnItems, string $alasan): SaleReturn
    {
        $saleReturn = DB::transaction(function () use ($sale, $returnItems, $alasan) {
            if (empty($returnItems)) {
                throw ValidationException::withMessages(['items' => 'Tidak ada item untuk di-retur.']);
            }

            if ($sale->status === 'returned') {
                throw ValidationException::withMessages(['sale' => 'Penjualan ini sudah di-retur penuh.']);
            }

            $prepared = [];

            foreach ($returnItems as $item) {
                $saleItem = $sale->items()
                    ->where('product_id', $item['product_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $saleItem) {
                    throw ValidationException::withMessages([
                        'items' => 'Produk tersebut tidak ada pada transaksi ini.',
                    ]);
                }

                $qty = max(1, (int) $item['qty']);
                $sisa = $saleItem->qty - $saleItem->returned_qty;

                if ($qty > $sisa) {
                    throw ValidationException::withMessages([
                        'items' => "Qty retur melebihi sisa produk {$saleItem->product->name} (sisa {$sisa}).",
                    ]);
                }

                $prepared[] = ['saleItem' => $saleItem, 'qty' => $qty];
            }

            $saleReturn = SaleReturn::create([
                'sale_id' => $sale->id,
                'return_number' => SaleReturn::generateReturnNumber(),
                'alasan' => $alasan,
                'status' => 'approved',
                'processed_by' => Auth::id(),
            ]);

            $totalRefund = 0;

            foreach ($prepared as $entry) {
                $saleItem = $entry['saleItem'];
                $qty = $entry['qty'];

                $refund = (float) $saleItem->harga * $qty;
                $totalRefund += $refund;

                $saleReturn->items()->create([
                    'product_id' => $saleItem->product_id,
                    'qty' => $qty,
                    'harga' => $saleItem->harga,
                    'subtotal' => $refund,
                ]);

                $saleItem->increment('returned_qty', $qty);

                $product = $saleItem->product;
                $this->stockService->recordMovement(
                    $product,
                    'return',
                    $qty,
                    SaleReturn::class,
                    $saleReturn->id,
                    'Retur '.$saleReturn->return_number
                );
            }

            $saleReturn->update(['total_refund' => $totalRefund]);

            $isFullyReturned = $sale->items()->whereColumn('returned_qty', '<', 'qty')->doesntExist();
            $updateData = ['status' => $isFullyReturned ? 'returned' : 'partial_return'];

            if ($sale->payment_method === 'bon') {
                $sale->load('returns');
                if ($isFullyReturned || ((float) $sale->paid_amount + $sale->total_returns_amount >= (float) $sale->grand_total)) {
                    $updateData['payment_status'] = 'paid';
                }
            }

            $sale->update($updateData);

            return $saleReturn;
        });

        app(ActivityLogger::class)->log(
            'sale.return',
            'Retur '.$saleReturn->return_number.' untuk '.$sale->invoice_number.' (Refund: Rp '.number_format($saleReturn->total_refund, 0, ',', '.').')'
        );

        return $saleReturn;
    }

    public function getSales($startDate = null, $endDate = null, $userId = null)
    {
        $query = Sale::with(['user', 'customer', 'items.product'])->latest('id');

        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->where('created_at', '<', Carbon::parse($endDate)->addDay());
        }
        if ($userId) {
            $query->where('user_id', $userId);
        }

        return $query->paginate(15);
    }

    private function createSaleRecord(
        float $subtotal,
        float $diskon,
        float $grandTotal,
        float $bayar,
        float $kembalian,
        ?string $catatan,
        string $paymentMethod = 'cash',
        ?int $customerId = null,
        string $paymentStatus = 'paid',
        float $paidAmount = 0,
        ?string $dueDate = null
    ): Sale {
        $catatan = ($catatan !== null && trim($catatan) !== '') ? trim($catatan) : null;

        for ($attempt = 0; $attempt < 3; $attempt++) {
            try {
                return Sale::create([
                    'invoice_number' => Sale::generateInvoiceNumber(),
                    'user_id' => Auth::id(),
                    'customer_id' => $customerId,
                    'subtotal' => $subtotal,
                    'diskon' => $diskon,
                    'grand_total' => $grandTotal,
                    'bayar' => $bayar,
                    'kembalian' => $kembalian,
                    'payment_method' => $paymentMethod,
                    'payment_status' => $paymentStatus,
                    'paid_amount' => $paidAmount,
                    'due_date' => $dueDate ?: null,
                    'status' => 'completed',
                    'catatan' => $catatan,
                ]);
            } catch (QueryException $exception) {
                if (! $this->isUniqueViolation($exception)) {
                    throw $exception;
                }
            }
        }

        throw new QueryException(
            Sale::query()->getConnection(),
            'INSERT INTO sales (invoice_number) VALUES (...)',
            [],
            new \Exception('Gagal menghasilkan nomor invoice yang unik.')
        );
    }

    private function isUniqueViolation(QueryException $exception): bool
    {
        $code = $exception->errorInfo[1] ?? null;

        return in_array($code, [1062, 19, 1555, 1561], true);
    }
}
