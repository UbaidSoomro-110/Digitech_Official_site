<?php

use App\Http\Controllers\CareerAdminController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApplyController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CVbankController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\MobileAppController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\BlogCategoryController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CorporateController;
use App\Http\Controllers\TestimonialController;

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

Route::get('/clear', function () {
    $response = '';
    $response .= 'APP_ENV = ' . getenv('APP_ENV') . '<br/>';
    Artisan::call('config:clear');
    $response .= 'config cleared !<br/>';
    Artisan::call('cache:clear');
    $response .= 'cache cleared !<br/>';
    Artisan::call('view:clear');
    $response .= 'view cleared !<br/>';
    Artisan::call('route:clear');
    Artisan::call('optimize');
    $response .= 'route cleared !<br/>';
    return $response;
});

Route::get('/', function () {
    return view('index');
})->name('home');
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/blog', [BlogController::class, 'index'])->name('blog');
// Route for the detail page (passing the ID)
// Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog-details');
Route::get('/blog/{category}/{slug}', [BlogController::class, 'show'])->name('blog-details');

Route::get('/products', function () {
    return view('products');
})->name('products');

Route::get('product/qr-code', function () {
    return view('qr-code');
})->name('qrcode');

Route::get('/services', function () {
    return view('services');
})->name('service');
Route::get('/gallery', function () {
    return view('gallery');
})->name('gallery');

Route::get('tech-stack', function () {
    return view('tech-stack');
})->name('tech-stack');
Route::get('footer', function () {
    return view('footer');
});
// Route::get('free-mobile-app', function() {
//     return view('free-mobile-app');
// });


Route::get('/free-mobile-app', [MobileAppController::class, 'create'])->name('mobile-app.create');
Route::post('/free-mobile-app/store', [MobileAppController::class, 'store'])->name('mobile-app.store');



Route::get('/subscribers', [SubscriberController::class, 'exportEmails'])->name('export.emails');
Route::post('/create-subscriber', [SubscriberController::class, 'createSubscriber'])->name('create.subscribers');
Route::post('/check-email', [SubscriberController::class, 'checkEmail'])->name('check.email');

Route::get('/careers', [ServiceController::class, 'careers'])->name('careers');


Route::get('Detail/{slug}', [ServiceController::class, 'details']);

Route::get('contact', [ContactUsController::class, 'createForm'])->name('contact');
Route::post('contact/submit', [ContactUsController::class, 'ContactUs'])->name('contact_submit');
Route::post('/consultation-submit', [ConsultationController::class, 'submit'])
    ->name('consultation_submit');


Route::get('/client', function () {
    return view('client');
})->name('client');
// Main training page
Route::get('/training', function () {
    return view('training');
})->name('training');

// IT Training page
Route::get('/training/it', function () {
    return view('it-training'); // file: resources/views/it_training.blade.php
})->name('it_training');

// Corporate Training page
Route::get('/training/corporate', function () {
    return view('corporate-training'); // file: resources/views/corporate_training.blade.php
})->name('corporate_training');
Route::post('/corporate-training/save', [CorporateController::class, 'store'])->name('corporate.store');

// Testimonial Routes
Route::post('/testimonials/store', [App\Http\Controllers\TestimonialController::class, 'store'])->name('testimonials.store');


Route::get('/web-development', function () {
    return view('web-development');
})->name('web-development');

Route::get('/digital-marketing', function () {
    return view('digital-marketing');
})->name('digital-marketing');

Route::get('/app-development', function () {
    return view('app-development');
})->name('app-development');

Route::get('/cloud-service', function () {
    return view('cloud-service');
})->name('cloud-service');

Route::get('/middleware', function () {
    return view('middleware');
})->name('middleware');

Route::get('/email-marketing', function () {
    return view('email-marketing');
})->name('email-marketing');

Route::get('/managed-hosting', function () {
    return view('managed-hosting');
})->name('managed-hosting');

Route::get('/mobile-app', function () {
    return view('mobile-app-development');
})->name('mobile-app');

Route::get('/custom-software-development', function () {
    return view('software-development');
})->name('custom-software-development');

Route::get('/logo-designing', function () {
    return view('logo-designing');
})->name('logo-designing');

Route::get('/social-media-marketing', function () {
    return view('social-media-marketing');
})->name('social-media-marketing');

Route::get('/devops', function () {
    return view('devops');
})->name('devops');

Route::get('/branding', function () {
    return view('branding');
})->name('branding');

Route::get('/oracle', function () {
    return view('oracle');
})->name('oracle');

Route::get('/oracle-consulting-services', function () {
    return view('oracle-consulting-services');
})->name('oracle-consulting-services');

Route::get("apply", [ApplyController::class, 'apply']);
Route::get('urlFetch/{key}', [ApplyController::class, 'urlFetch']);
Route::post("applycv", [ApplyController::class, 'store'])->name('applycv');
Route::post("cv", [CVbankController::class, 'store'])->name('cv');
Route::view('/form', 'application');
Route::post('/apply', [TrainingController::class, 'store'])->name('application.submit');

Route::get('/logout', [AdminController::class, 'logout'])->name('admin-logout');

Route::get('/login', [AdminController::class, 'Login'])->name('admin-login');
Route::post('/login-submit', [AdminController::class, 'LoginForm'])->name('admin-login-submit');

Route::middleware([AdminAuth::class])->name('admin.')->prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');


    // Gallery Routes

    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery-index');

    Route::get('/gallery/create', [GalleryController::class, 'GalleryImage'])->name('gallery-create');

    Route::post('/gallery/store', [GalleryController::class, 'GalleryImageStore'])->name('gallery-store');

    Route::get('/gallery/edit/{id}', [GalleryController::class, 'edit'])->name('gallery-edit');

    Route::put('/gallery/update/{id}', [GalleryController::class, 'update'])->name('gallery.update');

    Route::delete('/gallery/{id}', [GalleryController::class, 'destroy'])->name('gallery-delete');

    //--------------------------------------------- Admin Blog Pages ----------------------------------------------//
    Route::get('/category', [CategoryController::class, 'index'])->name('category-index');
    Route::post('/category/store', [CategoryController::class, 'store'])->name('category-store');
    Route::delete('/category/delete/{id}', [CategoryController::class, 'destroy'])->name('category-delete');
    Route::get('/blog', [BlogController::class, 'admin_index'])->name('blog-index');
    Route::get('/blog/create', [BlogController::class, 'create'])->name('blog-create');
    Route::post('/blog/store', [BlogController::class, 'store'])->name('blog-store');
    Route::get('/blog/edit/{id}', [BlogController::class, 'edit'])->name('blog-edit');
    Route::put('/blog/update/{id}', [BlogController::class, 'update'])->name('blog-update');
    Route::delete('/blog/delete/{id}', [BlogController::class, 'delete'])->name('blog-delete');

    //--------------------------------------------- Admin Blog Pages End----------------------------------------------//

    //--------------------------------------------- Admin Testimonial Pages End----------------------------------------------//
    Route::get('/testimonials', [TestimonialController::class, 'admin_index'])->name('testimonial-index');
    Route::get('/testimonial-toggle/{id}', [TestimonialController::class, 'toggle_status'])->name('testimonial-toggle');
    Route::delete('/testimonial-delete/{id}', [TestimonialController::class, 'destroy'])->name('testimonial-delete');
    //--------------------------------------------- Admin Testimonial Pages End----------------------------------------------//


    Route::get('/applied-candidates', [CareerAdminController::class, 'index'])->name('applied-candidates');
    Route::delete('/applied-candidate-delete/{id}', [CareerAdminController::class, 'destroy'])->name('applied-delete');
});




Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery/{id}', [GalleryController::class, 'show'])->name('gallery.show');

// Route::get('/footer', [GalleryController::class, 'footer'])->name('gallery.footer');

Route::fallback(function () {
    return view('404');
});
