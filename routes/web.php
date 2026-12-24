<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CareerController as AdminCareerController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CertificationController as AdminCertificationController;
use App\Http\Controllers\Admin\ClientPartnerController as AdminClientPartnerController;
use App\Http\Controllers\Admin\CompanyProfileTabController as AdminCompanyProfileTabController;
use App\Http\Controllers\Admin\ContactInquiryController as AdminContactInquiryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EquipmentController as AdminEquipmentController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\HseActivityController as AdminHseActivityController;
use App\Http\Controllers\Admin\LegalitiesController;
use App\Http\Controllers\Admin\NewsletterSubscriberController as AdminNewsletterSubscriberController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\TeamMemberController as AdminTeamMemberController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\TranslationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\WebsiteSettingController as AdminWebsiteSettingController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HseController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
use App\Support\CompanyProfilePdf;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Frontend Multi-Page Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/lang/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
Route::get('/profil/company-profile.pdf', [ProfileController::class, 'pdf'])->name('profile.pdf');
Route::get('/docs/'.CompanyProfilePdf::FILENAME, [ProfileController::class, 'pdf']);
Route::get('/peralatan', [EquipmentController::class, 'index'])->name('equipments.index');

Route::get('/layanan', [ServiceController::class, 'index'])->name('services.index');
Route::get('/layanan/{service}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/karir', [CareerController::class, 'index'])->name('careers.index');
Route::get('/karir/{career}/lampiran', [CareerController::class, 'attachment'])->name('careers.attachment');
Route::post('/karir/lamaran', [CareerController::class, 'apply'])
    ->middleware('throttle:10,1')
    ->name('careers.apply');

Route::get('/proyek', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/proyek/{project}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/k3l', [HseController::class, 'index'])->name('hse.index');

Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{article}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/hubungi-kami', [ContactController::class, 'index'])->name('contact.index');

Route::get('/stream-video', function () {
    $requested = (string) request()->query('path', 'videos/video artha.mp4');
    $requested = ltrim(str_replace('\\', '/', $requested), '/');
    $publicRoot = realpath(public_path());
    $fullPath = realpath(public_path($requested));

    if (! $publicRoot || ! $fullPath || ! str_starts_with($fullPath, $publicRoot.DIRECTORY_SEPARATOR) || ! is_file($fullPath)) {
        abort(404);
    }

    $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
    if (! in_array($ext, ['mp4', 'webm', 'ogg', 'ogv'], true)) {
        abort(403);
    }

    $mime = match ($ext) {
        'webm' => 'video/webm',
        'ogg', 'ogv' => 'video/ogg',
        default => 'video/mp4',
    };

    return response()->file($fullPath, [
        'Content-Type' => $mime,
        'Accept-Ranges' => 'bytes',
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->withoutMiddleware(['web'])->name('media.video');

Route::post('/penawaran', [InquiryController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('inquiries.store');

Route::post('/newsletter', [NewsletterController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('newsletter.store');

/*
|--------------------------------------------------------------------------
| Admin Panel Authentication & ABP Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.attempt');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('translations/{module}', [TranslationController::class, 'index'])->name('translations.index');
        Route::post('translations/{module}', [TranslationController::class, 'store'])->name('translations.store');

        // Accessible by both Super Admin & Admin
        Route::resource('services', AdminServiceController::class)->except(['show']);

        Route::resource('projects', AdminProjectController::class)->except(['show']);
        Route::post('projects/{project}/images', [AdminProjectController::class, 'storeImage'])
            ->name('projects.images.store');
        Route::patch('projects/{project}/images/{image}', [AdminProjectController::class, 'replaceImage'])
            ->name('projects.images.replace');
        Route::patch('projects/{project}/images/{image}/cover', [AdminProjectController::class, 'setCoverImage'])
            ->name('projects.images.cover');
        Route::patch('projects/{project}/images/{image}/move', [AdminProjectController::class, 'moveImage'])
            ->name('projects.images.move');
        Route::delete('projects/{project}/images/{image}', [AdminProjectController::class, 'destroyImage'])
            ->name('projects.images.destroy');

        Route::resource('equipments', AdminEquipmentController::class)->except(['show']);
        Route::post('equipments/{equipment}/images', [AdminEquipmentController::class, 'storeImage'])->name('equipments.images.store');
        Route::patch('equipments/{equipment}/images/{image}', [AdminEquipmentController::class, 'replaceImage'])->name('equipments.images.replace');
        Route::patch('equipments/{equipment}/images/{image}/cover', [AdminEquipmentController::class, 'setCoverImage'])->name('equipments.images.cover');
        Route::patch('equipments/{equipment}/images/{image}/move', [AdminEquipmentController::class, 'moveImage'])->name('equipments.images.move');
        Route::delete('equipments/{equipment}/images/{image}', [AdminEquipmentController::class, 'destroyImage'])->name('equipments.images.destroy');
        Route::resource('articles', AdminArticleController::class)->except(['show']);
        Route::resource('inquiries', AdminContactInquiryController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::resource('careers', AdminCareerController::class)->only(['create', 'store']);

        Route::get('account', [AdminProfileController::class, 'edit'])->name('account.edit');
        Route::put('account', [AdminProfileController::class, 'updateProfile'])->name('account.update');
        Route::put('account/password', [AdminProfileController::class, 'updatePassword'])->name('account.password');

        // Restricted exclusively to Super Admin
        Route::middleware('super_admin')->group(function () {
            Route::resource('team-members', AdminTeamMemberController::class)->except(['show']);
            Route::resource('testimonials', AdminTestimonialController::class)->except(['show']);
            Route::resource('faqs', AdminFaqController::class)->except(['show']);
            Route::resource('certifications', AdminCertificationController::class)->except(['show']);
            Route::resource('hse-activities', AdminHseActivityController::class)->except(['show']);
            Route::resource('partners', AdminClientPartnerController::class)->except(['show']);

            Route::get('profile-tabs', [AdminCompanyProfileTabController::class, 'index'])->name('profile-tabs.index');
            Route::get('profile-tabs/{profileTab}/edit', [AdminCompanyProfileTabController::class, 'edit'])->name('profile-tabs.edit');
            Route::put('profile-tabs/{profileTab}', [AdminCompanyProfileTabController::class, 'update'])->name('profile-tabs.update');

            Route::get('legalities', [LegalitiesController::class, 'index'])->name('legalities.index');
            Route::put('legalities', [LegalitiesController::class, 'update'])->name('legalities.update');

            Route::get('subscribers', [AdminNewsletterSubscriberController::class, 'index'])->name('subscribers.index');
            Route::patch('subscribers/{subscriber}', [AdminNewsletterSubscriberController::class, 'update'])->name('subscribers.update');
            Route::delete('subscribers/{subscriber}', [AdminNewsletterSubscriberController::class, 'destroy'])->name('subscribers.destroy');
            Route::get('subscribers/export', [AdminNewsletterSubscriberController::class, 'export'])->name('subscribers.export');

            Route::get('settings', [AdminWebsiteSettingController::class, 'index'])->name('settings.index');
            Route::put('settings', [AdminWebsiteSettingController::class, 'update'])->name('settings.update');

            Route::get('categories', [AdminCategoryController::class, 'index'])->name('categories.index');
            Route::post('categories/projects', [AdminCategoryController::class, 'storeProjectCategory'])->name('categories.projects.store');
            Route::delete('categories/projects/{category}', [AdminCategoryController::class, 'destroyProjectCategory'])->name('categories.projects.destroy');
            Route::post('categories/articles', [AdminCategoryController::class, 'storeArticleCategory'])->name('categories.articles.store');
            Route::delete('categories/articles/{category}', [AdminCategoryController::class, 'destroyArticleCategory'])->name('categories.articles.destroy');

            Route::resource('users', AdminUserController::class)->except(['show']);

            Route::resource('careers', AdminCareerController::class)->only(['index', 'edit', 'update', 'destroy']);
            Route::patch('careers/applications/{application}', [AdminCareerController::class, 'updateApplicationStatus'])
                ->name('careers.applications.update');
            Route::delete('careers/applications/{application}', [AdminCareerController::class, 'destroyApplication'])
                ->name('careers.applications.destroy');
        });
    });
});
