<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientPortalController;

Route::get('/', [PatientPortalController::class, 'landing'])->name('home');
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/privacy', fn() => view('privacy'))->name('privacy');
Route::get('/terms', fn() => view('terms'))->name('terms');

Route::get('/admin/invoices/{record}/print', function ($record) {
    $invoice = \App\Models\Invoice::with(['patient','items.service','items.medication'])->findOrFail($record);
    return view('print.invoice', compact('invoice'));
})->middleware('panel:admin')->name('filament.admin.resources.invoices.print');

Route::prefix('portal')->group(function(){
    Route::get('/login', [PatientPortalController::class, 'showLogin'])->name('portal.login');
    Route::post('/login', [PatientPortalController::class, 'login'])->name('portal.login.submit');
    Route::get('/dashboard', [PatientPortalController::class, 'dashboard'])->name('portal.dashboard');
    Route::get('/home', [PatientPortalController::class, 'home'])->name('portal.home');
    Route::get('/customer', fn() => view('customer-portal'))->name('portal.customer');
    Route::post('/logout', [PatientPortalController::class, 'logout'])->name('portal.logout');
    Route::get('/book', fn() => view('book-appointment'))->name('portal.book');
    Route::post('/book', [PatientPortalController::class, 'submitBooking'])->name('portal.book.submit');
});
