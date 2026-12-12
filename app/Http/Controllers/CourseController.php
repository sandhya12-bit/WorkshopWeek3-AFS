<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Admin sees all courses, a normal user sees only their own
        $query = $user->role === 'admin'
            ? Course::query()
            : $user->courses();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $courses = $query->latest()->get();

        // fetch() requests get JSON, normal page visits get the HTML page
        if ($request->ajax()) {
            return response()->json($courses, 200);
        }

        return view('course.list', [
            'courses' => $courses,
        ]);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(StoreCourseRequest $request)
    {
        $course = $request->user()->courses()->create($request->validated());

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', [
            'course' => $course,
        ]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', [
            'course' => $course,
        ]);
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validated());

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    // Returns the delete confirmation partial (loaded inside the modal)
    public function delete(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.partials.delete-confirmation', compact('course'));
    }

    public function destroy(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        // fetch() requests get an empty response, normal form requests get a redirect
        if ($request->ajax()) {
            return response()->noContent();
        }

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
}