<?php

use App\Http\Controllers\AIDuplicateController;
use App\Http\Controllers\AiAssistantController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\InterventionController;
use App\Http\Controllers\MasterListController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\SystemLogController;
use App\Http\Controllers\NotificationController;

/*
|--------------------------------------------------------------------------
| Root Redirect
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('dashboard'));

/*
|--------------------------------------------------------------------------
| Auth Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // ── AI Duplicate Detection ────────────────────────
    Route::prefix('ai-duplicates')->name('ai-duplicates.')
        ->group(function () {
            Route::get('/',
                [AIDuplicateController::class, 'index'])
                ->name('index');
            Route::patch('/{log}/resolve',
                [AIDuplicateController::class, 'resolve'])
                ->name('resolve');
            Route::delete('/{log}/confirm',
                [AIDuplicateController::class, 'confirmDuplicate'])
                ->name('confirm');
        });

    // ── AI Assistant (Gemini) ─────────────────────────
    Route::prefix('ai-assistant')->name('ai-assistant.')
        ->group(function () {
            Route::get('/',
                [AiAssistantController::class, 'index'])
                ->name('index');
            Route::post('/chat',
                [AiAssistantController::class, 'chat'])
                ->name('chat');
        });

    /*
    |--------------------------------------------------------------------------
    | Dashboards
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/admin/dashboard', function () {
        return redirect()->route('dashboard');
    })->name('admin.dashboard');

    Route::get('/staff/dashboard', function () {
        return redirect()->route('dashboard');
    })->name('staff.dashboard');

    /*
    |--------------------------------------------------------------------------
    | Farmers
    |--------------------------------------------------------------------------
    */
    Route::resource('farmers', FarmerController::class);

    Route::patch(
        '/farmers/{farmer}/resolve-duplicate',
        [FarmerController::class, 'resolveDuplicate']
    )->name('farmers.resolve-duplicate');

    /*
    |--------------------------------------------------------------------------
    | Interventions
    |--------------------------------------------------------------------------
    */
    Route::resource('interventions', InterventionController::class);

    /*
    |--------------------------------------------------------------------------
    | Master Lists
    |--------------------------------------------------------------------------
    */
    // Gidala sa unahan para dili ma-404 sa resource routing
    Route::get(
        '/master-lists/sample',
        [MasterListController::class, 'sampleCSV']
    )->name('master-lists.sample');

    Route::resource('master-lists', MasterListController::class)
        ->except(['edit', 'update']);

    /*
    |--------------------------------------------------------------------------
    | Reports
    |--------------------------------------------------------------------------
    */
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/reports/farmers/preview', [ReportController::class, 'previewFarmers'])
        ->name('reports.farmers.preview');

    Route::get('/reports/farmers/pdf', [ReportController::class, 'exportFarmersPdf'])
        ->name('reports.farmers.pdf');

    Route::get('/reports/interventions/preview', [ReportController::class, 'previewInterventions'])
        ->name('reports.interventions.preview');

    Route::get('/reports/interventions/pdf', [ReportController::class, 'exportInterventionsPdf'])
        ->name('reports.interventions.pdf');

    // ── Notifications ────────────────────────────────
    Route::prefix('notifications')->name('notifications.')
        ->group(function () {

            Route::get('/',
                [NotificationController::class, 'index'])
                ->name('index');

            Route::post('/mark-all-read',
                [NotificationController::class, 'markAllRead'])
                ->name('mark-all-read');

            Route::get('/{notification}/read',
                [NotificationController::class, 'markRead'])
                ->name('read');

            Route::delete('/{notification}',
                [NotificationController::class, 'destroy'])
                ->name('destroy');

            // Admin only — send manual notification
            Route::middleware('role:admin')->group(function () {
                Route::get('/create',
                    [NotificationController::class, 'create'])
                    ->name('create');
                Route::post('/',
                    [NotificationController::class, 'store'])
                    ->name('store');
            });

        });

    /*
    |--------------------------------------------------------------------------
    | Accounts (Admin Only)
    |--------------------------------------------------------------------------
    */
    Route::resource('accounts', AccountController::class)
        ->middleware('role:admin');

    /*
    |--------------------------------------------------------------------------
    | System Logs (Admin Only)
    |--------------------------------------------------------------------------
    */
    Route::get('/system-logs', [SystemLogController::class, 'index'])
        ->name('system-logs.index')
        ->middleware('role:admin');

    Route::post('/system-logs/prune', [SystemLogController::class, 'prune'])
        ->name('system-logs.prune')
        ->middleware('role:admin');
    
    // ── Email Preview (remove in production) ──────────
    Route::get('/email-preview/duplicate', function () {
        $farmer = \App\Models\Farmer::first();
        return new \App\Mail\DuplicateDetectedMail(
            $farmer,
            'Same name and barangay as existing record',
            'high'
        );
    })->middleware('auth');

    Route::get('/email-preview/masterlist', function () {
        $masterList = \App\Models\MasterList::first();
        return new \App\Mail\MasterListSyncedMail(
            $masterList, 58, 3
        );
    })->middleware('auth');

    Route::get('/email-preview/intervention', function () {
        $intervention = \App\Models\Intervention::with(
            'farmer.barangay', 'agency'
        )->first();
        return new \App\Mail\InterventionAddedMail($intervention);
    })->middleware('auth');

    Route::get('/email-preview/general', function () {
        return new \App\Mail\GeneralNotificationMail(
            'System Maintenance Tonight',
            'The system will be under maintenance from 10PM to 12AM.'
        );
    })->middleware('auth');
});

require __DIR__ . '/auth.php';
