<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\Auth\CompleteNicknameController;
use App\Http\Controllers\BookcaseController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookImageController;
use App\Http\Controllers\BookLookupController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\CardDrawController;
use App\Http\Controllers\CatalogBookController;
use App\Http\Controllers\CatalogCoverController;
use App\Http\Controllers\CoverController;
use App\Http\Controllers\DecorationController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\LiteraryUniverseBookController;
use App\Http\Controllers\LiteraryUniverseController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReadingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ShelfController;
use App\Http\Controllers\ShelvesController;
use App\Http\Controllers\Shop\Admin\ShopAdminController;
use App\Http\Controllers\Shop\Admin\ShopCategoryController;
use App\Http\Controllers\Shop\Admin\ShopComboAdminController;
use App\Http\Controllers\Shop\Admin\ShopOrderAdminController;
use App\Http\Controllers\Shop\Admin\ShopProductAdminController;
use App\Http\Controllers\Shop\ShopCartController;
use App\Http\Controllers\Shop\ShopComboController;
use App\Http\Controllers\Shop\ShopController;
use App\Http\Controllers\Shop\ShopImageController;
use App\Http\Controllers\Shop\ShopOrderController;
use App\Http\Controllers\Shop\ShopProductController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/complete-profile', [CompleteNicknameController::class, 'edit'])
        ->name('profile.complete');
    Route::post('/complete-profile', [CompleteNicknameController::class, 'update'])
        ->name('profile.complete.store');
});

Route::get('/', [LibraryController::class, 'index'])
    ->middleware(['auth', 'nickname'])
    ->name('library.index');

Route::get('/dashboard', fn () => redirect()->route('library.index'))
    ->middleware(['auth', 'nickname'])
    ->name('dashboard');

Route::middleware(['auth', 'nickname'])->group(function () {
    Route::get('/books/lookup', BookLookupController::class)->middleware('throttle:60,1')->name('books.lookup');
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::patch('/books/reorder', [BookController::class, 'reorder'])->name('books.reorder');
    Route::patch('/bookcase/move', [BookcaseController::class, 'move'])->name('bookcase.move');
    Route::patch('/bookcase/sequence', [BookcaseController::class, 'reorder'])->name('bookcase.sequence');
    Route::patch('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::patch('/books/{book}/move', [BookController::class, 'move'])->name('books.move');
    Route::patch('/books/{book}/view-mode', [BookController::class, 'viewMode'])->name('books.view-mode');
    Route::get('/books/{book}/reading', [ReadingController::class, 'show'])->name('reading.show');
    Route::patch('/books/{book}/reading', [ReadingController::class, 'update'])->name('reading.update');
    Route::post('/books/{book}/reading-sessions', [ReadingController::class, 'storeSession'])->name('reading.sessions.store');
    Route::delete('/reading-sessions/{session}', [ReadingController::class, 'destroySession'])->name('reading.sessions.destroy');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
    Route::get('/covers/{book}', CoverController::class)->name('covers.show');
    Route::get('/catalog-covers/{catalogBook}', CatalogCoverController::class)
        ->middleware('auth')
        ->name('catalog-covers.show');
    Route::get('/book-images/{image}', [BookImageController::class, 'show'])->name('book-images.show');
    Route::post('/books/{book}/images', [BookImageController::class, 'store'])->name('book-images.store');
    Route::delete('/book-images/{image}', [BookImageController::class, 'destroy'])->name('book-images.destroy');

    Route::get('/cards', [CardController::class, 'index'])->name('cards.index');
    Route::get('/cards/album', [CardController::class, 'album'])->name('cards.album');
    Route::post('/cards/draw', [CardDrawController::class, 'store'])
        ->middleware('throttle:30,1')
        ->name('cards.draw');
    Route::get('/cards/{card}', [CardController::class, 'show'])
        ->where('card', '[a-z_]+')
        ->name('cards.show');

    Route::get('/album', [AlbumController::class, 'index'])->name('album.index');

    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::patch('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::get('/reviews/{review}/cover', [ReviewController::class, 'cover'])->name('reviews.cover');

    Route::get('/decorations', [DecorationController::class, 'index'])->name('decorations.index');
    Route::post('/decorations', [DecorationController::class, 'store'])->name('decorations.store');
    Route::patch('/decorations/{decoration}', [DecorationController::class, 'update'])->name('decorations.update');
    Route::patch('/decorations/{decoration}/unplace', [DecorationController::class, 'unplace'])->name('decorations.unplace');
    Route::delete('/decorations', [DecorationController::class, 'clear'])->name('decorations.clear');
    Route::delete('/decorations/{decoration}', [DecorationController::class, 'destroy'])->name('decorations.destroy');

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::patch('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password');
    Route::patch('/settings/theme', [SettingsController::class, 'updateTheme'])->name('settings.theme');

    Route::post('/settings/locale/prepare', [LocaleController::class, 'prepare'])
        ->middleware('throttle:30,1')
        ->name('settings.locale.prepare');
    Route::post('/settings/locale/translate', [LocaleController::class, 'translate'])
        ->middleware('throttle:30,1')
        ->name('settings.locale.translate');
    Route::patch('/settings/locale', [LocaleController::class, 'update'])
        ->name('settings.locale');

    Route::get('/shelves', [ShelvesController::class, 'index'])->name('shelves.index');
    Route::post('/shelves', [ShelfController::class, 'store'])->name('shelves.store');
    Route::post('/shelves/reorder', [ShelfController::class, 'reorder'])->name('shelves.reorder');
    Route::patch('/shelves/{shelf}', [ShelfController::class, 'update'])->name('shelves.update');
    Route::delete('/shelves/{shelf}', [ShelfController::class, 'destroy'])->name('shelves.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/universes', [LiteraryUniverseController::class, 'index'])->name('literary-universes.index');
    Route::get('/universes/create', [LiteraryUniverseController::class, 'create'])->name('literary-universes.create');
    Route::post('/universes', [LiteraryUniverseController::class, 'store'])->name('literary-universes.store');
    Route::get('/universes/{universe}/edit', [LiteraryUniverseController::class, 'edit'])->name('literary-universes.edit');
    Route::patch('/universes/{universe}', [LiteraryUniverseController::class, 'update'])->name('literary-universes.update');
    Route::delete('/universes/{universe}', [LiteraryUniverseController::class, 'destroy'])->name('literary-universes.destroy');

    Route::get('/universes/{universe}', [LiteraryUniverseController::class, 'show'])->name('literary-universes.show');
    Route::post('/universes/{universe}/books', [LiteraryUniverseBookController::class, 'store'])->name('literary-universes.books.store');
    Route::post('/universes/{universe}/books/lookup', [LiteraryUniverseBookController::class, 'fromLookup'])->name('literary-universes.books.from-lookup');
    Route::post('/universes/{universe}/books/{book}/add-to-library', [LiteraryUniverseBookController::class, 'addToLibrary'])->name('literary-universes.books.add-to-library');
    Route::get('/universes/{universe}/available-books', [LiteraryUniverseBookController::class, 'available'])->name('literary-universes.books.available');
    Route::delete('/universes/{universe}/books/{book}', [LiteraryUniverseBookController::class, 'destroy'])->name('literary-universes.books.destroy');
    Route::patch('/universes/{universe}/reorder', [LiteraryUniverseBookController::class, 'reorder'])->name('literary-universes.reorder');

    Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
    Route::get('/shop/products/{product}', [ShopProductController::class, 'show'])->name('shop.products.show');
    Route::get('/shop/combos/{combo}', [ShopComboController::class, 'show'])->name('shop.combos.show');
    Route::get('/shop/images/products/{image}', [ShopImageController::class, 'product'])->name('shop.images.products');
    Route::get('/shop/images/combos/{combo}', [ShopImageController::class, 'combo'])->name('shop.images.combos');
    Route::get('/shop/cart', [ShopCartController::class, 'index'])->name('shop.cart.index');
    Route::post('/shop/cart', [ShopCartController::class, 'store'])->name('shop.cart.store');
    Route::patch('/shop/cart/items/{item}', [ShopCartController::class, 'update'])->name('shop.cart.items.update');
    Route::delete('/shop/cart/items/{item}', [ShopCartController::class, 'destroy'])->name('shop.cart.items.destroy');
    Route::delete('/shop/cart', [ShopCartController::class, 'clear'])->name('shop.cart.clear');
    Route::get('/shop/orders', [ShopOrderController::class, 'index'])->name('shop.orders.index');
    Route::get('/shop/orders/{order}', [ShopOrderController::class, 'show'])->name('shop.orders.show');
    Route::post('/shop/orders', [ShopOrderController::class, 'store'])->name('shop.orders.store');
});

Route::middleware(['auth', 'nickname', 'master'])
    ->prefix('shop/admin')
    ->name('shop.admin.')
    ->group(function () {
        Route::get('/', [ShopAdminController::class, 'index'])->name('index');
        Route::get('/categories', [ShopCategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [ShopCategoryController::class, 'store'])->name('categories.store');
        Route::patch('/categories/{category}', [ShopCategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [ShopCategoryController::class, 'destroy'])->name('categories.destroy');
        Route::get('/products', [ShopProductAdminController::class, 'index'])->name('products.index');
        Route::get('/products/create', [ShopProductAdminController::class, 'create'])->name('products.create');
        Route::post('/products', [ShopProductAdminController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ShopProductAdminController::class, 'edit'])->name('products.edit');
        Route::patch('/products/{product}', [ShopProductAdminController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}/images/{image}', [ShopProductAdminController::class, 'destroyImage'])->name('products.images.destroy');
        Route::delete('/products/{product}', [ShopProductAdminController::class, 'destroy'])->name('products.destroy');
        Route::get('/combos', [ShopComboAdminController::class, 'index'])->name('combos.index');
        Route::get('/combos/create', [ShopComboAdminController::class, 'create'])->name('combos.create');
        Route::post('/combos', [ShopComboAdminController::class, 'store'])->name('combos.store');
        Route::get('/combos/{combo}/edit', [ShopComboAdminController::class, 'edit'])->name('combos.edit');
        Route::patch('/combos/{combo}', [ShopComboAdminController::class, 'update'])->name('combos.update');
        Route::delete('/combos/{combo}', [ShopComboAdminController::class, 'destroy'])->name('combos.destroy');
        Route::get('/orders', [ShopOrderAdminController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [ShopOrderAdminController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}', [ShopOrderAdminController::class, 'update'])->name('orders.update');
    });

Route::get('/deploy/migrate/{token}', function (string $token) {
    abort_unless(config('deploy.token') && hash_equals(config('deploy.token'), $token), 403);

    Artisan::call('migrate', ['--force' => true]);

    return response()->json(['ok' => true]);
});

Route::get('/deploy/cache/{token}', function (string $token) {
    abort_unless(config('deploy.token') && hash_equals(config('deploy.token'), $token), 403);

    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');

    return response()->json(['ok' => true]);
});

Route::middleware(['auth', 'nickname', 'master'])
    ->prefix('catalog')
    ->name('catalog.')
    ->group(function () {
        Route::get('/', [CatalogBookController::class, 'index'])->name('index');
        Route::get('/create', [CatalogBookController::class, 'create'])->name('create');
        Route::post('/', [CatalogBookController::class, 'store'])->name('store');
        Route::get('/{catalogBook}/edit', [CatalogBookController::class, 'edit'])->name('edit');
        Route::patch('/{catalogBook}', [CatalogBookController::class, 'update'])->name('update');
        Route::delete('/{catalogBook}', [CatalogBookController::class, 'destroy'])->name('destroy');
    });

require __DIR__.'/auth.php';
