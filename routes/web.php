<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Root\RootController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomFieldController;
use App\Http\Controllers\Admin\CustomFieldValueController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\UploadFileController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\SlideController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ActualController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\Api\CategoryController as ApiCategoryController;
use App\Http\Controllers\Admin\Api\CustomFieldController as ApiCustomFieldController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\DeliveryController;
use App\Http\Controllers\Admin\WeeklyCampaignController;
use App\Http\Controllers\Web\MainController;
use App\Http\Controllers\Web\ProductController as WebProductController;
use App\Http\Controllers\Web\AccountController;
use App\Http\Controllers\Web\CartController;
use App\Http\Controllers\Web\OrderController;
use App\Http\Controllers\Web\FavoriteController;
use App\Http\Controllers\Web\PromoCodeController;
use App\Http\Controllers\Web\EpointController;
use App\Http\Middleware\AllowIframe;
use App\Http\Middleware\CheckAuth;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;

// Route::get('/', [MainController::class, 'under'])->name('web.under');
Route::get('/', [MainController::class, 'index'])->name('web.index');
Route::get('/contact', [MainController::class, 'contact'])->name('web.contact');
Route::get('/about', [MainController::class, 'about'])->name('web.about');
Route::get('/delivery', [MainController::class, 'delivery'])->name('web.delivery');
Route::get('/policy', [MainController::class, 'policy'])->name('web.policy');
Route::get('/contract', [MainController::class, 'contract'])->name('web.contract');
Route::get('/blog', [MainController::class, 'blogs'])->name('web.blog.all');
Route::get('/blog/{blog_id}', [MainController::class, 'blog'])->name('web.blog');
Route::get('/campaign/{campaign_id}', [MainController::class, 'campaign'])->name('web.campaign');
Route::get('/clients', [MainController::class, 'clients'])->name('web.clients');
Route::get('/weekly_campaign/{weekly_campaign_id}', [MainController::class, 'getWeeklyCampaign'])->name('web.weekly_campaign');
Route::get('/catalogue', [MainController::class, 'catalogue'])->name('web.catalogue');

Route::get('/success', [EpointController::class, 'success'])->middleware(AllowIframe::class);
Route::get('/error', [EpointController::class, 'error'])->middleware(AllowIframe::class);
Route::post('/result', [EpointController::class, 'result'])->withoutMiddleware([VerifyCsrfToken::class]);
Route::get('/check-status/{transaction_id}', [EpointController::class, 'checkStatus']);
Route::get('/wallet', [EpointController::class, 'wallet']);

Route::prefix('products')->controller(WebProductController::class)->group(function() {
    Route::get('', 'index')->name('web.product.index');
    Route::get('{product_id}', 'read')->name('web.product.read');
});

Route::post('check-promo-code', [PromoCodeController::class, 'check'])->name('web.check_promo_code');

Route::prefix('account')->controller(AccountController::class)->group(function() {
    Route::get('login', 'login')->name('web.account.login');
    Route::post('auth', 'auth')->name('web.account.auth');
    Route::get('logout', 'logout')->name('web.account.logout');

    Route::get('registration', 'registration')->name('web.account.registration');
    Route::post('register', 'register')->name('web.account.register');

    Route::post('check-bonus', 'checkBonus')->name('web.account.check_bonus');
    // Route::post('request-payment', 'requestPayment')->name('web.account.request_payment');
    // Route::post('request-wallet', 'requestWallet')->name('web.account.request_wallet');

    Route::prefix('page')->middleware(CheckAuth::class)->group(function() {
        Route::get('cabinet', 'cabinet')->name('web.account.cabinet');
        Route::get('orders', 'orders')->name('web.account.orders');
        // Route::get('favorites', 'favorites')->name('web.account.favorite');
        Route::get('settings', 'settings')->name('web.account.setting');
        Route::post('update-info', 'updateInfo')->name('web.account.update_info');
        Route::post('update-password', 'updatePassword')->name('web.account.update_password');
        Route::post('update-delivery', 'updateDeliveryDetail')->name('web.account.update_delivery');
        
    });

    Route::prefix('favorites')->middleware(CheckAuth::class)->controller(FavoriteController::class)->group(function() {
        Route::get('', 'index')->name('web.account.favorite.index');
        Route::get('get-count', 'getCount')->name('web.account.favorite.get_count');
        Route::prefix('{product_id}')->group(function() {
            Route::post('add', 'add')->name('web.account.favorite.add');
            Route::post('delete', 'drop')->name('web.account.favorite.drop');
        });
    });
});

Route::prefix('cart')->middleware(CheckAuth::class)->controller(CartController::class)->group(function() {
    Route::get('', 'index')->name('web.cart.index');
    Route::get('ajax-cart-count', 'cartCount')->name('web.cart.cart-count');
    Route::get('ajax-user-cart', 'userCart')->name('web.cart.user-cart');
    Route::get('ajax-clear-cart', 'clearCart')->name('web.cart.clear');
    Route::post('{product_id}/add', 'add')->name('web.cart.add');
    Route::get('{item_id}/up', 'up')->name('web.cart.up');
    Route::get('{item_id}/down', 'down')->name('web.cart.down');
    Route::get('{item_id}/delete', 'delete')->name('web.cart.delete');
});

Route::prefix('order')->middleware(CheckAuth::class)->controller(OrderController::class)->group(function() {
    Route::get('', 'index')->name('web.order.index');
    Route::post('submit', 'submit')->name('web.order.submit');
    Route::post('request-epoint', 'requestEpoint')->name('web.order.request_epoint');
    Route::post('request-wallet', 'requestWallet')->name('web.order.request_wallet');
    Route::post('request-msol', 'requestMsol')->name('web.order.request_msol');
    Route::get('diagnose-msol', 'diagnoseMsol')->name('web.order.diagnose_msol');
});

Route::prefix('root')->controller(RootController::class)->group(function() {
    Route::get('', 'index')->name('root.index');
    Route::post('', 'auth')->name('root.auth');
});

Route::prefix('admin')->group(function() {

    # API
    Route::prefix('api')->group(function() {
        Route::get('categories', [ApiCategoryController::class, 'index'])->name('admin.api.categories');
        Route::get('custom-fields', [ApiCustomFieldController::class, 'index'])->name('admin.api.custom_fields');
    });

    # File
    Route::post('upload', [UploadFileController::class, 'handle'])->name('admin.upload');

    # Category
    Route::prefix('categories')->controller(CategoryController::class)->group(function() {
        Route::get('', 'index')->name('admin.category.index');
        Route::get('create', 'create')->name('admin.category.create');
        Route::post('store', 'store')->name('admin.category.store');
        Route::prefix('{category_id}')->group(function() {
            Route::get('edit', 'edit')->name('admin.category.edit');
            Route::post('update', 'update')->name('admin.category.update');
            Route::get('delete', 'delete')->name('admin.category.delete');
        });
    });

    # Custom Field
    Route::prefix('custom-fields')->controller(CustomFieldController::class)->group(function() {
        Route::get('', 'index')->name('admin.custom_field.index');
        Route::get('create', 'create')->name('admin.custom_field.create');
        Route::post('store', 'store')->name('admin.custom_field.store');
        Route::prefix('{custom_field_id}')->group(function() {
            Route::get('edit', 'edit')->name('admin.custom_field.edit');
            Route::post('update', 'update')->name('admin.custom_field.update');
            Route::get('delete', 'delete')->name('admin.custom_field.delete');
        });
    });

    # Custom Field Value
    Route::prefix('custom-fields/{custom_field_id}/values')->controller(CustomFieldValueController::class)->group(function() {
        Route::get('', 'index')->name('admin.custom_field.value.index');
        Route::post('store', 'store')->name('admin.custom_field.value.store');
        Route::get('{custom_field_value_id}/delete', 'delete')->name('admin.custom_field.value.delete');
    });

    # Product
    Route::prefix('products')->controller(ProductController::class)->group(function() {
        Route::get('', 'index')->name('admin.product.index');
        Route::get('create', 'create')->name('admin.product.create');
        Route::post('store', 'store')->name('admin.product.store');
        Route::prefix('{product_id}')->group(function() {
            Route::get('edit', 'edit')->name('admin.product.edit');
            Route::post('update', 'update')->name('admin.product.update');
            Route::get('delete', 'delete')->name('admin.product.delete');
        });
    });

    # Brand
    Route::prefix('brands')->controller(BrandController::class)->group(function() {
        Route::get('', 'index')->name('admin.brand.index');
        Route::get('create', 'create')->name('admin.brand.create');
        Route::post('store', 'store')->name('admin.brand.store');
        Route::prefix('{brand_id}')->group(function() {
            Route::get('edit', 'edit')->name('admin.brand.edit');
            Route::post('update', 'update')->name('admin.brand.update');
            Route::get('delete', 'delete')->name('admin.brand.delete');
        });
    });

    # Slide
    Route::prefix('slides')->controller(SlideController::class)->group(function() {
        Route::get('', 'index')->name('admin.slide.index');
        Route::get('create', 'create')->name('admin.slide.create');
        Route::post('store', 'store')->name('admin.slide.store');
        Route::prefix('{slide_id}')->group(function() {
            Route::get('edit', 'edit')->name('admin.slide.edit');
            Route::post('update', 'update')->name('admin.slide.update');
            Route::get('delete', 'delete')->name('admin.slide.delete');
        });
    });

    # Client
    Route::prefix('clients')->controller(ClientController::class)->group(function() {
        Route::get('', 'index')->name('admin.client.index');
        Route::get('create', 'create')->name('admin.client.create');
        Route::post('store', 'store')->name('admin.client.store');
        Route::prefix('{client_id}')->group(function() {
            Route::get('edit', 'edit')->name('admin.client.edit');
            Route::post('update', 'update')->name('admin.client.update');
            Route::get('delete', 'delete')->name('admin.client.delete');
        });
    });

    # Contact
    Route::prefix('contacts')->controller(ContactController::class)->group(function() {
        Route::get('', 'index')->name('admin.contact.index');
        Route::post('update', 'update')->name('admin.contact.update');
    });

    # About
    Route::prefix('about')->controller(AboutController::class)->group(function() {
        Route::get('', 'index')->name('admin.about.index');
        Route::post('update', 'update')->name('admin.about.update');
    });

    # Order
    Route::prefix('orders')->controller(AdminOrderController::class)->group(function() {
        Route::get('', 'index')->name('admin.order.index');
        Route::prefix('{order_id}')->group(function() {
            Route::get('view', 'view')->name('admin.order.view');
            Route::post('update', 'update')->name('admin.order.update');
        });
    });
    
    # User
    Route::prefix('users')->controller(UserController::class)->group(function() {
        Route::get('', 'index')->name('admin.user.index');
        Route::prefix('{user_id}')->group(function() {
            Route::get('edit', 'edit')->name('admin.user.edit');
            Route::post('update', 'update')->name('admin.user.update');
            Route::get('delete', 'delete')->name('admin.user.delete');

            Route::post('update-bonus', 'updateBonus')->name('admin.user.update_bonus');
            Route::post('update-delivery', 'updateDelivery')->name('admin.user.update_delivery');
        });
    });

    # Actual
    Route::prefix('actuals')->controller(ActualController::class)->group(function() {
        Route::get('', 'index')->name('admin.actual.index');
        Route::get('create', 'create')->name('admin.actual.create');
        Route::post('store', 'store')->name('admin.actual.store');
        Route::prefix('{actual_id}')->group(function() {
            Route::get('edit', 'edit')->name('admin.actual.edit');
            Route::post('update', 'update')->name('admin.actual.update');
            Route::get('delete', 'delete')->name('admin.actual.delete');
        });
    });

    # Blog
    Route::prefix('blogs')->controller(BlogController::class)->group(function() {
        Route::get('', 'index')->name('admin.blog.index');
        Route::get('create', 'create')->name('admin.blog.create');
        Route::post('store', 'store')->name('admin.blog.store');
        Route::prefix('{blog_id}')->group(function() {
            Route::get('edit', 'edit')->name('admin.blog.edit');
            Route::post('update', 'update')->name('admin.blog.update');
            Route::get('delete', 'delete')->name('admin.blog.delete');
        });
    });

    # Banner
    Route::prefix('banners')->controller(BannerController::class)->group(function() {
        Route::get('', 'index')->name('admin.banner.index');
        Route::get('create', 'create')->name('admin.banner.create');
        Route::post('store', 'store')->name('admin.banner.store');
        Route::prefix('{banner_id}')->group(function() {
            Route::get('edit', 'edit')->name('admin.banner.edit');
            Route::post('update', 'update')->name('admin.banner.update');
            Route::get('delete', 'delete')->name('admin.banner.delete');
        });
    });

    # Campaign
    Route::prefix('campaigns')->controller(CampaignController::class)->group(function() {
        Route::get('', 'index')->name('admin.campaign.index');
        Route::get('create', 'create')->name('admin.campaign.create');
        Route::post('store', 'store')->name('admin.campaign.store');
        Route::prefix('{campaign_id}')->group(function() {
            Route::get('edit', 'edit')->name('admin.campaign.edit');
            Route::post('update', 'update')->name('admin.campaign.update');
            Route::get('delete', 'delete')->name('admin.campaign.delete');
        });
    });

    # Branch
    Route::prefix('branches')->controller(BranchController::class)->group(function() {
        Route::get('', 'index')->name('admin.branch.index');
        Route::get('create', 'create')->name('admin.branch.create');
        Route::post('store', 'store')->name('admin.branch.store');
        Route::prefix('{branch_id}')->group(function() {
            Route::get('edit', 'edit')->name('admin.branch.edit');
            Route::post('update', 'update')->name('admin.branch.update');
            Route::get('delete', 'delete')->name('admin.branch.delete');
        });
    });

    # Delivery
    Route::prefix('delivery')->controller(DeliveryController::class)->group(function() {
        Route::get('', 'index')->name('admin.delivery.index');
        Route::post('update', 'update')->name('admin.delivery.update');
    });

    # Weekly Campaign
    Route::prefix('weekly-campaigns')->controller(WeeklyCampaignController::class)->group(function() {
        Route::get('', 'index')->name('admin.weekly_campaign.index');
        Route::get('create', 'create')->name('admin.weekly_campaign.create');
        Route::post('store', 'store')->name('admin.weekly_campaign.store');
        Route::prefix('{weekly_campaign_id}')->group(function() {
            Route::get('edit', 'edit')->name('admin.weekly_campaign.edit');
            Route::post('update', 'update')->name('admin.weekly_campaign.update');
            Route::get('delete', 'delete')->name('admin.weekly_campaign.delete');
        });
    });
});