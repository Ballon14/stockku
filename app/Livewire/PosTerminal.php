<?php

namespace App\Livewire;

use App\Models\Customer;
use App\Models\Product;
use App\Services\ActivityLogger;
use App\Services\CustomerService;
use App\Services\SaleService;
use App\Support\AttendanceGate;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Component;

class PosTerminal extends Component
{
    public string $search = '';

    public ?int $selectedCategoryId = null;

    public array $cart = [];

    public $diskon = 0;

    public $diskonPersen = 0;

    public $bayar = 0;

    public string $paymentMethod = 'cash';

    public ?int $customerId = null;

    public string $dueDate = '';

    public string $newCustomerName = '';

    public string $newCustomerPhone = '';

    public string $newCustomerAddress = '';

    public bool $showNewCustomerForm = false;

    public string $catatan = '';

    public bool $showCheckout = false;

    public ?int $lastSaleId = null;



    public function mount(): void
    {
        $this->restoreCartFromSession();
    }

    public function updated($name): void
    {
        if (in_array($name, ['cart', 'diskon', 'diskonPersen', 'bayar', 'paymentMethod', 'customerId', 'dueDate', 'catatan'], true)) {
            $this->saveCartToSession();
        }
    }

    public function updatedDiskon($value): void
    {
        $this->diskonPersen = $this->subtotal > 0
            ? round(max(0, (float) $value) / $this->subtotal * 100)
            : 0;
    }

    public function updatedDiskonPersen($value): void
    {
        $this->diskon = round($this->subtotal * max(0, (float) $value) / 100);
    }

    public function searchProducts()
    {
        // Triggered reactively
    }



    public function addBySearchEnter(): void
    {
        $code = trim((string) $this->search);

        if ($code === '') {
            return;
        }

        $product = $this->findByCode($code);

        if (! $product) {
            return;
        }

        $this->search = '';
        $this->addToCart($product->id);
    }

    public function selectCategory(?int $categoryId = null): void
    {
        $this->selectedCategoryId = $categoryId;
    }

    private function findByCode(string $code): ?Product
    {
        return Product::where('is_active', true)
            ->whereHas('category', fn($q) => $q->where('is_active', true))
            ->whereRaw('LOWER(sku) = ?', [mb_strtolower($code)])
            ->first();
    }

    public function addToCart(int $productId)
    {
        $product = Product::with('activeDiscount')->find($productId);
        if (! $product || $product->stok <= 0) {
            return;
        }

        $key = 'p_'.$productId;

        if (isset($this->cart[$key])) {
            if ($this->cart[$key]['qty'] < $product->stok) {
                $this->cart[$key]['qty']++;
                $this->cart[$key] = $this->recalculateCartItem($this->cart[$key]);
            }
        } else {
            $harga = (float) $product->harga_jual;
            $activeDiscount = $product->activeDiscount;

            $diskonType = 'nominal';
            $diskonPersen = 0;
            $promoType = null;
            $promoValue = 0.0;
            $promoMinQty = 1;
            $promoName = null;

            if ($activeDiscount) {
                $promoName = $activeDiscount->name ?: 'Diskon Produk';
                $promoType = $activeDiscount->type;
                $promoValue = (float) $activeDiscount->value;
                $promoMinQty = $activeDiscount->effectiveMinQty();
                $diskonType = $promoType === 'percent' ? 'persen' : 'nominal_pack';
                $diskonPersen = $promoType === 'percent' ? $promoValue : 0;
            }

            $this->cart[$key] = $this->recalculateCartItem([
                'product_id' => $product->id,
                'name' => $product->name,
                'satuan' => $product->satuan ?: 'pcs',
                'harga' => $harga,
                'qty' => 1,
                'stok' => $product->stok,
                'diskon' => 0,
                'diskon_type' => $diskonType,
                'diskon_persen' => $diskonPersen,
                'diskon_unit' => 0,
                'promo_type' => $promoType,
                'promo_value' => $promoValue,
                'promo_min_qty' => $promoMinQty,
                'promo_name' => $promoName,
                'promo_override' => false,
                'subtotal' => $harga,
            ]);
        }

        $this->search = '';
        $this->syncDiskonFromPersen();
        $this->saveCartToSession();
    }

    public function updateQty(string $key, int $qty)
    {
        if (isset($this->cart[$key])) {
            if ($qty <= 0) {
                unset($this->cart[$key]);
            } elseif ($qty <= $this->cart[$key]['stok']) {
                $this->cart[$key]['qty'] = $qty;
                $this->cart[$key] = $this->recalculateCartItem($this->cart[$key]);
            }
        }
        $this->syncDiskonFromPersen();
        $this->saveCartToSession();
    }

    public function updateItemDiskon(string $key, float|int $diskon, string $mode = 'nominal')
    {
        if (isset($this->cart[$key])) {
            $minQty = max(1, (int) ($this->cart[$key]['promo_min_qty'] ?? 1));
            if (! empty($this->cart[$key]['promo_type']) && $this->cart[$key]['qty'] < $minQty) {
                $this->cart[$key]['diskon'] = 0.0;
                $this->cart[$key]['subtotal'] = (float) $this->cart[$key]['qty'] * (float) $this->cart[$key]['harga'];
                session()->flash('pos-error', "Diskon {$this->cart[$key]['name']} baru dapat diberikan setelah pembelian minimal {$minQty} unit.");
                $this->syncDiskonFromPersen();
                $this->saveCartToSession();

                return;
            }

            $gross = $this->cart[$key]['qty'] * $this->cart[$key]['harga'];
            $val = max(0, (float) $diskon);

            $this->cart[$key]['diskon_unit'] = 0;
            $this->cart[$key]['promo_override'] = true;

            if ($mode === 'percent' || $mode === 'persen') {
                $percent = min(100, $val);
                $nominal = round($gross * $percent / 100);
                $this->cart[$key]['diskon_type'] = 'persen';
                $this->cart[$key]['diskon_persen'] = $percent;
            } else {
                $nominal = min($gross, $val);
                $this->cart[$key]['diskon_type'] = 'nominal';
                $this->cart[$key]['diskon_persen'] = $gross > 0 ? round(($nominal / $gross) * 100) : 0;
            }

            $this->cart[$key]['diskon'] = $nominal;
            $this->cart[$key]['subtotal'] = max(0, $gross - $nominal);
        }
        $this->syncDiskonFromPersen();
        $this->saveCartToSession();
    }

    public function applyItemDiskon(string $key, float|int $diskon, string $mode = 'nominal')
    {
        $this->updateItemDiskon($key, $diskon, $mode);
    }

    public function removeItem(string $key)
    {
        unset($this->cart[$key]);
        $this->syncDiskonFromPersen();
        $this->saveCartToSession();
    }

    public function clearCart()
    {
        $this->cart = [];
        $this->diskon = 0;
        $this->diskonPersen = 0;
        $this->bayar = 0;
        $this->paymentMethod = 'cash';
        $this->customerId = null;
        $this->dueDate = '';
        $this->catatan = '';
        $this->showCheckout = false;
        $this->showNewCustomerForm = false;
        $this->saveCartToSession();
    }

    public function setPaymentMethod(string $method)
    {
        if (! in_array($method, ['cash', 'qris', 'bon'], true)) {
            return;
        }

        $this->paymentMethod = $method;

        if ($method === 'qris') {
            $this->bayar = $this->grandTotal;
        } elseif ($method === 'bon') {
            $this->bayar = 0;
        }

        $this->saveCartToSession();
    }

    public function createQuickCustomer(): void
    {
        if (! AttendanceGate::isAttended(auth()->user())) {
            session()->flash('pos-error', 'Anda wajib clock-in terlebih dahulu untuk menambah pelanggan.');

            return;
        }

        $validated = $this->validate([
            'newCustomerName' => ['required', 'string', 'max:120'],
            'newCustomerPhone' => ['nullable', 'string', 'max:30'],
            'newCustomerAddress' => ['nullable', 'string', 'max:500'],
        ], [
            'newCustomerName.required' => 'Nama pelanggan baru wajib diisi.',
        ]);

        $customer = app(CustomerService::class)->store([
            'name' => $validated['newCustomerName'],
            'phone' => $validated['newCustomerPhone'] ?? null,
            'address' => $validated['newCustomerAddress'] ?? null,
            'is_active' => true,
        ]);

        app(ActivityLogger::class)->log('customer.create', 'Pelanggan bon "'.$customer->name.'" ditambahkan dari Kasir.');

        $this->customerId = $customer->id;
        $this->newCustomerName = '';
        $this->newCustomerPhone = '';
        $this->newCustomerAddress = '';
        $this->showNewCustomerForm = false;
        $this->saveCartToSession();
    }

    #[Computed]
    public function selectedCustomer(): ?Customer
    {
        if (! $this->customerId) {
            return null;
        }

        return Customer::find($this->customerId);
    }

    #[Computed]
    public function subtotal(): float
    {
        return array_sum(array_column($this->cart, 'subtotal'));
    }

    #[Computed]
    public function totalItemDiskon(): float
    {
        return (float) array_sum(array_column($this->cart, 'diskon'));
    }

    #[Computed]
    public function grandTotal(): float
    {
        return max(0, $this->subtotal - (float) $this->diskon);
    }

    #[Computed]
    public function kembalian(): float
    {
        return max(0, (float) $this->bayar - $this->grandTotal);
    }

    #[Computed]
    public function qrisCode(): string
    {
        return (string) config('stockku.qris_code', '');
    }

    private function recalculateCartItem(array $item): array
    {
        $qty = max(1, (int) ($item['qty'] ?? 1));
        $harga = (float) ($item['harga'] ?? 0);
        $gross = $qty * $harga;
        $minQty = max(1, (int) ($item['promo_min_qty'] ?? 1));

        if (! empty($item['promo_type']) && $qty < $minQty) {
            $item['diskon'] = 0.0;
            $item['subtotal'] = $gross;

            return $item;
        }

        if (! empty($item['promo_type']) && empty($item['promo_override'])) {
            $packs = intdiv($qty, $minQty);
            $packGross = $harga * $minQty;

            if ($item['promo_type'] === 'percent') {
                $pct = min(100, max(0, (float) ($item['promo_value'] ?? 0)));
                $perPackDiscount = round($packGross * $pct / 100);
                $item['diskon_type'] = 'persen';
                $item['diskon_persen'] = $pct;
            } else {
                $perPackDiscount = min($packGross, max(0, (float) ($item['promo_value'] ?? 0)));
                $item['diskon_type'] = 'nominal_pack';
                $item['diskon_persen'] = $gross > 0 ? round((min($gross, $packs * $perPackDiscount) / $gross) * 100) : 0;
            }

            $item['diskon'] = min($gross, $packs * $perPackDiscount);
            $item['subtotal'] = max(0, $gross - $item['diskon']);

            return $item;
        }

        $diskonType = $item['diskon_type'] ?? 'nominal';

        if ($diskonType === 'persen' && ($item['diskon_persen'] ?? 0) > 0) {
            $item['diskon'] = round($gross * (float) $item['diskon_persen'] / 100);
        } elseif ($diskonType === 'nominal_unit' && ($item['diskon_unit'] ?? 0) > 0) {
            $item['diskon'] = min($gross, (float) $item['diskon_unit'] * $qty);
            $item['diskon_persen'] = $gross > 0 ? round(($item['diskon'] / $gross) * 100) : 0;
        } else {
            $item['diskon'] = min(max(0, (float) ($item['diskon'] ?? 0)), $gross);
        }

        $item['subtotal'] = max(0, $gross - $item['diskon']);

        return $item;
    }

    private function syncDiskonFromPersen(): void
    {
        if ((float) $this->diskonPersen > 0) {
            $this->diskon = round($this->subtotal * (float) $this->diskonPersen / 100);
        }
    }

    private function saveCartToSession(): void
    {
        if ($this->paymentMethod === 'qris') {
            $this->bayar = $this->grandTotal;
        }

        if (! auth()->check()) {
            return;
        }

        session()->put('pos_cart_'.auth()->id(), [
            'cart' => $this->cart,
            'diskon' => $this->diskon,
            'diskonPersen' => $this->diskonPersen,
            'bayar' => $this->bayar,
            'catatan' => $this->catatan,
            'paymentMethod' => $this->paymentMethod,
            'customerId' => $this->customerId,
            'dueDate' => $this->dueDate,
        ]);
    }

    private function restoreCartFromSession(): void
    {
        if (! auth()->check()) {
            return;
        }

        $data = session()->get('pos_cart_'.auth()->id());

        if (! is_array($data) || empty($data['cart'])) {
            return;
        }

        $validated = [];

        foreach ($data['cart'] as $key => $item) {
            $product = Product::with(['category', 'activeDiscount'])->find($item['product_id'] ?? null);

            if (! $product || ! $product->is_active || ! $product->category?->is_active || $product->stok <= 0) {
                continue;
            }

            $qty = min(max(1, (int) ($item['qty'] ?? 1)), $product->stok);
            $rawType = $item['diskon_type'] ?? 'nominal';
            $diskonType = match ($rawType) {
                'percent', 'persen' => 'persen',
                'nominal_unit' => 'nominal_unit',
                'nominal_pack' => 'nominal_pack',
                default => 'nominal',
            };
            $diskonPersen = min(100, max(0, (float) ($item['diskon_persen'] ?? 0)));
            $diskonUnit = max(0, (float) ($item['diskon_unit'] ?? 0));
            $activeDiscount = $product->activeDiscount;

            $validated[$key] = $this->recalculateCartItem([
                'product_id' => $product->id,
                'name' => $product->name,
                'satuan' => $product->satuan ?: 'pcs',
                'harga' => (float) $product->harga_jual,
                'qty' => $qty,
                'stok' => $product->stok,
                'diskon' => max(0, (float) ($item['diskon'] ?? 0)),
                'diskon_type' => $diskonType,
                'diskon_persen' => $diskonPersen,
                'diskon_unit' => $diskonUnit,
                'promo_type' => $activeDiscount?->type,
                'promo_value' => $activeDiscount ? (float) $activeDiscount->value : 0.0,
                'promo_min_qty' => $activeDiscount ? $activeDiscount->effectiveMinQty() : 1,
                'promo_name' => $activeDiscount ? ($activeDiscount->name ?: 'Diskon Produk') : null,
                'promo_override' => (bool) ($item['promo_override'] ?? false),
                'subtotal' => 0,
            ]);
        }

        $this->cart = $validated;
        $this->diskon = max(0, (float) ($data['diskon'] ?? 0));
        $this->diskonPersen = max(0, (float) ($data['diskonPersen'] ?? 0));
        $this->bayar = max(0, (float) ($data['bayar'] ?? 0));
        $this->catatan = (string) ($data['catatan'] ?? '');
        $this->paymentMethod = in_array($data['paymentMethod'] ?? null, ['cash', 'qris', 'bon'], true) ? $data['paymentMethod'] : 'cash';
        $this->customerId = ! empty($data['customerId']) ? (int) $data['customerId'] : null;
        $this->dueDate = (string) ($data['dueDate'] ?? '');

        if (! empty($this->cart)) {
            $this->saveCartToSession();
        }
    }

    public function openCheckout()
    {
        // Removed, form always visible
    }

    public function processPayment()
    {
        if (empty($this->cart)) {
            return;
        }
        if (! AttendanceGate::isAttended(auth()->user())) {
            session()->flash('pos-error', 'Anda wajib clock-in terlebih dahulu untuk melakukan transaksi.');

            return;
        }
        if ($this->paymentMethod === 'bon') {
            if (! $this->customerId) {
                session()->flash('pos-error', 'Pilih pelanggan terlebih dahulu untuk transaksi bon.');

                return;
            }
        } elseif ((float) $this->bayar < $this->grandTotal) {
            session()->flash('pos-error', 'Jumlah bayar kurang dari total.');

            return;
        }

        $items = [];
        foreach ($this->cart as $item) {
            $items[] = [
                'product_id' => $item['product_id'],
                'qty' => $item['qty'],
                'diskon' => $item['diskon'],
            ];
        }

        try {
            $saleService = app(SaleService::class);
            $sale = $saleService->createSale(
                $items,
                (float) $this->diskon,
                (float) $this->bayar,
                $this->catatan,
                $this->paymentMethod,
                $this->paymentMethod === 'bon' ? $this->customerId : null,
                $this->paymentMethod === 'bon' && $this->dueDate !== '' ? $this->dueDate : null
            );
            $this->lastSaleId = $sale->id;
            $this->clearCart();
            $msg = $sale->payment_method === 'bon'
                ? 'Transaksi bon berhasil dicatat! Invoice: '.$sale->invoice_number
                : 'Transaksi berhasil! Invoice: '.$sale->invoice_number;
            session()->flash('pos-success', $msg);
        } catch (ValidationException $e) {
            $message = collect($e->errors())->flatten()->first() ?? 'Data transaksi tidak valid.';
            session()->flash('pos-error', $message);
        } catch (\Exception $e) {
            session()->flash('pos-error', 'Gagal memproses transaksi: '.$e->getMessage());
        }
    }

    public function render()
    {
        $categories = \App\Models\Category::where('is_active', true)->orderBy('name')->get();

        $query = Product::with(['category', 'activeDiscount'])
            ->where('is_active', true)
            ->whereHas('category', fn($q) => $q->where('is_active', true))
            ->where('stok', '>', 0);

        if ($this->selectedCategoryId) {
            $query->where('category_id', $this->selectedCategoryId);
        }

        if (strlen($this->search) > 0) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('sku', 'like', '%'.$this->search.'%')
                    ->orWhereHas('category', function ($qCategory) {
                        $qCategory->where('name', 'like', '%'.$this->search.'%');
                    });
            });
        }

        $products = $query->limit(60)->get();
        $customers = Customer::where('is_active', true)->orderBy('name')->get();

        return view('livewire.pos-terminal', [
            'products' => $products,
            'categories' => $categories,
            'customers' => $customers,
        ]);
    }
}
