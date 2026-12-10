<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCourseCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_crud_and_email_validation(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/')->assertOk();
        $this->get('/students')
            ->assertOk()
            ->assertSee('No students found.')
            ->assertSee('Training Institute');
        $this->get('/students/9999')->assertNotFound();

        $this->post('/students', [
            'name' => 'Avery Student',
            'email' => 'avery@example.com',
            'phone' => '555-0100',
            'address' => 'Main Street',
            'date_of_birth' => '2000-01-02',
        ])->assertRedirect('/students')->assertSessionHas('success', 'Student Avery Student created successfully!');

        $student = Student::firstOrFail();
        $this->assertDatabaseHas('students', ['email' => 'avery@example.com']);
        $this->get('/students')
            ->assertSee('<tbody id="student-table-body"></tbody>', false)
            ->assertDontSee('avery@example.com');
        $this->getJson('/students/data?page=1')
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1)
            ->assertJsonPath('students.0.email', 'avery@example.com');
        $this->get("/students/{$student->id}")->assertOk()->assertSee('Main Street')->assertSee('02 Jan 2000')->assertSee('Age:');
        $this->get("/students/{$student->id}/edit")->assertOk()->assertSee('name="_method" value="PUT"', false);

        $this->put("/students/{$student->id}", [
            'name' => 'Avery Updated',
            'email' => 'avery@example.com',
            'phone' => '555-0101',
            'address' => '',
            'date_of_birth' => '',
        ])->assertRedirect(route('students.show', $student))->assertSessionHas('success', 'Student updated successfully!');
        $this->assertDatabaseHas('students', ['id' => $student->id, 'name' => 'Avery Updated']);

        $this->from('/students/create')->post('/students', [
            'name' => 'Another Student',
            'email' => 'avery@example.com',
            'phone' => '555-0102',
        ])->assertRedirect('/students/create')->assertSessionHasErrors(['email']);

        $this->from('/students/create')->post('/students', [
            'name' => 'Preserved Name',
            'email' => 'not-an-email',
            'phone' => '',
        ])->assertRedirect('/students/create')->assertSessionHasErrors(['email', 'phone']);
        $this->get('/students/create')
            ->assertSee('value="Preserved Name"', false)
            ->assertSee('value="not-an-email"', false);

        $this->delete("/students/{$student->id}")
            ->assertRedirect('/students')
            ->assertSessionHas('success', 'Student deleted successfully!');
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_course_crud_and_validation(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/courses')
            ->assertOk()
            ->assertSee('No courses found.')
            ->assertSee('Students')
            ->assertSee('Courses')
            ->assertSee('Training Institute Management System');
        $this->get('/courses/9999')->assertNotFound();
        $this->get('/courses/create')->assertOk()->assertSee('name="_token"', false);

        $this->post('/courses', [
            'name' => 'Web Development',
            'description' => 'An introductory course.',
            'duration' => '8',
            'fee' => '450.00',
            'difficulty' => 'Medium',
            'is_active' => '1',
        ])->assertRedirect('/courses')->assertSessionHas('success', 'Course Web Development created successfully!');

        $course = Course::firstOrFail();
        $this->assertDatabaseHas('courses', ['name' => 'Web Development', 'is_active' => true]);
        $this->get('/courses')->assertSee('Web Development')->assertSee('Active');
        $this->getJson('/courses/search?search=Development')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.name', 'Web Development');
        $this->get("/courses/{$course->id}")->assertOk()->assertSee('An introductory course.');
        $this->get("/courses/{$course->id}/edit")->assertOk()->assertSee('name="_method" value="PUT"', false);

        $this->put("/courses/{$course->id}", [
            'name' => 'Web Development Updated',
            'description' => '',
            'duration' => '10',
            'fee' => '500',
            'difficulty' => 'Hard',
            'is_active' => '0',
        ])->assertRedirect(route('courses.show', $course))->assertSessionHas('success', 'Course updated successfully!');
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Web Development Updated', 'is_active' => false]);

        $this->from('/courses/create')->post('/courses', [
            'name' => '',
            'description' => '',
            'duration' => 'many',
            'fee' => 'free',
            'difficulty' => 'Expert',
            'is_active' => '0',
        ])->assertRedirect('/courses/create')->assertSessionHasErrors(['name', 'duration', 'fee', 'difficulty']);

        $this->delete("/courses/{$course->id}")
            ->assertRedirect('/courses')
            ->assertSessionHas('success', 'Course deleted successfully!');
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_course_search_respects_user_and_admin_access(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $user->courses()->create([
            'name' => 'Laravel Basics',
            'duration' => 8,
            'fee' => 450,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);
        $anotherUser->courses()->create([
            'name' => 'Laravel Advanced',
            'duration' => 10,
            'fee' => 500,
            'difficulty' => 'Hard',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->getJson('/courses/search?search=Laravel')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.name', 'Laravel Basics');

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->getJson('/courses/search?search=Laravel')
            ->assertOk()
            ->assertJsonCount(2);
    }

    public function test_student_data_search_is_paginated(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (range(1, 11) as $number) {
            Student::create([
                'name' => "Learner {$number}",
                'email' => "learner{$number}@example.com",
                'phone' => '555-01'.str_pad((string) $number, 2, '0', STR_PAD_LEFT),
            ]);
        }

        $this->getJson('/students/data?page=1')
            ->assertOk()
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2);

        $this->getJson('/students/data?search=Learner%2011&page=2')
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('students.0.name', 'Learner 11')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1);
    }
}
