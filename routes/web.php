<?php

use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::inertia('/auth/login', 'Auth/Login')->name('login');
    Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');
});

Route::middleware('auth')->group(function () {
    Route::inertia('/', 'Dashboard')->name('home');
    Route::resource('events', EventController::class)->except('show');
    Route::get('/attachments/{attachment}', [AttachmentController::class, 'show'])->name('attachments.show');
    Route::post('/logout', LogoutController::class)->name('logout');

    if (app()->environment(['local', 'testing'])) {
        Route::prefix('template')->name('template.')->group(function () {
            Route::inertia('/forms/form-control', 'Template/Forms/FormControl')->name('forms.form-control');
            Route::inertia('/forms/select', 'Template/Forms/Select')->name('forms.select');
            Route::inertia('/forms/checks-radios', 'Template/Forms/ChecksRadios')->name('forms.checks-radios');
            Route::inertia('/forms/input-group', 'Template/Forms/InputGroup')->name('forms.input-group');
            Route::inertia('/forms/floating-labels', 'Template/Forms/FloatingLabels')->name('forms.floating-labels');
            Route::inertia('/forms/layout', 'Template/Forms/Layout')->name('forms.layout');
            Route::inertia('/forms/validation', 'Template/Forms/Validation')->name('forms.validation');
            Route::inertia('/forms/range', 'Template/Forms/Range')->name('forms.range');
            Route::inertia('/forms/chip-input', 'Template/Forms/ChipInput')->name('forms.chip-input');
            Route::inertia('/auth/login', 'Template/Auth/Login')->name('auth.login');
            Route::inertia('/auth/register', 'Template/Auth/Register')->name('auth.register');
            Route::inertia('/auth/check-email', 'Template/Auth/CheckEmail')->name('auth.check-email');
            Route::inertia('/auth/reset-password', 'Template/Auth/ResetPassword')->name('auth.reset-password');
            Route::inertia('/auth/change-password', 'Template/Auth/ChangePassword')->name('auth.change-password');
            Route::inertia('/auth/password-changed', 'Template/Auth/PasswordChanged')->name('auth.password-changed');
            Route::inertia('/errors/404', 'Template/Errors/NotFound')->name('errors.404');
            Route::inertia('/errors/500', 'Template/Errors/ServerError')->name('errors.500');
            Route::inertia('/components/cards', 'Template/Components/Cards')->name('components.cards');
            Route::inertia('/components/buttons', 'Template/Components/Buttons')->name('components.buttons');
            Route::inertia('/components/button-group', 'Template/Components/ButtonGroup')->name('components.button-group');
            Route::inertia('/components/badge', 'Template/Components/Badges')->name('components.badge');
            Route::inertia('/components/alerts', 'Template/Components/Alerts')->name('components.alerts');
            Route::inertia('/components/list-group', 'Template/Components/ListGroup')->name('components.list-group');
            Route::inertia('/components/tables', 'Template/Components/Tables')->name('components.tables');
            Route::inertia('/components/progress', 'Template/Components/Progress')->name('components.progress');
            Route::inertia('/components/spinners', 'Template/Components/Spinners')->name('components.spinners');
            Route::inertia('/components/breadcrumb', 'Template/Components/Breadcrumbs')->name('components.breadcrumb');
            Route::inertia('/components/pagination', 'Template/Components/Pagination')->name('components.pagination');
            Route::inertia('/components/placeholders', 'Template/Components/Placeholders')->name('components.placeholders');
            Route::inertia('/components/accordion', 'Template/Components/Accordion')->name('components.accordion');
            Route::inertia('/components/chip', 'Template/Components/Chips')->name('components.chip');
            Route::inertia('/components/collapse', 'Template/Components/Collapse')->name('components.collapse');
            Route::inertia('/components/dropdowns', 'Template/Components/Dropdowns')->name('components.dropdowns');
            Route::inertia('/components/modals', 'Template/Components/Modals')->name('components.modals');
            Route::inertia('/components/navs-tabs', 'Template/Components/Tabs')->name('components.navs-tabs');
            Route::inertia('/components/toasts', 'Template/Components/Toasts')->name('components.toasts');
        });
    }
});
