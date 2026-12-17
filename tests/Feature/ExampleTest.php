<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertSee('preloader');
    }

    public function test_admin_panel_is_hidden_and_requires_login(): void
    {
        $this->get('/'.config('admin.path'))->assertRedirect(route('admin.login'));
        $this->get('/'.config('admin.path').'/login')->assertOk()->assertSee('noindex');
    }

    public function test_locale_switch_only_accepts_id_and_en(): void
    {
        $this->get('/locale/en')->assertRedirect();
        $this->assertSame('en', session('locale'));

        $this->get('/locale/xx')->assertRedirect();
        $this->assertSame('en', session('locale'));
    }
}
