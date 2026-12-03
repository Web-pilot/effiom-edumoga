
<?php

use App\Http\Controllers\Admin\BirthRecordController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DeathRecordController;
use App\Http\Controllers\Admin\FamilyTreeController;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicAboutController;
use App\Http\Controllers\PublicContactController;
use App\Http\Controllers\PublicFamilyController;
use App\Http\Controllers\PublicHistoryController;
use App\Http\Controllers\PublicHomeController;
use App\Http\Controllers\PublicNewsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PersonController;
use App\Http\Controllers\Admin\ClanController;
use App\Http\Controllers\Admin\FamilyController;

// Public homepage
Route::get('/test-deployment', function () {
    return 'Effiom Edumoga Laravel is working!';
});

Route::get('/simple-test', function () {
    return response('Laravel HTTP routing works!', 200)
        ->header('Content-Type', 'text/plain');
});

Route::get('/laravel-test', function () {
    return response()->json([
        'laravel' => app()->version(),
        'environment' => app()->environment(),
        'app_key_set' => !empty(config('app.key')),
        'database' => config('database.default'),
    ]);
});

Route::get('/', [PublicHomeController::class, 'index'])
    ->name('public.home');

Route::get('/about', [PublicAboutController::class, 'index'])
    ->name('public.about');

Route::get('/families', [PublicFamilyController::class, 'index'])
    ->name('public.families.index');

    Route::get('/contact', [PublicContactController::class, 'index'])
    ->name('public.contact');

Route::post('/contact', [PublicContactController::class, 'store'])
    ->name('public.contact.store');

// Normal user dashboard
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/news', [PublicNewsController::class, 'index'])
    ->name('public.news.index');

    Route::get('/news/{slug}', [PublicNewsController::class, 'show'])
    ->name('public.news.show');

    Route::get('/history', [PublicHistoryController::class, 'index'])
    ->name('public.histories.index');

    Route::get('/history/{slug}', [PublicHistoryController::class, 'show'])
    ->name('public.histories.show');

    
});

/// Admin dashboard and management routes
Route::middleware(['auth', 'verified', 'role:super_admin,admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
       Route::get('/dashboard', function () {

    return view('admin.dashboard', [
        'totalPeople' => \App\Models\Person::count(),
        'totalFamilies' => \App\Models\Family::count(),
        'totalClans' => \App\Models\Clan::count(),
        'totalGroups' => \App\Models\VillageGroup::count(),
        'totalBirths' => \App\Models\BirthRecord::count(),
        'totalDeaths' => \App\Models\DeathRecord::count(),

        'unreadMessages' => \App\Models\ContactMessage::where('is_read', false)->count(),

    'recentPeople' => \App\Models\Person::with('family')
        ->latest()
        ->take(5)
        ->get(),

    'recentNews' => \App\Models\News::where('status', 'published')
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->latest('published_at')
        ->take(5)
        ->get(),
    ]);

        // Contact messages
   

})->name('dashboard');

  Route::get('/family-tree', [FamilyTreeController::class, 'index'])
    ->name('family-tree.index');

    Route::get('/family-tree/{person}', [FamilyTreeController::class, 'show'])
    ->name('family-tree.show');

        // People management
        Route::resource('people', PersonController::class);
        // Clan management
        Route::resource('clans', ClanController::class);
        Route::resource('families', FamilyController::class);
        Route::resource('birth-records', BirthRecordController::class);
        Route::resource('death-records', DeathRecordController::class);
        Route::resource('news', NewsController::class);
        Route::resource('histories', HistoryController::class);
        Route::resource('users', UserController::class)
    ->only(['index', 'edit', 'update']);

    Route::resource('contact-messages', ContactMessageController::class)
    ->only(['index', 'show', 'destroy']);
    });

require __DIR__.'/auth.php';
