<?php

// Start Common Controllers Needed For All Projects

use App\Http\Controllers\Admin\Blogs\BlogsController;
use App\Http\Controllers\Admin\Career\CareerController;
use App\Http\Controllers\Admin\CareerApplicant\CareerApplicantController;
use App\Http\Controllers\Admin\CMS\AboutUsController;
use App\Http\Controllers\Admin\CMS\CategoryController;
use App\Http\Controllers\Admin\CMS\HomeController;
use App\Http\Controllers\Admin\CMS\LegalPagesController;
use App\Http\Controllers\Admin\CMS\TestimonialController;
use App\Http\Controllers\Admin\Contact\ContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BaseController;
use App\Http\Controllers\Admin\Login\LoginController;
use App\Http\Controllers\Admin\Login\ForgotPasswordController;
use App\Http\Controllers\Admin\Settings\VisualSettings;
use App\Http\Controllers\Admin\SystemUsers\RolesPrivilegesController;
use App\Http\Controllers\Admin\SystemUsers\SystemUserController;
use App\Http\Controllers\Admin\NotFoundController\NotFoundController;
use App\Http\Controllers\Admin\Dashboard\DashboardController;
use App\Http\Controllers\Admin\Portfolio\PortfolioController;
use App\Http\Controllers\Admin\Service\ServiceController;
use App\Http\Controllers\Admin\Settings\GeneralSettingsController;
use App\Http\Controllers\Front\AboutUs\FrontAboutUsController;
use App\Http\Controllers\Front\Blogs\FrontBlogsController;
use App\Http\Controllers\Front\Careers\FrontCareersController;
use App\Http\Controllers\Front\ContactUs\FrontContactUsController;
use App\Http\Controllers\Front\Home\FrontHomeController;
use App\Http\Controllers\Front\Portfolio\FrontPortfolioController;
use App\Http\Controllers\Front\Services\FrontServicesController;
use App\Http\Controllers\Front\Testimonials\FrontTestimonialsController;
use Illuminate\Support\Facades\Artisan;

// End Common Controllers Needed For All Project

// Project Controller Start Here

// Project Controller Ends Here

// Start Common Routes For The Projects
Route::get('/linkstorage', function () {
    Artisan::call('storage:link');
    return 'storage linked';
});
Route::get('clear', function () {
    Artisan::call('route:clear');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('config:clear');
    return 'clear';
});

Route::group(['middleware' => 'prevent-back-history'], function () {
    Route::get('/admin', [LoginController::class, 'index']);
});
Route::post('login-action', [LoginController::class, 'admin_login'])->name('login');

Route::get('forget-password', [ForgotPasswordController::class, 'showForgetPasswordForm'])->name('forget.password.get');
Route::post('forget-password', [ForgotPasswordController::class, 'submitForgetPasswordForm'])->name('forget.password.post');
Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');
Route::post('reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');
Route::get('reset-password', function () {
    return abort(404);
});
// End Common Routes For The Projects


// Start FrontEnd Routes

Route::get('/', function () {
    return redirect('/');
});

// *
// *----------- CODE HERE  -------------
// *

// End Frontend Routes

// Start Backend Routes
Route::group(['prefix' => 'admin', 'middleware' => ['prevent-back-history', 'is_admin']], function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Start Backend Common Routes For The Projects

    Route::controller(GeneralSettingsController::class)->group(function () {
        Route::get('general-setting', 'index');
        Route::post('general-settings-store', 'store')->name('genaral.settings.store');
    });

    Route::controller(VisualSettings::class)->group(function () {
        Route::get('visual-setting', 'index');
        Route::post('visual-settings-store', 'store')->name('visual.settings.store');
    });

    Route::controller(RolesPrivilegesController::class)->group(function () {
        Route::get('roles-privileges', 'index');
        Route::get('roles-privileges/add', 'create');
        Route::post('roles-privileges/store', 'store')->name('roles-previllages.store');
        Route::get('roles-privileges/data-table', 'data_table');
        Route::get('roles-privileges/edit/{id}', 'edit');
        Route::get('roles-privileges/check-role-exist', 'check_role_exist');
    });

    Route::controller(SystemUserController::class)->group(function () {
        Route::get('system-user', 'index');
        Route::get('system-user/add', 'create');
        Route::post('system-user/store', 'store')->name('system-user.store');
        Route::get('system-user/data-table', 'data_table');
        Route::get('system-user/edit/{id}', 'edit');
        Route::get('system-user/check-user-exist', 'check_user_exist');
    });

    Route::controller(LoginController::class)->group(function () {
        Route::get('change-password', 'view_change_password');
        Route::post('check-password-exist', 'check_password_exist');
        Route::post('change-password', 'change_password');
        Route::get('logout', 'logout');
    });

    Route::controller(BaseController::class)->group(function () {
        Route::get('sub-category-list', 'subCategoryList');
        Route::get('common-delete', 'delete');
        Route::post('change-status', 'status')->name('change-status');
    });
    // End Backend Common Routes For The Projects

    route::get('/404', [NotFoundController::class, 'index']);

    Route::controller(BlogsController::class)->group(function () {
        Route::get('blogs', 'index');
        Route::get('add-blogs', 'create');
        Route::post('blogs/store', 'store')->name('blogs.store');
        Route::get('blogs/edit/{id}', 'edit');
        Route::get('blogs/data-table', 'data_table');
        Route::post('blogs/check-url-exist', 'check_url_exist');
        Route::post('blog-info', 'blog_info');
    });

    Route::controller(LegalPagesController::class)->group(function () {
        Route::get('/legal', 'index');
        Route::post('/legal-content-store', 'store');
        Route::get('/get-legal-content', 'legal_content');
        Route::post('/change-web-section-status', 'ChangeWebSectionStatus');
    });
    Route::controller(CareerController::class)->group(function () {
        Route::get('/careers', 'index');
        Route::get('/add-careers', 'create');
        Route::post('/career-store', 'store');
        Route::post('/career-details-store', 'career_store');
        Route::post('/check-career-url-exist', 'check_career_url_exist');
        Route::get('/career-list', 'data_table');
        Route::get('/career/edit/{id}', 'edit');
    });
    Route::controller(PortfolioController::class)->group(function () {
        Route::get('/portfolio', 'index');
        Route::get('/add-portfolio', 'create');
        Route::get('/portfolio-list', 'data_table');
        Route::post('/portfolio-banner-store', 'banner_store');
        Route::post('/portfolio-store', 'store');
        Route::get('/portfolio-edit/{id}', 'edit');
        Route::post('/portfolio-image-delete', 'portfolio_delete');
        Route::post('/check-portfolio-url-exist', 'check_portfolio_url_exist');
    });
    Route::controller(ServiceController::class)->group(function () {
        Route::get('/services', 'index');
        Route::get('/add-services', 'create');
        Route::get('/services-list', 'data_table');
        Route::post('/services-faq-list', 'faq_data_table');
        Route::post('/services-store', 'store');
        Route::get('/service-edit/{id}/{faq_id?}', 'edit');
        Route::post('/service-image-delete', 'service_delete');
        Route::post('/check-service-url-exist', 'check_service_url_exist');
    });
    Route::controller(TestimonialController::class)->group(function () {
        Route::get('/testimonials', 'index');
        Route::post('/testimonials-store', 'store');
        Route::get('/testimonial-list/edit/{id}', 'edit');
        Route::get('/testimonial-list', 'data_table');
        Route::post('/testimonial-client-delete', 'client_delete');
    });
    Route::controller(CategoryController::class)->group(function () {
        Route::get('/category', 'index');
        Route::post('/category-store', 'store');
        Route::get('/portfolio-categories/edit/{id}', 'edit');
        Route::get('/portfolio-categories', 'data_table');
        Route::post('/check-category-exist', 'check_category_exist');
    });
    Route::controller(AboutUsController::class)->group(function () {
        Route::get('/about', 'index');
        Route::post('/about-store', 'store');
        Route::get('/team-member', 'data_table');
        Route::get('/team-member/edit/{id}', 'edit');
    });
    Route::controller(HomeController::class)->group(function () {
        Route::get('/home', 'index');
        Route::post('/home-store', 'store');
      
    });
    Route::controller(CareerApplicantController::class)->group(function () {
        Route::get('/applicant', 'index');
        Route::get('/applicant-list', 'data_table');
        Route::post('/delete-career-data', 'delete');
    });
    Route::controller(ContactController::class)->group(function () {
        Route::get('/contact', 'index');
        Route::get('/contact-list', 'data_table');
        Route::post('/delete-contact-us-data', 'delete');
    });
});
//End Backend Routes

Route::fallback(function () {
    return redirect('admin/404');
});

// Route::view('/', 'Front.index');
// Route::view('/about', 'Front.about');
// Route::view('/terms-conditions', 'Front.terms-conditions');
// Route::view('/privacy-policy', 'Front.privacy-policy');
// Route::view('/contact', 'Front.contact');
// Route::view('/blogs', 'Front.blogs');
// Route::view('/blog-details', 'Front.blog-details');
Route::view('/diversity', 'Front.diversity');
Route::view('/cookie-policy', 'Front.cookie-policy');
Route::view('/shipping-policy', 'Front.shipping-policy');
Route::view('/cancellation-policy', 'Front.cancellation-policy');
Route::view('/work-details', 'Front.work-details');
Route::view('/admin/add-work', 'Admin.CMS.add-work');

// Front routes

Route::controller(FrontHomeController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('/terms-condition', 'TermsCondition');
    Route::get('/privacy-policy', 'PrivacyPolicy');
    Route::post('/book-consult-mail-action', 'BookConsultMailAction');
});

Route::controller(FrontAboutUsController::class)->group(function () {
    Route::get('/about', 'index');
});

Route::controller(FrontTestimonialsController::class)->group(function () {
    Route::get('/testimonials', 'index');
});

Route::controller(FrontContactUsController::class)->group(function () {
    Route::get('/contact', 'index');
    Route::post('/contact-us-action', 'ContactUsAction');

});

Route::controller(FrontPortfolioController::class)->group(function () {
    Route::get('/portfolio', 'index');
    Route::post('/get-portfolios-by-category-id', 'GetPortfoliosByCategoryId');
    Route::get('/portfolio-details/{slug}', 'PortfolioDetails');
});

Route::controller(FrontBlogsController::class)->group(function () {
    Route::get('/blogs', 'index');
    Route::get('/blog-details/{slug}', 'BlogDetails');
});

Route::controller(FrontCareersController::class)->group(function () {
    Route::get('/careers', 'index');
    Route::get('/career-details/{slug}', 'CareerDetails');
    Route::post('/career-apply-action', 'CareerApplyAction');
});

Route::controller(FrontServicesController::class)->group(function () {
    Route::get('/services/{slug}', 'ServiceDetails');
});

