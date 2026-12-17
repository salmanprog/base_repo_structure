<?php

use App\Http\Controllers\Admin\Blog\BlogCategoryController;
use App\Http\Controllers\Admin\Blog\BlogPostController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\Ecommerce\ProductCategoryController;
use App\Http\Controllers\Admin\Ecommerce\ProductController;
use App\Http\Controllers\Admin\Order\OrderController;
use App\Http\Controllers\Admin\Order\TransactionController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\Settings\FooterSettingController;
use App\Http\Controllers\Admin\Settings\HeaderSettingController;
use App\Http\Controllers\Admin\Settings\MenuSettingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/avatar', [ProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('media/library', [MediaController::class, 'library'])->name('media.library');
    Route::post('media/upload', [MediaController::class, 'upload'])->name('media.upload');
    Route::resource('media', MediaController::class)
        ->except(['show'])
        ->parameters(['media' => 'medium']);
    Route::resource('pages', PageController::class)->except(['show']);

    Route::prefix('blog')->name('blog.')->group(function () {
        Route::redirect('/', '/admin/blog/categories')->name('index');
        Route::resource('categories', BlogCategoryController::class)->except(['show']);
        Route::resource('posts', BlogPostController::class)->except(['show']);
    });

    Route::prefix('ecommerce')->name('ecommerce.')->group(function () {
        Route::redirect('/', '/admin/ecommerce/categories')->name('index');
        Route::resource('categories', ProductCategoryController::class)->except(['show']);
        Route::resource('products', ProductController::class)->except(['show']);
    });

    Route::prefix('orders')->name('orders.')->group(function () {
        Route::redirect('/', '/admin/orders/orders')->name('index');
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    });

    Route::prefix('settings')->name('settings.')->group(function () {
        Route::redirect('/', '/admin/settings/header')->name('index');
        Route::get('header', [HeaderSettingController::class, 'edit'])->name('header');
        Route::put('header', [HeaderSettingController::class, 'update'])->name('header.update');
        Route::get('footer', [FooterSettingController::class, 'edit'])->name('footer');
        Route::put('footer', [FooterSettingController::class, 'update'])->name('footer.update');
        Route::get('menu', [MenuSettingController::class, 'edit'])->name('menu');
        Route::post('menu', [MenuSettingController::class, 'store'])->name('menu.store');
        Route::put('menu/{menu}', [MenuSettingController::class, 'update'])->name('menu.update');
        Route::delete('menu/{menu}', [MenuSettingController::class, 'destroy'])->name('menu.destroy');
    });
});

require __DIR__.'/auth.php';
