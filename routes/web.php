<?php

use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\PertandinganController;
use App\Http\Controllers\KlasemenController;
use App\Models\News;
use App\Models\Team;
use App\Models\Pertandingan;
use App\Models\Klasemen;


Route::get('/', [HomeController::class, 'index']);
Route::get('/berita/{news}', [HomeController::class, 'show'])
    ->name('berita.show');

Route::get('/jadwal', [HomeController::class, 'jadwal']);
Route::get('/klasemen-public', [HomeController::class, 'klasemen']);
Route::get('/berita', [HomeController::class, 'berita'])
    ->name('berita.index.public');

Route::get('/dashboard', function () {

    $totalNews = News::count();
    $totalTeams = Team::count();
    $totalMatches = Pertandingan::count();
    $totalKlasemen = Klasemen::count();

    return view('dashboard', compact(
        'totalNews',
        'totalTeams',
        'totalMatches',
        'totalKlasemen'
    ));

})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::resource('news', NewsController::class);
    Route::resource('teams', TeamController::class);
    Route::resource('pertandingan', PertandinganController::class);
    Route::resource('klasemen', KlasemenController::class)
        ->parameters([
            'klasemen' => 'klasemen'
        ]);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
