<?php

use App\Http\Controllers\FrontendController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\InquiryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DonationController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Frontend\GrievanceController;
use App\Http\Controllers\Backend\DonationSettingController;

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

Route::get('/',[FrontendController::class,'welcome'])->name('frontend.welcome');
Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::resource('inquires',InquiryController::class);
Route::get('/aboutus',[FrontendController::class,'about'])->name('frontend.about');

Route::get('/images',[FrontendController::class,'gallery'])->name('frontend.images');
Route::get('/all-video',[FrontendController::class,'video'])->name('frontend.video');
Route::get('/contact',[FrontendController::class,'contact'])->name('frontend.contact');
Route::get('/activity/publication',[FrontendController::class,'publication'])->name('frontend.publication');
Route::get('/contact',[FrontendController::class,'contact'])->name('frontend.contact');
Route::get('/activity/notice',[FrontendController::class,'notice'])->name('frontend.notice');
Route::get('/donate',[FrontendController::class,'donate'])->name('frontend.donate');
Route::get('/volunter',[FrontendController::class,'volunter'])->name('frontend.volunter');

Route::get('/news-list', [FrontendController::class, 'news'])->name('frontend.news.index');
Route::get('/doak-profile', [FrontendController::class, 'doak'])->name('frontend.doak.profile');
Route::get('/vmgs-of-aok', [FrontendController::class, 'vmgs'])->name('frontend.vmgs.of.aok');

Route::get('/gunaso',[FrontendController::class,'gunaso'])->name('frontend.grievance');
Route::get('/newsdetail/{id}',[FrontendController::class,'newsdetail'])->name('frontend.newsdetail');
Route::post('/grievance/submit', [GrievanceController::class, 'store'])->name('grievance.store');
Route::get('/grievance/submit', [GrievanceController::class, 'index'])->name('grievance.index');

// Donation Settings Routes
Route::get('/admin/donation-settings', [DonationSettingController::class, 'edit'])->name('admin.donation.edit');
Route::post('/admin/donation-settings', [DonationSettingController::class, 'update'])->name('admin.donation.update');

//Donationsuse App\Http\Controllers\DonationController;

// Route::post('/donate', [DonationController::class, 'store'])->name('donation.store');
// Route::post('/donate', [DonationController::class, 'store'])->name('donation.store');

Route::resource('donation',DonationController::class);
Route::resource('banks',BankController::class);
Route::get('/fetch-notice', [FrontendController::class, 'fetchNotice'])->name('fetch.notice');
