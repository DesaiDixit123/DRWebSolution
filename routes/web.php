<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SubserviceController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ClientProjectHistoryController;
use App\Http\Controllers\TechnologyController;
use App\Http\Controllers\ProjectPaymentController;
use App\Http\Controllers\ProjectUpdateController;
use App\Http\Controllers\CompletedProjectController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\NotificationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Admin Routes
Route::middleware(['admin.auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // Services Module
    Route::resource('services', ServiceController::class);
    Route::post('/services/{id}/toggle-status', [ServiceController::class, 'toggleStatus'])->name('services.toggleStatus');

    // Subservices Module
    Route::resource('subservices', SubserviceController::class);
    Route::post('/subservices/{id}/toggle-status', [SubserviceController::class, 'toggleStatus'])->name('subservices.toggleStatus');

    // Clients Module
    Route::resource('clients', ClientController::class);

    // Projects Module
    Route::resource('projects', ProjectController::class);

    // Enquiries Module
    Route::resource('enquiries', InquiryController::class);

    // Blogs Module
    Route::resource('blogs', BlogController::class);

    // Testimonials Module
    Route::resource('testimonials', TestimonialController::class);

    // Team Module
    Route::resource('teams', TeamController::class);

    // Settings Module
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/update', [SettingController::class, 'update'])->name('settings.update');

    // Additional Project/History routes
    Route::post('projects/{project}/payments', [ProjectPaymentController::class,'store'])->name('project-payments.store');
    Route::post('projects/{project}/updates', [ProjectUpdateController::class,'store'])->name('project-updates.store');
    
    Route::get('/complete/projects', [CompletedProjectController::class, 'create'])->name('completeProject.create');
    Route::post('/completed-projects/store', [CompletedProjectController::class, 'store'])->name('completed-projects.store');

    // Media Module
    Route::get('/media', [MediaController::class, 'index'])->name('media.index');
    Route::post('/media/store', [MediaController::class, 'store'])->name('media.store');
    Route::post('/media/folder', [MediaController::class, 'createFolder'])->name('media.createFolder');
    Route::delete('/media/{id}', [MediaController::class, 'destroy'])->name('media.destroy');

    // Notification Module
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/mark-read/{id}', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::get('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
});

// Admin Auth Routes
Route::get('/admin-login', [AdminController::class, 'adminLogin'])->name('admin.login');
Route::post('/admin/login-submit', [AdminController::class, 'loginSubmit'])->name('admin.login.submit');
Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
Route::get('/admin-register', [AdminController::class, 'register'])->name('admin.register');
Route::post('/admin-register-submit', [AdminController::class, 'registerSubmit'])->name('admin.register.submit');


// Frontend Routes
Route::get('/', [ServiceController::class, 'Home'])->name('home.show');
Route::get('/about', function () {
    $clients = \App\Models\Client::where('status', '1')
        ->whereNotNull('client_photo')
        ->limit(10)
        ->get();
    return view('about', compact('clients'));
});
Route::get('/contact', function () { return view('contact'); });
Route::get('/blog', function () { return redirect()->route('insights.index', [], 301); });
Route::get('/team', function () { return view('team'); });
Route::get('/testimonials', function () {
    $testimonials = \App\Models\Testimonial::where('status', '1')
        ->orderBy('order_index', 'asc')
        ->get();
    return view('testimonials', compact('testimonials'));
});
Route::get('/projects', [\App\Http\Controllers\CompletedProjectController::class, 'frontendIndex'])->name('projects.index');
Route::get('/projects/{slug}', [\App\Http\Controllers\CompletedProjectController::class, 'frontendShow'])->name('projects.show');
Route::get('/insights', [\App\Http\Controllers\BlogController::class, 'frontendIndex'])->name('insights.index');
Route::get('/insights/{slug}', [\App\Http\Controllers\BlogController::class, 'frontendShow'])->name('insights.show');
Route::get('/team-profile/{id}', [\App\Http\Controllers\TeamController::class, 'frontendShow'])->name('team.show');
Route::get('/hiring', function () { return view('hiring'); })->name('hiring.index');
Route::post('/enquiry/store', [\App\Http\Controllers\InquiryController::class, 'store'])->name('frontend.enquiries.store');

// Frontend Services (SEO Slug URLs with 301 Redirects from Legacy Numeric IDs)
Route::get('/services', [ServiceController::class, 'serviceFrontend'])->name('servicesFrontend.index');
Route::get('/services/{slug}', [ServiceController::class, 'frontendShow'])->name('servicesFront.show');
Route::get('/sub-services/{slug}', [SubserviceController::class, 'subServicesFrontend'])->name('SubServicesFront.show');

// Dynamic SEO XML Sitemap
Route::get('/sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap.xml');

Route::get('/technology', [TechnologyController::class, 'create'])->name('technology.create');
