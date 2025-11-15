<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // detail course untuk student (kalau kamu tidak pakai controller public terpisah)
    public function show(Course $course)
    {
        $course->load('category','teacher','modules.lessons','students');

        return view('courses.show', compact('course'));
    }

    public function enroll(Course $course)
    {
        $user = auth()->user();

        $user->enrolledCourses()->syncWithoutDetaching([
            $course->id => [
                'enrolled_at' => now(),
            ],
        ]);

        return redirect()->route('student.courses.learn', $course)
            ->with('success', 'Berhasil mendaftar course.');
    }

    public function learn(Request $request, Course $course)
    {
        $user = auth()->user();

        abort_unless($user->enrolledCourses->contains($course->id), 403);

        $course->load('modules.lessons.contents');

        // optional: pilih lesson aktif dari query ?lesson=
        $currentLesson = null;
        if ($lessonId = $request->query('lesson')) {
            $currentLesson = Lesson::where('module.course_id', $course->id)
                ->where('id', $lessonId)
                ->first();
        }

        return view('student.courses.learn', compact('course','currentLesson'));
    }
}
