<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Log;

class SettingController extends Controller
{
    /**
     * Tampilkan halaman pengaturan database.
     */
    public function databaseIndex()
    {
        return view('settings.database');
    }

    /**
     * Jalankan proses ekspor/backup database ke file .sql (Pure PHP)
     */
    public function backupDatabase()
    {
        $database = env('DB_DATABASE');
        $filename = 'backup_' . $database . '_' . date('Y-m-d_H-i-s') . '.sql';
        $path = storage_path('app/private/' . $filename);

        // Pastikan direktori ada
        if (!File::exists(storage_path('app/private'))) {
            File::makeDirectory(storage_path('app/private'), 0755, true);
        }

        try {
            // Kita akan menggunakan Pure PHP untuk membackup database agar terhindar dari isu mysqldump TCP/IP Windows
            $tables = DB::select('SHOW TABLES');
            $tablesProperty = "Tables_in_{$database}";

            $sqlScript = "-- Database Backup\n";
            $sqlScript .= "-- Waktu: " . date('Y-m-d H:i:s') . "\n";
            $sqlScript .= "-- Database: {$database}\n\n";
            $sqlScript .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

            foreach ($tables as $table) {
                // PDO mengembalikan objek dengan properti dinamis (nama db) atau bentuk array tergantung fetch mode
                $tableName = (array)$table;
                $tableName = array_values($tableName)[0];

                $sqlScript .= "--\n-- Struktur tabel untuk `{$tableName}`\n--\n";
                $sqlScript .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                
                $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
                $createTableProperty = 'Create Table';
                $createTableStmt = $createTable[0]->$createTableProperty ?? ((array)$createTable[0])['Create Table'];
                $sqlScript .= $createTableStmt . ";\n\n";

                $sqlScript .= "--\n-- Data untuk tabel `{$tableName}`\n--\n";
                $rows = DB::table($tableName)->get();

                if ($rows->count() > 0) {
                    // Agar efisien, kita batch per 100 baris jika jumlahnya banyak
                    foreach ($rows->chunk(100) as $chunk) {
                        $inserts = [];
                        foreach ($chunk as $row) {
                            $row = (array)$row;
                            $values = [];
                            foreach ($row as $value) {
                                if (is_null($value)) {
                                    $values[] = 'NULL';
                                } else {
                                    // Escape string
                                    $value = addslashes($value);
                                    // Bersihkan line breaks
                                    $value = str_replace(["\n", "\r"], ["\\n", "\\r"], $value);
                                    $values[] = "'{$value}'";
                                }
                            }
                            $inserts[] = "(" . implode(', ', $values) . ")";
                        }
                        $sqlScript .= "INSERT INTO `{$tableName}` VALUES " . implode(", ", $inserts) . ";\n";
                    }
                }
                $sqlScript .= "\n\n";
            }

            $sqlScript .= "SET FOREIGN_KEY_CHECKS=1;\n";

            // Tulis file ke storage
            File::put($path, $sqlScript);

            if (File::exists($path) && filesize($path) > 0) {
                return response()->download($path, $filename)->deleteFileAfterSend(true);
            } else {
                return back()->with('error', 'File backup berhasil dibuat, namun file kosong (0 bytes).');
            }

        } catch (\Exception $e) {
            Log::error('Exception on backup: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan sistem saat membuat backup: ' . $e->getMessage());
        }
    }

    /**
     * Upload dan Restore file .sql ke database saat ini.
     */
    public function restoreDatabase(Request $request)
    {
        $request->validate([
            'sql_file' => 'required|file', // Validasi strict mime sql terkadang sulit karena server mendeteksinya text/plain
        ]);

        $file = $request->file('sql_file');

        // Validasi tambahan untuk ektensi
        if ($file->getClientOriginalExtension() !== 'sql') {
            return back()->with('error', 'Format tidak didukung. Harap unggah file berakhiran .sql');
        }

        try {
            $sqlContent = File::get($file->getRealPath());

            // Nonaktifkan foreign key checks saat mere-store database
            DB::statement('SET FOREIGN_KEY_CHECKS = 0');
            DB::unprepared($sqlContent);
            DB::statement('SET FOREIGN_KEY_CHECKS = 1');

            return back()->with('success', 'Database berhasil di-restore dari file backup.');
        } catch (\Exception $e) {
            Log::error('Restore failed: ' . $e->getMessage());
            // Pastikan foreign key nyala kembali kalau gagal di tengah-tengah
            DB::statement('SET FOREIGN_KEY_CHECKS = 1');
            return back()->with('error', 'Gagal memulihkan database. File mungkin korup atau format tidak sesuai. Error: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan halaman pengaturan toko dan format struk kasir.
     */
    public function storeIndex()
    {
        $settings = [
            'store_name' => Setting::get('store_name', 'TOKO MAKMUR'),
            'store_tagline' => Setting::get('store_tagline', 'Sistem Kasir & Manajemen Ritel'),
            'store_address' => Setting::get('store_address', 'Kaliboto, Kec. Bener, Kabupaten Purworejo, Jawa Tengah'),
            'store_phone' => Setting::get('store_phone', '+62 821-3583-0272'),
            'receipt_footer' => Setting::get('receipt_footer', "Terima kasih atas kunjungan Anda!\nBarang yang sudah dibeli\ntidak dapat ditukar/dikembalikan"),
            'receipt_paper_width' => Setting::get('receipt_paper_width', '58mm'),
            'receipt_show_logo' => (bool) Setting::get('receipt_show_logo', true),
            'receipt_show_notes' => (bool) Setting::get('receipt_show_notes', true),
        ];

        return view('settings.store', compact('settings'));
    }

    /**
     * Perbarui pengaturan identitas toko dan struk.
     */
    public function updateStore(Request $request)
    {
        $validated = $request->validate([
            'store_name' => 'required|string|max:100',
            'store_tagline' => 'nullable|string|max:150',
            'store_address' => 'required|string|max:255',
            'store_phone' => 'nullable|string|max:50',
            'receipt_footer' => 'nullable|string|max:500',
            'receipt_paper_width' => 'required|in:58mm,80mm',
            'receipt_show_logo' => 'nullable|boolean',
            'receipt_show_notes' => 'nullable|boolean',
        ]);

        Setting::set('store_name', $validated['store_name']);
        Setting::set('store_tagline', $validated['store_tagline'] ?? '');
        Setting::set('store_address', $validated['store_address']);
        Setting::set('store_phone', $validated['store_phone'] ?? '');
        Setting::set('receipt_footer', $validated['receipt_footer'] ?? '');
        Setting::set('receipt_paper_width', $validated['receipt_paper_width']);
        Setting::set('receipt_show_logo', $request->boolean('receipt_show_logo'));
        Setting::set('receipt_show_notes', $request->boolean('receipt_show_notes'));

        app(ActivityLogger::class)->log('setting.update_store', 'Memperbarui pengaturan identitas toko dan format struk.');

        return redirect()->route('settings.store')->with('success', 'Pengaturan toko dan format struk kasir berhasil disimpan.');
    }
}
