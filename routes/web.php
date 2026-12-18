<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HomepageSectionController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ManagementmessageController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SettingController;
use App\Models\Gallery;
use Illuminate\Support\Facades\Route;

Route::get(
    '/',
    ([
        HomeController::class,
        'frontindex'
    ])
)->name('front.home');
Route::get(
    '/dashboard',
    ([
        HomeController::class,
        'backendindex'
    ])
)->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/about-us', ([AboutController::class, 'aboutdetails']))->name('about.details');

Route::get('/management/message/{id}', [ManagementmessageController::class, 'show'])->name('mmessage.show');

Route::get('/contuct-us', ([ContactController::class, 'contactpage']))->name('contact.page');
Route::post('/contact-store', [ContactController::class, 'store'])->name('contact.store');

Route::get('/member/register', ([MemberController::class, 'create']))->name('member.register');
Route::post('/member/register', ([MemberController::class, 'store']))->name('member.store');
Route::get('/members', [MemberController::class, 'show'])->name('member.show');
Route::get('/members/{id}', [MemberController::class, 'memberdetails'])->whereNumber('id')->name('member.details');
Route::redirect('/member/details', '/members', 301)->name('member.legacy');
Route::get('/member/details/{id}', [MemberController::class, 'memberdetails'])
    ->whereNumber('id')
    ->name('member.details.legacy');

Route::get('/member/login', ([MemberController::class, 'memberloginform']))->name('member.loginform');
Route::post('/member/login', ([MemberController::class, 'memberlogin']))->name('member.login');
Route::post('/member/logout', ([MemberController::class, 'memberlogout']))->name('member.logout');

Route::get('/member-messages', [ChatController::class, 'fetchmessages']);
Route::post('/chat-send', [ChatController::class, 'sendMessage']);
Route::DELETE('/chat-delete/{id}', [ChatController::class, 'delete']);

Route::get('/notices', [NoticeController::class, 'noticeview'])->name('notice.view');
Route::get('/notices/{slug}', [NoticeController::class, 'noticedetails'])->name('notice.details');

Route::get('/events', [EventController::class, 'eventview'])->name('event.view');
Route::get('/events/{slug}', [EventController::class, 'eventdetails'])->name('event.details');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.view');

 Route::get('/gallery-show', [GalleryController::class, 'galleryview'])->name('gallery.galleryview');

Route::get('/courses', [CourseController::class, 'view'])->name('course.view');

Route::get('/videos', [CourseController::class, 'videos'])->name('videos.view');

Route::middleware('auth')->group(function () {

    Route::get('/homepage-sections', [HomepageSectionController::class, 'index'])
        ->name('homepage-sections.index');
    Route::put('/homepage-sections/audience', [HomepageSectionController::class, 'updateAudience'])
        ->name('homepage-sections.audience.update');
    Route::put('/homepage-sections/bangladesh-feature', [HomepageSectionController::class, 'updateBangladeshFeature'])
        ->name('homepage-sections.bangladesh.update');

    Route::get('/slider', [HomeController::class, 'index'])->name('home.index');
    Route::put('/homepage-hero', [HomeController::class, 'updateHomepageHero'])->name('home.hero.update');
    Route::post('/slider-store', [HomeController::class, 'store'])->name('home.store');
    Route::get('/slider-edit/{home}', [HomeController::class, 'edit'])->name('home.edit');
    Route::put('/slider-update/{home}', [HomeController::class, 'update'])->name('home.update');
    Route::delete('/slider-delete/{home}', [HomeController::class, 'destroy'])->name('home.delete');

    Route::get('/about', [AboutController::class, 'index'])->name('about.index');
    Route::post('/about-updateOrInsert', [AboutController::class, 'updateOrInsert'])->name('about.updateOrInsert');
    Route::get('/about-edit/{about}', [AboutController::class, 'edit'])->name('about.edit');
    Route::put('/about-update', [AboutController::class, 'update'])->name('about.update');
    Route::delete('/about-delete/{about}', [AboutController::class, 'destroy'])->name('about.delete');

    Route::get('/management', [ManagementmessageController::class, 'index'])->name('mmessage.index');
    Route::post('/management-message', [ManagementmessageController::class, 'store'])->name('mmessage.store');
    Route::get('/management-message-edit/{id}', [ManagementmessageController::class, 'edit'])->name('mmessage.edit');
    Route::put('/management-message-update/{id}', [ManagementmessageController::class, 'update'])->name('mmessage.update');
    Route::delete('/management-message-delete/{id}', [ManagementmessageController::class, 'destroy'])->name('mmessage.delete');

    Route::get('/project', [ProjectController::class, 'index'])->name('project.index');
    Route::post('/project-store', [ProjectController::class, 'store'])->name('project.store');
    Route::get('/project-edit/{project}', [ProjectController::class, 'edit'])->name('project.edit');
    Route::put('/project-update/{project}', [ProjectController::class, 'update'])->name('project.update');
    Route::delete('/project-delete/{project}', [ProjectController::class, 'destroy'])->name('project.delete');

    Route::get('/notice', [NoticeController::class, 'index'])->name('notice.index');
    Route::post('/notice-store', [NoticeController::class, 'store'])->name('notice.store');
    Route::get('/notice-edit/{id}', [NoticeController::class, 'edit'])->name('notice.edit');
    Route::put('/notice-update/{id}', [NoticeController::class, 'update'])->name('notice.update');
    Route::delete('/notice-delete/{id}', [NoticeController::class, 'destroy'])->name('notice.delete');

    Route::get('/event', [EventController::class, 'index'])->name('event.index');
    Route::put('/event/page-content', [EventController::class, 'updatePageContent'])->name('event.page-content.update');
    Route::post('/event-store', [EventController::class, 'store'])->name('event.store');
    Route::get('/event-edit/{id}', [EventController::class, 'edit'])->name('event.edit');
    Route::put('/event-update/{id}', [EventController::class, 'update'])->name('event.update');
    Route::delete('/event-delete/{id}', [EventController::class, 'destroy'])->name('event.delete');

    Route::get('/service', [ServiceController::class, 'service'])->name('service.index');
    Route::post('/service-store', [ServiceController::class, 'store'])->name('service.store');
    Route::get('/service-edit/{service}', [ServiceController::class, 'edit'])->name('service.edit');
    Route::put('/service-update/{service}', [ServiceController::class, 'update'])->name('service.update');
    Route::delete('/service-delete/{service}', [ServiceController::class, 'destroy'])->name('service.delete');


    Route::get('/training', [CourseController::class, 'index'])->name('course.index');
    Route::put('/training/page-content', [CourseController::class, 'updatePageContent'])->name('course.page-content.update');
    Route::post('/training-store', [CourseController::class, 'store'])->name('course.store');
    Route::get('/training-edit/{course}', [CourseController::class, 'edit'])->name('course.edit');
    Route::put('/training-update/{course}', [CourseController::class, 'update'])->name('course.update');
    Route::delete('/training-delete/{course}', [CourseController::class, 'destroy'])->name('course.delete');
    Route::get('/video-library', [VideoController::class, 'index'])->name('video.index');
    Route::post('/video-library', [VideoController::class, 'store'])->name('video.store');
    Route::get('/video-library/{video}/edit', [VideoController::class, 'edit'])->name('video.edit');
    Route::put('/video-library/{video}', [VideoController::class, 'update'])->name('video.update');
    Route::delete('/video-library/{video}', [VideoController::class, 'destroy'])->name('video.delete');
    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
    Route::post('/gallery-store', [GalleryController::class, 'store'])->name('gallery.store');
    Route::get('/gallery-edit/{id}', [GalleryController::class, 'edit'])->name('gallery.edit');
    Route::put('/gallery-update/{id}', [GalleryController::class, 'update'])->name('gallery.update');
    Route::delete('/gallery-delete/{id}', [GalleryController::class, 'destroy'])->name('gallery.delete');

// for member 
    Route::get('/admin/members', [MemberController::class, 'index'])->name('member.index');
    Route::get('/members/create', [MemberController::class, 'adminCreate'])->name('member.create');
    Route::post('/members/store', [MemberController::class, 'adminStore'])->name('member.admin.store');
    Route::put('/members/homepage-section', [MemberController::class, 'updateHomepageSection'])->name('member.section.update');
    Route::put('/members/registration-page', [MemberController::class, 'updateRegistrationPageContent'])
        ->name('member.registration-page.update');
    Route::get('/members/{id}/edit', [MemberController::class, 'edit'])->name('member.edit');
    Route::put('/members/{id}', [MemberController::class, 'update'])->name('member.update');
    Route::delete('/members/{id}', [MemberController::class, 'destroy'])->name('member.delete');


    Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
    Route::get('/contact-edit/{contact}', [ContactController::class, 'edit'])->name('contact.edit');
    Route::delete('/contact-delete/{contact}', [ContactController::class, 'destroy'])->name('contact.delete');


    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings-updateOrInsert', [SettingController::class, 'updateOrInsert'])->name('settings.updateOrInsert');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/password-change', [ProfileController::class, 'passwordchange'])->name('password.change');
    Route::put('/passwordchanged', [ProfileController::class, 'passwordupdate'])->name('password.updates');
});
require __DIR__ . '/auth.php';