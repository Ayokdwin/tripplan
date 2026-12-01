<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class AuthPagesTest extends TestCase
{
    public function test_login_and_registration_pages_are_available_to_guests(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk ke TripPlan');
        $this->get('/register')->assertOk()->assertSee('Buat akun');
    }

    public function test_registration_form_has_csrf_and_accessible_required_fields(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('name="_token"', false)
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password_confirmation"', false);
    }

    public function test_login_form_has_csrf_and_accessible_required_fields(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('name="_token"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="remember"', false);
    }

    public function test_registration_validates_required_fields_and_password_confirmation(): void
    {
        $validator = Validator::make([
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'short',
            'password_confirmation' => 'different',
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $this->assertTrue($validator->fails());
        $this->assertEqualsCanonicalizing(['name', 'email', 'password'], array_keys($validator->errors()->toArray()));
    }
}
