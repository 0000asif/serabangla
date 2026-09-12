<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\BasicController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\GiftController;
use App\Http\Controllers\HeroController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserPermissionController;
use Illuminate\Support\Facades\Route;
use App\Models\Customer;
use App\Models\Order;

// ============================================
// ✅ ব্লক ইউজার চেক করার Route
// ============================================
Route::post('/check-user-blocked', function (Request $request) {
    $phone = $request->phone;
    $customer = Customer::where('phone', $phone)->first();

    return response()->json([
        'blocked' => $customer && $customer->blocked == 1,
        'message' => $customer && $customer->blocked == 1 ? 'আপনার অ্যাকাউন্ট ব্লক করা হয়েছে।' : null
    ]);
})->name('check.user.blocked');
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/test-slack', function () {
    try {
        $order = Order::latest()->first();
        if ($order) {
            $order->notify(new \App\Notifications\OrderCreatedSlackNotification($order));
            return 'Slack notification sent successfully!';
        }
        return 'No order found to test.';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

Route::get('/test-broadcast', function () {
    $order = Order::latest()->first();

    if ($order) {
        broadcast(new \App\Events\OrderCreatedBroadcast($order));
        broadcast(new \App\Events\AdminNotification(
            "Test Notification: New order created!",
            'success',
            ['order_id' => $order->order_id]
        ));

        return 'Broadcast sent! Check your browser.';
    }

    return 'No order found.';
});

Route::get('/test-confirmation-fix', function () {
    $service = new \App\Services\SalesConfirmationService();

    // Test with string value
    $result = $service->sendConfirmation('01758040074', '4', 'TEST-ORDER-' . time());

    return response()->json($result);
});
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/masala', [HomeController::class, 'masala'])->name('masala');


Route::get('/terms', function () {
    $policy = \App\Models\Policy::where('type', 'terms')->first();
    return view('home.policy', compact('policy'));
})->name('terms');

Route::get('/privacy', function () {
    $policy = \App\Models\Policy::where('type', 'privacy')->first();
    return view('home.policy', compact('policy'));
})->name('privacy');

Route::post('/order', [OrderController::class, 'store'])->name('order.store');

Route::get('/admin/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('userlogin');

Route::post('/gift/validate', [OrderController::class, 'validateGift'])->name('gift.validate');

Route::middleware('auth')->group(function () {
    // Order routes
    Route::get('orders', [OrderController::class, 'index'])->name('admin.orders');
    Route::get('orders/{id}', [OrderController::class, 'show'])->name('admin.order.show');
    Route::post('orders/{id}/status', [OrderController::class, 'updateStatus'])->name('admin.order.updateStatus');
    Route::delete('orders/{id}', [OrderController::class, 'destroy'])->name('admin.order.destroy');
    // update Order
    Route::put('/order/update-full/{id}', [OrderController::class, 'updateFullOrder'])->name('admin.order.updateFull');

    // Bulk delete route (optional)
    Route::delete('orders/bulk-delete', [OrderController::class, 'bulkDelete'])->name('admin.order.bulkDelete');

    Route::get('newform', [BasicController::class, 'newform']);
    Route::get('datatables', [BasicController::class, 'datatables']);

    Route::get('/dashboard', [OrderController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/admin/orders/export', [OrderController::class, 'export'])
        ->name('admin.orders.export');

    Route::get('/gift/import', [OrderController::class, 'importView'])->name('gift.import.view');
    Route::get('/gift', [OrderController::class, 'giftview'])->name('gift.index');
    Route::post('/gift/import', [OrderController::class, 'import'])->name('gift.import');

    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/products', [ProductController::class, 'index'])->name('product.index');
        Route::get('/products/create', [ProductController::class, 'create'])->name('product.create');
        Route::post('/products/store', [ProductController::class, 'store'])->name('product.store');

        Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('product.edit');
        Route::post('/products/{id}/update', [ProductController::class, 'update'])->name('product.update');

        Route::delete('/products/{id}', [ProductController::class, 'delete'])
            ->name('product.delete');

        Route::get('/products/{id}/delete-image', [ProductController::class, 'deleteImage'])
            ->name('product.image.delete');

        // ============================================
        // Customer Management Routes (নতুন)
        // ============================================
        Route::get('/customers', [OrderController::class, 'index'])->name('customers');
        Route::post('/customer/block-from-order/{orderId}', [OrderController::class, 'blockFromOrder'])->name('customer.block-from-order');
        Route::put('/customer/unblock/{id}', [OrderController::class, 'unblock'])->name('customer.unblock');
        Route::put('/customer/toggle-block/{id}', [OrderController::class, 'toggleBlock'])->name('customer.toggle-block');


        Route::post('/block-user-from-order/{id}', [OrderController::class, 'blockUserFromOrder'])
            ->name('admin.block-user-from-order');

        Route::post('/block-user-by-phone', [OrderController::class, 'blockUserByPhone'])
            ->name('admin.block-user-by-phone');

    });

    Route::get('/admin/hero/', [HeroController::class, 'edit'])->name('hero.edit');
    Route::post('/admin/hero/{id}/update', [HeroController::class, 'update'])->name('hero.update');

    Route::get('/admin/cards/', [CardController::class, 'edit'])->name('cards.edit');
    Route::post('/admin/cards/{id}/update', [CardController::class, 'update'])->name('cards.update');
    Route::get('/admin/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::post('/admin/settings/update', [SettingController::class, 'update'])->name('settings.update');
    Route::resource('reviews', ReviewController::class);
    Route::resource('user', UserController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.update.password');

    Route::get('/admin/policies/{type}/edit', [PolicyController::class, 'edit'])->name('admin.policies.edit');
    Route::put('/admin/policies/{type}', [PolicyController::class, 'update'])->name('admin.policies.update');


});

Route::get('/products-json', [ProductController::class, 'productsJson'])
    ->name('products.json');
// routes/api.php বা web.php তে যোগ করুন
Route::post('/recall-order', [OrderController::class, 'recallOrder'])->name('recall.order');

require __DIR__ . '/auth.php';