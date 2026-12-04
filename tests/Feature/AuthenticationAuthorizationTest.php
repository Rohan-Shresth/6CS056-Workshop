<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_hashed_password_and_default_user_role(): void
    {
        $this->post('/register', [
            'name' => 'Avery Staff',
            'email' => 'avery@example.com',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
            'role' => 'admin',
        ])->assertRedirect(route('courses.index'));

        $user = User::where('email', 'avery@example.com')->firstOrFail();

        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('secure-password', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_rejects_duplicate_email_and_mismatched_passwords(): void
    {
        User::factory()->create(['email' => 'avery@example.com']);

        $this->from('/register')->post('/register', [
            'name' => 'Another Avery',
            'email' => 'avery@example.com',
            'password' => 'secure-password',
            'password_confirmation' => 'different-password',
        ])->assertRedirect('/register')->assertSessionHasErrors(['email', 'password']);
    }

    public function test_login_protects_routes_and_logout_clears_authentication(): void
    {
        $user = User::factory()->create(['password' => 'secure-password']);

        $this->get('/courses')->assertRedirect(route('login'));
        $this->get('/students')->assertRedirect(route('login'));

        $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'secure-password',
        ])->assertRedirect(route('students.index'));

        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get('/courses')->assertRedirect(route('login'));
    }

    public function test_course_owners_are_isolated_and_admin_can_manage_every_course(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $course = $owner->courses()->create($this->courseAttributes());

        $this->actingAs($otherUser)->get(route('courses.index'))->assertDontSee($course->name);
        $this->get(route('courses.show', $course))->assertForbidden();
        $this->put(route('courses.update', $course), $this->courseAttributes('Updated course'))->assertForbidden();
        $this->delete(route('courses.destroy', $course))->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('courses.index'))->assertSee($course->name);
        $this->get(route('courses.show', $course))->assertOk();
        $this->put(route('courses.update', $course), $this->courseAttributes('Updated course'))->assertRedirect(route('courses.show', $course));
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Updated course']);
    }

    /**
     * @return array<string, bool|int|string>
     */
    private function courseAttributes(string $name = 'Owned course'): array
    {
        return [
            'name' => $name,
            'description' => 'Course description',
            'duration' => 8,
            'fee' => 450,
            'difficulty' => 'Medium',
            'is_active' => true,
        ];
    }
}
