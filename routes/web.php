<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DivisionController as AdminDivisionController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\AssignmentController as AdminAssignmentController;
use App\Http\Controllers\KepalaDivisi\AssignmentController as KepalaDivisiAssignmentController;
use App\Http\Controllers\KepalaDivisi\DashboardController as KepalaDivisiDashboardController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Staff\AssignmentController as StaffAssignmentController;
use App\Http\Controllers\Viewer\DashboardController as ViewerDashboardController;
use App\Http\Controllers\ReportController;  
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');

    } elseif ($user->isKepalaDivisi()) {
        return redirect()->route('kepala_divisi.dashboard');

    } elseif ($user->isStaff()) {
        return redirect()->route('staff.dashboard');

    } elseif ($user->isViewer()) {
        return redirect()->route('viewer.dashboard');
    }

    return redirect()->route('login');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rute admin dengan middleware admin
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    
    // Rute CRUD Divisi
    Route::prefix('divisions')->group(function () {
        Route::get('/', [AdminDivisionController::class, 'index'])->name('admin.divisions.index');
        Route::get('/create', [AdminDivisionController::class, 'create'])->name('admin.divisions.create');
        Route::post('/', [AdminDivisionController::class, 'store'])->name('admin.divisions.store');
        Route::get('/{division}/edit', [AdminDivisionController::class, 'edit'])->name('admin.divisions.edit');
        Route::put('/{division}', [AdminDivisionController::class, 'update'])->name('admin.divisions.update');
        Route::delete('/{division}', [AdminDivisionController::class, 'destroy'])->name('admin.divisions.destroy');
    });
    
    // Rute CRUD User
    Route::prefix('users')->group(function () {
        Route::get('/', [AdminUserController::class, 'index'])->name('admin.users.index');
        Route::get('/create', [AdminUserController::class, 'create'])->name('admin.users.create');
        Route::post('/', [AdminUserController::class, 'store'])->name('admin.users.store');
        Route::get('/{user}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
        Route::delete('/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
    });
    
    // Rute CRUD Assignments
    Route::prefix('assignments')->group(function () {
        Route::get('/', [AdminAssignmentController::class, 'index'])->name('admin.assignments.index');
        Route::get('/create', [AdminAssignmentController::class, 'create'])->name('admin.assignments.create');
        Route::post('/', [AdminAssignmentController::class, 'store'])->name('admin.assignments.store');
        Route::get('/{assignment}', [AdminAssignmentController::class, 'show'])->name('admin.assignments.show');
        Route::get('/{assignment}/edit', [AdminAssignmentController::class, 'edit'])->name('admin.assignments.edit');
        Route::put('/{assignment}', [AdminAssignmentController::class, 'update'])->name('admin.assignments.update');
        Route::delete('/{assignment}', [AdminAssignmentController::class, 'destroy'])->name('admin.assignments.destroy');
        
        // Rute khusus untuk status dan output
        Route::post('/{assignment}/status', [AdminAssignmentController::class, 'updateStatus'])->name('admin.assignments.update-status');
        Route::post('/{assignment}/output', [AdminAssignmentController::class, 'storeOutput'])->name('admin.assignments.store-output');
        Route::delete('/output/{output}', [AdminAssignmentController::class, 'deleteOutput'])->name('admin.assignments.delete-output');
    });
});


// Rute Kepala Divisi
Route::middleware(['auth', 'kepala_divisi'])->prefix('kepala-divisi')->group(function () {

    Route::get('/dashboard', [KepalaDivisiDashboardController::class, 'index'])
        ->name('kepala_divisi.dashboard');

    Route::get('/assignments', [KepalaDivisiAssignmentController::class, 'index'])
        ->name('kepala_divisi.assignments.index');

    Route::get('/assignments/create', [KepalaDivisiAssignmentController::class, 'create'])
    ->name('kepala_divisi.assignments.create');

    Route::get('/assignments/{assignment}', [KepalaDivisiAssignmentController::class, 'show'])
    ->name('kepala_divisi.assignments.show');

    Route::get('/assignments/{assignment}/edit', [KepalaDivisiAssignmentController::class, 'edit'])
    ->name('kepala_divisi.assignments.edit');

    Route::put('/assignments/{assignment}', [KepalaDivisiAssignmentController::class, 'update'])
    ->name('kepala_divisi.assignments.update');

    Route::delete('/assignments/{assignment}', [KepalaDivisiAssignmentController::class, 'destroy'])
    ->name('kepala_divisi.assignments.destroy');

    Route::post('/assignments', [KepalaDivisiAssignmentController::class, 'store'])
    ->name('kepala_divisi.assignments.store');

    Route::patch(
    '/assignments/{assignment}/status',
    [KepalaDivisiAssignmentController::class, 'updateStatus']
)->name('kepala_divisi.assignments.update-status');

});


// Rute staff dengan middleware staff
Route::middleware(['auth', 'staff'])->prefix('staff')->group(function () {
    Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('staff.dashboard');
    // Rute Tugas Saya untuk Staff
    Route::prefix('assignments')->group(function () {
    Route::get('/', [StaffAssignmentController::class, 'index'])->name('staff.assignments.index');
    Route::get('/{assignment}', [StaffAssignmentController::class, 'show'])->name('staff.assignments.show');
    Route::post('/{assignment}/output', [StaffAssignmentController::class, 'storeOutput'])->name('staff.assignments.store-output');
    Route::delete('/{assignment}/output/{output}', [StaffAssignmentController::class, 'deleteOutput'])->name('staff.assignments.delete-output');
    Route::patch('/{assignment}/status', [StaffAssignmentController::class, 'updateStatus'])
        ->name('staff.assignments.update-status');
});
});

// Rute viewer dengan middleware viewer
Route::middleware(['auth', 'viewer'])->prefix('viewer')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Viewer\DashboardController::class, 'index'])->name('viewer.dashboard');
    // Nanti kita tambahkan rute viewer lainnya di sini
});

// Rute profile (dari Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route untuk laporan (bisa diakses admin dan viewer)
Route::middleware(['auth'])->group(function () {
    Route::prefix('reports')->group(function () {
        Route::get('/', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
        Route::get('/assignments-by-period', [\App\Http\Controllers\ReportController::class, 'assignmentsByPeriod'])->name('reports.assignments-by-period');
        Route::get('/assignments-by-division', [\App\Http\Controllers\ReportController::class, 'assignmentsByDivision'])->name('reports.assignments-by-division');
        Route::get('/staff-performance', [\App\Http\Controllers\ReportController::class, 'staffPerformance'])->name('reports.staff-performance');
        Route::get('/overdue-assignments', [\App\Http\Controllers\ReportController::class, 'overdueAssignments'])->name('reports.overdue-assignments');
        Route::get('/completed-assignments', [\App\Http\Controllers\ReportController::class, 'completedAssignments'])->name('reports.completed-assignments');
    });
});

require __DIR__.'/auth.php';