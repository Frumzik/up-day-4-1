<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Enums\PaymentMethod;
use App\Models\Application;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_user_can_register(): void
    {
        $this->post('/register', [
            'login' => 'student1',
            'password' => 'password123',
            'full_name' => 'Иванов Иван Иванович',
            'phone' => '+7 (900) 123-45-67',
            'email' => 'ivanov@example.com',
        ])->assertRedirect('/cabinet');

        $this->assertAuthenticated();
    }

    public function test_registration_rejects_invalid_login_and_short_password(): void
    {
        $this->post('/register', [
            'login' => 'ab_1',
            'password' => 'short',
            'full_name' => 'Иванов Иван',
            'phone' => '+79001234567',
            'email' => 'ivanov@example.com',
        ])->assertSessionHasErrors(['login', 'password']);
    }

    public function test_wrong_credentials_show_error(): void
    {
        $this->post('/login', ['login' => 'Admin26', 'password' => 'wrong'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_admin_logs_in_with_given_credentials(): void
    {
        $this->post('/login', ['login' => 'Admin26', 'password' => 'Demo20'])
            ->assertRedirect('/admin/applications');
    }

    public function test_user_creates_application_with_new_status(): void
    {
        $user = $this->createUser();

        $this->actingAs($user)->post('/applications', [
            'course_id' => Course::first()->id,
            'start_date' => now()->addWeek()->toDateString(),
            'payment_method' => PaymentMethod::Cash->value,
        ])->assertRedirect('/cabinet');

        $this->assertSame(ApplicationStatus::New, $user->applications()->first()->status);
    }

    public function test_admin_changes_status_and_user_leaves_review(): void
    {
        $user = $this->createUser();
        $application = $user->applications()->create([
            'course_id' => Course::first()->id,
            'start_date' => now()->addWeek(),
            'payment_method' => PaymentMethod::Transfer,
        ]);
        $admin = User::where('login', 'Admin26')->first();

        $this->actingAs($admin)
            ->patch("/admin/applications/{$application->id}", ['status' => ApplicationStatus::Completed->value])
            ->assertRedirect();

        $this->actingAs($user)
            ->post("/applications/{$application->id}/review", ['review' => 'Отличный курс'])
            ->assertRedirect();

        $application->refresh();
        $this->assertSame(ApplicationStatus::Completed, $application->status);
        $this->assertSame('Отличный курс', $application->review);
    }

    public function test_regular_user_cannot_open_admin_panel(): void
    {
        $this->actingAs($this->createUser())->get('/admin/applications')->assertForbidden();
    }

    public function test_user_cannot_review_foreign_application(): void
    {
        $owner = $this->createUser('owner01');
        $application = $owner->applications()->create([
            'course_id' => Course::first()->id,
            'start_date' => now()->addWeek(),
            'payment_method' => PaymentMethod::Cash,
            'status' => ApplicationStatus::Completed,
        ]);

        $this->actingAs($this->createUser('stranger1'))
            ->post("/applications/{$application->id}/review", ['review' => 'Чужой отзыв'])
            ->assertForbidden();
    }

    public function test_pages_render(): void
    {
        $this->get('/login')->assertOk()->assertSee('Еще не зарегистрированы?');
        $this->get('/register')->assertOk();

        $user = $this->createUser();
        $this->actingAs($user)->get('/cabinet')->assertOk();
        $this->actingAs($user)->get('/applications/create')->assertOk();

        $admin = User::where('login', 'Admin26')->first();
        $this->actingAs($admin)->get('/admin/applications')->assertOk();
    }

    private function createUser(string $login = 'student1'): User
    {
        return User::create([
            'login' => $login,
            'password' => 'password123',
            'full_name' => 'Иванов Иван Иванович',
            'phone' => '+79001234567',
            'email' => "{$login}@example.com",
        ]);
    }
}
