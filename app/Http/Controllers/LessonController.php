<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonUserProgress;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function markDone(Lesson $lesson)
    {
        $user = auth()->user();

        LessonUserProgress::updateOrCreate(
            [
                'lesson_id' => $lesson->id,
                'user_id'   => $user->id,
            ],
            [
                'is_done'      => true,
                'completed_at' => now(),
            ]
        );

        // cek apakah seluruh lesson di course sudah selesai
        $course = $lesson->module->course;

        $lessonIds = $course->modules()
            ->with('lessons:id,module_id')
            ->get()
            ->pluck('lessons.*.id')
            ->flatten()
            ->filter()
            ->values();

        $totalLessons = $lessonIds->count();

        if ($totalLessons > 0) {
            $doneLessons = LessonUserProgress::where('user_id',$user->id)
                ->whereIn('lesson_id', $lessonIds)
                ->where('is_done', true)
                ->count();

            if ($doneLessons === $totalLessons) {
                $user->enrolledCourses()
                    ->updateExistingPivot($course->id, ['is_completed' => true]);
            }
        }

        return back()->with('success', 'Lesson ditandai selesai.');
    }
}
