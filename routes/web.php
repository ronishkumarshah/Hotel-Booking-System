<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\ReportsController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FrontendRoomController;
use App\Http\Controllers\FrontendBookingController;
use App\Http\Controllers\StaticPageController;
use Illuminate\Support\Facades\Artisan;


Route::get('/linkstorage', function () {
    Artisan::call('storage:link');
    return 'Storage link created successfully!';
});

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/rooms', [FrontendRoomController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{slug}', [FrontendRoomController::class, 'show'])->name('rooms.show');
Route::post('/rooms/calculate-price', [FrontendRoomController::class, 'calculatePrice'])->name('rooms.calculate-price');
Route::get('/rooms/{slug}/book', [FrontendBookingController::class, 'create'])->name('bookings.create');
Route::post('/bookings', [FrontendBookingController::class, 'store'])->name('bookings.store');
Route::post('/availability/check', [\App\Http\Controllers\AvailabilityController::class, 'check'])->name('availability.check');
Route::get('/availability/calendar/{room}', [\App\Http\Controllers\AvailabilityController::class, 'calendar'])->name('availability.calendar');
Route::get('/rooms/{slug}/calendar', [\App\Http\Controllers\AvailabilityController::class, 'show'])->name('rooms.calendar');
Route::get('/bookings/{slug}/success', [FrontendBookingController::class, 'success'])->name('bookings.success');
Route::get('/about', [StaticPageController::class, 'about'])->name('about');
Route::get('/house-rules', [StaticPageController::class, 'houseRules'])->name('house-rules');
Route::get('/faqs', [StaticPageController::class, 'faqs'])->name('faqs');
Route::get('/contact', [StaticPageController::class, 'contact'])->name('contact');
Route::post('/contact', [\App\Http\Controllers\ContactController::class, 'store'])->name('contact.store');
Route::get('/blog', [\App\Http\Controllers\Frontend\BlogController::class, 'index'])->name('blogs.index');
Route::get('/blog/{blog}', [\App\Http\Controllers\Frontend\BlogController::class, 'show'])->name('blogs.show');
Route::get('/services', [\App\Http\Controllers\Frontend\ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service}', [\App\Http\Controllers\Frontend\ServiceController::class, 'show'])->name('services.show');
Route::get('/dining', [\App\Http\Controllers\Frontend\DiningController::class, 'index'])->name('dining');
Route::get('/gallery', [\App\Http\Controllers\Frontend\GalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery/{gallery}', [\App\Http\Controllers\Frontend\GalleryController::class, 'show'])->name('gallery.show');
Route::get('/video-gallery', [\App\Http\Controllers\Frontend\VideoGalleryController::class, 'index'])->name('video-gallery.index');

// Dynamic Pages
Route::get('/page/{slug}', [StaticPageController::class, 'showPage'])->name('static.page.show');
Route::get('/{slug}', [PageController::class, 'show'])->name('page.show');

// SEO Routes
// Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', function() {
    return response()->view('robots')->header('Content-Type', 'text/plain');
});

// Admin Routes
Route::prefix('admin')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('forgot-password', [AuthController::class, 'showForgotPassword'])->name('admin.forgot-password');
    Route::post('forgot-password', [AuthController::class, 'sendResetLink'])->name('admin.forgot-password.send');
    Route::post('logout', [AuthController::class, 'logout'])->name('admin.logout');
    
    Route::middleware('admin.auth')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.dashboard')->middleware('permission:dashboard.view');
        Route::get('settings', [SettingsController::class, 'index'])->name('admin.settings')->middleware('permission:settings.view');
        Route::put('settings/general', [SettingsController::class, 'updateGeneral'])->name('admin.settings.general')->middleware('permission:settings.edit');
        Route::put('settings/seo', [SettingsController::class, 'updateSeo'])->name('admin.settings.seo')->middleware('permission:settings.edit');
        Route::put('settings/analytics', [SettingsController::class, 'updateAnalytics'])->name('admin.settings.analytics')->middleware('permission:settings.edit');
        Route::put('settings/social', [SettingsController::class, 'updateSocial'])->name('admin.settings.social')->middleware('permission:settings.edit');
        Route::put('settings/about', [SettingsController::class, 'updateAbout'])->name('admin.settings.about')->middleware('permission:settings.edit');
        Route::get('about-settings', [SettingsController::class, 'aboutSettings'])->name('admin.about-settings');
        Route::get('profile', [UserController::class, 'profile'])->name('admin.profile');
        Route::put('profile', [UserController::class, 'updateProfile'])->name('admin.profile.update');
        Route::put('change-password', [UserController::class, 'changePassword'])->name('admin.change-password');
        
        Route::get('sliders', [SliderController::class, 'index'])->name('admin.sliders.index')->middleware('permission:sliders.view');
        Route::post('sliders', [SliderController::class, 'store'])->name('admin.sliders.store')->middleware('permission:sliders.create');
        Route::get('sliders/data', [SliderController::class, 'data'])->name('admin.sliders.data')->middleware('permission:sliders.view');
        Route::get('sliders/{slider}', [SliderController::class, 'show'])->name('admin.sliders.show')->middleware('permission:sliders.view');
        Route::put('sliders/{slider}', [SliderController::class, 'update'])->name('admin.sliders.update')->middleware('permission:sliders.edit');
        Route::delete('sliders/{slider}', [SliderController::class, 'destroy'])->name('admin.sliders.destroy')->middleware('permission:sliders.delete');
        
        // Users
        Route::get('users', [UserController::class, 'index'])->name('admin.users.index')->middleware('permission:users.view');
        Route::post('users', [UserController::class, 'store'])->name('admin.users.store')->middleware('permission:users.create');
        Route::get('users/data', [UserController::class, 'data'])->name('admin.users.data')->middleware('permission:users.view');
        Route::get('users/{user}', [UserController::class, 'show'])->name('admin.users.show')->middleware('permission:users.view');
        Route::put('users/{user}', [UserController::class, 'update'])->name('admin.users.update')->middleware('permission:users.edit');
        Route::delete('users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy')->middleware('permission:users.delete');
        
        // Roles
        Route::get('roles', [RoleController::class, 'index'])->name('admin.roles.index')->middleware('permission:roles.view');
        Route::post('roles', [RoleController::class, 'store'])->name('admin.roles.store')->middleware('permission:roles.create');
        Route::get('roles/data', [RoleController::class, 'data'])->name('admin.roles.data')->middleware('permission:roles.view');
        Route::get('roles/{role}', [RoleController::class, 'show'])->name('admin.roles.show')->middleware('permission:roles.view');
        Route::put('roles/{role}', [RoleController::class, 'update'])->name('admin.roles.update')->middleware('permission:roles.edit');
        Route::delete('roles/{role}', [RoleController::class, 'destroy'])->name('admin.roles.destroy')->middleware('permission:roles.delete');
        
        // Permissions
        Route::get('permissions', [PermissionController::class, 'index'])->name('admin.permissions.index')->middleware('permission:permissions.view');
        Route::post('permissions', [PermissionController::class, 'store'])->name('admin.permissions.store')->middleware('permission:permissions.create');
        Route::get('permissions/data', [PermissionController::class, 'data'])->name('admin.permissions.data')->middleware('permission:permissions.view');
        Route::get('permissions/{permission}', [PermissionController::class, 'show'])->name('admin.permissions.show')->middleware('permission:permissions.view');
        Route::put('permissions/{permission}', [PermissionController::class, 'update'])->name('admin.permissions.update')->middleware('permission:permissions.edit');
        Route::delete('permissions/{permission}', [PermissionController::class, 'destroy'])->name('admin.permissions.destroy')->middleware('permission:permissions.delete');
        
        // Rooms
        Route::get('rooms', [RoomController::class, 'index'])->name('admin.rooms.index')->middleware('permission:rooms.view');
        Route::post('rooms', [RoomController::class, 'store'])->name('admin.rooms.store')->middleware('permission:rooms.create');
        Route::get('rooms/data', [RoomController::class, 'data'])->name('admin.rooms.data')->middleware('permission:rooms.view');
        Route::get('rooms/{room}', [RoomController::class, 'show'])->name('admin.rooms.show')->middleware('permission:rooms.view');
        Route::put('rooms/{room}', [RoomController::class, 'update'])->name('admin.rooms.update')->middleware('permission:rooms.edit');
        Route::delete('rooms/{room}', [RoomController::class, 'destroy'])->name('admin.rooms.destroy')->middleware('permission:rooms.delete');
        Route::post('rooms/upload-image', [RoomController::class, 'uploadImage'])->name('admin.rooms.upload-image')->middleware('permission:rooms.create');
        Route::get('rooms/{room}/availability', [RoomController::class, 'availability'])->name('admin.rooms.availability')->middleware('permission:rooms.view');
        Route::post('rooms/{room}/availability', [RoomController::class, 'updateAvailability'])->name('admin.rooms.update-availability')->middleware('permission:rooms.edit');
        Route::get('rooms/{room}/pricing', [RoomController::class, 'pricing'])->name('admin.rooms.pricing')->middleware('permission:rooms.view');
        Route::post('rooms/{room}/pricing', [RoomController::class, 'updatePricing'])->name('admin.rooms.update-pricing')->middleware('permission:rooms.edit');
        Route::post('availability/bulk-update', [RoomController::class, 'bulkAvailability'])->name('admin.availability.bulk-update')->middleware('permission:rooms.edit');
        
        // Bookings
        Route::get('bookings', [BookingController::class, 'index'])->name('admin.bookings.index')->middleware('permission:bookings.view');
        Route::post('bookings', [BookingController::class, 'store'])->name('admin.bookings.store')->middleware('permission:bookings.create');
        Route::get('bookings/data', [BookingController::class, 'data'])->name('admin.bookings.data')->middleware('permission:bookings.view');
        Route::get('bookings/rooms', [BookingController::class, 'rooms'])->name('admin.bookings.rooms')->middleware('permission:bookings.view');
        Route::get('bookings/rooms-with-pricing', [BookingController::class, 'roomsWithPricing'])->name('admin.bookings.rooms-with-pricing')->middleware('permission:bookings.view');
        Route::post('bookings/check-availability', [BookingController::class, 'checkAvailability'])->name('admin.bookings.check-availability')->middleware('permission:bookings.view');
        Route::get('bookings/analytics', [BookingController::class, 'analytics'])->name('admin.bookings.analytics')->middleware('permission:bookings.view');
        Route::post('bookings/bulk-action', [BookingController::class, 'bulkAction'])->name('admin.bookings.bulk-action')->middleware('permission:bookings.edit');
        Route::post('bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('admin.bookings.update-status')->middleware('permission:bookings.edit');
        Route::get('bookings/{booking}', [BookingController::class, 'show'])->name('admin.bookings.show')->middleware('permission:bookings.view');
        Route::put('bookings/{booking}', [BookingController::class, 'update'])->name('admin.bookings.update')->middleware('permission:bookings.edit');
        Route::delete('bookings/{booking}', [BookingController::class, 'destroy'])->name('admin.bookings.destroy')->middleware('permission:bookings.delete');
        
        // Pages
        Route::get('pages', [AdminPageController::class, 'index'])->name('admin.pages.index')->middleware('permission:pages.view');
        Route::post('pages', [AdminPageController::class, 'store'])->name('admin.pages.store')->middleware('permission:pages.create');
        Route::get('pages/data', [AdminPageController::class, 'data'])->name('admin.pages.data')->middleware('permission:pages.view');
        Route::get('pages/{page}', [AdminPageController::class, 'show'])->name('admin.pages.show')->middleware('permission:pages.view');
        Route::put('pages/{page}', [AdminPageController::class, 'update'])->name('admin.pages.update')->middleware('permission:pages.edit');
        Route::delete('pages/{page}', [AdminPageController::class, 'destroy'])->name('admin.pages.destroy')->middleware('permission:pages.delete');
        Route::post('pages/upload-image', [AdminPageController::class, 'uploadImage'])->name('admin.pages.upload-image')->middleware('permission:pages.create');
        
        // FAQs
        Route::get('faqs', [\App\Http\Controllers\Admin\FaqController::class, 'index'])->name('admin.faqs.index')->middleware('permission:faqs.view');
        Route::post('faqs', [\App\Http\Controllers\Admin\FaqController::class, 'store'])->name('admin.faqs.store')->middleware('permission:faqs.create');
        Route::get('faqs/data', [\App\Http\Controllers\Admin\FaqController::class, 'data'])->name('admin.faqs.data')->middleware('permission:faqs.view');
        Route::get('faqs/{faq}', [\App\Http\Controllers\Admin\FaqController::class, 'show'])->name('admin.faqs.show')->middleware('permission:faqs.view');
        Route::put('faqs/{faq}', [\App\Http\Controllers\Admin\FaqController::class, 'update'])->name('admin.faqs.update')->middleware('permission:faqs.edit');
        Route::delete('faqs/{faq}', [\App\Http\Controllers\Admin\FaqController::class, 'destroy'])->name('admin.faqs.destroy')->middleware('permission:faqs.delete');
        
        // Testimonials
        Route::get('testimonials', [TestimonialController::class, 'index'])->name('admin.testimonials.index')->middleware('permission:testimonials.view');
        Route::post('testimonials', [TestimonialController::class, 'store'])->name('admin.testimonials.store')->middleware('permission:testimonials.create');
        Route::get('testimonials/data', [TestimonialController::class, 'data'])->name('admin.testimonials.data')->middleware('permission:testimonials.view');
        Route::get('testimonials/{testimonial}', [TestimonialController::class, 'show'])->name('admin.testimonials.show')->middleware('permission:testimonials.view');
        Route::put('testimonials/{testimonial}', [TestimonialController::class, 'update'])->name('admin.testimonials.update')->middleware('permission:testimonials.edit');
        Route::delete('testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('admin.testimonials.destroy')->middleware('permission:testimonials.delete');
        
        // Guests
        Route::get('guests', [GuestController::class, 'index'])->name('admin.guests.index')->middleware('permission:guests.view');
        Route::post('guests', [GuestController::class, 'store'])->name('admin.guests.store')->middleware('permission:guests.create');
        Route::get('guests/data', [GuestController::class, 'data'])->name('admin.guests.data')->middleware('permission:guests.view');
        Route::get('guests/{guest}', [GuestController::class, 'show'])->name('admin.guests.show')->middleware('permission:guests.view');
        Route::put('guests/{guest}', [GuestController::class, 'update'])->name('admin.guests.update')->middleware('permission:guests.edit');
        Route::delete('guests/{guest}', [GuestController::class, 'destroy'])->name('admin.guests.destroy')->middleware('permission:guests.delete');
        
        // Reports
        Route::get('reports', [ReportsController::class, 'index'])->name('admin.reports.index')->middleware('permission:reports.view');
        Route::get('reports/bookings', [ReportsController::class, 'bookings'])->name('admin.reports.bookings')->middleware('permission:reports.view');
        
        // Blogs
        Route::get('blogs', [\App\Http\Controllers\Admin\BlogController::class, 'index'])->name('admin.blogs.index')->middleware('permission:blogs.view');
        Route::post('blogs', [\App\Http\Controllers\Admin\BlogController::class, 'store'])->name('admin.blogs.store')->middleware('permission:blogs.create');
        Route::get('blogs/data', [\App\Http\Controllers\Admin\BlogController::class, 'data'])->name('admin.blogs.data')->middleware('permission:blogs.view');
        Route::get('blogs/{id}', [\App\Http\Controllers\Admin\BlogController::class, 'show'])->name('admin.blogs.show')->middleware('permission:blogs.view');
        Route::put('blogs/{id}', [\App\Http\Controllers\Admin\BlogController::class, 'update'])->name('admin.blogs.update')->middleware('permission:blogs.edit');
        Route::delete('blogs/{id}', [\App\Http\Controllers\Admin\BlogController::class, 'destroy'])->name('admin.blogs.destroy')->middleware('permission:blogs.delete');
        Route::post('blogs/upload-image', [\App\Http\Controllers\Admin\BlogController::class, 'uploadImage'])->name('admin.blogs.upload-image')->middleware('permission:blogs.create');
        
        // Services
        Route::get('services', [\App\Http\Controllers\Admin\ServiceController::class, 'index'])->name('admin.services.index')->middleware('permission:services.view');
        Route::post('services', [\App\Http\Controllers\Admin\ServiceController::class, 'store'])->name('admin.services.store')->middleware('permission:services.create');
        Route::get('services/data', [\App\Http\Controllers\Admin\ServiceController::class, 'data'])->name('admin.services.data')->middleware('permission:services.view');
        Route::get('services/{service}', [\App\Http\Controllers\Admin\ServiceController::class, 'show'])->name('admin.services.show')->middleware('permission:services.view');
        Route::put('services/{service}', [\App\Http\Controllers\Admin\ServiceController::class, 'update'])->name('admin.services.update')->middleware('permission:services.edit');
        Route::delete('services/{service}', [\App\Http\Controllers\Admin\ServiceController::class, 'destroy'])->name('admin.services.destroy')->middleware('permission:services.delete');
        
        // Galleries
        Route::get('galleries', [\App\Http\Controllers\Admin\GalleryController::class, 'index'])->name('admin.galleries.index')->middleware('permission:galleries.view');
        Route::post('galleries', [\App\Http\Controllers\Admin\GalleryController::class, 'store'])->name('admin.galleries.store')->middleware('permission:galleries.create');
        Route::get('galleries/data', [\App\Http\Controllers\Admin\GalleryController::class, 'data'])->name('admin.galleries.data')->middleware('permission:galleries.view');
        Route::get('galleries/{gallery}', [\App\Http\Controllers\Admin\GalleryController::class, 'show'])->name('admin.galleries.show')->middleware('permission:galleries.view');
        Route::put('galleries/{gallery}', [\App\Http\Controllers\Admin\GalleryController::class, 'update'])->name('admin.galleries.update')->middleware('permission:galleries.edit');
        Route::delete('galleries/{gallery}', [\App\Http\Controllers\Admin\GalleryController::class, 'destroy'])->name('admin.galleries.destroy')->middleware('permission:galleries.delete');
        Route::get('galleries/{gallery}/images', [\App\Http\Controllers\Admin\GalleryController::class, 'images'])->name('admin.galleries.images')->middleware('permission:galleries.view');
        Route::post('galleries/{gallery}/images', [\App\Http\Controllers\Admin\GalleryController::class, 'storeImage'])->name('admin.galleries.store-image')->middleware('permission:galleries.edit');
        Route::delete('gallery-images/{image}', [\App\Http\Controllers\Admin\GalleryController::class, 'deleteImage'])->name('admin.gallery-images.destroy')->middleware('permission:galleries.delete');
        
        // Video Galleries
        Route::get('video-galleries', [\App\Http\Controllers\Admin\VideoGalleryController::class, 'index'])->name('admin.video-galleries.index')->middleware('permission:galleries.view');
        Route::post('video-galleries', [\App\Http\Controllers\Admin\VideoGalleryController::class, 'store'])->name('admin.video-galleries.store')->middleware('permission:galleries.create');
        Route::get('video-galleries/data', [\App\Http\Controllers\Admin\VideoGalleryController::class, 'data'])->name('admin.video-galleries.data')->middleware('permission:galleries.view');
        Route::get('video-galleries/{videoGallery}', [\App\Http\Controllers\Admin\VideoGalleryController::class, 'show'])->name('admin.video-galleries.show')->middleware('permission:galleries.view');
        Route::put('video-galleries/{videoGallery}', [\App\Http\Controllers\Admin\VideoGalleryController::class, 'update'])->name('admin.video-galleries.update')->middleware('permission:galleries.edit');
        Route::delete('video-galleries/{videoGallery}', [\App\Http\Controllers\Admin\VideoGalleryController::class, 'destroy'])->name('admin.video-galleries.destroy')->middleware('permission:galleries.delete');
        
        // Restaurants
        Route::get('restaurants', [\App\Http\Controllers\Admin\RestaurantController::class, 'index'])->name('admin.restaurants.index');
        Route::post('restaurants', [\App\Http\Controllers\Admin\RestaurantController::class, 'store'])->name('admin.restaurants.store');
        Route::get('restaurants/data', [\App\Http\Controllers\Admin\RestaurantController::class, 'data'])->name('admin.restaurants.data');
        Route::get('restaurants/{restaurant}', [\App\Http\Controllers\Admin\RestaurantController::class, 'show'])->name('admin.restaurants.show');
        Route::put('restaurants/{restaurant}', [\App\Http\Controllers\Admin\RestaurantController::class, 'update'])->name('admin.restaurants.update');
        Route::delete('restaurants/{restaurant}', [\App\Http\Controllers\Admin\RestaurantController::class, 'destroy'])->name('admin.restaurants.destroy');
        
        // Availability
        Route::get('availability', [\App\Http\Controllers\Admin\AvailabilityController::class, 'index'])->name('admin.availability.index')->middleware('permission:rooms.view');
    });
});
