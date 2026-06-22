<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Installer\InstallController;
use App\Http\Controllers\Pos\PosController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Admin\ApiDocController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\CashierShiftController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ConfigurationController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeviceController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\ImportController;
use App\Http\Controllers\Admin\IntegrationController;
use App\Http\Controllers\Admin\LicenseController;
use App\Http\Controllers\Admin\MediaAssetController;
use App\Http\Controllers\Admin\OnboardingController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PurchaseOrderController;
use App\Http\Controllers\Admin\ReconciliationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SoftwarePackageController;
use App\Http\Controllers\Admin\StockAdjustmentController;
use App\Http\Controllers\Admin\StoreController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\SyncLogController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UserController;
use App\Services\Installer\InstalledState;

use App\Models\PurchaseOrder;
use App\Models\RetailTransaction;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () 
{
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::prefix('pos')->name('pos.')->group(function () {
            Route::get('/', [PosController::class, 'index'])->name('index');
            Route::post('/open-shift', [PosController::class, 'openShift'])->name('openShift');
            Route::post('/checkout', [PosController::class, 'checkout'])->name('checkout');
            Route::post('/close-shift', [PosController::class, 'closeShft'])->name('closeShift');
            Route::post('/refund/{transaction}', [PosController::class, 'refund'])->name('refund');
        });
    });


    /*
    |--------------------------------------------------------------------------
    | Admin
    |--------------------------------------------------------------------------
    */

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('tenants', TenantController::class);
        Route::resource('stores', StoreController::class);
        Route::resource('devices', DeviceController::class);
        Route::resource('licenses', LicenseController::class);

        Route::resource('roles', RoleController::class)->middleware('auth');
        Route::resource('permissions', PermissionController::class)->middleware('auth');
        Route::resource('users', UserController::class)->middleware('auth');

        Route::resource('categories', CategoryController::class)->middleware('auth');
        Route::resource('products', ProductController::class)->middleware('auth');
        Route::resource('customers', CustomerController::class)->middleware('auth');
        Route::resource('suppliers', SupplierController::class)->middleware('auth');
        Route::resource('coupons', CouponController::class)->middleware('auth');
        Route::resource('expenses', ExpenseController::class)->middleware('auth');
        Route::resource('configurations', ConfigurationController::class);
        Route::resource('software-packages', SoftwarePackageController::class);
        Route::resource('media-assets', MediaAssetController::class);
        Route::resource('integrations', IntegrationController::class)->middleware('auth');

        Route::resource('reconciliations', ReconciliationController::class)
            ->only(['index', 'create', 'store', 'show'])
            ->middleware('auth');

        Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
        Route::get('transactions/{transaction}/receipt', function (RetailTransaction $transaction) {
            $transaction->load(['store', 'items']);
            return view('admin.transactions.receipt', compact('transaction'));
        })->name('transactions.receipt');

        Route::get('stock-adjustments', [StockAdjustmentController::class, 'index'])
            ->name('stock-adjustments.index')
            ->middleware('auth');
        Route::get('stock-adjustments/create', [StockAdjustmentController::class, 'create'])
            ->name('stock-adjustments.create')
            ->middleware('auth');
        Route::post('stock-adjustments', [StockAdjustmentController::class, 'store'])
            ->name('stock-adjustments.store')
            ->middleware('auth');
        Route::get('stock-adjustments/{stockAdjustment}', [StockAdjustmentController::class, 'show'])
            ->name('stock-adjustments.show')
            ->middleware('auth');

        Route::get('purchase-orders', [PurchaseOrderController::class, 'index'])
            ->name('purchase-orders.index')
            ->middleware('auth');
        Route::get('purchase-orders/create', [PurchaseOrderController::class, 'create'])
            ->name('purchase-orders.create')
            ->middleware('auth');
        Route::post('purchase-orders', [PurchaseOrderController::class, 'store'])
            ->name('purchase-orders.store')
            ->middleware('auth');
        Route::get('purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'show'])
            ->name('purchase-orders.show')
            ->middleware('auth');
        Route::post('purchase-orders/{purchaseOrder}/receive', [PurchaseOrderController::class, 'receive'])
            ->name('purchase-orders.receive')
            ->middleware('auth');
        Route::get('purchase-orders/{purchaseOrder}/print', function (PurchaseOrder $purchaseOrder) {
            $purchaseOrder->load('items');
            return view('admin.purchase-orders.print', compact('purchaseOrder'));
        })->name('purchase-orders.print');

        Route::get('sync-logs', [SyncLogController::class, 'index'])->name('sync-logs.index');
        Route::get('sync-logs/{syncLog}', [SyncLogController::class, 'show'])->name('sync-logs.show');

        Route::get('audit-logs', [AuditLogController::class, 'index'])
            ->name('audit-logs.index')
            ->middleware('auth');
        Route::get('audit-logs/{auditLog}', [AuditLogController::class, 'show'])
            ->name('audit-logs.show')
            ->middleware('auth');

        Route::get('reports/dashboard', [ReportController::class, 'dashboard'])->name('reports.dashboard');
        Route::get('reports/cashier-summary', [ReportController::class, 'cashierSummary'])->name('reports.cashier-summary');
        Route::get('reports/profit-loss', [ReportController::class, 'profitLoss'])
            ->name('reports.profit-loss')
            ->middleware('auth');
        Route::get('reports/profit-loss/export', [ReportController::class, 'profitLoss'])
            ->name('reports.profit-loss.export')
            ->middleware('auth');

        Route::get('notifications', function () {
            $notifications = auth()->user()->notifications()->latest()->paginate(20);
            return view('admin.notifications.index', compact('notifications'));
        })->name('notifications.index');

        Route::post('notifications/{id}/read', function (string $id) {
            $notification = auth()->user()->notifications()->where('id', $id)->firstOrFail();
            $notification->markAsRead();

            return back()->with('success', 'Notification marked as read.');
        })->name('notifications.read');

        Route::post('notifications/read-all', function () {
            auth()->user()->unreadNotifications->markAsRead();

            return back()->with('success', 'All notifications marked as read.');
        })->name('notifications.read-all');

        Route::get('settings', [SettingController::class, 'index'])
            ->name('settings.index')
            ->middleware('auth');
        Route::put('settings', [SettingController::class, 'update'])
            ->name('settings.update')
            ->middleware('auth');

        Route::get('onboarding', [OnboardingController::class, 'index'])->name('onboarding.index');
        Route::post('onboarding/complete', [OnboardingController::class, 'complete'])->name('onboarding.complete');

        Route::get('imports', [ImportController::class, 'index'])
            ->name('imports.index')
            ->middleware('auth');
        Route::post('imports/products', [ImportController::class, 'products'])
            ->name('imports.products')
            ->middleware('auth');
        Route::post('imports/customers', [ImportController::class, 'customers'])
            ->name('imports.customers')
            ->middleware('auth');

        Route::get('api-docs', [ApiDocController::class, 'index'])
            ->name('api-docs.index')
            ->middleware('auth');
    });

    /*
    |--------------------------------------------------------------------------
    | POS
    |--------------------------------------------------------------------------
    */

    Route::middleware(['auth'])->group(function () {
        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::get('/pos/open-shift', [PosController::class, 'openShiftForm'])->name('pos.openShiftForm');
        Route::post('/pos/open-shift', [PosController::class, 'openShift'])->name('pos.openShift');
        Route::post('/checkout', [PosController::class, 'checkout'])->name('checkout');
        Route::post('/close-shift', [PosController::class, 'closeShift'])->name('closeShift');
        Route::post('/refund/{transaction}', [PosController::class, 'refund'])->name('refund');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', function () {
        return redirect()->route('admin.dashboard');
    })->name('dashboard');

});

/*
|--------------------------------------------------------------------------
| Installer
|--------------------------------------------------------------------------
*/

Route::prefix('install')->name('install.')->group(function () {
    Route::get('/', [InstallController::class, 'welcome'])->name('welcome');
    Route::get('/requirements', [InstallController::class, 'requirements'])->name('requirements');
    Route::get('/database', [InstallController::class, 'database'])->name('database');
    Route::post('/database', [InstallController::class, 'saveDatabase'])->name('database.save');
    Route::get('/admin', [InstallController::class, 'admin'])->name('admin');
    Route::post('/admin', [InstallController::class, 'saveAdmin'])->name('admin.save');
    Route::get('/business', [InstallController::class, 'business'])->name('business');
    Route::post('/business', [InstallController::class, 'saveBusiness'])->name('business.save');
    Route::get('/finish', [InstallController::class, 'finish'])->name('finish');
    Route::post('/run', [InstallController::class, 'install'])->name('run');
    Route::get('/', function (InstalledState $installedState) {
    if (!$installedState->isInstalled()) {
        return redirect()->route('install.welcome');
    }

        return auth()->check()
            ? redirect()->route('admin.dashboard')
            : view('welcome');
    });

});

require __DIR__ . '/auth.php';
