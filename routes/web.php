<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/realtime-demo', function () {
    return view('realtime-demo');
})->name('realtime.demo');

Route::get('/stock-prices', function () {
    return view('stock-prices-demo');
})->name('stock.prices');

Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->isBroker()) {
        return redirect()->route('broker.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Broker Dashboard
Route::get('/broker/dashboard', function () {
    return view('broker.dashboard');
})->middleware(['auth', 'verified'])->name('broker.dashboard');

// Broker Routes
Route::middleware(['auth', 'verified', 'role:broker'])->prefix('broker')->name('broker.')->group(function () {
    Route::get('/clients', function () {
        return view('broker.clients', ['title' => 'Client Management']);
    })->name('clients.index');

    Route::get('/orders', function () {
        return view('broker.orders', ['title' => 'Order Management']);
    })->name('orders.index');

    Route::get('/messages', function () {
        return view('broker.messages', ['title' => 'Messages']);
    })->name('messages.index');

    Route::get('/reports', function () {
        return view('broker.reports', ['title' => 'Reports']);
    })->name('reports.index');

    Route::get('/market-data', function () {
        return view('broker.market-data', ['title' => 'Market Data']);
    })->name('market.data');

    Route::get('/profile', function () {
        return view('broker.profile', ['title' => 'Profile']);
    })->name('profile.edit');

    Route::get('/settings', function () {
        return view('broker.settings', ['title' => 'Settings']);
    })->name('settings.index');

    Route::get('/help', function () {
        return view('broker.help', ['title' => 'Help & Support']);
    })->name('help.index');
});

// Admin Dashboard
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'verified', 'role:admin'])->name('admin.dashboard');

// Admin Routes
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', function () {
        return view('admin.users', ['title' => 'User Management']);
    })->name('users');

    Route::get('/kyc', function () {
        return view('admin.kyc', ['title' => 'KYC Management']);
    })->name('kyc');

    Route::get('/reports', function () {
        return view('admin.reports', ['title' => 'System Reports']);
    })->name('reports');

    Route::get('/settings', function () {
        return view('admin.settings', ['title' => 'System Settings']);
    })->name('settings');
});

// Placeholder routes for navigation
Route::middleware(['auth', 'verified'])->group(function () {
    // Market Data
    Route::get('/market-data', function () {
        return view('market.data', ['title' => 'Market Data']);
    })->name('market.data');

    // Brokers
    Route::get('/brokers', function () {
        return view('brokers.index', ['title' => 'Brokers']);
    })->name('brokers.index');

    // Portfolio
    Route::get('/portfolio', function () {
        return view('portfolio.index', ['title' => 'My Portfolio']);
    })->name('portfolio.index');

    // Learn
    Route::get('/learn', function () {
        return view('learn.index', ['title' => 'Learn']);
    })->name('learn.index');

    // Settings
    Route::get('/settings', function () {
        return view('settings.index', ['title' => 'Settings']);
    })->name('settings.index');

    // Help
    Route::get('/help', function () {
        return view('help.index', ['title' => 'Help & Support']);
    })->name('help.index');

    // Notifications
    Route::get('/notifications', function () {
        return view('notifications.index', ['title' => 'Notifications']);
    })->name('notifications.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
