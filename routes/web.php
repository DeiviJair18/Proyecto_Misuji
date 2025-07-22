<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\AuctionController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\MiCoinsTransactionController;
use App\Models\Sale;
use App\Models\User;
use App\Models\MiCoinsTransaction;
use App\Models\Auction;
use Carbon\Carbon;

Route::get('/', [WelcomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

    //Route::resource('productos', ProductController::class);

    // Redirección para usuarios normales que intenten acceder al dashboard
    Route::get('dashboard', function () {
        return redirect()->route('home');
    })->name('dashboard');

});

Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    Route::get('subastas', [AuctionController::class, 'index'])->name('subastas');

    Route::get('usuarios', function () {
        $users = \App\Models\User::orderBy('id')->get();
        return Inertia::render('Usuario/Index', [
            'users' => $users
        ]);
    })->name('usuarios');
    Route::resource('productos', ProductController::class);

    // Rutas de ventas
    Route::get('ventas/statistics', [SalesController::class, 'statistics'])->name('ventas.statistics');
    Route::get('ventas', [SalesController::class, 'index'])->name('ventas.index');
    Route::get('ventas/create', [SalesController::class, 'create'])->name('ventas.create');
    Route::post('ventas', [SalesController::class, 'store'])->name('ventas.store');
    Route::get('ventas/{sale}', [SalesController::class, 'show'])->name('ventas.show');
    Route::get('ventas/{sale}/edit', [SalesController::class, 'edit'])->name('ventas.edit');
    Route::put('ventas/{sale}', [\App\Http\Controllers\SalesController::class, 'update'])->name('ventas.update');
    Route::delete('ventas/{sale}', [\App\Http\Controllers\SalesController::class, 'destroy'])->name('ventas.destroy');

    Route::prefix('micoins')->name('micoins.')->group(function () {
        Route::get('/', function () {
            $totalTransactions = \App\Models\MiCoinsTransaction::count();
            $totalPositive = \App\Models\MiCoinsTransaction::where('amount', '>', 0)->sum('amount');
            $totalNegative = abs(\App\Models\MiCoinsTransaction::where('amount', '<', 0)->sum('amount'));
            $netBalance = $totalPositive - $totalNegative;
            
            $users = \App\Models\User::select(['id', 'name', 'email'])->get()->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => trim(preg_replace('/\s+/', ' ', $user->name)),
                    'email' => $user->email,
                ];
            });

            return Inertia::render('MiCoins/Index', [
                    'stats' => [
                        'totalTransactions' => $totalTransactions,
                        'totalPositive' => $totalPositive,
                        'totalNegative' => $totalNegative,
                        'netBalance' => $netBalance,
                    ],
                    'users' => $users,
                ]);
        })->name('index');

        Route::post('transactions', [\App\Http\Controllers\MiCoinsTransactionController::class, 'store'])->name('transactions.store');
        Route::get('transactions', [\App\Http\Controllers\MiCoinsTransactionController::class, 'index'])->name('transactions.index');
        Route::get('transactions/statistics', [\App\Http\Controllers\MiCoinsTransactionController::class, 'statistics'])->name('transactions.statistics');
        Route::get('transactions/user/{user}', [\App\Http\Controllers\MiCoinsTransactionController::class, 'userTransactions'])->name('transactions.user');
    });

    Route::resource('roles', RoleController::class);
    Route::resource('permissions', PermissionController::class);
    Route::resource('categories', \App\Http\Controllers\CategoryController::class);
    Route::resource('tags', \App\Http\Controllers\TagController::class);
    Route::resource('users', \App\Http\Controllers\UserController::class)->only(['index', 'show', 'update']);
    Route::post('users/{user}/assign-role', [\App\Http\Controllers\UserController::class, 'assignRole'])->name('users.assign-role');
    Route::delete('users/{user}/remove-role', [\App\Http\Controllers\UserController::class, 'removeRole'])->name('users.remove-role');
    Route::put('users/{user}/sync-roles', [\App\Http\Controllers\UserController::class, 'syncRoles'])->name('users.sync-roles');
    Route::resource('auctions', \App\Http\Controllers\AuctionController::class);
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
