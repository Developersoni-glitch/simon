<?php

use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\BannerController;
use App\Http\Controllers\Admin\BusinessHourController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\ContactController;
use App\Http\Controllers\admin\EditorImageController;
use App\Http\Controllers\admin\FeaturesController;
use App\Http\Controllers\admin\GalleryController;
use App\Http\Controllers\admin\LangController;
use App\Http\Controllers\admin\OrderController;
use App\Http\Controllers\admin\OtherPagesController;
use App\Http\Controllers\admin\PageController;
use App\Http\Controllers\Admin\PageSectionController;
use App\Http\Controllers\admin\PaymentController;
use App\Http\Controllers\admin\PlanPricingController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\ProductImageController;
use App\Http\Controllers\admin\RecaptchaController;
use App\Http\Controllers\admin\ServiceController;
use App\Http\Controllers\admin\SettingsController;
use App\Http\Controllers\admin\SystemAddonsController;
use App\Http\Controllers\admin\TaxController;
use App\Http\Controllers\admin\TeamController;
use App\Http\Controllers\admin\TestimonialController;
use App\Http\Controllers\admin\TransactionController;
use App\Http\Controllers\admin\VendorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\landing\HomeController as LandingHomeController;
use App\Http\Controllers\web\HomeController;
use Illuminate\Support\Facades\Route;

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

Route::get('/book-appointment', [AppointmentController::class, 'create'])
    ->name('book.appointment');
Route::post('/book-appointment', [AppointmentController::class, 'store'])->name('appointment.store');
Route::get('/get-slots',
    [AppointmentController::class,'getSlots'])
    ->name('appointment.slots');
//  ------------------------------- ----------- -----------------------------------------   //
//  -------------------------------  FOR ADMIN  -----------------------------------------   //
//  ------------------------------- ----------- -----------------------------------------   //
Route::group(['namespace' => 'admin', 'prefix' => 'admin'], function () {
    Route::get('/', [AdminController::class, 'login']);
    Route::post('checklogin-{logintype}', [AdminController::class, 'check_admin_login']);
    Route::get('register', [VendorController::class, 'register']);
    Route::post('register_vendor', [VendorController::class, 'register_vendor']);
    Route::get('forgot_password', [VendorController::class, 'forgot_password']);
    Route::post('send_password', [VendorController::class, 'send_password']);
    Route::post('/getarea', [VendorController::class, 'getarea']);

    Route::get('apps', [SystemAddonsController::class, 'index'])->name('systemaddons');
    Route::get('createsystem-addons', [SystemAddonsController::class, 'createsystemaddons']);
    Route::post('systemaddons/store', [SystemAddonsController::class, 'store']);
    Route::get('systemaddons/status-{id}/{status}', [SystemAddonsController::class, 'change_status']);

    Route::get(
        '/verification',
        function () {
            return view('admin.auth.verify');
        }
    );
    Route::post('systemverification', [AdminController::class, 'systemverification'])->name('admin.systemverification');

    Route::group(
        ['middleware' => 'AuthMiddleware'],
        function () {
            // -------- COMMON --------
            Route::get('admin_back', [VendorController::class, 'admin_back']);
            Route::get('logout', [AdminController::class, 'logout']);
            Route::get('dashboard', [AdminController::class, 'index']);

            // SETTINGS
            Route::post('settings/updaterecaptcha', [RecaptchaController::class, 'updaterecaptcha']);

            Route::get('settings', [SettingsController::class, 'settings_index']);
            Route::post('settings/update', [SettingsController::class, 'settings_update']);
            Route::post('settings/updateseo', [SettingsController::class, 'settings_updateseo']);
            Route::post('settings/updatetheme', [SettingsController::class, 'settings_updatetheme']);
            Route::post('settings/updateanalytics', [SettingsController::class, 'settings_updateanalytics']);
            Route::post('settings/updatecustomedomain', [SettingsController::class, 'settings_updatecustomedomain']);
            Route::post('settings/update-profile-{id}', [VendorController::class, 'update']);
            Route::post('settings/change-password', [VendorController::class, 'change_password']);

            // TRANSACTION
            Route::get('transaction', [TransactionController::class, 'index']);
            Route::get('transaction/plandetails-{id}', [PlanPricingController::class, 'plan_details']);
            Route::get('transaction/generatepdf-{id}', [PlanPricingController::class, 'generatepdf']);
            // PLANS
            Route::get('plan', [PlanPricingController::class, 'view_plan']);
            Route::get('/themeimages', [PlanPricingController::class, 'themeimages']);
            // PAYMENT
            Route::group(
                ['prefix' => 'payment'],
                function () {
                    Route::get('/', [PaymentController::class, 'index']);
                    Route::post('update', [PaymentController::class, 'update']);
                    Route::post('/reorder_payment', [PaymentController::class, 'reorder_payment']);
                }
            );

            // inquiries
            Route::get('/inquiries', [OtherPagesController::class, 'inquiries']);
            Route::get('/inquiries/delete-{id}', [OtherPagesController::class, 'inquiries_delete']);

            // Other Pages
            Route::get('/subscribers', [OtherPagesController::class, 'subscribers']);
            Route::get('/subscribers/delete-{id}', [OtherPagesController::class, 'subscribers_delete']);

            Route::get('privacy-policy', [OtherPagesController::class, 'privacypolicy']);
            Route::get('refund-policy', [OtherPagesController::class, 'refundpolicy']);
            Route::post('refund-policy/update', [OtherPagesController::class, 'refundpolicy_update']);
            Route::post('privacy-policy/update', [OtherPagesController::class, 'privacypolicy_update']);
            Route::get('terms-conditions', [OtherPagesController::class, 'termscondition']);
            Route::post('terms-conditions/update', [OtherPagesController::class, 'termscondition_update']);
            Route::get('aboutus', [OtherPagesController::class, 'aboutus']);
            Route::post('aboutus/update', [OtherPagesController::class, 'aboutus_update']);

            Route::group(['prefix' => 'services'], function () {

                Route::get('/', [ServiceController::class, 'index'])
                    ->name('services.index');

                Route::get('/add', [ServiceController::class, 'add'])
                    ->name('services.add');

                Route::post('/save', [ServiceController::class, 'save'])
                    ->name('services.save');

                Route::get('/edit/{id}', [ServiceController::class, 'edit'])
                    ->name('services.edit');

                Route::post('/update/{id}', [ServiceController::class, 'update'])
                    ->name('services.update');

                Route::get('/delete/{id}', [ServiceController::class, 'delete'])
                    ->name('services.delete');

            });

            Route::group(['prefix' => 'teams'], function () {

                Route::get('/', [TeamController::class, 'index'])
                    ->name('teams.index');

                Route::get('/add', [TeamController::class, 'add'])
                    ->name('teams.add');

                Route::post('/save', [TeamController::class, 'save'])
                    ->name('teams.save');

                Route::get('/edit/{id}', [TeamController::class, 'edit'])
                    ->name('teams.edit');

                Route::post('/update/{id}', [TeamController::class, 'update'])
                    ->name('teams.update');

                Route::get('/delete/{id}', [TeamController::class, 'delete'])
                    ->name('teams.delete');

            });

            // tax
            Route::group(
                ['prefix' => 'tax'],
                function () {
                    Route::get('/', [TaxController::class, 'index']);
                    Route::get('add', [TaxController::class, 'add']);
                    Route::post('save', [TaxController::class, 'save']);
                    Route::get('edit-{id}', [TaxController::class, 'edit']);
                    Route::post('update-{id}', [TaxController::class, 'update']);
                    Route::get('change_status-{id}/{status}', [TaxController::class, 'change_status']);
                    Route::get('delete-{id}', [TaxController::class, 'delete']);
                    Route::post('reorder_tax', [TaxController::class, 'reorder_tax']);
                }
            );

            Route::group(
                ['prefix' => 'categories'],
                function () {

                    Route::get('/', [CategoryController::class, 'index'])
                        ->name('categories.index');

                    Route::get('/create', [CategoryController::class, 'create'])
                        ->name('categories.create');

                    Route::post('/store', [CategoryController::class, 'store'])
                        ->name('categories.store');

                    Route::get('/edit/{id}', [CategoryController::class, 'edit'])
                        ->name('categories.edit');

                    Route::post('/update/{id}', [CategoryController::class, 'update'])
                        ->name('categories.update');

                    Route::get('/delete/{id}', [CategoryController::class, 'delete'])
                        ->name('categories.delete');

                    Route::get('/status/{id}', [CategoryController::class, 'status'])
                        ->name('categories.status');
                }
            );

            Route::group(
                ['prefix' => 'gallery'],
                function () {

                    Route::get(
                        '/',
                        [GalleryController::class, 'index']
                    );

                    Route::get(
                        '/add',
                        [GalleryController::class, 'create']
                    );

                    Route::post(
                        '/store',
                        [GalleryController::class, 'store']
                    );

                    Route::get(
                        '/edit/{id}',
                        [GalleryController::class, 'edit']
                    );

                    Route::post(
                        '/update/{id}',
                        [GalleryController::class, 'update']
                    );

                    Route::get(
                        '/delete/{id}',
                        [GalleryController::class, 'destroy']
                    );

                });

            Route::group(['prefix' => 'products'], function () {

                Route::get('/', [ProductController::class, 'index']);
                Route::get('add', [ProductController::class, 'add']);
                Route::post('save', [ProductController::class, 'save']);
                Route::get('edit-{slug}', [ProductController::class, 'edit']);
                Route::post('update-{slug}', [ProductController::class, 'update_product']);
                Route::post('updateimage', [ProductController::class, 'update_image']);
                Route::get('status-{slug}/{status}', [ProductController::class, 'status']);
                Route::get('delete-{slug}', [ProductController::class, 'delete_product']);

                Route::get('gallery/{id}', [ProductImageController::class, 'index']);
                Route::post('storeimages', [ProductImageController::class, 'store']);
                Route::get(
                    '/editimage/{id}',
                    [ProductImageController::class, 'edit']
                );

                Route::post(
                    '/updateimage/{id}',
                    [ProductImageController::class, 'update']
                );
                Route::get('deleteimage/{id}', [ProductImageController::class, 'delete']);
                Route::post('reorder-images', [ProductImageController::class, 'reorder']);

                // OPTIONAL (tumhare extra routes)
                Route::post('/product-variants-possibilities/{product_id}', [ProductController::class, 'getProductVariantsPossibilities']);
                Route::get('/get-product-variants-possibilities', [ProductController::class, 'getProductVariantsPossibilities']);
                Route::get('/variants/edit/{product_id}', [ProductController::class, 'productVariantsEdit']);
                Route::post('reorder_product', [ProductController::class, 'reorder_product']);
            });

            Route::group(['prefix' => 'pages'], function () {

                Route::get('/', [PageController::class, 'index'])->name('pages.index');

                Route::get('/add', [PageController::class, 'create'])->name('pages.create');

                Route::post('/save', [PageController::class, 'store'])->name('pages.store');

                Route::get('/edit/{id}', [PageController::class, 'edit'])->name('pages.edit');

                Route::post('/update/{id}', [PageController::class, 'update'])->name('pages.update');

                Route::get('/delete/{id}', [PageController::class, 'destroy'])->name('pages.delete');

            });

            Route::group(['prefix' => 'page-sections'], function () {

                //  Store Section
                Route::post('store', [PageSectionController::class, 'store'])
                    ->name('page-sections.store');

                //  Edit Section
                Route::get('edit-{id}', [PageSectionController::class, 'edit'])
                    ->name('page-sections.edit');

                //  Update Section
                Route::post('update-{id}', [PageSectionController::class, 'update'])
                    ->name('page-sections.update');

                //  Delete Section
                Route::get('delete-{id}', [PageSectionController::class, 'delete'])
                    ->name('page-sections.delete');
            });

            Route::post('social_links/update', [SettingsController::class, 'social_links_update']);
            Route::get('settings/delete-sociallinks-{id}', [SettingsController::class, 'delete_sociallinks']);
            Route::post('/orders/customerinfo/', [OrderController::class, 'customerinfo']);
            Route::post('/orders/vendor_note/', [OrderController::class, 'vendor_note']);

            Route::group(['prefix' => 'language-settings'], function () {
                Route::get('/', [LangController::class, 'language']);
            });
            Route::middleware('adminmiddleware')->group(
                function () {
                    Route::get('transaction-{id}-{status}', [TransactionController::class, 'status']);
                    // PLAN
                    Route::group(
                        ['prefix' => 'plan'],
                        function () {
                            Route::get('add', [PlanPricingController::class, 'add_plan']);
                            Route::post('save_plan', [PlanPricingController::class, 'save_plan']);
                            Route::get('edit-{id}', [PlanPricingController::class, 'edit_plan']);
                            Route::post('update_plan-{id}', [PlanPricingController::class, 'update_plan']);
                            Route::get('status_change-{id}/{status}', [PlanPricingController::class, 'status_change']);
                            Route::get('delete-{id}', [PlanPricingController::class, 'delete']);
                            Route::post('reorder_plan', [PlanPricingController::class, 'reorder_plan']);
                        }
                    );

                    Route::post(
                        '/editor/upload-image',
                        [EditorImageController::class, 'upload']
                    )->name('editor.upload');

                    //   FAQs
                    Route::group(
                        ['prefix' => 'faqs'],
                        function () {
                            Route::get('/', [OtherPagesController::class, 'faq_index']);
                            Route::get('/add', [OtherPagesController::class, 'faq_add']);
                            Route::post('/save', [OtherPagesController::class, 'faq_save']);
                            Route::get('/edit-{id}', [OtherPagesController::class, 'faq_edit']);
                            Route::post('/update-{id}', [OtherPagesController::class, 'faq_update']);
                            Route::get('/delete-{id}', [OtherPagesController::class, 'faq_delete']);
                            Route::post('/reorder_faq', [OtherPagesController::class, 'reorder_faq']);
                        }
                    );

                    Route::group(
                        ['prefix' => 'contact'],
                        function () {

                            Route::get('/', [ContactController::class, 'contactList']);

                            Route::get('/delete/{id}', [ContactController::class, 'contactDelete']);

                        }
                    );
                    //features
                    Route::group(
                        ['prefix' => 'features'],
                        function () {
                            Route::get('/', [FeaturesController::class, 'index']);
                            Route::get('/add', [FeaturesController::class, 'add']);
                            Route::post('/save', [FeaturesController::class, 'save']);
                            Route::get('/edit-{id}', [FeaturesController::class, 'edit']);
                            Route::post('/update-{id}', [FeaturesController::class, 'update']);
                            Route::get('/delete-{id}', [FeaturesController::class, 'delete']);
                            Route::post('/reorder_features', [FeaturesController::class, 'reorder_features']);
                        }
                    );

                    //testimonial
                    Route::group(
                        ['prefix' => 'testimonials'],
                        function () {
                            Route::get('/', [TestimonialController::class, 'index']);
                            Route::get('/add', [TestimonialController::class, 'add']);
                            Route::post('/save', [TestimonialController::class, 'save']);
                            Route::get('/edit-{id}', [TestimonialController::class, 'edit']);
                            Route::post('/update-{id}', [TestimonialController::class, 'update']);
                            Route::get('/delete-{id}', [TestimonialController::class, 'delete']);
                        }
                    );

                    Route::prefix('banners')->group(function () {

                        Route::get('/', [BannerController::class, 'index'])->name('promo.index');

                        Route::get('/add', [BannerController::class, 'create'])->name('promo.add');
                        Route::get('/store', [BannerController::class, 'create'])->name('promo.create');

                        Route::get('/edit/{id}', [BannerController::class, 'edit'])->name('promo.edit');

                        Route::post('/store', [BannerController::class, 'store'])->name('promo.store');

                        Route::post('/update/{id}', [BannerController::class, 'update'])->name('promo.update');

                        Route::get('/delete/{id}', [BannerController::class, 'destroy'])->name('promo.delete');

                        Route::post('/reorder', [BannerController::class, 'reorder'])->name('promo.reorder');

                    });

                    Route::group(['prefix' => 'language-settings'], function () {
                        Route::post('/update', [LangController::class, 'storeLanguageData']);
                        Route::get('/language/edit-{id}', [LangController::class, 'edit']);
                        Route::post('/update-{id}', [LangController::class, 'update']);
                        Route::get('/layout/delete-{id}/{status}', [LangController::class, 'delete']);
                        Route::get('/status-{id}/{status}', [LangController::class, 'status']);
                    });

                    Route::post('/landingsettings', [SettingsController::class, 'landingsettings']);
                }
            );

        }
    );

    Route::get('appointments',
        [AppointmentController::class, 'index'])
        ->name('appointments.index');

    Route::get('appointments/status/{id}/{status}',
        [AppointmentController::class, 'changeStatus'])
        ->name('appointments.status');

    Route::get('/business-hours', [BusinessHourController::class, 'index'])
        ->name('business-hours.index');

    Route::get('/business-hours/create', [BusinessHourController::class, 'create'])
        ->name('business-hours.create');

    Route::post('/business-hours/store', [BusinessHourController::class, 'store'])
        ->name('business-hours.store');

    Route::get('/business-hours/edit/{id}', [BusinessHourController::class, 'edit'])
        ->name('business-hours.edit');

    Route::post('/business-hours/update/{id}', [BusinessHourController::class, 'update'])
        ->name('business-hours.update');

    Route::get('/business-hours/delete/{id}', [BusinessHourController::class, 'destroy'])
        ->name('business-hours.delete');
});

Route::get('/contact-us', function () {
    return view('frontend.contact-us');
})->name('contact.us');

Route::get('/about-us', function () {
    return view('frontend.about-us');
})->name('about.us');

Route::get('/service/{slug}', [HomeController::class, 'serviceDetail'])
    ->name('service.detail');

Route::get('/team', [HomeController::class, 'teamList'])
    ->name('team.list');

Route::get('/team/{slug}', [HomeController::class, 'teamDetail'])
    ->name('team.detail');

    Route::post('/contact-store',[ContactController::class,'store'])
    ->name('contact.store');

// Route::get('/service/{slug}', [HomeController::class, 'serviceDetail'])
//     ->name('service.detail');

Route::get('login/google', [VendorController::class, 'redirectToGoogle']);
Route::get('login/google/callback', [VendorController::class, 'handleGoogleCallback']);
Route::get('login/facebook', [VendorController::class, 'redirectToFacebook']);
Route::get('login/facebook/callback', [VendorController::class, 'handleFacebookCallback']);

//  ------------------------------- ----------- -----------------------------------------   //
//  -------------------------------  FOR WEB/FRONT  -------------------------------------   //
//  ------------------------------- ----------- -----------------------------------------   //

Route::group(['namespace' => '', 'middleware' => 'landingMiddleware'], function () {

    Route::get('/', [LandingHomeController::class, 'index']);

    // Route::get('/about-us', [LandingHomeController::class, 'about_us']);
    Route::get('/privacy_policy', [LandingHomeController::class, 'privacy_policy']);
    Route::get('/terms_condition', [LandingHomeController::class, 'terms_condition']);
    Route::get('/refund_policy', [LandingHomeController::class, 'refund_policy']);
    Route::get('/faqs', [LandingHomeController::class, 'faqs']);

    // Route::get('/contact-us', [LandingHomeController::class, 'contact']);
    Route::post('/contact-save', [LandingHomeController::class, 'contactSave'])
        ->name('contact.save');
    Route::get('/stores', [LandingHomeController::class, 'allstores']);

    Route::get('/blogs', [LandingHomeController::class, 'blogs']);
    Route::get('/export', [LandingHomeController::class, 'export']);
    Route::get('/ourclients', [LandingHomeController::class, 'ourclints']);
    Route::post('/emailsubscribe', [LandingHomeController::class, 'emailsubscribe']);
    Route::post('/inquiry', [LandingHomeController::class, 'inquiry']);
    Route::get('/get-a-quote', [LandingHomeController::class, 'quote']);

    Route::get('/applications', [LandingHomeController::class, 'application'])
        ->name('application');

    Route::get('/blogs/{slug}', [LandingHomeController::class, 'blogs_details'])
        ->name('blogs');
    Route::post('/getarea', [VendorController::class, 'getarea']);

    Route::get('/loadmore', [LandingHomeController::class, 'loadMoreProducts'])->name('products.loadmore');

    Route::get('/{slug}', [LandingHomeController::class, 'productDetail'])
        ->name('product.detail');
});

// $domain    = env('WEBSITE_HOST');
// $parsedUrl = parse_url(url()->current());
// $host      = $parsedUrl['host'];
// if (array_key_exists('host', $parsedUrl)) {
//     // if it is a path based URL
//     if ($host == env('WEBSITE_HOST')) {
//         $domain = $domain;
//         $prefix = '{vendor}';
//     }
//     // if it is a subdomain / custom domain
//     else {
//         $prefix = '';
//     }
// }

Route::post('/product-details', [HomeController::class, 'details'])->name('front.details');
Route::post('/orders/checkplan', [HomeController::class, 'checkplan'])->name('front.checkplan');
Route::post('add-to-cart', [HomeController::class, 'addtocart'])->name('front.addtocart');
Route::post('/cart/qtyupdate', [HomeController::class, 'qtyupdate'])->name('front.qtyupdate');
Route::post('/cart/deletecartitem', [HomeController::class, 'deletecartitem'])->name('front.deletecartitem');
Route::post('/orders/paymentmethod', [HomeController::class, 'paymentmethod'])->name('front.whatsapporder');

Route::get('lang/change', [LangController::class, 'change'])->name('changeLang');
