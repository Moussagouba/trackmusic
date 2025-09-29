<?php

use App\Http\Controllers\ArtistController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\WorkController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/

// Page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Catalogue des œuvres
Route::get('/catalog', [WorkController::class, 'index'])->name('catalog.index');
Route::get('/works/{slug}', [WorkController::class, 'show'])->name('works.show');
Route::get('/works/{slug}/preview', [WorkController::class, 'preview'])->name('works.preview');

// Recherche API
Route::get('/api/search', [WorkController::class, 'search'])->name('api.search');
Route::get('/api/suggestions', [WorkController::class, 'suggestions'])->name('api.suggestions');

// Artistes
Route::get('/artists', [ArtistController::class, 'index'])->name('artists.index');
Route::get('/artists/{slug}', [ArtistController::class, 'show'])->name('artists.show');
Route::get('/artists/{slug}/stats', [ArtistController::class, 'stats'])->name('artists.stats');

/*
|--------------------------------------------------------------------------
| Pages légales
|--------------------------------------------------------------------------
*/

// Conditions générales d'utilisation
Route::get('/legal/terms', function () {
    return view('legal.terms');
})->name('legal.terms');

// Politique de confidentialité
Route::get('/legal/privacy', function () {
    return view('legal.privacy');
})->name('legal.privacy');

// Questions fréquentes
Route::get('/legal/faq', function () {
    return view('legal.faq');
})->name('legal.faq');

// Mentions légales
Route::get('/legal/legal', function () {
    return view('legal.legal');
})->name('legal.legal');

/*
|--------------------------------------------------------------------------
| Routes d'authentification
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Auth\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Routes utilisateur authentifié
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\LibraryController;

Route::middleware('auth')->group(function () {
    // Panier
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{work}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{workId}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

    // Checkout et paiement
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/wait/{transaction}', [CheckoutController::class, 'wait'])->name('checkout.wait');
    Route::get('/checkout/success/{transaction}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/checkout/failed/{transaction}', [CheckoutController::class, 'failed'])->name('checkout.failed');
    Route::get('/checkout/status/{transaction}', [CheckoutController::class, 'checkStatus'])->name('checkout.status');

    // Bibliothèque utilisateur
    Route::get('/library', [LibraryController::class, 'index'])->name('library.index');
    Route::get('/library/downloads', [LibraryController::class, 'downloads'])->name('library.downloads');
    Route::get('/library/{purchase}', [LibraryController::class, 'show'])->name('library.show');
    Route::get('/library/{purchase}/download', [LibraryController::class, 'download'])->name('library.download');
    Route::get('/downloads/{download}/redownload', [LibraryController::class, 'redownload'])->name('library.redownload');
    Route::get('/library/{purchase}/invoice', [LibraryController::class, 'invoice'])->name('library.invoice');
    Route::get('/library/{purchase}/receipt', [LibraryController::class, 'receipt'])->name('library.receipt');
});

/*
|--------------------------------------------------------------------------
| Routes artiste
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Artist\DashboardController;

Route::middleware(['auth', 'role:artist'])->prefix('artist')->name('artist.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Revenus et paiements
    Route::get('/revenue', [App\Http\Controllers\Artist\RevenueController::class, 'index'])->name('revenue.index');
    Route::get('/revenue/{payout}', [App\Http\Controllers\Artist\RevenueController::class, 'show'])->name('revenue.show');
    Route::get('/revenue/{payout}/receipt', [App\Http\Controllers\Artist\RevenueController::class, 'downloadReceipt'])->name('revenue.download-receipt');
});

/*
|--------------------------------------------------------------------------
| Routes admin
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Admin\ArtistController as AdminArtistController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\WorkController as AdminWorkController;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Gestion des artistes
    Route::get('/artists', [AdminArtistController::class, 'index'])->name('artists.index');
    Route::get('/artists/{artist}', [AdminArtistController::class, 'show'])->name('artists.show');
    Route::post('/artists/{artist}/approve', [AdminArtistController::class, 'approve'])->name('artists.approve');
    Route::post('/artists/{artist}/reject', [AdminArtistController::class, 'reject'])->name('artists.reject');
    Route::post('/artists/{artist}/suspend', [AdminArtistController::class, 'suspend'])->name('artists.suspend');
    Route::post('/artists/{artist}/reactivate', [AdminArtistController::class, 'reactivate'])->name('artists.reactivate');
    Route::post('/artists/{artist}/commission', [AdminArtistController::class, 'updateCommission'])->name('artists.commission');

    // Gestion des œuvres
    Route::get('/works', [AdminWorkController::class, 'index'])->name('works.index');
    Route::get('/works/{work}', [AdminWorkController::class, 'show'])->name('works.show');
    Route::post('/works/{work}/publish', [AdminWorkController::class, 'publish'])->name('works.publish');
    Route::post('/works/{work}/suspend', [AdminWorkController::class, 'suspend'])->name('works.suspend');
    Route::post('/works/{work}/reactivate', [AdminWorkController::class, 'reactivate'])->name('works.reactivate');
    Route::post('/works/{work}/price', [AdminWorkController::class, 'updatePrice'])->name('works.price');
    Route::delete('/works/{work}', [AdminWorkController::class, 'delete'])->name('works.delete');

    // Gestion des transactions
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::post('/transactions/{transaction}/refund', [TransactionController::class, 'refund'])->name('transactions.refund');
    Route::patch('/transactions/{transaction}/complete', [TransactionController::class, 'markAsCompleted'])->name('transactions.mark-completed');
    Route::patch('/transactions/{transaction}/fail', [TransactionController::class, 'markAsFailed'])->name('transactions.mark-failed');
    Route::post('/transactions/{transaction}/retry', [TransactionController::class, 'retryPayment'])->name('transactions.retry');
});

/*
|--------------------------------------------------------------------------
| Webhooks (à implémenter)
|--------------------------------------------------------------------------
*/

// Webhooks de paiement seront ajoutés ici
