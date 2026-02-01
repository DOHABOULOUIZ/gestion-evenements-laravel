<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EvenementController;
use App\Http\Controllers\ExpertController;
use App\Http\Controllers\AtelierController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\RechercheController;
use App\Http\Controllers\Auth\AuthController;


/*
|--------------------------------------------------------------------------
| Routes Evenement
|-------
-------------------------------------------------------------------
*/
Route::get('evenement', [EvenementController::class, 'index'])->name('evenement.index');
Route::get('evenement/create', [EvenementController::class, 'create'])->name('evenement.create');
Route::post('evenement', [EvenementController::class, 'store'])->name('evenement.store');
Route::get('evenement/{id}/edit', [EvenementController::class, 'edit'])->name('evenement.edit');
Route::put('evenement/{id}', [EvenementController::class, 'update'])->name('evenement.update');
Route::delete('evenement/{id}', [EvenementController::class, 'destroy'])->name('evenement.destroy');
Route::get('evenement/{id}/delete', [EvenementController::class, 'destroy']); // legacy link support

// Add admin endpoints to accept form submissions and handle GET
Route::prefix('admin')->group(function () {
    Route::get('evenement/create', [EvenementController::class, 'create'])
        ->name('admin.evenement.create');
});

// Admin routes for Experts (controllers expect admin paths)
Route::prefix('admin')->group(function () {
    Route::get('expert', [ExpertController::class, 'index'])->name('admin.expert.index');
    Route::get('expert/create', [ExpertController::class, 'create'])->name('admin.expert.create');
    Route::post('expert', [ExpertController::class, 'store'])->name('admin.expert.store');
    Route::get('expert/{id}/edit', [ExpertController::class, 'edit'])->name('admin.expert.edit');
    Route::put('expert/{id}', [ExpertController::class, 'update'])->name('admin.expert.update');
    Route::delete('expert/{id}', [ExpertController::class, 'destroy'])->name('admin.expert.destroy');
    Route::get('expert/{id}/delete', [ExpertController::class, 'destroy']); // legacy link support for delete button
});

// Admin routes for Atelier (add admin-prefixed endpoints to match views)
Route::prefix('admin')->group(function () {
    Route::get('atelier', [AtelierController::class, 'index'])->name('admin.atelier.index');
    Route::get('atelier/create', [AtelierController::class, 'create'])->name('admin.atelier.create');
    Route::post('atelier', [AtelierController::class, 'store'])->name('admin.atelier.store');
    Route::get('atelier/{id}/edit', [AtelierController::class, 'edit'])->name('admin.atelier.edit');
    Route::put('atelier/{id}', [AtelierController::class, 'update'])->name('admin.atelier.update');
    Route::delete('atelier/{id}', [AtelierController::class, 'destroy'])->name('admin.atelier.destroy');
    Route::get('atelier/{id}/delete', [AtelierController::class, 'destroy']); // legacy link support
});

/*
|--------------------------------------------------------------------------
| Routes Atelier
|--------------------------------------------------------------------------
*/
Route::get('atelier', [AtelierController::class, 'index'])->name('atelier.index');
Route::get('atelier/create', [AtelierController::class, 'create'])->name('atelier.create');
Route::post('atelier', [AtelierController::class, 'store'])->name('atelier.store');
Route::get('atelier/{id}/edit', [AtelierController::class, 'edit'])->name('atelier.edit');
Route::put('atelier/{id}', [AtelierController::class, 'update'])->name('atelier.update');
Route::delete('atelier/{id}', [AtelierController::class, 'destroy'])->name('atelier.destroy');
Route::get('atelier/{id}/delete', [AtelierController::class, 'destroy']); // legacy link support

/*
|--------------------------------------------------------------------------
| Routes Participant
|--------------------------------------------------------------------------
*/
Route::get('participant', [ParticipantController::class, 'index'])->name('participant.index');
Route::get('participant/create', [ParticipantController::class, 'create'])->name('participant.create');
Route::post('participant', [ParticipantController::class, 'store'])->name('participant.store');
Route::get('participant/{id}/edit', [ParticipantController::class, 'edit'])->name('participant.edit');
Route::put('participant/{id}', [ParticipantController::class, 'update'])->name('participant.update');
Route::delete('participant/{id}', [ParticipantController::class, 'destroy'])->name('participant.destroy');
Route::get('participant/{id}/delete', [ParticipantController::class, 'destroy']); // legacy link support

// Admin prefixed Participant routes (match views using admin/participant/...)
Route::prefix('admin')->group(function () {
    Route::get('participant', [ParticipantController::class, 'index'])->name('admin.participant.index');
    Route::get('participant/create', [ParticipantController::class, 'create'])->name('admin.participant.create');
    Route::post('participant', [ParticipantController::class, 'store'])->name('admin.participant.store');
    Route::get('participant/{id}/edit', [ParticipantController::class, 'edit'])->name('admin.participant.edit');
    Route::put('participant/{id}', [ParticipantController::class, 'update'])->name('admin.participant.update');
    Route::delete('participant/{id}', [ParticipantController::class, 'destroy'])->name('admin.participant.destroy');
    Route::get('participant/{id}/delete', [ParticipantController::class, 'destroy']); // legacy link support
});

/*
|--------------------------------------------------------------------------
| Routes Inscription
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {

    Route::get('inscription', [InscriptionController::class, 'index'])
        ->name('inscription.index');

    Route::get('inscription/create', [InscriptionController::class, 'create'])
        ->name('inscription.create');

    Route::post('inscription', [InscriptionController::class, 'store'])
        ->name('inscription.store');

    Route::get('inscription/{id}/delete', [InscriptionController::class, 'destroy'])
        ->name('inscription.destroy');
});

/*
|--------------------------------------------------------------------------
| Routes Recherche
|--------------------------------------------------------------------------
*/
Route::get('/recherche/evenements', [RechercheController::class, 'indexEvent'])->name('recherche.evenements');
Route::get('/evenements/search', [RechercheController::class, 'searchEvent'])->name('search.evenements');
Route::get('/recherche/participants', [RechercheController::class, 'indexPart'])->name('recherche.participants');
Route::get('/participants/search', [RechercheController::class, 'searchPart'])->name('search.participants');

/*
|--------------------------------------------------------------------------
| Route par défaut (page d'accueil)
|--------------------------------------------------------------------------
*/
Route::get('/', function() {
    return redirect()->route('evenement.index');
});

// Debug route to inspect basic info (remove in production)
Route::get('/debug-info', function() {
    return response()->json([
        'app_debug' => env('APP_DEBUG'),
        'php_version' => phpversion(),
    ]);
});

// Fallback route to avoid blank responses when no route matches
Route::fallback(function() {
    $links = [
        'Accueil' => route_exists('evenement.index') ? route('evenement.index') : url('/'),
    ];

    // Add "create" link if route exists
    if (Route::has('evenement.create')) {
        $links['Créer un événement'] = route('evenement.create');
    }

    $html = '<h1>Aucune route trouvée</h1><p>Vérifiez les erreurs (voir <a href="/debug-info">/debug-info</a>).</p><ul>';
    foreach ($links as $label => $href) {
        $html .= '<li><a href="' . e($href) . '">' . e($label) . '</a></li>';
    }
    $html .= '</ul>';

    return response($html, 404);
});

// tiny helper used above to avoid calling route() when name missing
if (! function_exists('route_exists')) {
    function route_exists(string $name): bool {
        return \Illuminate\Support\Facades\Route::has($name);
    }
}

Route::get('login', [AuthController::class, 'index'])->name('login');
Route::post('post-login', [AuthController::class, 'postLogin'])->name('login.post');
Route::get('registration', [AuthController::class, 'registration'])->name('register');
Route::post('post-registration', [AuthController::class, 'postRegistration'])->name('register.post');
Route::get('dashboard', [AuthController::class, 'dashboard']);
Route::get('logout', [AuthController::class, 'logout'])->name('logout');
