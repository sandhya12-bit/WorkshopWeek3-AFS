<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeUser(string $role = 'user'): User
{
    $user = User::factory()->create();
    $user->role = $role;
    $user->save();

    return $user;
}

function makeCourse(User $owner, string $name): Course
{
    return $owner->courses()->create([
        'name' => $name,
        'description' => 'Test course',
        'duration' => 6,
        'fee' => 150,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);
}

function makeStudents(int $count): void
{
    for ($i = 1; $i <= $count; $i++) {
        Student::create([
            'name' => "Test Student {$i}",
            'email' => "student{$i}@example.com",
            'phone' => '98000000' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
        ]);
    }
}

/* ---------------- Course search ---------------- */

test('course page loads normally with the search box', function () {
    $user = makeUser();
    makeCourse($user, 'Laravel Basics');

    $this->actingAs($user)
        ->get('/courses')
        ->assertOk()
        ->assertSee('course-search', false)
        ->assertSee('Laravel Basics');
});

test('searching returns matching courses as JSON', function () {
    $user = makeUser();
    makeCourse($user, 'Laravel Basics');
    makeCourse($user, 'Advanced PHP');

    $this->actingAs($user)
        ->getJson('/courses/search?search=php')
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.name', 'Advanced PHP');
});

test('searching for a non-existing course returns an empty list', function () {
    $user = makeUser();
    makeCourse($user, 'Laravel Basics');

    $this->actingAs($user)
        ->getJson('/courses/search?search=xyz')
        ->assertOk()
        ->assertExactJson([]);
});

test('clearing the search returns all courses again', function () {
    $user = makeUser();
    makeCourse($user, 'Laravel Basics');
    makeCourse($user, 'Advanced PHP');

    $this->actingAs($user)
        ->getJson('/courses/search?search=')
        ->assertOk()
        ->assertJsonCount(2);
});

test('a normal user cannot search another user\'s courses', function () {
    $userA = makeUser();
    $userB = makeUser();
    makeCourse($userA, 'Laravel Basics');
    makeCourse($userB, 'Laravel Advanced');

    $this->actingAs($userB)
        ->getJson('/courses/search?search=laravel')
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.name', 'Laravel Advanced');
});

test('an admin can search all courses', function () {
    $userA = makeUser();
    $userB = makeUser();
    $admin = makeUser('admin');
    makeCourse($userA, 'Laravel Basics');
    makeCourse($userB, 'Laravel Advanced');

    $this->actingAs($admin)
        ->getJson('/courses/search?search=laravel')
        ->assertOk()
        ->assertJsonCount(2);
});

test('a guest cannot use the course search endpoint', function () {
    $this->getJson('/courses/search?search=laravel')->assertUnauthorized();
});

/* ---------------- Student pagination and search ---------------- */

test('the student page loads without retrieving students in index()', function () {
    makeStudents(5);

    $this->actingAs(makeUser())
        ->get('/students')
        ->assertOk()
        ->assertViewMissing('students')
        ->assertDontSee('Test Student 1')
        ->assertSee('student-table-body', false);
});

test('the first page returns 10 students and the last page number', function () {
    makeStudents(25);

    $this->actingAs(makeUser())
        ->getJson('/students/data?page=1')
        ->assertOk()
        ->assertJsonCount(10, 'students')
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 3);
});

test('next pages load the correct students', function () {
    makeStudents(25);
    $user = makeUser();

    $this->actingAs($user)
        ->getJson('/students/data?page=2')
        ->assertJsonCount(10, 'students')
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('students.0.name', 'Test Student 11');

    $this->actingAs($user)
        ->getJson('/students/data?page=3')
        ->assertJsonCount(5, 'students')
        ->assertJsonPath('current_page', 3);
});

test('a page number beyond the last page falls back to the last page', function () {
    makeStudents(25);

    $this->actingAs(makeUser())
        ->getJson('/students/data?page=99')
        ->assertJsonPath('current_page', 3);
});

test('searching returns matching students and starts from page 1', function () {
    makeStudents(25);
    Student::create(['name' => 'John Smith', 'email' => 'john@example.com', 'phone' => '9800000101']);

    $this->actingAs(makeUser())
        ->getJson('/students/data?search=john&page=1')
        ->assertOk()
        ->assertJsonCount(1, 'students')
        ->assertJsonPath('students.0.name', 'John Smith')
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1);
});

test('searching with no results returns an empty list', function () {
    makeStudents(5);

    $this->actingAs(makeUser())
        ->getJson('/students/data?search=xyz')
        ->assertOk()
        ->assertJsonCount(0, 'students')
        ->assertJsonPath('last_page', 1);
});

test('a guest cannot load student data', function () {
    $this->getJson('/students/data')->assertUnauthorized();
});
