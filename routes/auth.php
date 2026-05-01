<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ServicePurchaseController; // <-- IMPORTED
use App\Http\Controllers\User\RcicController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\UserFormController;
use App\Models\UserForm;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- SERVICE PURCHASE FLOW ROUTES ---
Route::controller(ServicePurchaseController::class)->group(function () {
    // This is the main route to access the purchase page
    Route::get('/services/purchase', 'showPurchasePage')->name('services.purchase');

    // AJAX routes for the purchase page
    Route::post('/purchase/update-services', 'updateServices')->name('services.ajax.update');
    Route::post('/purchase/submit', 'submitPurchase')->name('submit.purchase')->middleware('auth');
    Route::post('/purchase/guest-submit', 'guestSubmit')->name('guest.purchase');
    Route::post('/purchase/submit-free', 'submitFreePurchase')->name('submit.free.purchase')->middleware('auth');
    Route::post('/purchase/create-payment-intent', 'createPaymentIntent')->name('create.payment.intent')->middleware('auth');
    // Route::post('/purchase/apply-coupon', 'applyCoupon')->name('coupons.apply');
    // Route to clear session data when needed
    Route::get('/purchase/clear-session', 'clearSession')->name('purchase.clear_session');

    // Route to save guest's progress before redirecting to login
    Route::post('/purchase/save-state', 'saveState')->name('purchase.save_state');

    // Document upload and deletion routes
    Route::post('/purchase/upload-document', 'uploadDocuments')->name('purchase.upload_document');
    Route::post('/purchase/delete-document', 'deleteDocument')->name('purchase.delete_document');
    // Route to store document paths
    Route::post('/purchase/store-document-paths', 'storeDocumentPaths')->name('purchase.storedocumentpaths');
});


// --- AUTHENTICATION ROUTES ---
Route::controller(AuthController::class)->group(function () {
    // Socialite
    Route::get('auth/google', 'redirectToGoogle')->name('auth.google');
    Route::get('auth/google/callback', 'handleGoogleCallback');

    // Standard Auth
    Route::prefix('auth')->name('auth.')->group(function () {
        Route::get('/register', 'showRegistrationForm')->name('register');
        Route::get('/forgot-password', 'showForgotPasswordForm')->name('password.forgot');
        Route::post('/register', 'register');
        Route::get('/user/login', 'showLoginForm')->name('loginpage');
        Route::post('/login', 'login')->name('login');
        Route::post('/logout', 'logout')->name('logout');
        Route::post('/password/email/sendotp', 'sendResetOtp')->name('password.email');
        Route::get('/password/reset', 'showResetForm')->name('password.reset');
        Route::post('/password/reset', 'resetPassword')->name('password.update');
        // Add your password reset routes here...
    });
});

// --- USER DASHBOARD ROUTES (requires authentication) ---
Route::controller(UserController::class)->prefix('user')->name('auth.')->middleware(['user', 'web'])->group(function () {
    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/services', 'services')->name('services');
    Route::get('/purchase-history', 'purchaseHistory')->name('purchase.history');
    Route::get('/rcic-list', 'rcicList')->name('rcic.list');
    Route::get('/account', 'account')->name('account');
    Route::put('/account', 'updateAccount')->name('account.update');
    Route::patch('/my-account/profile', 'update')->name('profile.update');
    Route::get('/export/pdf/{id}', 'exportToPDF')->name('export.pdf');
    Route::get('/services/{id}/download-pdf', 'downloadServicePdf')->name('services.downloadPdf');
});
Route::controller(UserController::class)->prefix('user')->name('auth.')->middleware(['auth'])->group(function () {
    Route::get('/services/{id}/download-pdf', 'downloadServicePdf')->name('services.downloadPdf');
});
// --- RCIC DASHBOARD ROUTES (requires authentication) ---
Route::controller(RcicController::class)->prefix('rcic')->name('auth.rcic.')->middleware(['rcic', 'web'])->group(function () {
    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/client', 'client')->name('client');
    Route::get('/form-review', 'formReview')->name('form.review');
    Route::get('/meetings', 'meetings')->name('meetings');
    Route::get('/account', 'account')->name('account');
    Route::put('/account', 'updateAccount')->name('account.update');
    Route::post('/set-meeting-link', 'setMeetingLink')->name('set.meeting.link');
    // Route::post('/add-note', 'addNote')->name('add.note');
    Route::post('/form-review/update-status', 'updateStatus')->name('form.review.update-status');
    Route::patch('/my-account/profile', 'update')->name('profile.update');
    Route::get('/download-documents/{id}', 'downloadDocuments')->name('download.documents');
    Route::get('/export/pdf/{id}', 'exportToPDF')->name('export.pdf');
});

// Route for downloading note attachments
// Note management routes
Route::controller(UserController::class)->middleware(['auth', 'web'])->group(function () {
    Route::post('user/meetings/add-note', 'addNote')->name('auth.add.note');
    Route::get('/{note}/notes_attachments/{path}', 'downloadNoteAttachment')
        ->name('auth.download.note.attachment');
});


Route::controller(UserFormController::class)->prefix('rcic/form')->name('auth.form.rcic.')->middleware(['rcic', 'web'])->group(function () {
    Route::get('/form-review/{purchase}', 'show')->name('form-review.show');
    Route::patch('/form-review/{purchase}', 'update')->name('form-review.update');
    Route::post('/form-review/{purchase}/comment', 'addComment')->name('add-comment');
});

