<?php

use App\Http\Controllers\Ai\Analysis\AiAnalysisProblemController;
use App\Http\Controllers\Ai\Analysis\AiAnalysisTaskController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\External\Carrier\WebhookController;
use App\Http\Controllers\External\ContactController;
use App\Http\Controllers\External\RequestController;
use App\Http\Controllers\Order\OrderController;
use App\Http\Controllers\Order\DeliveryNoteController;
use App\Http\Controllers\System\PermissionController;
use App\Http\Controllers\System\RoleController;
use App\Http\Controllers\System\UserController;
use App\Http\Controllers\Product\PackageController;
use App\Http\Controllers\Product\ProductGroupController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\Campaign\CampaignController;
use App\Http\Controllers\Campaign\CampaignAttributeController;
use App\Http\Controllers\Category\CategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Address\DistrictController;
use App\Http\Controllers\Address\ProvinceController;
use App\Http\Controllers\Product\PosmController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/login', [AuthController::class, 'login']);

//Api Internal
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'meInfo']);

    Route::prefix('options')->group(function () {
        Route::get('/roles', [RoleController::class, 'options']);
        Route::get('/groups', [GroupController::class, 'options']);
        Route::get('/users', [UserController::class, 'options']);
        Route::get('/districts', [DistrictController::class, 'options']);
        Route::get('/packages', [PackageController::class, 'options']);
        Route::get('/categories', [CategoryController::class, 'options']);
        Route::get('/campaigns', [CampaignController::class, 'options']);
        Route::get('/provinces', [ProvinceController::class, 'options']);
        Route::get('/campaign-attributes', [CampaignAttributeController::class, 'options']);
        Route::get('/product-groups', [ProductGroupController::class, 'options']);
        Route::get('/posms', [PosmController::class, 'options']);

        Route::prefix('ai')->group(function () {
            Route::prefix('analysis')->group(function () {
                Route::get('problems', [AiAnalysisProblemController::class, 'options']);
            });
        });
    });

    Route::middleware('check-permission')->group(function () {
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::put('/close', [OrderController::class, 'close'])->name('close');
            Route::put('/update-shipping-unit', [OrderController::class, 'updateShippingUnit'])->name('update-shipping-unit');
            Route::get('{id}/show-pdf', [OrderController::class, 'showPdf'])->name('show-pdf');
            Route::get('show-multiple-pdf', [OrderController::class, 'showMultiplePdf'])->name('show-multiple-pdf');
            Route::get('generate-ship-code/{userId}', [OrderController::class, 'generateShipCode'])->name('generate-ship-code');
        });

        Route::apiResourceExtra('roles', RoleController::class)->except(['destroy', 'export', 'import']);
        Route::apiResourceExtra('users', UserController::class)->except(['destroy', 'activate', 'deactivate']);
        Route::apiResourceExtra('orders', OrderController::class)->except('destroy');
        Route::apiResourceExtra('groups', GroupController::class)->except('destroy');
        Route::apiResourceExtra('delivery-notes', DeliveryNoteController::class)->except('destroy');
        Route::apiResourceExtra('districts', DistrictController::class)->except('destroy');
        Route::apiResourceExtra('packages', PackageController::class)->except('destroy');
        Route::apiResourceExtra('product-groups', ProductGroupController::class)->except('destroy');
        Route::apiResourceExtra('categories', CategoryController::class)->except('destroy');
        Route::apiResourceExtra('campaigns', CampaignController::class)->except('destroy');
        Route::apiResourceExtra('provinces', ProvinceController::class)->except('destroy');
        Route::apiResourceExtra('posms', PosmController::class)->except('destroy');
        Route::apiResourceExtra('campaign-attributes', CampaignAttributeController::class)->except('destroy');

        Route::prefix('ai')->as('ai.')->group(function () {
            Route::prefix('analysis')->as('analysis.')->group(function () {
                Route::apiResourceExtra('tasks', AiAnalysisTaskController::class)->only(['index', 'import', 'export']);
            });
        });

        Route::prefix('permissions')->name('permissions.')->group(function () {
            Route::get('/module-groups', [PermissionController::class, 'moduleGroups'])->name('module-groups');
            Route::get('/', [PermissionController::class, 'index'])->name('index');
        });
    });
});

// Api External
Route::prefix('external')->middleware(['auth:api-key', 'log-request-incoming'])->group(function () {

    Route::post('carriers/{carrierName}/webhook', [WebhookController::class, 'handle']);

    Route::prefix('contacts')->group(function () {
        Route::post('', [ContactController::class, 'create']);
    });

    Route::prefix('requests')->group(function () {
        Route::post('/{type}', [RequestController::class, 'create']);
    });
});

