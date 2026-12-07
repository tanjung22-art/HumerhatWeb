<?php

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

function currentLang(?Request $request = null): string
{
    $req = $request ?? request();
    $lang = strtolower((string) $req->session()->get('lang', 'id'));

    return in_array($lang, ['id', 'en'], true) ? $lang : 'id';
}

function hhLang(string $idText, string $enText, ?Request $request = null): string
{
    return currentLang($request) === 'en' ? $enText : $idText;
}

function inferProductCategory(Product $product): string
{
    $text = strtolower($product->name . ' ' . $product->edition . ' ' . $product->description);

    if (str_contains($text, 'bucket')) {
        return 'Bucket';
    }
    if (str_contains($text, 'cap')) {
        return 'Cap';
    }
    if (str_contains($text, 'hat') || str_contains($text, 'chore')) {
        return 'Chore Hat';
    }

    return 'Headwear';
}

function resolveProductImageAsset(Product $product): ?string
{
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
        $relPath = 'images/' . $product->slug . '.' . $ext;
        if (file_exists(public_path($relPath))) {
            return asset($relPath);
        }
    }

    return null;
}

function saveProductImageUpload(Request $request, string $slug): void
{
    if (!$request->hasFile('image')) {
        return;
    }

    $file = $request->file('image');
    $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
    $targetDir = public_path('images');

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    foreach (['jpg', 'jpeg', 'png', 'webp'] as $oldExt) {
        $oldFile = $targetDir . DIRECTORY_SEPARATOR . $slug . '.' . $oldExt;
        if (file_exists($oldFile)) {
            @unlink($oldFile);
        }
    }

    $file->move($targetDir, $slug . '.' . $ext);
}

function isAdminLoggedIn(Request $request): bool
{
    return (bool) $request->session()->get('admin_logged_in', false);
}

function orderStatusLabels(): array
{
    return [
        'pending_payment' => hhLang('Menunggu Pembayaran', 'Pending Payment'),
        'payment_review'  => hhLang('Verifikasi Pembayaran', 'Payment Review'),
        'paid'            => hhLang('Sudah Dibayar', 'Paid'),
        'processing'      => hhLang('Diproses Studio', 'Processing'),
        'shipped'         => hhLang('Dikirim', 'Shipped'),
        'completed'       => hhLang('Selesai', 'Completed'),
        'cancelled'       => hhLang('Dibatalkan', 'Cancelled'),
    ];
}

function gatewayAccountFor(string $method, string $channel, string $orderCode): string
{
    if ($method === 'qris') {
        return 'QRIS-HH-' . $orderCode;
    }

    $accounts = [
        'BCA' => '128 049 2210 (HUMERHAT STUDIO)',
        'Mandiri' => '137 002 8891 402 (HUMERHAT STUDIO)',
        'BNI' => '089 112 7745 (HUMERHAT STUDIO)',
    ];

    return $accounts[$channel] ?? $accounts['BCA'];
}

Route::get('/', function (Request $request) {
    if ($request->has('currency')) {
        $currency = strtoupper((string) $request->query('currency'));
        if (in_array($currency, ['IDR', 'USD'], true)) {
            $request->session()->put('currency', $currency);
        }
    }

    if ($request->has('lang')) {
        $lang = strtolower((string) $request->query('lang'));
        if (in_array($lang, ['id', 'en'], true)) {
            $request->session()->put('lang', $lang);
        }
    }

    $selectedCategory = (string) $request->query('category', 'All');
    $searchQuery = trim((string) $request->query('q', ''));
    $orderLookup = trim((string) $request->query('order_search', ''));

    $allProducts = Product::orderBy('id')->get()->map(function (Product $product) {
        $product->category_label = inferProductCategory($product);
        $product->image_url = resolveProductImageAsset($product);
        return $product;
    });

    $categories = ['All'];
    foreach ($allProducts as $item) {
        if (!in_array($item->category_label, $categories, true)) {
            $categories[] = $item->category_label;
        }
    }

    $filteredCatalog = $allProducts->filter(function (Product $product) use ($selectedCategory, $searchQuery) {
        if ($selectedCategory !== '' && strcasecmp($selectedCategory, 'All') !== 0) {
            if (strcasecmp($product->category_label, $selectedCategory) !== 0) {
                return false;
            }
        }

        if ($searchQuery !== '') {
            $haystack = strtolower($product->name . ' ' . $product->edition . ' ' . $product->description . ' ' . $product->category_label);
            if (!str_contains($haystack, strtolower($searchQuery))) {
                return false;
            }
        }

        return true;
    })->values();

    $foundOrders = collect();
    if ($orderLookup !== '') {
        $foundOrders = Order::where('order_code', 'like', '%' . $orderLookup . '%')
            ->orWhere('customer_email', 'like', '%' . $orderLookup . '%')
            ->latest()
            ->take(10)
            ->get();
    }

    return view('home.index', [
        'catalog' => $filteredCatalog,
        'categories' => $categories,
        'selectedCategory' => $selectedCategory,
        'searchQuery' => $searchQuery,
        'orderLookup' => $orderLookup,
        'foundOrders' => $foundOrders,
        'recentOrders' => Order::latest()->take(5)->get(),
        'cart' => $request->session()->get('cart', []),
        'lang' => currentLang($request),
    ]);
});

Route::post('/', function (Request $request) {
    $request->validate([
        'email' => ['required', 'email'],
    ]);

    return redirect('/#newsletter')->with('status', hhLang(
        'Terima kasih telah berlangganan HUMERHAT Dispatches.',
        'Thank you for subscribing to Humerhat Dispatches.',
        $request
    ));
});

Route::post('/bag/add', function (Request $request) {
    $request->validate([
        'product_id' => ['required', 'integer'],
        'selected_size' => ['nullable', 'string', 'max:60'],
    ]);

    $product = Product::find($request->input('product_id'));

    if (!$product || $product->stock < 1) {
        return redirect('/#catalog')->with('status', hhLang(
            'Produk headwear yang dipilih sedang tidak tersedia.',
            'Selected headwear is currently unavailable.',
            $request
        ));
    }

    $size = trim((string) $request->input('selected_size', ''));
    if ($size === '') {
        $size = 'Adjustable (54–61 cm)';
    }

    $cart = $request->session()->get('cart', []);
    $key = $product->id . '__' . Str::slug($size);

    // Hitung total qty produk ini di semua ukuran agar tidak melebihi stok
    $totalProductQtyInCart = 0;
    foreach ($cart as $cartItem) {
        if ((int) ($cartItem['id'] ?? 0) === (int) $product->id) {
            $totalProductQtyInCart += (int) ($cartItem['qty'] ?? 0);
        }
    }

    if ($totalProductQtyInCart >= $product->stock) {
        return redirect('/#bag')->with('status', hhLang(
            'Batas stok maksimum tercapai untuk ' . $product->name . '.',
            'Maximum available stock reached for ' . $product->name . '.',
            $request
        ));
    }

    if (isset($cart[$key])) {
        $cart[$key]['qty'] += 1;
    } else {
        $cart[$key] = [
            'key' => $key,
            'id' => $product->id,
            'name' => $product->name,
            'edition' => $product->edition,
            'size' => $size,
            'price_idr' => (int) $product->price_idr,
            'qty' => 1,
        ];
    }

    $request->session()->put('cart', $cart);

    return redirect('/#bag')->with('status', hhLang(
        $product->name . ' (' . $size . ') ditambahkan ke tas belanja.',
        $product->name . ' (' . $size . ') added to your bag.',
        $request
    ));
})->name('bag.add');

Route::post('/bag/update', function (Request $request) {
    $request->validate([
        'product_id' => ['required', 'string'],
        'action' => ['required', 'in:inc,dec,remove'],
    ]);

    $cart = $request->session()->get('cart', []);
    $cartKey = $request->input('product_id');
    $action = $request->input('action');

    if (isset($cart[$cartKey])) {
        $realProductId = (int) ($cart[$cartKey]['id'] ?? $cartKey);

        if ($action === 'inc') {
            $product = Product::find($realProductId);
            $maxStock = $product ? (int) $product->stock : 99;
            $totalSameProduct = 0;
            foreach ($cart as $cItem) {
                if ((int) ($cItem['id'] ?? 0) === $realProductId) {
                    $totalSameProduct += (int) ($cItem['qty'] ?? 0);
                }
            }
            if ($totalSameProduct < $maxStock) {
                $cart[$cartKey]['qty'] += 1;
            }
        } elseif ($action === 'dec') {
            $cart[$cartKey]['qty'] -= 1;
            if ($cart[$cartKey]['qty'] <= 0) {
                unset($cart[$cartKey]);
            }
        } elseif ($action === 'remove') {
            unset($cart[$cartKey]);
        }
    }

    $request->session()->put('cart', $cart);

    return redirect('/#bag')->with('status', hhLang(
        'Tas belanja diperbarui.',
        'Shopping bag updated.',
        $request
    ));
})->name('bag.update');

Route::post('/bag/clear', function (Request $request) {
    $request->session()->forget('cart');

    return redirect('/#bag')->with('status', hhLang(
        'Tas belanja dikosongkan.',
        'Shopping bag cleared.',
        $request
    ));
})->name('bag.clear');

Route::post('/checkout', function (Request $request) {
    $cart = $request->session()->get('cart', []);

    if (empty($cart)) {
        return redirect('/#bag')->with('status', hhLang(
            'Tas belanja Anda masih kosong.',
            'Your bag is empty.',
            $request
        ));
    }

    $validated = $request->validate([
        'customer_name' => ['required', 'string', 'max:120'],
        'customer_email' => ['required', 'email', 'max:150'],
        'shipping_address' => ['required', 'string', 'max:500'],
        'payment_method' => ['nullable', 'in:bank_transfer,qris'],
        'payment_channel' => ['nullable', 'string', 'max:50'],
        'payment_reference' => ['nullable', 'string', 'max:120'],
    ]);

    $paymentMethod = $validated['payment_method'] ?? 'bank_transfer';
    $paymentChannel = $paymentMethod === 'qris'
        ? 'QRIS'
        : (trim((string) ($validated['payment_channel'] ?? '')) !== '' ? trim((string) $validated['payment_channel']) : 'BCA');
    $paymentReference = trim((string) ($validated['payment_reference'] ?? ''));

    $currency = strtoupper((string) $request->session()->get('currency', 'IDR'));
    $currency = in_array($currency, ['IDR', 'USD'], true) ? $currency : 'IDR';
    $rate = 16200;

    $subtotalIdr = 0;
    foreach ($cart as $item) {
        $subtotalIdr += (int) $item['price_idr'] * (int) $item['qty'];
    }

    $subtotalUsd = round($subtotalIdr / $rate, 2);
    $orderCode = 'HH-' . strtoupper(Str::random(6));
    $paymentAccount = gatewayAccountFor($paymentMethod, $paymentChannel, $orderCode);

    Order::create([
        'order_code' => $orderCode,
        'customer_name' => $validated['customer_name'],
        'customer_email' => $validated['customer_email'],
        'shipping_address' => $validated['shipping_address'],
        'currency' => $currency,
        'subtotal_idr' => $subtotalIdr,
        'subtotal_usd' => $subtotalUsd,
        'items' => array_values($cart),
        'payment_method' => $paymentMethod,
        'payment_channel' => $paymentChannel,
        'payment_account' => $paymentAccount,
        'sender_name' => $validated['customer_name'],
        'payment_reference' => $paymentReference !== '' ? $paymentReference : null,
        'payment_expires_at' => now()->addHours(24),
        'status' => 'pending_payment',
    ]);

    foreach ($cart as $item) {
        $product = Product::find($item['id']);
        if ($product) {
            $product->stock = max(0, (int) $product->stock - (int) $item['qty']);
            $product->save();
        }
    }

    $request->session()->forget('cart');

    return redirect()->route('order.pay.show', $orderCode)->with('status', hhLang(
        'Pesanan ' . $orderCode . ' dibuat. Selesaikan pembayaran pada terminal di bawah ini.',
        'Order ' . $orderCode . ' created. Complete your payment in the terminal below.',
        $request
    ));
})->name('checkout.store');

Route::get('/orders/{orderCode}/pay', function (string $orderCode) {
    $order = Order::where('order_code', $orderCode)->firstOrFail();

    return view('orders.payment', [
        'order' => $order,
        'statusLabels' => orderStatusLabels(),
    ]);
})->name('order.pay.show');

Route::post('/orders/{orderCode}/pay', function (Request $request, string $orderCode) {
    $validated = $request->validate([
        'payment_method' => ['nullable', 'in:bank_transfer,qris'],
        'payment_channel' => ['nullable', 'string', 'max:50'],
        'sender_name' => ['nullable', 'string', 'max:120'],
        'payment_reference' => ['required', 'string', 'max:120'],
    ]);

    $order = Order::where('order_code', $orderCode)->firstOrFail();

    $method = $validated['payment_method'] ?? ($order->payment_method ?: 'bank_transfer');
    $channel = $method === 'qris'
        ? 'QRIS'
        : (trim((string) ($validated['payment_channel'] ?? '')) !== '' ? trim((string) $validated['payment_channel']) : ($order->payment_channel ?: 'BCA'));

    $order->payment_method = $method;
    $order->payment_channel = $channel;
    $order->payment_account = gatewayAccountFor($method, $channel, $order->order_code);
    if (!empty($validated['sender_name'])) {
        $order->sender_name = trim((string) $validated['sender_name']);
    }
    $order->payment_reference = trim($validated['payment_reference']);
    $order->paid_at = now();

    if (!in_array($order->status, ['processing', 'shipped', 'completed', 'cancelled'], true)) {
        $order->status = 'paid';
    }

    $order->save();

    return redirect()->route('order.pay.show', $order->order_code)->with('status', hhLang(
        'Pembayaran untuk ' . $order->order_code . ' terkonfirmasi otomatis (Sudah Dibayar) dan sudah masuk ke Dashboard Admin.',
        'Payment for ' . $order->order_code . ' confirmed automatically (Paid) and synced to Admin Dashboard.',
        $request
    ));
})->name('order.pay');

Route::get('/orders/{orderCode}/receipt', function (string $orderCode) {
    $order = Order::where('order_code', $orderCode)->firstOrFail();

    return view('orders.receipt', [
        'order' => $order,
        'statusLabels' => orderStatusLabels(),
    ]);
})->name('order.receipt');

Route::get('/admin/login', function (Request $request) {
    if (isAdminLoggedIn($request)) {
        return redirect()->route('dashboard.index');
    }

    return view('admin.login');
})->name('admin.login');

Route::post('/admin/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    $adminEmail = 'admin@humerhat.com';
    $adminPassword = 'humerhat123';

    if (
        strcasecmp(trim($credentials['email']), $adminEmail) === 0 &&
        hash_equals($adminPassword, $credentials['password'])
    ) {
        $request->session()->regenerate();
        $request->session()->put('admin_logged_in', true);
        $request->session()->put('admin_email', $adminEmail);

        return redirect()->route('dashboard.index')->with('status', hhLang(
            'Selamat datang kembali di HUMERHAT Admin Dashboard.',
            'Welcome back to HUMERHAT Admin Dashboard.',
            $request
        ));
    }

    return back()->withInput(['email' => $credentials['email']])->withErrors([
        'email' => hhLang(
            'Email atau password admin tidak sesuai.',
            'Admin email or password is incorrect.',
            $request
        ),
    ]);
})->name('admin.login.submit');

Route::post('/admin/logout', function (Request $request) {
    $lang = currentLang($request);
    $request->session()->forget(['admin_logged_in', 'admin_email']);
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    $request->session()->put('lang', $lang);

    return redirect()->route('admin.login')->with('status', $lang === 'en'
        ? 'You have been logged out from the admin session.'
        : 'Anda telah log out dari sesi admin.');
})->name('admin.logout');

Route::get('/dashboard', function (Request $request) {
    if (!isAdminLoggedIn($request)) {
        return redirect()->route('admin.login')->with('status', hhLang(
            'Silakan log in sebagai admin terlebih dahulu.',
            'Please sign in as admin first.',
            $request
        ));
    }

    if ($request->has('currency')) {
        $currency = strtoupper((string) $request->query('currency'));
        if (in_array($currency, ['IDR', 'USD'], true)) {
            $request->session()->put('currency', $currency);
        }
    }

    if ($request->has('lang')) {
        $lang = strtolower((string) $request->query('lang'));
        if (in_array($lang, ['id', 'en'], true)) {
            $request->session()->put('lang', $lang);
        }
    }

    return view('admin.dashboard', [
        'orders' => Order::latest()->get(),
        'products' => Product::orderBy('id')->get(),
        'statusLabels' => orderStatusLabels(),
        'lang' => currentLang($request),
    ]);
})->name('dashboard.index');

Route::post('/dashboard/orders/{id}/status', function (Request $request, int $id) {
    if (!isAdminLoggedIn($request)) {
        return redirect()->route('admin.login');
    }

    $validated = $request->validate([
        'status' => ['required', 'in:pending_payment,payment_review,paid,processing,shipped,completed,cancelled'],
    ]);

    $order = Order::findOrFail($id);
    $order->status = $validated['status'];
    if ($validated['status'] === 'paid' && !$order->paid_at) {
        $order->paid_at = now();
    }
    $order->save();

    $labels = orderStatusLabels();
    $statusText = $labels[$validated['status']] ?? $validated['status'];

    return redirect()->route('dashboard.index')->with('status', hhLang(
        'Status pesanan ' . $order->order_code . ' diubah menjadi: ' . $statusText . '.',
        'Order ' . $order->order_code . ' status updated to: ' . $statusText . '.',
        $request
    ));
})->name('dashboard.orders.status');

Route::post('/dashboard/products', function (Request $request) {
    if (!isAdminLoggedIn($request)) {
        return redirect()->route('admin.login');
    }

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:120'],
        'edition' => ['required', 'string', 'max:120'],
        'price_idr' => ['required', 'integer', 'min:10000'],
        'stock' => ['required', 'integer', 'min:0'],
        'description' => ['required', 'string', 'max:500'],
        'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ]);

    $baseSlug = Str::slug($validated['name']);
    $slug = $baseSlug !== '' ? $baseSlug : 'piece';
    if (Product::where('slug', $slug)->exists()) {
        $slug .= '-' . Str::lower(Str::random(4));
    }

    saveProductImageUpload($request, $slug);

    Product::create([
        'slug' => $slug,
        'name' => $validated['name'],
        'edition' => $validated['edition'],
        'description' => $validated['description'],
        'price_idr' => (int) $validated['price_idr'],
        'stock' => (int) $validated['stock'],
    ]);

    return redirect()->route('dashboard.index')->with('status', hhLang(
        'Produk headwear baru berhasil ditambahkan ke katalog.',
        'New headwear piece added to catalog.',
        $request
    ));
})->name('dashboard.products.store');

Route::post('/dashboard/products/{id}/update', function (Request $request, int $id) {
    if (!isAdminLoggedIn($request)) {
        return redirect()->route('admin.login');
    }

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:120'],
        'edition' => ['required', 'string', 'max:120'],
        'price_idr' => ['required', 'integer', 'min:10000'],
        'stock' => ['required', 'integer', 'min:0'],
        'description' => ['required', 'string', 'max:500'],
        'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ]);

    $product = Product::findOrFail($id);

    saveProductImageUpload($request, $product->slug);

    $product->name = $validated['name'];
    $product->edition = $validated['edition'];
    $product->price_idr = (int) $validated['price_idr'];
    $product->stock = (int) $validated['stock'];
    $product->description = $validated['description'];
    $product->save();

    return redirect()->route('dashboard.index')->with('status', hhLang(
        'Produk diperbarui: ' . $product->name . '.',
        'Updated piece: ' . $product->name . '.',
        $request
    ));
})->name('dashboard.products.update');

Route::post('/dashboard/products/{id}/stock', function (Request $request, int $id) {
    if (!isAdminLoggedIn($request)) {
        return redirect()->route('admin.login');
    }

    $validated = $request->validate([
        'stock' => ['required', 'integer', 'min:0'],
    ]);

    $product = Product::findOrFail($id);
    $product->stock = (int) $validated['stock'];
    $product->save();

    return redirect()->route('dashboard.index')->with('status', hhLang(
        'Stok diperbarui untuk ' . $product->name . '.',
        'Stock updated for ' . $product->name . '.',
        $request
    ));
})->name('dashboard.products.stock');