<?php

use App\Http\Controllers\CaseStudiesController;
use App\Http\Controllers\InternalGrievanceLoginController;
use App\Http\Controllers\PressReleaseController;
use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\NewsTagsController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/index', function(){
//     return view('web.layouts.home');
// })->name('home');

Route::get('/', [WebController::class, 'home'])->name('home');

Route::middleware(['auth:sanctum', 'check.otp',config('jetstream.auth_session'),'verified','prevent-back-history'])->prefix('admin')->group(function () {
    Route::get('/dashboard',[DashboardController::class, 'index'])->name('dashboard');

    Route::get('verify-otp', [OtpController::class, 'view'])->name('otp.show')->withoutMiddleware('check.otp')->middleware('verify.otp');
    Route::post('/verify-otp', [OtpController::class, 'verifyOtp'])->name('otp.verify')->withoutMiddleware('check.otp');
    Route::get('/resend-otp', [OtpController::class, 'resendOtp'])->name('otp.resend')->withoutMiddleware('check.otp');

    Route::resource('news', NewsController::class);
    Route::post('news/{news}/status', [NewsController::class, 'status'])->name('news.status');
    Route::resource('newsTags', NewsTagsController::class);
    Route::resource('/media', MediaController::class);
    Route::resource('/pressRelease', PressReleaseController::class);
    Route::post('pressRelease/{pressRelease}/status', [PressReleaseController::class, 'status'])->name('pressRelease.status');
    Route::get('grievance', [WebController::class, 'showGrievanceData'])->name('grievanceMechanism');
    Route::post('/grievance/download', [WebController::class, 'grievanceDataExport'])->withoutMiddleware('prevent-back-history')->name('grievance.export');
    Route::resource('/caseStudies', CaseStudiesController::class);
    Route::post('caseStudies/{caseStudy}/status', [CaseStudiesController::class, 'status'])->name('caseStudies.status');
    Route::get('contactUs', [WebController::class, 'contactUsData'])->name('contactUs');
    Route::post('/contactUs/download', [WebController::class, 'contactUsDataExport'])->withoutMiddleware('prevent-back-history')->name('contactus.export');
    Route::get('internalGrievance', [WebController::class, 'internalGrievance'])->name('internalGrievance');
    Route::post('/internalGrievance/download', [WebController::class, 'internalGrievanceDataExport'])->withoutMiddleware('prevent-back-history')->name('internalGrievance.export');
    Route::get('/passwordChange', [WebController::class, 'passwordChange'])->name('passwordChange');
    Route::post('/passwordSubmit', [WebController::class, 'passwordSubmit'])->name('passwordSubmit');
});

Route::get('/internal-grievance', [InternalGrievanceLoginController::class, 'internalGrievance'])->name('internal-grievance');
Route::post('internalGrievanceSubmit', [WebController::class, 'internalGrievanceSubmit'])->name('internal-grievance-submit');

Route::post('grievance-login', [InternalGrievanceLoginController::class, 'Grievancestore'])->name('grievance-login');
Route::post('admin-logout', [InternalGrievanceLoginController::class, 'adminLogout'])->name('admin-logout');

Route::prefix('web/form')->name('form.')->group(function(){
    Route::post('grievance', [WebController::class, 'grievanceData'])->name('grievance');
    // Route::post('yourDetails', [WebController::class, 'yourDetailsData'])->name('yourDetails');
    Route::post('contact-us-details', [WebController::class, 'contactUs'])->name('contactUs');
});

Route::get('/overview', function(){
    return view('web.layouts.overview');
})->name('overview');

Route::get('/grievance-mechanism', function(){
    return view('web.layouts.grievance-mechanism');
})->name('grievance-view');

// Route::get('/portfolio', function(){
//     return view('web.layouts.portfolio');
// })->name('portfolio');

Route::get('/portfolio', [WebController::class, 'webPortfolio'])->name('portfolio');

Route::get('/our-people', function(){
    return view('web.layouts.our-people');
})->name('people');

Route::get('/people-details/{id}', [WebController::class, 'peopleData'])->name('peopleDetails');
// Route::get('/people-details', function(){
//     return view('web.layouts.people-details');
// });

// Route::get('/news', function(){
//     return view('web.layouts.news');
// });
Route::get('/news', [NewsController::class, 'webNewsList'])->name('webNewsList');

Route::get('/fund', function(){
    return view('web.layouts.fund');
})->name('fund');

Route::get('/fund2', function(){
    return view('web.layouts.fund2');
})->name('fund2');

Route::get('/contact-us', function(){
    return view('web.layouts.contact-us');
})->name('contact-us');

Route::get('/news-detail-page/{id}', [NewsController::class, 'webNewsDetail'])->name('newsDetails');
Route::get('more-press-releases', [NewsController::class, 'getMorePressReleases'])->name('getMorePressReleases');
// Route::get('/news-detail-page', function(){
//     return view('web.layouts.news-detail-page');
// });

// Route::get('/portfolio-details', function(){
//     return view('web.layouts.portfolio-details');
// });
Route::get('/portfolio-details/{id}', [WebController::class, 'webPortfolioDetail'])->name('portfolioDetail');
// Route::get('/case-studies', function(){
//     return view('web.layouts.case-studies');
// });
Route::get('/case-studies',[CaseStudiesController::class, 'webCaseStudyList'])->name('webCaseStudyList');
// Route::get('/case-studies-details/{id}', function(){
//     return view('web.layouts.case-studies-details');
// });
Route::get('/case-studies-details/{id}', [CaseStudiesController::class, 'webCaseStudyDetail'])->name('webCaseStudyDetail');
Route::get('/reporting-publications', function(){
    return view('web.layouts.reporting-publications');
})->name("reporting-publications");
Route::get('/csr', function(){
    return view('web.layouts.csr');
})->name('csr');
Route::get('/sustainability', function(){
    return view('web.layouts.sustainability');
})->name('sustainability');
Route::get('/esg-framework', function(){
    return view('web.layouts.esg-framework');
})->name('esg');
// Route::get('/impact-strategy', function(){
//     return view('web.layouts.impact-strategy');
// })->name('impact');
Route::get("/impact-strategy", [WebController::class, 'impactStrategy'])->name('impact');

