<?php

use App\Http\Controllers\NegotiationController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\SpecialistController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PropertyController::class, 'show'])->name('property.show');

Route::prefix('negotiation')->name('negotiation.')->group(function () {
    Route::get('/offer-sent', [NegotiationController::class, 'offerSent'])->name('offer-sent');
    Route::get('/seller-slots', [NegotiationController::class, 'sellerSlots'])->name('seller-slots');
    Route::get('/choose-slot', [NegotiationController::class, 'chooseSlot'])->name('choose-slot');
    Route::get('/entry', [NegotiationController::class, 'entry'])->name('entry');
    Route::get('/meeting', [NegotiationController::class, 'meeting'])->name('meeting');
    Route::get('/room', [NegotiationController::class, 'room'])->name('room');
    Route::get('/agreement', [NegotiationController::class, 'agreement'])->name('agreement');
});

Route::get('/specialists', [SpecialistController::class, 'index'])->name('specialists.index');
Route::get('/pricing', [PricingController::class, 'index'])->name('pricing.index');

/*
|--------------------------------------------------------------------------
| UI-ONLY ROUTES — delete this whole block when you wire your own controllers
|--------------------------------------------------------------------------
| Route::view() renders a Blade view and nothing else: no controller, no model,
| no query. These exist purely so the new frontend pages can be opened in a
| browser — every page carries its own dummy data in Alpine state.
|
| To connect the backend: point each name at your real controller and pass the
| payload down; the Blade markup does not change.
*/
Route::view('/ui-kit', 'ui-kit')->name('ui-kit');

Route::view('/login', 'auth.login')->name('auth.login');
Route::view('/register', 'auth.register')->name('auth.register');
Route::view('/forgot-password', 'auth.forgot-password')->name('auth.forgot');

Route::prefix('buyer')->name('buyer.')->group(function () {
    Route::view('/dashboard', 'buyer.dashboard')->name('dashboard');
    Route::view('/discover', 'buyer.discover')->name('discover');
    Route::view('/negotiations', 'buyer.negotiations')->name('negotiations');
    Route::view('/deal-summary', 'buyer.deal-summary')->name('deal');
});

Route::prefix('seller')->name('seller.')->group(function () {
    Route::view('/dashboard', 'seller.dashboard')->name('dashboard');
    Route::view('/properties/create', 'seller.properties.create')->name('properties.create');
    Route::view('/offers', 'seller.offers')->name('offers');
    Route::view('/negotiations', 'seller.negotiations')->name('negotiations');
});

Route::prefix('specialist')->name('specialist.')->group(function () {
    Route::view('/dashboard', 'specialist.dashboard')->name('dashboard');
    Route::view('/assignments', 'specialist.assignments')->name('assignments');
    Route::view('/history', 'specialist.history')->name('history');
});

Route::prefix('account')->name('account.')->group(function () {
    Route::view('/profile', 'account.profile')->name('profile');
    Route::view('/settings', 'account.settings')->name('settings');
    Route::view('/notifications', 'account.notifications')->name('notifications');
});

/*
| Shared workspace — one page per concern, rendered for whichever role asks.
| The role comes from ?role=buyer|seller|specialist so a single Blade file backs
| all three sidebars instead of three near-identical copies.
*/
Route::prefix('workspace')->name('workspace.')->group(function () {
    Route::view('/messages', 'workspace.messages')->name('messages');
    Route::view('/documents', 'workspace.documents')->name('documents');
    Route::view('/meetings', 'workspace.meetings')->name('meetings');
    Route::view('/activity', 'workspace.activity')->name('activity');
});

Route::prefix('meeting')->name('meeting.')->group(function () {
    Route::view('/link', 'meeting.link')->name('link');
    Route::view('/video-call', 'meeting.video-call')->name('video');
});
