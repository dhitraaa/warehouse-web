# WAREHOUSE & INVENTORY MANAGEMENT SYSTEM
## Laravel Blade Web Admin Dashboard — Technical Blueprint

> **Status Project:**
> - ✅ Laravel Backend API — Selesai
> - ✅ Ionic Angular Mobile App — Selesai
> - 🔄 Laravel Blade Web Dashboard — **In Progress (dokumen ini)**

---

# ROLE

Senior fullstack engineer Laravel yang akan membangun Web Admin Dashboard menggunakan Laravel Blade, terintegrasi langsung dengan database yang sudah ada dari Backend API.

---

# KONTEKS PENTING

Dashboard ini berjalan dalam **satu codebase Laravel yang sama** dengan Backend API. Blade views akan mengakses data **langsung via Eloquent Model dan Service Layer** yang sudah dibangun — bukan consume REST API sendiri.

Pemisahan dilakukan di layer routing dan middleware:
- `/api/*` → API routes (untuk mobile)
- `/dashboard/*` atau `/admin/*` → Web routes (untuk Blade)

---

# OBJECTIVE

Membangun Web Admin Dashboard yang mampu:
- Login & logout admin/manager
- Monitoring stok secara realtime
- Monitoring semua transaksi (masuk, keluar, mutasi)
- Mengelola master data (barang, kategori, satuan)
- Melihat histori inventori
- Menghasilkan laporan

---

# TECHNOLOGY STACK

| Layer | Tech |
|---|---|
| View | Laravel Blade |
| Styling | Tailwind CSS atau Bootstrap 5 |
| JS (minimal) | Alpine.js atau Vanilla JS |
| Chart | Chart.js |
| Table & Filter | Livewire (opsional) atau form GET |
| Auth | Laravel Sanctum (session-based untuk web) |
| Database | MySQL (shared dengan API) |

> **Rekomendasi:** Gunakan **Bootstrap 5** untuk kecepatan development + **Chart.js** untuk grafik. Hindari framework JS berat (Vue/React) di Blade — tidak perlu.

---

# USER ROLE

Hanya satu tipe user yang mengakses dashboard:

**Admin / Manager Gudang**
- Login via web form
- Session-based authentication (bukan token)
- Akses penuh ke semua fitur dashboard

Operator gudang **tidak** mengakses dashboard ini — mereka pakai mobile app.

---

# STRUKTUR FOLDER

```
resources/
└── views/
    ├── layouts/
    │   ├── app.blade.php          # Master layout
    │   └── auth.blade.php         # Layout halaman login
    ├── auth/
    │   └── login.blade.php
    ├── dashboard/
    │   └── index.blade.php        # Halaman utama dashboard
    ├── items/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   └── edit.blade.php
    ├── categories/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   └── edit.blade.php
    ├── units/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   └── edit.blade.php
    ├── stocks/
    │   └── index.blade.php        # Stock monitoring
    ├── goods-ins/
    │   └── index.blade.php        # Monitoring barang masuk
    ├── goods-outs/
    │   └── index.blade.php        # Monitoring barang keluar
    ├── mutations/
    │   └── index.blade.php        # Monitoring mutasi
    ├── histories/
    │   └── index.blade.php        # Histori inventori
    └── reports/
        ├── index.blade.php        # Halaman pilih laporan
        ├── goods-in.blade.php
        ├── goods-out.blade.php
        ├── stock.blade.php
        └── history.blade.php

app/Http/Controllers/Web/          # Pisah dari API controllers
├── AuthController.php
├── DashboardController.php
├── ItemController.php
├── CategoryController.php
├── UnitController.php
├── StockController.php
├── GoodsInController.php
├── GoodsOutController.php
├── MutationController.php
├── HistoryController.php
└── ReportController.php
```

---

# WEB ROUTES

```php
// routes/web.php

// Auth
Route::get('/login', [Web\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [Web\AuthController::class, 'login']);
Route::post('/logout', [Web\AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [Web\DashboardController::class, 'index'])->name('dashboard');

    // Master Data
    Route::resource('items', Web\ItemController::class);
    Route::resource('categories', Web\CategoryController::class);
    Route::resource('units', Web\UnitController::class);

    // Monitoring
    Route::get('stocks', [Web\StockController::class, 'index'])->name('stocks.index');
    Route::get('goods-ins', [Web\GoodsInController::class, 'index'])->name('goods-ins.index');
    Route::get('goods-outs', [Web\GoodsOutController::class, 'index'])->name('goods-outs.index');
    Route::get('mutations', [Web\MutationController::class, 'index'])->name('mutations.index');
    Route::get('histories', [Web\HistoryController::class, 'index'])->name('histories.index');

    // Reports
    Route::get('reports', [Web\ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/goods-in', [Web\ReportController::class, 'goodsIn'])->name('reports.goods-in');
    Route::get('reports/goods-out', [Web\ReportController::class, 'goodsOut'])->name('reports.goods-out');
    Route::get('reports/stock', [Web\ReportController::class, 'stock'])->name('reports.stock');
    Route::get('reports/history', [Web\ReportController::class, 'history'])->name('reports.history');
    Route::get('reports/export/{type}', [Web\ReportController::class, 'export'])->name('reports.export');
});
```

---

# AUTHENTICATION

Gunakan session-based auth bawaan Laravel (bukan Sanctum token).

```php
// app/Http/Controllers/Web/AuthController.php

public function showLogin()
{
    return view('auth.login');
}

public function login(Request $request)
{
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // Cek role admin
        if (Auth::user()->role !== 'admin') {
            Auth::logout();
            return back()->withErrors(['email' => 'Akses tidak diizinkan.']);
        }

        return redirect()->intended(route('admin.dashboard'));
    }

    return back()->withErrors(['email' => 'Email atau password salah.']);
}

public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
}
```

---

# MASTER LAYOUT

```html
<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Warehouse Dashboard')</title>
    <!-- Bootstrap 5 / Tailwind -->
    <!-- Chart.js -->
</head>
<body>
    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-brand">Warehouse Admin</div>
        <ul>
            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="nav-header">Master Data</li>
            <li><a href="{{ route('admin.items.index') }}">Barang</a></li>
            <li><a href="{{ route('admin.categories.index') }}">Kategori</a></li>
            <li><a href="{{ route('admin.units.index') }}">Satuan</a></li>
            <li class="nav-header">Monitoring</li>
            <li><a href="{{ route('admin.stocks.index') }}">Stok</a></li>
            <li><a href="{{ route('admin.goods-ins.index') }}">Barang Masuk</a></li>
            <li><a href="{{ route('admin.goods-outs.index') }}">Barang Keluar</a></li>
            <li><a href="{{ route('admin.mutations.index') }}">Mutasi</a></li>
            <li><a href="{{ route('admin.histories.index') }}">Histori</a></li>
            <li class="nav-header">Laporan</li>
            <li><a href="{{ route('admin.reports.index') }}">Laporan</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <main>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
```

---

# HALAMAN-HALAMAN WAJIB

## 1. Dashboard — `/admin`

Wajib menampilkan:

**Stat Cards (baris atas):**
- Total Barang Aktif
- Total Kategori
- Total Transaksi Hari Ini
- Stok Rendah (di bawah minimum)
- Stok Habis (stok = 0)

**Chart:**
- Grafik barang masuk vs keluar (7 hari terakhir) — menggunakan Chart.js

**Tabel Aktivitas Terbaru:**
- 10 transaksi terakhir (masuk/keluar/mutasi)
- Kolom: waktu, jenis, barang, qty, operator

```php
// DashboardController.php
public function index()
{
    $stats = [
        'total_items'      => Item::where('is_active', true)->count(),
        'total_categories' => Category::where('is_active', true)->count(),
        'transactions_today' => InventoryHistory::whereDate('created_at', today())->count(),
        'low_stock'        => Stock::whereColumn('quantity', '<=', 'items.minimum_stock')
                                   ->join('items', 'stocks.item_id', 'items.id')->count(),
        'out_of_stock'     => Stock::where('quantity', 0)->count(),
    ];

    $chartData = $this->getChartData(); // 7 hari terakhir
    $recentActivities = InventoryHistory::with(['item', 'user'])
                            ->latest()->limit(10)->get();

    return view('dashboard.index', compact('stats', 'chartData', 'recentActivities'));
}
```

---

## 2. Item Management — `/admin/items`

**Index:** Tabel semua barang dengan:
- Kolom: kode, nama, kategori, satuan, stok saat ini, minimum stok, status
- Filter: kategori, status aktif/nonaktif, search nama/kode
- Tombol: tambah, edit, nonaktifkan
- Badge stok: merah jika di bawah minimum, abu jika habis

**Create/Edit Form:**
- Input: kode barang, nama, kategori (dropdown), satuan (dropdown), minimum stok, status
- Validasi wajib di frontend (required) dan backend (FormRequest)

---

## 3. Category Management — `/admin/categories`

- Tabel: nama kategori, jumlah barang, status
- Form: nama, status aktif
- Tidak bisa dihapus jika masih ada barang aktif

---

## 4. Unit Management — `/admin/units`

- Tabel: nama satuan, jumlah barang menggunakan satuan ini, status
- Form: nama satuan, status aktif

---

## 5. Stock Monitoring — `/admin/stocks`

Fokus monitoring, bukan edit manual stok.

**Tabel:**
- Kolom: kode barang, nama barang, kategori, satuan, stok saat ini, minimum stok, status stok
- Status stok: Normal / Rendah / Habis (dengan badge warna)
- Filter: status stok (semua/rendah/habis), kategori
- Search: nama/kode barang

```php
// StockController.php
public function index(Request $request)
{
    $query = Stock::with(['item.category', 'item.unit'])
        ->join('items', 'stocks.item_id', 'items.id')
        ->select('stocks.*');

    if ($request->filled('status')) {
        match($request->status) {
            'low'  => $query->whereColumn('stocks.quantity', '<=', 'items.minimum_stock')
                            ->where('stocks.quantity', '>', 0),
            'empty' => $query->where('stocks.quantity', 0),
            default => null,
        };
    }

    $stocks = $query->paginate(20);
    return view('stocks.index', compact('stocks'));
}
```

---

## 6. Goods In Monitoring — `/admin/goods-ins`

**Tabel:**
- Kolom: tanggal, kode barang, nama barang, qty, operator, catatan
- Filter: tanggal dari-sampai, barang, operator
- Total qty dalam filter period ditampilkan di atas tabel

---

## 7. Goods Out Monitoring — `/admin/goods-outs`

- Sama seperti Goods In monitoring
- Tambahkan badge merah jika stok item tersebut sekarang rendah/habis

---

## 8. Mutation Monitoring — `/admin/mutations`

**Tabel:**
- Kolom: tanggal, barang, qty, lokasi asal, lokasi tujuan, operator
- Filter: tanggal, barang, lokasi

---

## 9. Inventory History — `/admin/histories`

Histori lengkap semua perubahan stok.

**Tabel:**
- Kolom: waktu, barang, jenis transaksi (masuk/keluar/mutasi), qty, stok sebelum, stok sesudah, operator
- Filter: jenis transaksi, barang, tanggal, operator
- Sorting: terbaru di atas (default)

---

## 10. Reporting — `/admin/reports`

**Halaman index:** Pilihan laporan dengan tombol filter tanggal.

**Setiap laporan memiliki:**
- Filter: tanggal dari-sampai (wajib)
- Tombol: Tampilkan, Export PDF, Export Excel
- Tabel hasil di bawah filter

**Jenis Laporan:**

| Laporan | Isi |
|---|---|
| Barang Masuk | Rekap qty masuk per barang per periode |
| Barang Keluar | Rekap qty keluar per barang per periode |
| Stok Saat Ini | Snapshot stok semua barang |
| Histori Inventori | Semua transaksi dalam periode |

**Export:**
```php
// Gunakan maatwebsite/excel untuk Excel
// Gunakan barryvdh/laravel-dompdf untuk PDF

public function export(Request $request, string $type)
{
    return match($type) {
        'excel' => Excel::download(new GoodsInExport($request->all()), 'laporan.xlsx'),
        'pdf'   => PDF::loadView('reports.pdf.' . $request->report, $data)->download(),
        default => abort(400),
    };
}
```

---

# MIDDLEWARE

```php
// app/Http/Middleware/EnsureUserIsAdmin.php
public function handle(Request $request, Closure $next): Response
{
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        abort(403, 'Akses tidak diizinkan.');
    }
    return $next($request);
}
```

Daftarkan di `bootstrap/app.php` atau `Kernel.php`:
```php
'role' => \App\Http\Middleware\EnsureUserIsAdmin::class,
```

---

# KOMPONEN BLADE REUSABLE

Buat komponen untuk elemen yang berulang:

```
resources/views/components/
├── stat-card.blade.php      # Card statistik dashboard
├── data-table.blade.php     # Wrapper tabel dengan pagination
├── filter-form.blade.php    # Form filter tanggal/search
├── badge-stock.blade.php    # Badge status stok (Normal/Rendah/Habis)
├── alert.blade.php          # Flash message success/error
└── page-header.blade.php    # Judul halaman + breadcrumb
```

Contoh penggunaan:
```html
<x-stat-card title="Total Barang" :value="$stats['total_items']" icon="box" color="blue" />
<x-badge-stock :quantity="$stock->quantity" :minimum="$stock->item->minimum_stock" />
```

---

# VALIDASI FORM (FormRequest)

Buat FormRequest terpisah untuk setiap operasi:

```
app/Http/Requests/Web/
├── StoreItemRequest.php
├── UpdateItemRequest.php
├── StoreCategoryRequest.php
└── StoreUnitRequest.php
```

```php
// StoreItemRequest.php
public function rules(): array
{
    return [
        'code'        => 'required|string|max:50|unique:items,code',
        'name'        => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'unit_id'     => 'required|exists:units,id',
        'minimum_stock' => 'required|integer|min:0',
    ];
}
```

---

# PACKAGES YANG DIBUTUHKAN

```bash
# Export Excel
composer require maatwebsite/excel

# Export PDF
composer require barryvdh/laravel-dompdf

# (Opsional) Livewire untuk filter realtime
composer require livewire/livewire
```

Frontend (via CDN atau npm):
```html
<!-- Bootstrap 5 -->
<!-- Chart.js -->
<!-- Font Awesome (ikon sidebar) -->
```

---

# URUTAN IMPLEMENTASI

Kerjakan dalam urutan ini:

1. **Layout & Auth** — master layout, sidebar, halaman login, logout, middleware
2. **Dashboard** — stat cards, chart, tabel aktivitas terbaru
3. **Master Data** — Item, Category, Unit (CRUD + validasi)
4. **Stock Monitoring** — tabel stok dengan filter status
5. **Transaction Monitoring** — Goods In, Goods Out, Mutation
6. **Inventory History** — tabel histori lengkap
7. **Reporting** — tampilan laporan + export PDF/Excel

---

# UI REQUIREMENTS

- Sidebar tetap di kiri, konten di kanan
- Responsif (minimal tablet-friendly)
- Warna status stok konsisten: hijau (normal), kuning (rendah), merah (habis)
- Tabel wajib ada pagination
- Setiap form wajib ada feedback sukses/gagal (flash message)
- Dashboard tidak boleh kosong — stat cards dan chart wajib terisi data dari seeder/transaksi nyata
- Tombol export hanya muncul di halaman laporan

---

# TESTING CHECKLIST

Sebelum demo, pastikan:

- [ ] Login admin berhasil, login operator ditolak
- [ ] Dashboard menampilkan data nyata (bukan 0 semua)
- [ ] Chart grafik 7 hari terbaca
- [ ] CRUD barang berfungsi + validasi bekerja
- [ ] Filter stok (rendah/habis) menampilkan data yang benar
- [ ] Filter tanggal di monitoring berfungsi
- [ ] Export Excel dan PDF berhasil diunduh
- [ ] Pagination berfungsi di semua tabel
- [ ] Flash message muncul setelah operasi CRUD
- [ ] Tidak ada error 500 di semua halaman

---

# CATATAN INTEGRASI DENGAN BE YANG SUDAH ADA

Karena BE sudah selesai, pastikan hal berikut sebelum mulai Blade:

1. **Service Layer** — Gunakan ulang Service yang sudah ada (StockService, GoodsInService, dll.) di Web Controller. Jangan duplikasi logic.
2. **Model** — Gunakan Model yang sama. Tidak perlu buat model baru.
3. **Seeder** — Sudah tersedia dari BE. Jalankan ulang jika perlu reset data demo.
4. **Stock Logic** — Jangan sentuh. Web dashboard hanya read untuk monitoring, write hanya untuk master data (items/categories/units).
5. **Namespace Controller** — Pisahkan `App\Http\Controllers\Api\` vs `App\Http\Controllers\Web\` agar tidak konflik.
