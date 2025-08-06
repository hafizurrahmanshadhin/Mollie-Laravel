<?php
use App\Http\Controllers\Web\Admin\CategoryController;
use App\Http\Controllers\Web\Admin\CategoryTypeController;
use App\Http\Controllers\Web\Admin\DashboardController;
use App\Http\Controllers\Web\Admin\QuoteController;
use App\Http\Controllers\Web\Admin\SettingController;
use App\Http\Controllers\Web\Admin\ThemeController;
use App\Http\Controllers\Web\Admin\UserUpdateController;
use App\Http\Controllers\Web\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest:web')->group(function () {
    Route::get('/login',[LoginController::class,'login'])->name('login');
    Route::post('/login',[LoginController::class,'authenticate'])->name('authenticate');
});


Route::get('/logout',[LoginController::class,'logout'])->middleware('auth:web')->name('logout');

Route::middleware('auth:web','verified')->name('admin.')->prefix('admin')->group(function () {

    //Category routes
    Route::resource('/category',CategoryController::class)->except(['show']);
    Route::post('/category/status/{id}',[CategoryController::class,'status'])->name('category.status');
    Route::resource('/category-type',CategoryTypeController::class)->except(['show','edit']);
    Route::post('/category-type/status/{id}',[CategoryTypeController::class,'status'])->name('category-type.status');

    //Quote routes
    Route::resource('/quote',QuoteController::class)->except(['show']);
    Route::post('/quote/status/{id}',[QuoteController::class,'status'])->name('quote.status');
    Route::get('/quote/category/{id}',[QuoteController::class,'category'])->name('quote.category');


    //Route Theme routes
    Route::resource('/theme',ThemeController::class)->except(['show']);
    Route::post('/theme/status/{id}',[ThemeController::class,'status'])->name('theme.status');



    Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
    //settings routes
    Route::post('setting-update', [SettingController::class, 'update'])->name('setting.update');
    Route::get('setting', [SettingController::class, 'index'])->name('setting');
    Route::get('dynamic/page', [SettingController::class, 'additional'])->name('addi.setting');

    // Home Page Content Update
    Route::get('home-page-update', [SettingController::class, 'homePageContents'])->name('home.page.edit');
    Route::post('home-page-update', [SettingController::class, 'homePageUpdate'])->name('home.page.update');

    // Edit Profile
    Route::get('profile', [DashboardController::class, 'editProfile'])->name('profile.edit');
    Route::post('edit-profile', [UserUpdateController::class, 'update'])->name('profile.update');
    Route::post('change-password', [UserUpdateController::class, 'userPasswordUpdate'])->name('password.change');

    // Dynamic Page
    Route::get('/dynamic-page/create', [SettingController::class, 'dynamicPageCreate'])->name('dynamic_page.create');
    Route::post('/dynamic-page/create', [SettingController::class, 'dynamicPageStore'])->name('dynamic_page.store');
    Route::get('/dynamic-page/update/{id}', [SettingController::class, 'dynamicPageEdit'])->name('dynamic_page.edit');
    Route::post('/dynamic-page/update/{id}', [SettingController::class, 'dynamicPageUpdate'])->name('dynamic_page.update');
    Route::get('/dynamic-page/delete/{id}', [SettingController::class, 'dynamicPageDelete'])->name('dynamic_page.delete');




    //Mail Setting Controller
    Route::get('mail/setting', [SettingController::class, 'mailSetting'])->name('mail.setting');
    Route::post('mail/setting', [SettingController::class, 'mailSettingUpdate'])->name('mail.setting.update');


    Route::get('social/setting', [SettingController::class, 'socialSetting'])->name('social.setting');
    Route::post('social/setting', [SettingController::class, 'socialSettingUpdate'])->name('social.setting.update');

});


Route::get('/{page_title}', [SettingController::class, 'showDynamicPage'])->name('dynamic_page.show');
