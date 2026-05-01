<?php

use App\Http\Controllers\Admin\CouponsController;
use App\Http\Controllers\Admin\PageContoller;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\ContactController;
use App\Models\Page;
use Illuminate\Support\Facades\Route;
use App\Models\Team;
use App\Http\Controllers\EligibilityCheckController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PaymentController;
use App\Models\Payment;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\ServicePurchaseController;
use App\Http\Controllers\UserFormController;

$pages = Page::select('slug', 'type')->get();

// loop through pages and create routes
foreach ($pages as $page) {
    if ($page->slug === 'home') {
        Route::get('/', function () {
            $lang = request()->query('lang') ?? 'en';
            $page = page::where('slug', 'home')->where('lang', $lang)->first();
            if (!$page) {
                $page = page::where('slug', 'home')->where('lang', 'en')->first();
            }
            return view('themes/index', compact('page'))->withShortcodes();
        });
    } else {
        if ($page->type == 8) {
            // dd('1');
            Route::get('/insight/' . $page->slug, function () use ($page) {
                $lang = request()->query('lang') ?? 'en';
                $p = page::where('slug', $page->slug)->where('lang', $lang)->first();
                if (!$p) {
                    $p = page::where('slug', $page)->where('lang', 'en')->first();
                }
                $page = $p;
                return view('themes/index', compact('page'))->withShortcodes();
            });
        } else {
            if ($page->slug === 'rcic-members-details') {
                Route::get('/members/{slug}', function ($slug) use ($page) {
                    $lang = request()->query('lang') ?? 'en';
                    $member = Team::where('name', $slug)->first();
                    if (!$member) {
                        $member = Team::where('name', $slug)->first();
                    }

                    $lang = request()->query('lang') ?? 'en';
                    $p = page::where('slug', $page->slug)->where('lang', $lang)->first();
                    if (!$p) {
                        $p = page::where('slug', $page)->where('lang', 'en')->first();
                    }
                    $page = $p;

                    // dd($page);

                    return view('themes/index', compact('member', 'page'))->withShortcodes();
                });
            } else {
                Route::get('/' . $page->slug, function () use ($page) {
                    $lang = request()->query('lang') ?? 'en';
                    $p = page::where('slug', $page->slug)->where('lang', $lang)->first();
                    if (!$p) {
                        $p = page::where('slug', $page)->where('lang', 'en')->first();
                    }
                    $page = $p;
                    // dd($page);
                    return view('themes/index', compact('page'))->withShortcodes();
                });
            }
        }
    }
}


Route::post('/education-form', [EligibilityCheckController::class, 'education'])->name('education.form');

Route::post('/work-permit-form', [EligibilityCheckController::class, 'workPermit'])->name('work.permit.form');

Route::post('/visitor-form', [EligibilityCheckController::class, 'visitor'])->name('visitor.form');

Route::post('/pr-residence-form', [EligibilityCheckController::class, 'prResidence'])->name('prresidence.form');

Route::post('/pr-residence-extension-form', [EligibilityCheckController::class, 'prResidenceExtension'])->name('prresidence.extension.form');


Route::get('/processing-time', [EligibilityCheckController::class, 'processingTime'])->name('processing.time');


Route::get('/insights', [PageContoller::class, 'ajaxList']);

Route::get('/rcic-members-ajax', [TeamController::class, 'ajaxMembers']);

Route::get('lang/change', [LanguageController::class, 'change'])->name('changeLang');


// Route::post('/services/update', [ServicePurchaseController::class, 'updateSelectedServices'])->name('services.ajax.update');
// Route::post('/services/removed', [ServicePurchaseController::class, 'removeSelectedService'])->name('services.removed');

// Service purchase routes
Route::get('/service-purchase/remove', [ServicePurchaseController::class, 'removeService'])->name('service_purchase.remove');

Route::get('/teams/{team}/availability', [ServicePurchaseController::class, 'getTeamAvailability'])->name('teams.availability');

Route::get('/check-pre-arrival-services', [ServiceController::class, 'checkPreArrivalServices']);

Route::get('/check-post-arrival-services', [ServiceController::class, 'checkPostArrivalServices']);

Route::get('/person-select', function (Request $request) {
    $memberId = $request->query('selected');

    if ($memberId) {
        session()->put('selected_member', $memberId);
        return redirect('/service-purchase');
    }

    return redirect('/service-purchase');
})->name('person.select');

Route::post('/form-submit', [UserFormController::class, 'store'])->name('form.submit');



Route::post('/create-payment-intent', [PaymentController::class, 'createPaymentIntent'])->name('create.payment.intent');
Route::post('/validate-coupon', [CouponsController::class, 'validateCoupon'])->name('coupons.validate');

Route::post('/upload-documents', [ServicePurchaseController::class, 'uploadDocuments'])->name('upload.documents');
    Route::post('/delete-document', [ServicePurchaseController::class, 'deleteDocument'])->name('delete.document');


Route::post('/contact-submit', [ContactController::class, 'submit'])->name('contact.submit');

 Route::post('public/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');


// Auth routes
require __DIR__ . '/auth.php';
