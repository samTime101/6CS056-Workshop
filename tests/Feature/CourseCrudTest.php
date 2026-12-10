<?php

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('courses index lists all courses', function () {
    $course = Course::factory()->create();

    $this->get('/courses')
        ->assertOk()
        ->assertSee($course->name)
        ->assertSee($course->difficulty)
        ->assertSee((string) $course->duration);
});

test('course can be created', function () {
    $response = $this->post('/courses', [
        'name' => 'Laravel Fundamentals',
        'description' => 'Learn the basics of Laravel.',
        'duration' => 12,
        'fee' => 1500.50,
        'difficulty' => 'Medium',
        'is_active' => '1',
    ]);

    $response->assertRedirect(route('courses.index'));
    $response->assertSessionHas('success', 'Course Laravel Fundamentals created successfully!');

    $this->assertDatabaseHas('courses', [
        'name' => 'Laravel Fundamentals',
        'duration' => 12,
        'fee' => 1500.50,
        'difficulty' => 'Medium',
        'is_active' => 1,
    ]);
});

test('course creation validates input', function () {
    $response = $this->post('/courses', [
        'name' => '',
        'duration' => 0,
        'fee' => -1,
        'difficulty' => 'Impossible',
        'is_active' => 'not-a-boolean',
    ]);

    $response->assertSessionHasErrors(['name', 'duration', 'fee', 'difficulty', 'is_active']);
    $this->assertDatabaseCount('courses', 0);
});

test('course details can be viewed', function () {
    $course = Course::factory()->create();

    $this->get("/courses/{$course->id}")
        ->assertOk()
        ->assertSee($course->name)
        ->assertSee($course->description)
        ->assertSee($course->difficulty);
});

test('course can be updated', function () {
    $course = Course::factory()->create(['is_active' => true]);

    $response = $this->put("/courses/{$course->id}", [
        'name' => 'Advanced Laravel',
        'description' => 'Deep dive into Laravel.',
        'duration' => 20,
        'fee' => 2500.00,
        'difficulty' => 'Hard',
        'is_active' => '0',
    ]);

    $response->assertRedirect("/courses/{$course->id}");
    $response->assertSessionHas('success', 'Course updated successfully!');

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Advanced Laravel',
        'duration' => 20,
        'fee' => 2500.00,
        'difficulty' => 'Hard',
        'is_active' => 0,
    ]);
});

test('course can be deleted', function () {
    $course = Course::factory()->create();

    $response = $this->delete("/courses/{$course->id}");

    $response->assertRedirect('/courses');
    $response->assertSessionHas('success', 'Course deleted successfully!');

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});
