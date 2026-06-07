<?php
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoyageController;
use App\Http\Controllers\LieuController;
use App\Http\Controllers\ActiviteController;
use App\Http\Controllers\ProgrammeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminLieuController;
use App\Http\Controllers\Admin\AdminActiviteController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\PageController;

// ===== PUBLIC =====
Route::get('/', function () {
    return view('landing-page');
})->name('home');

Route::get('/blog',    [PageController::class, 'blog'])->name('blog');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact',[PageController::class, 'contactSend'])->name('contact.send');

// Language Switcher
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['ar', 'fr'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

// Community (public viewing)
Route::get('/inspirations',           [CommunityController::class, 'index'])->name('community.index');
Route::get('/inspirations/{voyage}',  [CommunityController::class, 'show'])->name('community.show');
Route::post('/voyages/{voyage}/comments', [\App\Http\Controllers\CommentController::class, 'store'])->name('comments.store');

// ===== AUTH (Breeze handles these automatically) =====
require __DIR__.'/auth.php';

// ===== USER (must be logged in) =====
Route::middleware(['auth'])->group(function () {

    // Legacy dashboard redirect
    Route::get('/dashboard', function () {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.dashboard');
    })->name('dashboard');

    // User Dashboard
    Route::get('/my-dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');

    // Voyage
    Route::get('/voyage/create',        [VoyageController::class, 'create'])->name('voyage.create');
    Route::post('/voyage',              [VoyageController::class, 'store'])->name('voyage.store');
    Route::get('/voyage/{voyage}',      [VoyageController::class, 'show'])->name('voyage.show');
    Route::delete('/voyage/{voyage}',   [VoyageController::class, 'destroy'])->name('voyage.destroy');
    Route::get('/mes-voyages',          [VoyageController::class, 'index'])->name('voyage.index');

    // Programme de visite
    Route::get('/voyage/{voyage}/programme',            [ProgrammeController::class, 'show'])->name('programme.show');
    Route::post('/voyage/{voyage}/programme/generer',   [ProgrammeController::class, 'generer'])->name('programme.generer');
    Route::post('/programme/modifier-lieu',             [ProgrammeController::class, 'modifierLieu'])->name('programme.modifierLieu');
    Route::delete('/programme/supprimer-lieu',          [ProgrammeController::class, 'supprimerLieu'])->name('programme.supprimerLieu');
    Route::post('/programme/ajouter-lieu',              [ProgrammeController::class, 'ajouterLieu'])->name('programme.ajouterLieu');

    // Community sharing
    Route::post('/voyage/{voyage}/share', [CommunityController::class, 'share'])->name('voyage.share');

    // Lieux
    Route::get('/lieux',                [LieuController::class, 'index'])->name('lieux.index');
    Route::get('/lieux/{lieu}',         [LieuController::class, 'show'])->name('lieux.show');

    // Activites
    Route::get('/activites',            [ActiviteController::class, 'index'])->name('activites.index');
    Route::get('/activites/{activite}', [ActiviteController::class, 'show'])->name('activites.show');

    // Notifications
    Route::get('/notifications',                        [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/lire',             [NotificationController::class, 'marquerLue'])->name('notifications.lire');

    // Profile
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== ADMIN (must be logged in AND be admin) =====
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard',    [AdminController::class, 'dashboard'])->name('dashboard');

    // Lieux CRUD
    Route::get('/lieux',                [AdminLieuController::class, 'index'])->name('lieux.index');
    Route::get('/lieux/create',         [AdminLieuController::class, 'create'])->name('lieux.create');
    Route::post('/lieux',               [AdminLieuController::class, 'store'])->name('lieux.store');
    Route::get('/lieux/{lieu}/edit',    [AdminLieuController::class, 'edit'])->name('lieux.edit');
    Route::put('/lieux/{lieu}',         [AdminLieuController::class, 'update'])->name('lieux.update');
    Route::delete('/lieux/{lieu}',      [AdminLieuController::class, 'destroy'])->name('lieux.destroy');
    Route::patch('/lieux/{lieu}/toggle',[AdminLieuController::class, 'toggle'])->name('lieux.toggle');

    // Activites CRUD
    Route::get('/activites',                    [AdminActiviteController::class, 'index'])->name('activites.index');
    Route::get('/activites/create',             [AdminActiviteController::class, 'create'])->name('activites.create');
    Route::post('/activites',                   [AdminActiviteController::class, 'store'])->name('activites.store');
    Route::get('/activites/{activite}/edit',    [AdminActiviteController::class, 'edit'])->name('activites.edit');
    Route::put('/activites/{activite}',         [AdminActiviteController::class, 'update'])->name('activites.update');
    Route::delete('/activites/{activite}',      [AdminActiviteController::class, 'destroy'])->name('activites.destroy');

    // Users
    Route::get('/users',                [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/block', [AdminUserController::class, 'block'])->name('users.block');
});


Route::get('/test-mail', function () {
    Mail::raw('Hello Amina, SMTP is working!', function ($message) {
        $message->to('amina.get12jalouaja@gmail.com')
                ->subject('Laravel Test Email');
    });

    return 'Email sent!';
});



