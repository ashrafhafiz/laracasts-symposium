<?php

use App\Http\Controllers\ConferenceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TalkController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Laravel\Socialite\Socialite;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/auth/redirect', function () {
    return Socialite::driver('github')->redirect();
})->name('auth.redirect');

Route::get('/auth/callback', function () {
    $githubUser = Socialite::driver('github')->user();
    // dd($githubUser);
    $user = User::firstOrNew(['email' => $githubUser->email]);

    if (! $user->exists) {
        $user->password = Hash::make(Str::random(32));
    }

    $user->name = $githubUser->name;
    $user->github_id = $githubUser->id;
    $user->github_token = $githubUser->token;
    $user->github_refresh_token = $githubUser->refreshToken;
    // dd($user);
    $user->save();

    Auth::login($user);

    return redirect('/talks');
})->name('auth.callback');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Route::resource('talks', TalkController::class);
    Route::get('/talks/create', [TalkController::class, 'create'])->name('talks.create');
    Route::get('/talks', [TalkController::class, 'index'])->name('talks.index');
    Route::post('/talks', [TalkController::class, 'store'])->name('talks.store');
    Route::get('/talks/{talk}', [TalkController::class, 'show'])->name('talks.show');
    Route::get('/talks/{talk}/edit', [TalkController::class, 'edit'])->name('talks.edit');
    Route::put('/talks/{talk}', [TalkController::class, 'update'])->name('talks.update');
    Route::delete('/talks/{talk}', [TalkController::class, 'destroy'])->name('talks.destroy');

    Route::get('/conferences', [ConferenceController::class, 'index'])->name('conferences.index');
    Route::get('/conferences/{conference}', [ConferenceController::class, 'show'])->name('conferences.show');
    Route::post('/conferences/{conference}/favorite', [ConferenceController::class, 'favorite'])->name('conferences.favorite');
});

require __DIR__.'/auth.php';
