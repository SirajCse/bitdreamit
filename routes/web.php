<?php

use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DegreeController;
use App\Http\Controllers\Admin\DepartmentPageController;
use App\Http\Controllers\Admin\DoctorPageController;
use App\Http\Controllers\Admin\ExpertiseAreaController;
use App\Http\Controllers\Admin\HomePageController;
use App\Http\Controllers\Admin\ImageGalleryPageController;
use App\Http\Controllers\Admin\KeyFeaturesController;
use App\Http\Controllers\Admin\MediaUploadController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\PriceController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\StaticPageController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Admin\UserRoleManageController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\GeneralSettingsController;
use App\Http\Controllers\Admin\HeaderSliderController;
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
Route::feeds();

/*
Route::view('/home', 'home')->middleware(['auth', 'verified']);
Route::view('/profile/edit', 'profile.edit')->middleware('auth');
Route::view('/profile/password', 'profile.password')->middleware('auth');*/
/*Route::prefix('laravel-filemanager')
    ->middleware(['web','auth','role:ADMINISTRATOR|SUPER-ADMIN'])
    ->group(function () {
        \UniSharp\LaravelFilemanager\Lfm::routes();
});*/
//Route::get('/', [FrontendController::class,'index'])->name('home');

/*Route::group(['middleware' => ['globalVariable']], function () {*/
    Route::get('/', [FrontendController::class,'index'])->name('home');
    Route::get('/contact-us', [FrontendController::class,'contact'])->name('contact.us');
    Route::post('/contact-us', [FrontendController::class,'send_message'])->name('contact.send');
    Route::get('/about-us', [FrontendController::class,'about'])->name('about.us');
    Route::get('/careers', [FrontendController::class,'careers'])->name('careers');
    Route::get('/counters', [FrontendController::class,'counters'])->name('counters');
    Route::get('/faq', [FrontendController::class,'faq'])->name('faq');
    Route::get('/gallery', [FrontendController::class,'gallery'])->name('gallery');
    Route::get('/help-center', [FrontendController::class,'help_center'])->name('help.center');
    Route::get('/intro', [FrontendController::class,'intro'])->name('intro');
    Route::get('/news/{news}', [FrontendController::class,'news_single'])->name('news.single');
    Route::get('/news', [FrontendController::class,'news'])->name('news');
    Route::get('/our-history', [FrontendController::class,'our_history'])->name('our.history');
    Route::get('/our-team', [FrontendController::class,'our_team'])->name('our.team');
    Route::get('/pricing-plans', [FrontendController::class,'pricing_plans'])->name('pricing.plans');
    Route::get('/progress-bar', [FrontendController::class,'progress_bar'])->name('progress.bar');
    Route::get('/feature', [FrontendController::class,'feature'])->name('feature');
    Route::get('/service/{service}', [FrontendController::class,'service_single'])->name('service.single');
    Route::get('/service-icon-boxed', [FrontendController::class,'service_icon_boxed'])->name('service.icon.boxed');
    Route::get('/service-icon', [FrontendController::class,'service_icon'])->name('service.icon');
    Route::get('/service-image', [FrontendController::class,'service_image'])->name('service.image');
    Route::get('/tabs', [FrontendController::class,'tabs'])->name('tabs');
    Route::get('/timeline', [FrontendController::class,'timeline'])->name('timeline');
/*});*/
Route::middleware(['auth', 'verified'])
    ->group(function(){
        Route::get('/home', [HomeController::class,'index'])->name('dashboard');
        Route::get('admin/',[DashboardController::class,'dashboardEcommerce']);
        Route::get('admin/dashboard-ecommerce',[DashboardController::class,'dashboardEcommerce']);
        Route::get('admin/dashboard-analytics',[DashboardController::class,'dashboardAnalytics']);
        Route::get('admin/two-factor-auth', [UserRoleManageController::class,'two_factor_auth'])->name('admin.two.factor');
        Route::get('admin/profile/{id}', [UserRoleManageController::class,'user_profile'])->name('admin.profile.user');
        Route::post('admin/profile', [UserRoleManageController::class,'user_profile_update'])->name('admin.profile.update.user');
        Route::post('admin/user-password-change', [UserRoleManageController::class,'user_password_change'])->name('admin.user.password.change');
        /*Route::get('/profile/edit', [HomeController::class,'index'])->name('home');
        Route::view('/profile/edit', 'profile.edit')->middleware('auth');
        Route::view('/profile/password', 'profile.password')->middleware('auth');*/
    });

//admin role manage
Route::prefix('admin')
    ->middleware(['auth','role:ADMINISTRATOR|SUPER-ADMIN','verified'])
    ->group(function () {
        //user role management
        Route::get('/all-user', [UserRoleManageController::class,'all_user'])->name('admin.all.user');
        Route::get('/new-user', [UserRoleManageController::class,'new_user'])->name('admin.new.user');
        Route::post('/new-store', [UserRoleManageController::class,'new_user_add'])->name('admin.add.user');
        Route::get('/edit-user/{id}', [UserRoleManageController::class,'edit_user'])->name('admin.edit.user');
        Route::post('/user-update', [UserRoleManageController::class,'user_update'])->name('admin.update.user');
        Route::post('/delete-user/{id}', [UserRoleManageController::class,'new_user_delete'])->name('admin.delete.user');
        Route::get('/user/role', [UserRoleManageController::class,'all_user_role'])->name('admin.all.user.role');
        Route::get('/user/role/add', [UserRoleManageController::class,'add_new_role'])->name('admin.role.add');
        Route::post('/user/role/store', [UserRoleManageController::class,'add_new_role_permission'])->name('admin.user.role.add');
        Route::get('/user/role/edit/{id}', [UserRoleManageController::class,'edit_new_role'])->name('admin.user.role.edit');
        Route::post('/user/role/edit', [UserRoleManageController::class,'udpate_user_role'])->name('admin.user.role.update');
        Route::post('/user/role/delete/{id}', [UserRoleManageController::class,'delete_user_role'])->name('admin.user.role.delete');
        Route::get('/user/permission', [UserRoleManageController::class,'all_user_permission'])->name('admin.all.user.permission');
        Route::post('/user/permission', [UserRoleManageController::class,'add_new_permission'])->name('admin.add.user.permission');
        Route::post('/user/permission/{id}', [UserRoleManageController::class,'delete_permission'])->name('admin.permission.delete');
    });

//menu manage
Route::prefix('admin')
    //->middleware(['menus_manage_check'])
    ->middleware(['auth','role:ADMIN|SUPER-ADMIN|MENU'])
    ->group(function () {
        //menu manage
        Route::post('/default/{id}', [MenuController::class,'set_default'])->name('menu.default');
        Route::post('/mega-menu', [MenuController::class,'mega_menu_markup'])->name('menu.markup');
        Route::resource('menu', MenuController::class)->except('show');
        /*Route::get('/menu',[MenuController::class,'index'] )->name('admin.menu.index');
        Route::post('/add', [MenuController::class,'store'])->name('admin.menu.add');
        Route::get('/edit/{id}', [MenuController::class,'edit'])->name('admin.menu.edit');
        Route::post('/update/{id}', [MenuController::class,'update'])->name('admin.menu.update');
        Route::post('/delete/{id}', [MenuController::class,'delete'])->name('admin.menu.delete');
        Route::post('/default/{id}', [MenuController::class,'set_default'])->name('admin.menu.default');
        Route::post('/mega-menu', [MenuController::class,'mega_menu_markup'])->name('admin.mega.menu.markup');*/
    });

//general settings frontend
Route::prefix('admin')
    ->middleware(['auth','role:ADMIN|SUPER-ADMIN|SETTING'])
    ->group(function () {
        //general settings
        Route::get('/general-settings/page-settings', [GeneralSettingsController::class,'page_settings'])->name('admin.general.page.settings');
        Route::post('/general-settings/page-settings', [GeneralSettingsController::class,'update_page_settings']);

        Route::get('/general-settings/common-settings', [GeneralSettingsController::class,'common_settings'])->name('admin.general.common.settings');
        Route::post('/general-settings/common-settings', [GeneralSettingsController::class,'update_common_settings']);

    });

/* media upload routes */
Route::prefix('admin')->group(function () {
    Route::post('/media-upload/all', [MediaUploadController::class,'all_upload_media_file'])->name('admin.upload.media.file.all');
    Route::post('/media-upload', [MediaUploadController::class,'upload_media_file'])->name('admin.upload.media.file');
    Route::post('/media-upload/delete', [MediaUploadController::class,'delete_upload_media_file'])->name('admin.upload.media.file.delete');
});

/* media upload routes end */

/*Route::prefix('blog')
    ->middleware(['auth','role:ADMIN|SUPER-ADMIN'])
    ->group(function () {
        Route::resource('blog', BlogController::class,['as' => 'blog'])->except('show','destroy','edit','update');
    });*/

//home page manage
Route::prefix('admin')
    ->middleware(['auth','role:ADMIN|SUPER-ADMIN'])
    ->group(function () {

    //header slider
    Route::get('/header', [HeaderSliderController::class,'index'])->name('admin.header');
    Route::post('/header', [HeaderSliderController::class,'store']);

    Route::post('/update-header', [HeaderSliderController::class,'update'])->name('admin.header.update');
    Route::post('/delete-header/{id}', [HeaderSliderController::class,'delete'])->name('admin.header.delete');
    Route::post('/header/bulk-action/', [HeaderSliderController::class,'bulk_action'])->name('admin.header.bulk.action');

    //key features
    Route::get('/keyfeatures', [KeyFeaturesController::class,'index'])->name('admin.keyfeatures');
    Route::post('/keyfeatures', [KeyFeaturesController::class,'store']);
    Route::post('/home-page-01/keyfeatures', [KeyFeaturesController::class,'update_section_settings'])->name('admin.keyfeature.section');
    Route::post('/update-keyfeatures', [KeyFeaturesController::class,'update'])->name('admin.keyfeatures.update');
    Route::post('/delete-keyfeatures/{id}', [KeyFeaturesController::class,'delete'])->name('admin.keyfeatures.delete');
    Route::post('/keyfeatures/bulk-action', [KeyFeaturesController::class,'bulk_action'])->name('admin.keyfeatures.bulk.action');

    Route::get('/mission&vision',[HomePageController::class,'mission_vision'])->name('admin.homepage.mission');
    Route::post('/mission&vision',[HomePageController::class,'mission_vision_update'])->name('admin.homepage.mission.update');

    Route::get('/about_history',[HomePageController::class,'about_history'])->name('admin.homepage.about');
    Route::post('/about_history',[HomePageController::class,'about_history_update'])->name('admin.homepage.about.update');

    Route::get('/home_page',[HomePageController::class,'home_setting'])->name('admin.homepage.setting');
    Route::post('/home_page',[HomePageController::class,'home_setting_update'])->name('admin.homepage.setting.update');

    Route::get('/static_page',[StaticPageController::class,'index'])->name('admin.static.page');
    Route::post('/history',[StaticPageController::class,'history_update'])->name('admin.static.history.update');
    Route::post('/faqs',[StaticPageController::class,'faqs_update'])->name('admin.static.faqs.update');
    Route::post('/timeline',[StaticPageController::class,'timeline_update'])->name('admin.static.timeline.update');
    Route::resource('team', TeamController::class,['as' => 'admin'])->except('show');

    });

//Blog
Route::prefix('admin')
    ->middleware(['auth','role:ADMIN|SUPER-ADMIN|BLOG'])
    ->group(function () {
    Route::resource('blog/category', BlogCategoryController::class,['as' => 'admin.blog'])->except('show');
    //Route::resource('blog/tag', BlogCategoryController::class,['as' => 'admin.blog'])->except('show');
    Route::resource('blog', BlogController::class,['as' => 'admin'])->except('show');
    });

//News
Route::prefix('admin')
    ->middleware(['auth','role:ADMIN|SUPER-ADMIN'])
    ->group(function () {
        Route::resource('news', NewsController::class,['as' => 'admin'])->except('show');
    });


//services
Route::prefix('admin')
    ->middleware(['auth','role:ADMIN|SUPER-ADMIN|SERVICE'])
    ->group(function () {
        // services
        Route::resource('service', ServiceController::class,['as' => 'admin'])->except('show');
        Route::resource('service/category', ServiceCategoryController::class,['as' => 'admin.service'])->except(['show','edit','create']);
    });

//Price
Route::prefix('admin')
    ->middleware(['auth','role:ADMIN|SUPER-ADMIN|PRICE'])
    ->group(function () {
        Route::get('price_category',[PriceController::class,'category'])->name('admin.price.category');
        Route::post('price_category/store',[PriceController::class,'category_store'])->name('admin.price.category.store');
        Route::post('price_category/update',[PriceController::class,'category_update'])->name('admin.price.category.update');
        Route::post('price_category/delete/{id}',[PriceController::class,'category_delete'])->name('admin.price.category.delete');
        Route::resource('price', PriceController::class,['as' => 'admin'])->except('show','create');
    });

//Image Gallery
Route::prefix('admin')
    ->middleware(['auth','role:ADMIN|SUPER-ADMIN|IMAGE'])
    ->group(function () {
        Route::get('image_category',[ImageGalleryPageController::class,'category'])->name('admin.image.gallery.category');
        Route::post('image_category/store',[ImageGalleryPageController::class,'category_store'])->name('admin.image.gallery.category.store');
        Route::post('image_category/update',[ImageGalleryPageController::class,'category_update'])->name('admin.image.gallery.category.update');
        Route::post('image_category/delete/{id}',[ImageGalleryPageController::class,'category_delete'])->name('admin.image.gallery.category.delete');
        Route::resource('image', ImageGalleryPageController::class,['as' => 'admin'])->except('show','edit','create');
    });

//Department
Route::prefix('admin')
    ->middleware(['auth','role:ADMIN|SUPER-ADMIN|DEPARTMENT'])
    ->group(function () {
        Route::resource('department', DepartmentPageController::class,['as' => 'admin'])->except('show','edit','create');
        Route::get('doctor/schedule',[DoctorPageController::class,'generateSchedule'])->name('admin.doctor_list.schedule');
        Route::resource('doctor_list', DoctorPageController::class,['as' => 'admin'])->except('show');
        Route::resource('expertise_area', ExpertiseAreaController::class,['as' => 'admin'])->except('show','edit','create');
        Route::resource('doctor_degree', DegreeController::class,['as' => 'admin'])->except('show','edit','create');
    });
