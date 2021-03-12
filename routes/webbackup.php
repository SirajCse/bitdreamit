<?php

use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\HomePageController;
use App\Http\Controllers\Admin\KeyFeaturesController;
use App\Http\Controllers\Admin\MediaUploadController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\ServiceController;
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

Route::group(['middleware' => ['globalVariable']], function () {
Route::get('/', [FrontendController::class,'index'])->name('home');
Route::get('/about', [FrontendController::class,'about'])->name('about');
Route::get('/prices', [FrontendController::class,'prices'])->name('prices');
Route::get('/contact', [FrontendController::class,'contact'])->name('contact');
Route::get('/our-specialist', [FrontendController::class,'specialist'])->name('specialist');
Route::get('/doctor', [FrontendController::class,'doctor'])->name('doctor.page');
Route::get('/schedule', [FrontendController::class,'schedule'])->name('schedule');
Route::get('/services', [FrontendController::class,'services'])->name('services');
Route::get('/service', [FrontendController::class,'service'])->name('service');
Route::get('/gallery', [FrontendController::class,'gallery'])->name('gallery');
Route::get('/gallery-simple', [FrontendController::class,'gallery_simple'])->name('gallery.simple');
Route::get('/shop-listing', [FrontendController::class,'shop_listing'])->name('shop.listing');
Route::get('/shop-product', [FrontendController::class,'shop_product'])->name('shop.product');
Route::get('/testimonials', [FrontendController::class,'testimonials'])->name('testimonials');
Route::get('/blog', [FrontendController::class,'blog'])->name('blog');
Route::get('/blog-grid', [FrontendController::class,'blog_grid'])->name('blog.grid');
Route::get('/blog-post-page', [FrontendController::class,'blog_post_page'])->name('blog.post.page');
});
/*Route::get('/', function () {
    return view('frontend.frontend-home');
});*/

Route::middleware(['auth', 'verified'])
    ->group(function(){
        Route::get('/home', [HomeController::class,'index'])->name('dashboard');
        /*Route::get('/profile/edit', [HomeController::class,'index'])->name('home');
        Route::view('/profile/edit', 'profile.edit')->middleware('auth');
        Route::view('/profile/password', 'profile.password')->middleware('auth');*/
    });



//admin role manage
Route::prefix('admin')
    ->middleware(['auth','role:ADMINISTRATOR|SUPER-ADMIN'])
    ->group(function () {
        //user role management
        Route::get('/all-user', [UserRoleManageController::class,'all_user'])->name('admin.all.user');
        Route::get('/new-user', [UserRoleManageController::class,'new_user'])->name('admin.new.user');
        Route::post('/new-store', [UserRoleManageController::class,'new_user_add'])->name('admin.add.user');
        Route::get('/edit-user/{id}', [UserRoleManageController::class,'edit_user'])->name('admin.edit.user');
        Route::post('/user-update', [UserRoleManageController::class,'user_update'])->name('admin.update.user');
        //Route::post('/user-password-chnage', 'UserRoleManageController@user_password_change')->name('admin.user.password.change');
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
    ->middleware(['auth','role:ADMIN|SUPER-ADMIN'])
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
    ->middleware(['auth','role:ADMIN|SUPER-ADMIN'])
    ->group(function () {
        //general settings
        Route::get('/general-settings/page-settings', [GeneralSettingsController::class,'page_settings'])->name('admin.general.page.settings');
        Route::post('/general-settings/page-settings', [GeneralSettingsController::class,'update_page_settings']);

        Route::get('/general-settings/common-settings', [GeneralSettingsController::class,'common_settings'])->name('admin.general.common.settings');
        Route::post('/general-settings/common-settings', [GeneralSettingsController::class,'update_common_settings']);


       /* Route::get('/general-settings/site-identity',[GeneralSettingsController::class,'site_identity'] )->name('admin.general.site.identity');
        Route::post('/general-settings/site-identity', [GeneralSettingsController::class,'update_site_identity']);
        Route::get('/general-settings/basic-settings', [GeneralSettingsController::class,'basic_settings'])->name('admin.general.basic.settings');
        Route::post('/general-settings/basic-settings', [GeneralSettingsController::class,'update_basic_settings']);
        Route::get('/general-settings/seo-settings', [GeneralSettingsController::class,'seo_settings'])->name('admin.general.seo.settings');
        Route::post('/general-settings/seo-settings', [GeneralSettingsController::class,'update_seo_settings']);
        Route::get('/general-settings/scripts', [GeneralSettingsController::class,'scripts_settings'])->name('admin.general.scripts.settings');
        Route::post('/general-settings/scripts', [GeneralSettingsController::class,'update_scripts_settings']);
        Route::get('/general-settings/email-template', [GeneralSettingsController::class,'email_template_settings'])->name('admin.general.email.template');
        Route::post('/general-settings/email-template', [GeneralSettingsController::class,'update_email_template_settings']);
        Route::get('/general-settings/email-settings', [GeneralSettingsController::class,'email_settings'])->name('admin.general.email.settings');
        Route::post('/general-settings/email-settings', [GeneralSettingsController::class,'update_email_settings']);
        Route::get('/general-settings/typography-settings', [GeneralSettingsController::class,'typography_settings'])->name('admin.general.typography.settings');
        Route::post('/general-settings/typography-settings', [GeneralSettingsController::class,'update_typography_settings']);
        Route::post('/general-settings/typography-settings/single', [GeneralSettingsController::class,'get_single_font_variant'])->name('admin.general.typography.single');
        Route::get('/general-settings/cache-settings', [GeneralSettingsController::class,'cache_settings'])->name('admin.general.cache.settings');
        Route::post('/general-settings/cache-settings', [GeneralSettingsController::class,'update_cache_settings']);
        Route::get('/general-settings/backup-settings', [GeneralSettingsController::class,'backup_settings'])->name('admin.general.backup.settings');
        Route::post('/general-settings/backup-settings', [GeneralSettingsController::class,'update_backup_settings']);
        Route::post('/general-settings/backup-settings/delete', [GeneralSettingsController::class,'site_identity'])->name('admin.general.backup.settings.delete');
        Route::post('/general-settings/backup-settings/restore', [GeneralSettingsController::class,'delete_backup_settings'])->name('admin.general.backup.settings.restore');
        Route::get('/general-settings/update-system', [GeneralSettingsController::class,'update_system'])->name('admin.general.update.system');
        Route::post('/general-settings/update-system', [GeneralSettingsController::class,'update_system_version']);
       Route::get('/general-settings/custom-css', [GeneralSettingsController::class,'custom_css_settings'])->name('admin.general.custom.css');
        Route::post('/general-settings/custom-css', [GeneralSettingsController::class,'update_custom_css_settings']);
        Route::get('/general-settings/gdpr-settings', [GeneralSettingsController::class,'gdpr_settings'])->name('admin.general.gdpr.settings');
        Route::post('/general-settings/gdpr-settings', [GeneralSettingsController::class,'update_gdpr_cookie_settings']);*/

        //update script
       /* Route::get('/general-settings/update-script', [ScriptUpdateController::class,'index'])->name('admin.general.script.update');
        Route::post('/general-settings/update-script', [ScriptUpdateController::class,'update_script']);*/

        //custom js
       /* Route::get('/general-settings/custom-js', [GeneralSettingsController::class,'custom_js_settings'])->name('admin.general.custom.js');
        Route::post('/general-settings/custom-js', [GeneralSettingsController::class,'update_custom_js_settings']);*/
/*
        //regenerate media image
        Route::get('/general-settings/regenerate-image', [GeneralSettingsController::class,'regenerate_image_settings'])->name('admin.general.regenerate.thumbnail');
        Route::post('/general-settings/regenerate-image',[GeneralSettingsController::class,'update_regenerate_image_settings'] );

        //smtp settings
        Route::get('/general-settings/smtp-settings', [GeneralSettingsController::class,'smtp_settings'])->name('admin.general.smtp.settings');
        Route::post('/general-settings/smtp-settings', [GeneralSettingsController::class,'update_smtp_settings']);

        //payment gateway
        Route::get('/general-settings/payment-settings', [GeneralSettingsController::class,'payment_settings'])->name('admin.general.payment.settings');
        Route::post('/general-settings/payment-settings', [GeneralSettingsController::class,'update_payment_settings']);

        //preloader
        Route::get('/general-settings/preloader-settings', [GeneralSettingsController::class,'preloader_settings'])->name('admin.general.preloader.settings');
        Route::post('/general-settings/preloader-settings', [GeneralSettingsController::class,'update_preloader_settings']);
        //preloader
        Route::get('/general-settings/popup-settings', [GeneralSettingsController::class,'popup_settings'])->name('admin.general.popup.settings');
        Route::post('/general-settings/popup-settings', [GeneralSettingsController::class,'update_popup_settings']);

        //rss feed
        Route::get('/general-settings/rss-settings', [GeneralSettingsController::class,'rss_feed_settings'])->name('admin.general.rss.feed.settings');
        Route::post('/general-settings/rss-settings', [GeneralSettingsController::class,'update_rss_feed_settings']);

        //Module Settings
        Route::get('/general-settings/module-settings', [GeneralSettingsController::class,'module_settings'])->name('admin.general.module.settings');
        Route::post('/general-settings/module-settings', [GeneralSettingsController::class,'store_module_settings']);

        //update script
        Route::get('/general-settings/update-script', [GeneralSettingsController::class,'update_script_settings'])->name('admin.general.update.script.settings');
        Route::post('/general-settings/update-script', [GeneralSettingsController::class,'sote_update_script_settings']);

        //sitemap
        Route::get('/general-settings/sitemap-settings', [GeneralSettingsController::class,'sitemap_settings'])->name('admin.general.sitemap.settings');
        Route::post('/general-settings/sitemap-settings', [GeneralSettingsController::class,'update_sitemap_settings']);
        Route::post('/general-settings/sitemap-settings/delete', [GeneralSettingsController::class,'delete_sitemap_settings'])->name('admin.general.sitemap.settings.delete');*/

    });

/* media upload routes */
Route::prefix('admin')->group(function () {
    Route::post('/media-upload/all', [MediaUploadController::class,'all_upload_media_file'])->name('admin.upload.media.file.all');
    Route::post('/media-upload', [MediaUploadController::class,'upload_media_file'])->name('admin.upload.media.file');
    Route::post('/media-upload/delete', [MediaUploadController::class,'delete_upload_media_file'])->name('admin.upload.media.file.delete');
});

/* media upload routes end */

Route::prefix('blog')
    ->middleware(['auth','role:ADMIN|SUPER-ADMIN'])
    ->group(function () {
        Route::resource('blog', BlogController::class,['as' => 'blog'])->except('show','destroy','edit','update');
    });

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

    // services
        Route::resource('service', ServiceController::class,['as' => 'admin'])->except('show');
        Route::resource('service/category', ServiceCategoryController::class,['as' => 'admin.service'])->except(['show','edit','create']);
    // Blogs
        Route::resource('blog/category', BlogCategoryController::class,['as' => 'admin.blog'])->except('show');
        Route::resource('blog/tag', BlogCategoryController::class,['as' => 'admin.blog'])->except('show');
        Route::resource('blog', BlogController::class,['as' => 'admin'])->except('show');


 /* Route::get('/services',[ServiceController::class,'index'])->name('admin.services');
    Route::get('/services/new', [ServiceController::class,'new_service'])->name('admin.services.new');
    Route::get('/services/edit/{id}', [ServiceController::class,'edit_service'])->name('admin.services.edit');
    Route::post('/services', [ServiceController::class,'store']);
    Route::post('/services-cat-by-slug', [ServiceController::class,'category_by_slug'])->name('admin.service.category.by.slug');
    Route::post('/update-services', [ServiceController::class,'update'])->name('admin.services.update');
    Route::post('/clone-services', [ServiceController::class,'clone_service_as_draft'])->name('admin.services.clone');
    Route::post('/services/bulk-action', [ServiceController::class,'bulk_action'])->name('admin.services.bulk.action');
    Route::post('/delete-services/{id}', [ServiceController::class,'delete'])->name('admin.services.delete');

    Route::get('/services/category', [ServiceController::class,'category_index'])->name('admin.service.category');
    Route::post('/services/category', [ServiceController::class,'category_store']);
    Route::post('/update-services-category', [ServiceController::class,'category_update'])->name('admin.service.category.update');
    Route::post('/delete-services-category/{id}', [ServiceController::class,'category_delete'])->name('admin.service.category.delete');
    Route::post('/services-category/bulk-action', [ServiceController::class,'category_bulk_action'])->name('admin.service.category.bulk.action');*/

  /*  //service page
    Route::get('/services/page-settings', 'ServicePageController@service_page_settings')->name('admin.services.page.settings');
    Route::post('/services/page-settings', 'ServicePageController@update_service_page_settings');
    //service single page
    Route::get('/services/single-page-settings', 'ServicePageController@service_single_page_settings')->name('admin.services.single.page.settings');
    Route::post('/services/single-page-settings', 'ServicePageController@update_service_single_page_settings');
    */

        /*  //home page one
      Route::get('/home-page-01/brand-logos', 'HomePageController@home_01_brand_logos_area')->name('admin.homeone.brand.logos');
      Route::post('/home-page-01/brand-logos', 'HomePageController@home_01_update_brand_logos_area');
      Route::get('/home-page-01/latest-news', 'HomePageController@home_01_latest_news')->name('admin.homeone.latest.news');
      Route::post('/home-page-01/latest-news', 'HomePageController@home_01_update_latest_news');
      Route::get('/home-page-01/testimonial', 'HomePageController@home_01_testimonial')->name('admin.homeone.testimonial');
      Route::post('/home-page-01/testimonial', 'HomePageController@home_01_update_testimonial');
      Route::get('/home-page-01/service-area', 'HomePageController@home_01_service_area')->name('admin.homeone.service.area');
      Route::post('/home-page-01/service-area', 'HomePageController@home_01_update_service_area');
      Route::get('/home-page-01/case-study-area', 'HomePageController@home_01_case_study_area')->name('admin.homeone.case.study.area');
      Route::post('/home-page-01/case-study-area', 'HomePageController@home_01_update_case_study_area');
      Route::get('/home-page-01/about-us', 'HomePageController@home_01_about_us')->name('admin.homeone.about.us');
      Route::post('/home-page-01/about-us', 'HomePageController@home_01_update_about_us');

      Route::get('/home-page-01/cta-area', 'HomePageController@home_01_cta_area')->name('admin.homeone.cta.area');
      Route::post('/home-page-01/cta-area', 'HomePageController@home_01_update_cta_area');
      Route::get('/home-page-01/section-manage', 'HomePageController@home_01_section_manage')->name('admin.homeone.section.manage');
      Route::post('/home-page-01/section-manage', 'HomePageController@home_01_update_section_manage');
      Route::get('/home-page-01/price-plan', 'HomePageController@home_01_price_plan')->name('admin.homeone.price.plan');
      Route::post('/home-page-01/price-plan', 'HomePageController@home_01_update_price_plan');
      Route::get('/home-page-01/team-member', 'HomePageController@home_01_team_member')->name('admin.homeone.team.member');
      Route::post('/home-page-01/team-member', 'HomePageController@home_01_update_team_member');
      Route::get('/home-page-01/contact-area', 'HomePageController@home_01_contact_area')->name('admin.homeone.contact.area');
      Route::post('/home-page-01/contact-area', 'HomePageController@home_01_update_contact_area');

      Route::get('/home-page-01/quality-area', 'HomePageController@home_01_quality_area')->name('admin.homeone.quality.area');
      Route::post('/home-page-01/quality-area', 'HomePageController@home_01_update_quality_area');

      //portfolio home page manage
      Route::get('/home-05/header', 'PortfolioHomePageController@header_area')->name('admin.home05.header');
      Route::post('/home-05/header', 'PortfolioHomePageController@update_header_area');
      Route::get('/home-05/about', 'PortfolioHomePageController@about_area')->name('admin.home05.about');
      Route::post('/home-05/about', 'PortfolioHomePageController@update_about_area');
      Route::get('/home-05/expertises', 'PortfolioHomePageController@expertises_area')->name('admin.home05.expertises');
      Route::post('/home-05/expertises', 'PortfolioHomePageController@update_expertises_area');
      Route::get('/home-05/what-we-offer', 'PortfolioHomePageController@what_we_offer_area')->name('admin.home05.what.offer.area');
      Route::post('/home-05/what-we-offer', 'PortfolioHomePageController@update_what_we_offer_area');
      Route::get('/home-05/recent-work', 'PortfolioHomePageController@recent_work_area')->name('admin.home05.recent.work.area');
      Route::post('/home-05/recent-work', 'PortfolioHomePageController@update_recent_work_area');
      Route::get('/home-05/cta-area', 'PortfolioHomePageController@cta_area')->name('admin.home05.cta.area');
      Route::post('/home-05/cta-area', 'PortfolioHomePageController@update_cta_area');
      Route::get('/home-05/testimonial-area', 'PortfolioHomePageController@testimonial_area')->name('admin.home05.testimonial.area');
      Route::post('/home-05/testimonial-area', 'PortfolioHomePageController@update_testimonial_area');
      Route::get('/home-05/news-area', 'PortfolioHomePageController@news_area')->name('admin.home05.news.area');
      Route::post('/home-05/news-area', 'PortfolioHomePageController@update_news_area');
      //logistics home page manage
      Route::get('/home-06/header', 'LogisticsHomePageController@header_area')->name('admin.home06.header');
      Route::post('/home-06/header', 'LogisticsHomePageController@update_header_area');
      Route::get('/home-06/what-we-offer', 'LogisticsHomePageController@what_we_offer_area')->name('admin.home06.what.offer');
      Route::post('/home-06/what-we-offer', 'LogisticsHomePageController@update_what_we_offer_area');
      Route::get('/home-06/video-area', 'LogisticsHomePageController@video_area')->name('admin.home06.video.area');
      Route::post('/home-06/video-area', 'LogisticsHomePageController@update_video_area');
      Route::get('/home-06/counterup-area', 'LogisticsHomePageController@counterup_area')->name('admin.home06.counterup.area');
      Route::post('/home-06/counterup-area', 'LogisticsHomePageController@update_counterup_area');
      Route::get('/home-06/project-area', 'LogisticsHomePageController@project_area')->name('admin.home06.project.area');
      Route::post('/home-06/project-area', 'LogisticsHomePageController@update_project_area');
      Route::get('/home-06/quote-faq-area', 'LogisticsHomePageController@quote_faq_area')->name('admin.home06.quote.faq.area');
      Route::post('/home-06/quote-faq-area', 'LogisticsHomePageController@update_quote_faq_area');
      Route::get('/home-06/testimonial-area', 'LogisticsHomePageController@testimonial_area')->name('admin.home06.testimonial.area');
      Route::post('/home-06/testimonial-area', 'LogisticsHomePageController@update_testimonial_area');
      Route::get('/home-06/news-area', 'LogisticsHomePageController@news_area')->name('admin.home06.news.area');
      Route::post('/home-06/news-area', 'LogisticsHomePageController@update_news_area');*/
});

