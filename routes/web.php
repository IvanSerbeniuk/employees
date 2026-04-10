<?php
use App\Http\Controllers\EmployeeController;

Route::get('/', function () {
    return redirect()->route('admin.login');
});

// АДМИН-ПАНЕЛЬ
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [EmployeeController::class, 'showLogin'])->name('login');
    Route::post('/login', [EmployeeController::class, 'login']);
    Route::post('/logout', [EmployeeController::class, 'logout'])->name('logout');

    Route::middleware('admin.auth')->group(function () {
        Route::resource('employees', EmployeeController::class)->except(['show']);
        Route::post('employees/bulk-delete', [EmployeeController::class, 'bulkDelete'])->name('employees.bulk-delete');
        Route::get('employees/export', [EmployeeController::class, 'export'])->name('employees.export');
        Route::post('employees/import', [EmployeeController::class, 'import'])->name('employees.import');
    });
});
