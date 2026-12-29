<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\EkspedisiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlamatPengirimanController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Models\AlamatPengiriman;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Ekspedisi;

// Halaman utama
Route::get('/', function () {
    $products = Product::with(['category', 'brand', 'images' => function ($query) {
        $query->orderByDesc('is_primary');
    }])
        ->where('status', 'active')
        ->latest()
        ->take(8)
        ->get();

    $categories = Category::where('is_active', true)
        ->orderBy('name')
        ->get();

    return view('customer.dashboard', compact('products', 'categories'));
})->name('customer.dashboard');

// Login dan Registrasi
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Fitur akun pembeli

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:customer')->group(function () {
        Route::get('/profil', [ProfileController::class, 'index'])->name('profil.index');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
        Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profil.password');

        Route::get('/alamat', [AlamatPengirimanController::class, 'index'])->name('alamat.index');
        Route::post('/alamat', [AlamatPengirimanController::class, 'store'])->name('alamat.store');
        Route::put('/alamat/{id}', [AlamatPengirimanController::class, 'update'])->name('alamat.update');
        Route::delete('/alamat/{id}', [AlamatPengirimanController::class, 'destroy'])->name('alamat.destroy');
        Route::put('/alamat/{id}/default', [AlamatPengirimanController::class, 'setDefault'])->name('alamat.default');
    });
});


// Admin
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard', [
            'productCount' => Product::count(),
            'categoryCount' => Category::count(),
            'brandCount' => Brand::count(),
            'activeProducts' => Product::where('status', 'active')->count(),
            'latestProducts' => Product::with(['category', 'brand'])
                ->latest()
                ->take(5)
                ->get(),
        ]);
    })->name('dashboard');

    Route::resource('categories', CategoryController::class);
    Route::resource('brands', BrandController::class);
    Route::resource('products', ProductController::class);
    Route::resource('ekspedisi', EkspedisiController::class);
    Route::get('/users', [AdminUserController::class, 'index'])
        ->name('admin.users.index');

    Route::get('/users/create', [AdminUserController::class, 'create'])
        ->name('admin.users.create');

    Route::post('/users', [AdminUserController::class, 'store'])
        ->name('admin.users.store');
});

Route::get('/customer/checkout', function () {
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return redirect()
            ->route('customer.cart.index')
            ->with('error', 'Keranjang kamu masih kosong.');
    }

    $productIds = array_keys($cart);

    $products = Product::with('images')
        ->whereIn('id', $productIds)
        ->where('status', 'active')
        ->get();

    if ($products->isEmpty()) {
        return redirect()
            ->route('customer.cart.index')
            ->with('error', 'Tidak ada produk yang tersedia.');
    }

    $subtotal = 0;

    foreach ($products as $product) {
        $quantity = $cart[$product->id]['quantity'] ?? 1;
        $subtotal += $product->price * $quantity;
    }
    $ekspedisis = Ekspedisi::orderBy('tarif', 'asc')->get();
    $userId = request()->user()->id;

    $alamat = AlamatPengiriman::where('user_id', $userId)
        ->orderByDesc('is_default')
        ->latest()
        ->first();

    return view('customer.checkout.index', compact(
        'cart',
        'products',
        'subtotal',
        'ekspedisis',
        'alamat'
    ));
})->middleware(['auth', 'role:customer'])->name('customer.checkout');


Route::post('/customer/pembayaran', function () {
    $validated = request()->validate([
        'ekspedisi_id' => 'required|exists:ekspedisis,id',
    ]);

    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return redirect()
            ->route('customer.cart.index')
            ->with('error', 'Keranjang kamu masih kosong.');
    }

    $productIds = array_keys($cart);

    $products = Product::whereIn('id', $productIds)
        ->where('status', 'active')
        ->get();

    if ($products->isEmpty()) {
        return redirect()
            ->route('customer.cart.index')
            ->with('error', 'Produk di keranjang tidak tersedia.');
    }

    $subtotal = 0;

    foreach ($products as $product) {
        $quantity = $cart[$product->id]['quantity'] ?? 1;
        $subtotal += $product->price * $quantity;
    }

    $checkoutProducts = [];

    foreach ($products as $product) {
        $quantity = $cart[$product->id]['quantity'] ?? 1;

        $checkoutProducts[] = [
            'name' => $product->name,
            'quantity' => $quantity,
            'subtotal' => $product->price * $quantity,
        ];
    }
    $ekspedisi = Ekspedisi::findOrFail($validated['ekspedisi_id']);
    $alamat = AlamatPengiriman::where(
        'user_id',
        request()->user()->id
    )
        ->orderByDesc('is_default')
        ->latest()
        ->first();

    if (!$alamat) {
        return redirect()
            ->route('alamat.index')
            ->with('error', 'Tambahkan alamat pengiriman terlebih dahulu.');
    }
    $ongkir = $ekspedisi->tarif;
    $total = $subtotal + $ongkir;

    $checkout = [
        'products' => $checkoutProducts,
        'subtotal' => $subtotal,
        'ongkir' => $ongkir,
        'total' => $total,
        'namaEkspedisi' => $ekspedisi->nama_ekspedisi . ' - ' . $ekspedisi->layanan,
    ];

    session(['checkout' => $checkout]);

    return view('customer.checkout.pembayaran', [
        'subtotal' => $subtotal,
        'ongkir' => $ongkir,
        'total' => $total,
        'namaEkspedisi' => $checkout['namaEkspedisi'],
        'alamat' => $alamat,
    ]);
})->middleware(['auth', 'role:customer'])->name('customer.pembayaran');


Route::post('/customer/konfirmasi', function () {
    $validated = request()->validate([
        'metode_pembayaran' => 'required|in:Transfer Bank,E-Wallet,COD',
    ]);

    $checkout = session('checkout');

    if (!$checkout) {
        return redirect()->route('customer.checkout');
    }
    session()->forget('cart');
    session()->forget('checkout');

    return view('customer.checkout.konfirmasi', [
        'checkout' => $checkout,
        'metodePembayaran' => $validated['metode_pembayaran'],
    ]);
})->middleware(['auth', 'role:customer'])->name('customer.konfirmasi');

Route::get('/produk', [CustomerProductController::class, 'index'])
    ->name('customer.products.index');
Route::get('/produk/{slug}', [CustomerProductController::class, 'show'])
    ->name('customer.products.show');
Route::get('/keranjang', [CartController::class, 'index'])
    ->name('customer.cart.index');
Route::post('/keranjang', [CartController::class, 'store'])
    ->name('customer.cart.store');
Route::put('/keranjang/{id}', [CartController::class, 'update'])
    ->name('customer.cart.update');
Route::delete('/keranjang/{id}', [CartController::class, 'destroy'])
    ->name('customer.cart.destroy');

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::post('/pesanan', [OrderController::class, 'store'])
        ->name('customer.pesanan.store');

    Route::post('/pesanan/{id}/simulasi-pembayaran', [OrderController::class, 'simulatePayment'])
        ->name('customer.pesanan.simulasi');

    Route::get('/pesanan/{id}/menunggu', [OrderController::class, 'waiting'])
        ->name('customer.pesanan.menunggu');

    Route::get('/pesanan/{id}/cod', [OrderController::class, 'cod'])
        ->name('customer.pesanan.cod');
});

// API untuk menampilkan seluruh data produk
Route::get('/api/products', function () {
    return \App\Models\Product::all();
});

// API untuk menampilkan seluruh data ekspedisi
Route::get('/api/ekspedisi', function () {
    return \App\Models\Ekspedisi::all();
});