<?php

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('students index lists all students', function () {
    $student = Student::factory()->create();

    $this->get('/students')
        ->assertOk()
        ->assertSee($student->name)
        ->assertSee($student->email)
        ->assertSee($student->phone);
});

test('student can be created', function () {
    $response = $this->post('/students', [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'phone' => '9812345678',
        'address' => 'Kathmandu',
        'date_of_birth' => '2000-01-01',
    ]);

    $response->assertRedirect(route('students.index'));
    $response->assertSessionHas('success', 'Student John Doe created successfully!');

    $this->assertDatabaseHas('students', [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'phone' => '9812345678',
        'address' => 'Kathmandu',
        'date_of_birth' => '2000-01-01',
    ]);
});

test('student creation validates input', function () {
    $response = $this->post('/students', [
        'name' => '',
        'email' => 'not-an-email',
        'phone' => '',
    ]);

    $response->assertSessionHasErrors(['name', 'email', 'phone']);
    $this->assertDatabaseCount('students', 0);
});

test('student email must be unique', function () {
    Student::factory()->create(['email' => 'taken@example.com']);

    $response = $this->post('/students', [
        'name' => 'Another Student',
        'email' => 'taken@example.com',
        'phone' => '9812345678',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertDatabaseCount('students', 1);
});

test('student details can be viewed', function () {
    $student = Student::factory()->create();

    $this->get("/students/{$student->id}")
        ->assertOk()
        ->assertSee($student->name)
        ->assertSee($student->email)
        ->assertSee($student->phone);
});

test('student can be updated', function () {
    $student = Student::factory()->create();

    $response = $this->put("/students/{$student->id}", [
        'name' => 'Updated Name',
        'email' => $student->email,
        'phone' => '9800000000',
        'address' => 'Pokhara',
        'date_of_birth' => '1999-05-05',
    ]);

    $response->assertRedirect("/students/{$student->id}");
    $response->assertSessionHas('success', 'Student updated successfully!');

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Updated Name',
        'phone' => '9800000000',
        'address' => 'Pokhara',
    ]);
});

test('student can be deleted', function () {
    $student = Student::factory()->create();

    $response = $this->delete("/students/{$student->id}");

    $response->assertRedirect('/students');
    $response->assertSessionHas('success', 'Student deleted successfully!');

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});
