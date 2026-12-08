<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\RouteCollection;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TemplatePagesTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{string, string}> */
    public static function templatePages(): array
    {
        return [
            'form control' => ['forms.form-control', 'Template/Forms/FormControl'],
            'select' => ['forms.select', 'Template/Forms/Select'],
            'checks and radios' => ['forms.checks-radios', 'Template/Forms/ChecksRadios'],
            'input group' => ['forms.input-group', 'Template/Forms/InputGroup'],
            'floating labels' => ['forms.floating-labels', 'Template/Forms/FloatingLabels'],
            'form layout' => ['forms.layout', 'Template/Forms/Layout'],
            'validation' => ['forms.validation', 'Template/Forms/Validation'],
            'range' => ['forms.range', 'Template/Forms/Range'],
            'chip input' => ['forms.chip-input', 'Template/Forms/ChipInput'],
            'register' => ['auth.register', 'Template/Auth/Register'],
            'check email' => ['auth.check-email', 'Template/Auth/CheckEmail'],
            'reset password' => ['auth.reset-password', 'Template/Auth/ResetPassword'],
            'change password' => ['auth.change-password', 'Template/Auth/ChangePassword'],
            'password changed' => ['auth.password-changed', 'Template/Auth/PasswordChanged'],
            '404' => ['errors.404', 'Template/Errors/NotFound'],
            '500' => ['errors.500', 'Template/Errors/ServerError'],
            'cards' => ['components.cards', 'Template/Components/Cards'],
            'buttons' => ['components.buttons', 'Template/Components/Buttons'],
            'button group' => ['components.button-group', 'Template/Components/ButtonGroup'],
            'badges' => ['components.badge', 'Template/Components/Badges'],
            'alerts' => ['components.alerts', 'Template/Components/Alerts'],
            'list group' => ['components.list-group', 'Template/Components/ListGroup'],
            'tables' => ['components.tables', 'Template/Components/Tables'],
            'progress' => ['components.progress', 'Template/Components/Progress'],
            'spinners' => ['components.spinners', 'Template/Components/Spinners'],
            'pagination' => ['components.pagination', 'Template/Components/Pagination'],
            'placeholders' => ['components.placeholders', 'Template/Components/Placeholders'],
            'accordion' => ['components.accordion', 'Template/Components/Accordion'],
            'chip' => ['components.chip', 'Template/Components/Chips'],
            'collapse' => ['components.collapse', 'Template/Components/Collapse'],
            'modals' => ['components.modals', 'Template/Components/Modals'],
            'navs-tabs' => ['components.navs-tabs', 'Template/Components/Tabs'],
            'toasts' => ['components.toasts', 'Template/Components/Toasts'],
        ];
    }

    #[DataProvider('templatePages')]
    public function test_authenticated_user_gets_template_page(string $routeName, string $component): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route("template.{$routeName}"));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page): Assert => $page->component($component, false));
    }

    public function test_guest_is_redirected_to_login_from_template_page(): void
    {
        $this->get(route('template.forms.form-control'))->assertRedirect(route('login'));
    }

    /** @return array<string, array{string}> */
    public static function retiredTemplatePaths(): array
    {
        return [
            'breadcrumb' => ['/template/components/breadcrumb'],
            'dropdowns' => ['/template/components/dropdowns'],
        ];
    }

    #[DataProvider('retiredTemplatePaths')]
    public function test_retired_template_pages_are_not_available(string $path): void
    {
        $this->actingAs(User::factory()->create())->get($path)->assertNotFound();
    }

    public function test_template_routes_are_absent_in_production(): void
    {
        $originalEnvironment = $this->app['env'];
        $originalRoutes = Route::getRoutes();

        try {
            $this->app['env'] = 'production';
            Route::setRoutes(new RouteCollection);
            require base_path('routes/web.php');

            $this->actingAs(User::factory()->create())
                ->get('/template/forms/form-control')
                ->assertNotFound();
        } finally {
            Route::setRoutes($originalRoutes);
            $this->app['env'] = $originalEnvironment;
        }
    }
}
