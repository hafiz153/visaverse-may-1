<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CmsBlockController;
use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\{
    PageContoller,
    MenuController,
    RoleController,
    UsersController,
    OptionsController,
    CategoryController,
    CouponsController,
    FormBuilderController,
    MenuBuliderController,
    ServiceController,
    ServiceTypeController,
    TeamController,
    AdsController,
    AnalyticsController,
    ChatbotController,
    PurchaseController,
    MailchimpController
};
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Log;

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



// require routes frontend
require_once __DIR__ . '/frontend.php';


// Frontend
Route::group([], function () {
    Route::get('starlight-bridgetech-249', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'customLogin']);
    Route::post('/logout-submit', [LoginController::class, 'signOut'])->name('logout');

    // forget
    Route::get('forget', [LoginController::class, 'forgot'])->name('password.forgot');
    Route::post('forget', [LoginController::class, 'forgotsubmit'])->name('forget.submit');

    // reset
    Route::get('reset', [LoginController::class, 'user_page_reset'])->name('password.reset');
    Route::post('reset', [LoginController::class, 'reset'])->name('reset.submit');

    Route::get('/otp/verify', function () {
        return view('admin.otp');
    })->name('otp.verify');

    Route::post('/otp/verify', [LoginController::class, 'verifyOtp'])->name('otp.verify.submit');

    Route::post('starlight-bridgetech-249/check-user-exists', [LoginController::class, 'checkUserExists'])->name('check.user.exists');
});




/********************
 ** Start ADMIN PANEL
 *********************/

Route::group(['middleware' => ['admin', 'activity']], function () {
    Route::get('starlight-bridgetech-249/dashboard', [LoginController::class, 'dashboard'])->name('dashboard');
    Route::group(['prefix' => 'starlight-bridgetech-249', 'middleware' => ['admin']], function () {
        Route::resource('category', CategoryController::class);
        // Add this route with your other category routes
        Route::post('category/duplicate/{id}', [CategoryController::class, 'duplicate'])->name('category.duplicate');
        Route::resource('user', UsersController::class);
        Route::post('/verify-password', [UsersController::class, 'verifyPassword'])->name('verify-password');
        Route::post('user/getuserw', [UsersController::class, 'getuserw'])->name('user.getuserw');
        Route::get('/getuseractivity', [UsersController::class, 'getUseractivity'])->name('user.getUseractivity');
        Route::get('/useractivity', [UsersController::class, 'userActivity'])->name('user.activity');
        Route::get('/events', [UsersController::class, 'events'])->name('user.events');

        // Analytics Routes
        Route::get('/analytics/dashboard', [AnalyticsController::class, 'dashboard'])->name('analytics.dashboard');
        Route::get('/analytics/reports', [AnalyticsController::class, 'reports'])->name('analytics.reports');
        Route::get('/analytics/earnings', [AnalyticsController::class, 'earnings'])->name('analytics.earnings');


        Route::resource('role', RoleController::class);
        Route::get('/options', [OptionsController::class, 'index'])->name('options.index');

        Route::post('/update-logo', [OptionsController::class, 'logo']);
        Route::post('/remove-logo', [OptionsController::class, 'remove_logo']);
        Route::post('/update-options', [OptionsController::class, 'update'])->name('options.update');
        Route::post('/option-remove-featured', [OptionsController::class, 'remove_featured_image'])->name('options.remove.featured');



        route::put('/unblock/{id}', [UsersController::class, 'unlockUser'])->name('user.unblock');
        Route::get('profile/{id}', [UsersController::class, 'profile'])->name('profile');
        Route::get('/getroledata', [RoleController::class, 'getRoleData'])->name('getroledata');

        // coupons
        Route::resource('coupons', CouponsController::class);
        // teams
        Route::resource('teams', TeamController::class);
        Route::get('teams/duplicate/{id}', [TeamController::class, 'duplicate'])->name('teams.duplicate');
        // Services
        Route::resource('services', ServiceController::class);
        Route::get('services/duplicate/{id}', [ServiceController::class, 'duplicate'])->name('services.duplicate');
        
        // Purchases
        Route::resource('purchases', PurchaseController::class);
        Route::resource('chatbots', ChatbotController::class);
        Route::post('/chatbots/retrain', [ChatbotController::class, 'retrain'])->name('chatbots.retrain');
        Route::delete('/chatbots/delete/delete-all', [ChatbotController::class, 'destroyAll'])->name('chatbots.delete-all');
        Route::resource('service-types', ServiceTypeController::class);

        // Ads
        Route::resource('ads', AdsController::class);
        Route::get('/getAdsData', [AdsController::class, 'getAdsData'])->name('getAds');

        // CMS Block
        Route::resource('block', CmsBlockController::class);
        Route::get('/get-blocks', [CmsBlockController::class, 'getBlocks'])->name('getBlock');

        // Page
        Route::resource('page', PageContoller::class);
        Route::get('/getPageData', [PageContoller::class, 'getPageData'])->name('getPage');
        Route::get('/page/copy/{id}', [PageContoller::class, 'copy'])->name('page.copy');

        // Form Builder Routes
        Route::resource('form-builders', FormBuilderController::class);
        Route::get('/getFormBuilderData', [FormBuilderController::class, 'getFormBuilderData'])->name('getFormBuilder');
        Route::post('form-builders/toggle-active/{id}', [FormBuilderController::class, 'toggleActive'])->name('form-builders.toggle-active');
        Route::get('form-builders/preview/{slug}', [FormBuilderController::class, 'preview'])->name('form-builders.preview');


        // Menu Builder
        Route::resource('menus', MenuController::class)->except(['show']);
        Route::group(['as' => 'menus', 'prefix' => 'menus/{id}'], function () {
            Route::get('builder', [MenuBuliderController::class, 'index'])->name('builder');
            Route::post('order', [MenuBuliderController::class, 'order'])->name('order.store');
            Route::get('/create-item', [MenuBuliderController::class, 'create'])->name('item.create');
            Route::post('/add-item', [MenuBuliderController::class, 'store'])->name('item.store');
            Route::get('/edit-item', [MenuBuliderController::class, 'edit'])->name('item.edit');
            Route::post('/update-item', [MenuBuliderController::class, 'update'])->name('item.update');
            Route::post('/delete', [MenuBuliderController::class, 'delete'])->name('item.delete');
        });

        // Mailchimp Routes
        Route::get('/mailchimp/audiences', [MailchimpController::class, 'audiences'])->name('mailchimp.audiences.index');
        Route::get('/mailchimp/contacts/{audiences}', [MailchimpController::class, 'contacts'])->name('mailchimp.audiences.contact');
        Route::get('/mailchimp/contacts/{audiences}/delete/{contact}', [MailchimpController::class, 'contactDelete'])->name('mailchimp.contact.delete');

        Route::get('/mailchimp/campaigns/create', [MailchimpController::class, 'campaignCreate'])->name('mailchimp.campaigns.create');
        Route::post('/mailchimp/campaigns/store', [MailchimpController::class, 'campaignStore'])->name('mailchimp.campaigns.store');
        Route::get('/mailchimp/campaigns/{campaignId}/edit', [MailchimpController::class, 'campaignEdit'])->name('mailchimp.campaigns.edit');
        Route::patch('/mailchimp/campaigns/{campaignId}/update', [MailchimpController::class, 'campaignUpdate'])->name('mailchimp.campaigns.update');
        Route::delete('/mailchimp/campaigns/{campaignId}', [MailchimpController::class, 'campaignDelete'])->name('mailchimp.campaigns.delete');
        Route::get('/mailchimp/campaigns', [MailchimpController::class, 'campaigns'])->name('mailchimp.campaigns.index');

        Route::get('/mailchimp/templates', [MailchimpController::class, 'templates'])->name('mailchimp.templates.index');
        Route::delete('/mailchimp/template/{id}', [MailchimpController::class, 'templateDelete'])->name('mailchimp.templates.delete');

        // Campaign send and schedule routes
        Route::post('/mailchimp/campaigns/{campaignId}/send', [MailchimpController::class, 'sendCampaign'])->name('mailchimp.campaigns.send');
        Route::post('/mailchimp/campaigns/{campaignId}/schedule', [MailchimpController::class, 'scheduleCampaign'])->name('mailchimp.campaigns.schedule');

        Route::get('/mailchimp/settings',[MailchimpController::class,'settings'])->name('mailchimp.settings');
        Route::post('/mailchimp/settings/store', [MailchimpController::class, 'settingsStore'])->name('mailchimp.settings.store');
    });
});

Route::get('/cms-blocks/formatted', [CmsBlockController::class, 'getFormattedBlocks']);

// Mailchimp Unsubscribe Route (Public)
Route::get('/unsubscribe', [MailchimpController::class, 'processUnsubscribe'])->name('mailchimp.unsubscribe');
Route::get('/unsubscribed/{token}', [MailchimpController::class, 'unsubscribed'])->name('mailchimp.unsubscribed');



Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['web', 'auth', 'admin']], function () {
    \UniSharp\LaravelFilemanager\Lfm::routes();
});
Route::get('/filemanager', function () {
    return redirect()->to('/laravel-filemanager');
})->middleware(['web', 'auth', 'admin']);
