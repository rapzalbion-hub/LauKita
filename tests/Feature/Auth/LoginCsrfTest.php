<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;

class LoginCsrfTest extends TestCase
{
    public function test_login_page_is_not_cached_and_submit_uses_the_active_session(): void
    {
        $page = $this->get(route('login'));
        $page->assertOk()->assertSee('name="_token"', false);
        $cacheControl = strtolower((string) $page->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('no-cache', $cacheControl);

        $this->post(route('login.submit'), [
            'email' => 'invalid-login-probe@example.invalid',
            'password' => 'invalid-password',
        ])->assertSessionHasErrors('email');
    }
}
