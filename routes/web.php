<?php

use App\Http\Controllers\authentications\ForgotPasswordBasic;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\authentications\RegisterBasic;
use App\Http\Controllers\cards\CardBasic;
use App\Http\Controllers\ContentPlanController;
use App\Http\Controllers\dashboard\Analytics;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\extended_ui\PerfectScrollbar;
use App\Http\Controllers\extended_ui\TextDivider;
use App\Http\Controllers\GlobalSearchController;
use App\Http\Controllers\form_elements\BasicInput;
use App\Http\Controllers\form_elements\InputGroups;
use App\Http\Controllers\form_layouts\HorizontalForm;
use App\Http\Controllers\form_layouts\VerticalForm;
use App\Http\Controllers\icons\Boxicons;
use App\Http\Controllers\layouts\Blank;
use App\Http\Controllers\layouts\Container;
use App\Http\Controllers\layouts\Fluid;
use App\Http\Controllers\layouts\WithoutMenu;
use App\Http\Controllers\layouts\WithoutNavbar;
use App\Http\Controllers\ListSouvenirController;
use App\Http\Controllers\MonitoringStokSouvenirController;
use App\Http\Controllers\OperationalSouvenirController;
use App\Http\Controllers\pages\AccountSettingsAccount;
use App\Http\Controllers\pages\AccountSettingsConnections;
use App\Http\Controllers\pages\AccountSettingsNotifications;
use App\Http\Controllers\pages\MiscError;
use App\Http\Controllers\pages\MiscUnderMaintenance;
use App\Http\Controllers\produk_hukum\KeputusanDireksiController;
use App\Http\Controllers\tables\Basic as TablesBasic;
use App\Http\Controllers\user_interface\Accordion;
use App\Http\Controllers\user_interface\Alerts;
use App\Http\Controllers\user_interface\Badges;
use App\Http\Controllers\user_interface\Buttons;
use App\Http\Controllers\user_interface\Carousel;
use App\Http\Controllers\user_interface\Collapse;
use App\Http\Controllers\user_interface\Dropdowns;
use App\Http\Controllers\user_interface\Footer;
use App\Http\Controllers\user_interface\ListGroups;
use App\Http\Controllers\user_interface\Modals;
use App\Http\Controllers\user_interface\Navbar;
use App\Http\Controllers\user_interface\Offcanvas;
use App\Http\Controllers\user_interface\PaginationBreadcrumbs;
use App\Http\Controllers\user_interface\Progress;
use App\Http\Controllers\user_interface\Spinners;
use App\Http\Controllers\user_interface\TabsPills;
use App\Http\Controllers\user_interface\Toasts;
use App\Http\Controllers\user_interface\TooltipsPopovers;
use App\Http\Controllers\user_interface\Typography;
use App\Http\Controllers\Admin\AccountApprovalController;
use App\Http\Controllers\Admin\AdminManagementController;
use App\Http\Controllers\BirthdayNotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LoginBasic::class, 'index'])
    ->middleware('guest')
    ->name('home');

Route::middleware('guest')->group(function () {

    // Login Karyawan
    Route::get('/login-karyawan', [LoginBasic::class, 'employeeIndex'])
        ->name('employee-login');

    Route::post('/login-karyawan', [LoginBasic::class, 'employeeLogin'])
        ->name('employee-login.store');

    // Login Admin
    Route::get('/login-admin', [LoginBasic::class, 'index'])
        ->name('auth-login-basic');

    Route::post('/login-admin', [LoginBasic::class, 'login'])
        ->name('auth-login-basic.store');

    Route::get('/auth/register-basic', [RegisterBasic::class, 'index'])
        ->name('auth-register-basic');

    Route::post('/auth/register-basic', [RegisterBasic::class, 'register'])
        ->name('auth-register-basic.store');

    // forgot password
    Route::get('/auth/forgot-password-basic', [ForgotPasswordBasic::class, 'index'])
        ->name('auth-reset-password-basic');

    Route::post('/auth/forgot-password-basic', [ForgotPasswordBasic::class, 'sendResetLink'])
        ->name('password.email');

    Route::get('/auth/reset-password-basic/{token}', [ForgotPasswordBasic::class, 'showResetForm'])
        ->name('password.reset');

    Route::post('/auth/reset-password-basic', [ForgotPasswordBasic::class, 'resetPassword'])
        ->name('password.update');
});

Route::middleware('auth')->group(function () {

    // Notifikasi ulang tahun untuk Admin dan Karyawan
    Route::get('/notifications/birthdays', [BirthdayNotificationController::class, 'index'])
        ->name('notifications.birthdays');

    // Admin - Persetujuan Akun Karyawan
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/account-approval', [AccountApprovalController::class, 'index'])
            ->name('admin.account-approval.index');

        Route::get('/admin/account-approval/notifications', [AccountApprovalController::class, 'notifications'])
            ->name('admin.account-approval.notifications');

        Route::patch('/admin/account-approval/{id}/approve', [AccountApprovalController::class, 'approve'])
            ->name('admin.account-approval.approve');

        Route::patch('/admin/account-approval/{id}/reject', [AccountApprovalController::class, 'reject'])
            ->name('admin.account-approval.reject');

        Route::delete('/admin/account-approval/{id}/delete', [AccountApprovalController::class, 'delete'])
            ->name('admin.account-approval.delete');

        // Manajemen Akun Admin
        Route::get('/admin/management', [AdminManagementController::class, 'index'])
            ->name('admin.management.index');

        Route::post('/admin/management', [AdminManagementController::class, 'store'])
            ->name('admin.management.store');

        Route::patch('/admin/management/{id}/promote', [AdminManagementController::class, 'promote'])
            ->name('admin.management.promote');

        Route::patch('/admin/management/{id}/demote', [AdminManagementController::class, 'demote'])
            ->name('admin.management.demote');

        Route::delete('/admin/management/{id}', [AdminManagementController::class, 'destroy'])
            ->name('admin.management.destroy');

        // CRUD Employee - khusus Admin
        Route::resource('employee', EmployeeController::class)
            ->except(['index', 'show']);

        // CRUD Content Plan - khusus Admin
        Route::resource('content_plan', ContentPlanController::class)
            ->except(['index', 'show']);

        // CRUD List Souvenir - khusus Admin
        Route::resource('list_souvenir', ListSouvenirController::class)
            ->except(['index', 'show']);

        // CRUD Operational Souvenir - khusus Admin
        Route::resource('operationalsouvenir', OperationalSouvenirController::class)
            ->except(['index', 'show']);
    });

    // logout
    Route::post('/auth/logout', [LoginBasic::class, 'logout'])
        ->name('auth-logout');

    // global search (read-only, throttle 60 permintaan per menit)
    Route::get('/global-search', [GlobalSearchController::class, 'search'])
        ->middleware('throttle:60,1')
        ->name('global-search');

    // dashboard
    Route::get('/dashboard', [Analytics::class, 'index'])
        ->name('dashboard-analytics');

    // Main resources - dapat diakses Admin dan Karyawan untuk melihat data
    Route::resource('employee', EmployeeController::class)
        ->only(['index', 'show']);

    Route::resource('content_plan', ContentPlanController::class)
        ->only(['index', 'show']);

    Route::resource('list_souvenir', ListSouvenirController::class)
        ->only(['index', 'show']);

    // Monitoring Stok Souvenir - dapat diakses Admin dan Karyawan
    Route::get('/monitoring-stok-souvenir', [MonitoringStokSouvenirController::class, 'index'])
        ->name('monitoring-stok-souvenir.index');

    Route::resource('operationalsouvenir', OperationalSouvenirController::class)
        ->only(['index', 'show']);

    // Produk Hukum - TIDAK DIUBAH
    Route::resource('keputusandireksi', KeputusanDireksiController::class);

    // layout
    Route::get('/layouts/without-menu', [WithoutMenu::class, 'index'])
        ->name('layouts-without-menu');

    Route::get('/layouts/without-navbar', [WithoutNavbar::class, 'index'])
        ->name('layouts-without-navbar');

    Route::get('/layouts/fluid', [Fluid::class, 'index'])
        ->name('layouts-fluid');

    Route::get('/layouts/container', [Container::class, 'index'])
        ->name('layouts-container');

    Route::get('/layouts/blank', [Blank::class, 'index'])
        ->name('layouts-blank');

    // pages
    Route::get('/pages/account-settings-account', [AccountSettingsAccount::class, 'index'])
        ->name('pages-account-settings-account');

    Route::get('/pages/account-settings-notifications', [AccountSettingsNotifications::class, 'index'])
        ->name('pages-account-settings-notifications');

    Route::get('/pages/account-settings-connections', [AccountSettingsConnections::class, 'index'])
        ->name('pages-account-settings-connections');

    Route::get('/pages/misc-error', [MiscError::class, 'index'])
        ->name('pages-misc-error');

    Route::get('/pages/misc-under-maintenance', [MiscUnderMaintenance::class, 'index'])
        ->name('pages-misc-under-maintenance');

    // cards
    Route::get('/cards/basic', [CardBasic::class, 'index'])
        ->name('cards-basic');

    // User Interface
    Route::get('/ui/accordion', [Accordion::class, 'index'])
        ->name('ui-accordion');

    Route::get('/ui/alerts', [Alerts::class, 'index'])
        ->name('ui-alerts');

    Route::get('/ui/badges', [Badges::class, 'index'])
        ->name('ui-badges');

    Route::get('/ui/buttons', [Buttons::class, 'index'])
        ->name('ui-buttons');

    Route::get('/ui/carousel', [Carousel::class, 'index'])
        ->name('ui-carousel');

    Route::get('/ui/collapse', [Collapse::class, 'index'])
        ->name('ui-collapse');

    Route::get('/ui/dropdowns', [Dropdowns::class, 'index'])
        ->name('ui-dropdowns');

    Route::get('/ui/footer', [Footer::class, 'index'])
        ->name('ui-footer');

    Route::get('/ui/list-groups', [ListGroups::class, 'index'])
        ->name('ui-list-groups');

    Route::get('/ui/modals', [Modals::class, 'index'])
        ->name('ui-modals');

    Route::get('/ui/navbar', [Navbar::class, 'index'])
        ->name('ui-navbar');

    Route::get('/ui/offcanvas', [Offcanvas::class, 'index'])
        ->name('ui-offcanvas');

    Route::get('/ui/pagination-breadcrumbs', [PaginationBreadcrumbs::class, 'index'])
        ->name('ui-pagination-breadcrumbs');

    Route::get('/ui/progress', [Progress::class, 'index'])
        ->name('ui-progress');

    Route::get('/ui/spinners', [Spinners::class, 'index'])
        ->name('ui-spinners');

    Route::get('/ui/tabs-pills', [TabsPills::class, 'index'])
        ->name('ui-tabs-pills');

    Route::get('/ui/toasts', [Toasts::class, 'index'])
        ->name('ui-toasts');

    Route::get('/ui/tooltips-popovers', [TooltipsPopovers::class, 'index'])
        ->name('ui-tooltips-popovers');

    Route::get('/ui/typography', [Typography::class, 'index'])
        ->name('ui-typography');

    // extended ui
    Route::get('/extended/ui-perfect-scrollbar', [PerfectScrollbar::class, 'index'])
        ->name('extended-ui-perfect-scrollbar');

    Route::get('/extended/ui-text-divider', [TextDivider::class, 'index'])
        ->name('extended-ui-text-divider');

    // icons
    Route::get('/icons/boxicons', [Boxicons::class, 'index'])
        ->name('icons-boxicons');

    // form elements
    Route::get('/forms/basic-inputs', [BasicInput::class, 'index'])
        ->name('forms-basic-inputs');

    Route::get('/forms/input-groups', [InputGroups::class, 'index'])
        ->name('forms-input-groups');

    // form layouts
    Route::get('/form/layouts-vertical', [VerticalForm::class, 'index'])
        ->name('form-layouts-vertical');

    Route::get('/form/layouts-horizontal', [HorizontalForm::class, 'index'])
        ->name('form-layouts-horizontal');

    // tables
    Route::get('/tables/basic', [TablesBasic::class, 'index'])
        ->name('tables-basic');
});