<?php
use App\Http\Controllers\admin\BlogController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['namespace' => 'admin', 'prefix' => 'admin'], function () {

    // Blog
    Route::group(
        ['prefix' => 'blogs'],
        function () {
            // LIST
            Route::get('/', [BlogController::class, 'index'])->name('blogs.index');

            // ADD
            Route::get('/add', [BlogController::class, 'add'])->name('blogs.add');
            Route::post('/save', [BlogController::class, 'save'])->name('blogs.save');

            // EDIT
            Route::get('/edit/{id}', [BlogController::class, 'edit'])->name('blogs.edit');
            Route::post('/update/{id}', [BlogController::class, 'update'])->name('blogs.update');

            // DELETE
            Route::get('/delete/{id}', [BlogController::class, 'destroy'])->name('blogs.delete');
        }
    );

});

$domain = env('WEBSITE_HOST');

$parsedUrl = parse_url(url()->current());

$host = $parsedUrl['host'];
if (array_key_exists('host', $parsedUrl)) {
    // if it is a path based URL
    if ($host == env('WEBSITE_HOST')) {
        $domain = $domain;
        $prefix = '{vendor}';
    }
    // if it is a subdomain / custom domain
    else {
        $prefix = '';
    }
}

Route::group(['namespace' => "front", 'prefix' => $prefix, 'middleware' => 'FrontMiddleware'], function () {
    Route::get('/blog-list', [BlogController::class, 'bloglist']);
    Route::get('/blog-details-{slug}', [BlogController::class, 'blogdetails']);
});
