<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminInstrumentController;
use App\Http\Controllers\Admin\AdminPageContentController;
use App\Http\Controllers\Admin\AdminQuizQuestionController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BisniskuController;
use App\Http\Controllers\MiniGameController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/play', function () {
    if (Auth::check()) {
        return redirect()->route('menu');
    }

    return redirect('/?masuk=1');
})->name('play');

// Tautan lama: halaman masuk dan daftar sudah diganti pop-up di halaman depan.
foreach (['/login', '/register'] as $lama) {
    Route::get($lama, fn () => redirect('/?masuk=1'));
}

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.submit');

Route::middleware('guest')->group(function () {
    // Dikirim dari pop-up di halaman depan; tidak ada halaman /login tersendiri.
    // Satu sekolah bisa berbagi satu IP, jadi batasnya longgar; cukup untuk menahan tebak-tebakan kode kelas.
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:30,1')->name('login');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/menu', function () {
    return view('menu');
})->middleware(['auth', 'kelas.aktif'])->name('menu');

Route::middleware(['auth', 'kelas.aktif'])->group(function () {
    // Menu Utama Bisnisku
    Route::get('/bisnisku', [BisniskuController::class, 'index'])->name('bisnisku');
    
    Route::get('/bisnisku/hasil', [BisniskuController::class, 'hasil'])->name('bisnisku.hasil');

    // Sub-menu 1: Ide Bisnisku
    Route::get('/bisnisku/ide-bisnis', [BisniskuController::class, 'ideBisnis'])->name('bisnisku.ide-bisnis');
    Route::post('/bisnisku/ide-bisnis', [BisniskuController::class, 'submitIdeBisnis'])->name('bisnisku.ide-bisnis.submit');

    // Sub-menu 2: Rencana Keuangan
    Route::get('/bisnisku/rencana-keuangan', [BisniskuController::class, 'rencanaKeuangan'])->name('bisnisku.rencana-keuangan');
    Route::post('/bisnisku/rencana-keuangan/game', [BisniskuController::class, 'checkGameBelanja'])->name('bisnisku.rencana-keuangan.game');
    Route::post('/bisnisku/rencana-keuangan/hitung-modal', [BisniskuController::class, 'submitHitungModal'])->name('bisnisku.rencana-keuangan.hitung-modal');

    // Sub-menu 3: Pengembangan Bisnis
    Route::get('/bisnisku/pengembangan-bisnis', [BisniskuController::class, 'pengembanganBisnis'])->name('bisnisku.pengembangan-bisnis');
    Route::post('/bisnisku/pengembangan-bisnis/hitung-total', [BisniskuController::class, 'submitHitungTotalUsaha'])->name('bisnisku.pengembangan-bisnis.hitung-total');
    Route::post('/bisnisku/pengembangan-bisnis/tabungan', [BisniskuController::class, 'submitStudiKasusTabungan'])->name('bisnisku.pengembangan-bisnis.tabungan');
    Route::post('/bisnisku/pengembangan-bisnis/investasi', [BisniskuController::class, 'submitStudiKasusInvestasi'])->name('bisnisku.pengembangan-bisnis.investasi');

    Route::get('/petunjuk', function () {
        return view('petunjuk');
    })->name('petunjuk');

    Route::get('/minigame', [MiniGameController::class, 'index'])->name('minigame');
    
    // Level Selection & Management Dashboard (CRUD)
    Route::get('/minigame/editor', [MiniGameController::class, 'levelsIndex'])->name('minigame.editor');
    
    // Canvas Editor for Specific Level
    Route::get('/minigame/editor/{id}', [MiniGameController::class, 'editorCanvas'])->name('minigame.editor.canvas');
    
    // Level CRUD operations
    Route::post('/minigame/levels', [MiniGameController::class, 'storeLevel'])->name('minigame.levels.store');
    Route::post('/minigame/levels/{id}/info', [MiniGameController::class, 'updateLevelInfo'])->name('minigame.levels.updateInfo');
    Route::post('/minigame/levels/{id}/duplicate', [MiniGameController::class, 'duplicateLevel'])->name('minigame.levels.duplicate');
    Route::delete('/minigame/levels/{id}', [MiniGameController::class, 'deleteLevel'])->name('minigame.levels.delete');
    
    // Canvas Editor AJAX endpoints
    Route::post('/minigame/levels/save', [MiniGameController::class, 'saveLevel'])->name('minigame.levels.save');
    Route::get('/minigame/levels/{id}', [MiniGameController::class, 'loadLevel'])->name('minigame.levels.load');
    Route::post('/minigame/tilemaps/upload', [MiniGameController::class, 'uploadTilemap'])->name('minigame.tilemaps.upload');
    Route::post('/minigame/submit', [MiniGameController::class, 'submitScore'])->name('minigame.submit');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/quiz/start', [QuizController::class, 'start'])->name('quiz.start');
    Route::get('/quiz', [QuizController::class, 'show'])->name('quiz.show');
    Route::post('/quiz', [QuizController::class, 'answer'])->name('quiz.answer');
    Route::get('/quiz/result', [QuizController::class, 'result'])->name('quiz.result');
});

use App\Http\Controllers\Admin\AdminSchoolClassController;
use App\Http\Controllers\Admin\AdminSpendingItemController;
use App\Http\Controllers\Admin\AdminSubmissionController;

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Submissions & Progres Siswa
    Route::get('/submissions', [AdminSubmissionController::class, 'index'])->name('submissions.index');
    Route::get('/submissions/export-excel', [AdminSubmissionController::class, 'exportExcel'])->name('submissions.export-excel');
    Route::post('/submissions/{id}/delete', [AdminSubmissionController::class, 'destroy'])->name('submissions.destroy');

    // Kelola Barang Belanja Game
    Route::get('/spending-items', [AdminSpendingItemController::class, 'index'])->name('spending-items.index');
    Route::get('/spending-items/create', [AdminSpendingItemController::class, 'create'])->name('spending-items.create');
    Route::post('/spending-items', [AdminSpendingItemController::class, 'store'])->name('spending-items.store');
    Route::get('/spending-items/{id}/edit', [AdminSpendingItemController::class, 'edit'])->name('spending-items.edit');
    Route::post('/spending-items/{id}', [AdminSpendingItemController::class, 'update'])->name('spending-items.update');
    Route::post('/spending-items/{id}/delete', [AdminSpendingItemController::class, 'destroy'])->name('spending-items.destroy');

    // Kelas & Kode Masuk
    Route::get('/classes', [AdminSchoolClassController::class, 'index'])->name('classes.index');
    Route::get('/classes/create', [AdminSchoolClassController::class, 'create'])->name('classes.create');
    Route::post('/classes', [AdminSchoolClassController::class, 'store'])->name('classes.store');
    Route::get('/classes/{id}/edit', [AdminSchoolClassController::class, 'edit'])->name('classes.edit');
    Route::post('/classes/{id}', [AdminSchoolClassController::class, 'update'])->name('classes.update');
    Route::post('/classes/{id}/toggle', [AdminSchoolClassController::class, 'toggle'])->name('classes.toggle');
    Route::post('/classes/{id}/delete', [AdminSchoolClassController::class, 'destroy'])->name('classes.destroy');

    // Data Siswa
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users/{id}/reset-progress', [AdminUserController::class, 'resetProgress'])->name('users.reset-progress');
    Route::post('/users/{id}/delete', [AdminUserController::class, 'destroy'])->name('users.destroy');
});

Route::middleware(['auth', 'kelas.aktif'])->group(function () {

    Route::get('/page/{slug}', function (string $slug) {
        $allowed = [
            'asal-usul' => 'Asal Usul',
            'profil-seniman' => 'Profil Seniman',
            'alat-musik-oklik' => 'Alat Musik Oklik',
            'soal-evaluasi' => 'Soal Evaluasi',
            'tentang-media' => 'Tentang Media',
        ];

        abort_unless(array_key_exists($slug, $allowed), 404);

        $content = DB::table('page_contents')->where('slug', $slug)->first();
        $instruments = null;

        $assetVersioned = function (string $path): string {
            if (str_starts_with($path, 'data:') || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }

            if (str_starts_with($path, '/')) {
                return url($path);
            }

            $normalized = ltrim($path, '/');
            $full = public_path($normalized);
            $url = asset($normalized);

            if (file_exists($full)) {
                $url .= '?v='.filemtime($full).'-'.filesize($full);
            }

            return $url;
        };

        $oklikSettings = null;
        if ($slug === 'alat-musik-oklik') {
            $oklikSettings = [];
            $decoded = null;
            if (is_string($content?->body ?? null) && trim((string) $content->body) !== '') {
                $decodedTmp = json_decode((string) $content->body, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decodedTmp)) {
                    $decoded = $decodedTmp;
                }
            }
            if (is_array($decoded)) {
                $oklikSettings = [
                    'sim_audio_a' => is_string($decoded['sim_audio_a'] ?? null) ? $decoded['sim_audio_a'] : null,
                    'sim_audio_b' => is_string($decoded['sim_audio_b'] ?? null) ? $decoded['sim_audio_b'] : null,
                    'sim_audio_c' => is_string($decoded['sim_audio_c'] ?? null) ? $decoded['sim_audio_c'] : null,
                    'sim_demo' => is_string($decoded['sim_demo'] ?? null) ? $decoded['sim_demo'] : null,
                ];
            }

            $resolveAudio = function (string $name, string $modelPath): ?string {
                $base = pathinfo($modelPath, PATHINFO_FILENAME);
                $lower = strtolower($name.' '.$base);

                $candidates = [
                    "assets/{$base}.m4a",
                    'assets/'.strtolower($base).'.m4a',
                ];

                if (str_contains($lower, 'kerep')) {
                    $candidates[] = 'assets/Kerep.m4a';
                }
                if (str_contains($lower, 'arang')) {
                    $candidates[] = 'assets/Arang.m4a';
                }
                if (str_contains($lower, 'gedhug') || str_contains($lower, 'gedhuh')) {
                    $candidates[] = 'assets/Gedhug.m4a';
                    $candidates[] = 'assets/Demo gedhuh.m4a';
                }

                foreach ($candidates as $path) {
                    $full = public_path($path);
                    if (file_exists($full)) {
                        $url = asset($path);
                        return $url.'?v='.filemtime($full).'-'.filesize($full);
                    }
                }

                return null;
            };

            $instruments = DB::table('instrument_items')
                ->where('page_slug', $slug)
                ->orderBy('position')
                ->get()
                ->map(function ($row) use ($assetVersioned, $resolveAudio) {
                    $modelPath = is_string($row->model_path ?? null) ? trim($row->model_path) : '';
                    $normalizedModelPath = ltrim($modelPath, '/');
                    if (str_ends_with($normalizedModelPath, 'thur.glb')) {
                        $normalizedModelPath = 'assets/klur.glb';
                    }

                    $audioPath = is_string($row->audio_path ?? null) ? trim((string) $row->audio_path) : '';
                    $audioUrl = $audioPath !== '' ? $assetVersioned($audioPath) : $resolveAudio($row->name, $normalizedModelPath);

                    return [
                        'name' => $row->name,
                        'description' => $row->description,
                        'src' => $assetVersioned($normalizedModelPath),
                        'audio' => $audioUrl,
                    ];
                })
                ->values();
        }

        return view('page', [
            'slug' => $slug,
            'title' => $content?->title ?? $allowed[$slug],
            'body' => $content?->body,
            'instruments' => $instruments,
            'oklikSettings' => $oklikSettings,
        ]);
    })->name('page');
});
