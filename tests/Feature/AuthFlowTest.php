<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Auth\SessionGuard;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    public function test_registration_creates_and_authenticates_user(): void
    {
        $this->useInMemoryUsers();

        $this->post('/register', [
            'name' => 'Trip Planner',
            'email' => 'planner@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
        $this->assertSame('planner@example.test', Auth::user()->email);
        $this->assertTrue(Hash::check('password123', Auth::user()->password));
    }

    public function test_duplicate_registration_email_is_rejected(): void
    {
        $this->useInMemoryUsers([
            new User(['name' => 'Existing', 'email' => 'taken@example.test', 'password' => Hash::make('password123')]),
        ]);

        $this->from('/register')->post('/register', [
            'name' => 'New User',
            'email' => 'taken@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/register')->assertSessionHasErrors('email');
    }

    public function test_login_rejects_invalid_credentials_with_a_general_error(): void
    {
        $this->useInMemoryUsers();

        $this->from('/login')->post('/login', [
            'email' => 'missing@example.test',
            'password' => 'incorrect-password',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');
    }

    /** @param list<User> $users */
    private function useInMemoryUsers(array $users = []): void
    {
        $provider = new class($users, $this->app['hash']) extends EloquentUserProvider implements UserProvider
        {
            /** @param list<User> $users */
            public function __construct(private array $users, $hasher)
            {
                parent::__construct($hasher, User::class);
            }

            public function retrieveByCredentials(array $credentials): ?Authenticatable
            {
                foreach ($this->users as $user) {
                    if ($user->email === ($credentials['email'] ?? null)) {
                        return $user;
                    }
                }

                return null;
            }

            public function createUser(array $attributes): User
            {
                $user = new User($attributes);
                $user->id = count($this->users) + 1;
                $this->users[] = $user;

                return $user;
            }
        };

        Auth::setProvider($provider);
        Auth::extend('session', fn ($app, $name, $config) => new SessionGuard(
            $name,
            $provider,
            $app['session.store'],
            $app['request'],
        ));
        Auth::forgetGuards();
    }
}
