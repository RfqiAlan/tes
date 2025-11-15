<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    public function index(Course $course, Module $module, Lesson $lesson)
    {
        $this->authorizeCourse($course);
        abort_unless($module->course_id === $course->id, 404);
        abort_unless($lesson->module_id === $module->id, 404);

        $contents = $lesson->contents()->orderBy('order')->get();

        return view('teacher.contents.index', compact('course','module','lesson','contents'));
    }

    public function create(Course $course, Module $module, Lesson $lesson)
    {
        $this->authorizeCourse($course);
        abort_unless($module->course_id === $course->id, 404);
        abort_unless($lesson->module_id === $module->id, 404);

        return view('teacher.contents.create', compact('course','module','lesson'));
    }

    public function store(Request $request, Course $course, Module $module, Lesson $lesson)
    {
        $this->authorizeCourse($course);
        abort_unless($module->course_id === $course->id, 404);
        abort_unless($lesson->module_id === $module->id, 404);

        $data = $request->validate([
            'type'      => 'required|in:text,file,video,quiz',
            'title'     => 'nullable|string|max:255',
            'body'      => 'nullable|string',
            'file_path' => 'nullable|file',
            'video_path'=> 'nullable|file',
            'quiz_id'   => 'nullable|exists:quizzes,id',
            'order'     => 'nullable|integer',
        ]);

        if ($request->hasFile('file_path')) {
            $data['file_path'] = $request->file('file_path')->store('course/files', 'public');
        }

        if ($request->hasFile('video_path')) {
            $data['video_path'] = $request->file('video_path')->store('course/videos', 'public');
        }

        $data['lesson_id'] = $lesson->id;

        Content::create($data);

        return redirect()->route('teacher.contents.index', [$course,$module,$lesson])
            ->with('success','Materi berhasil dibuat.');
    }

    public function edit(Course $course, Module $module, Lesson $lesson, Content $content)
    {
        $this->authorizeCourse($course);
        abort_unless($module->course_id === $course->id, 404);
        abort_unless($lesson->module_id === $module->id, 404);
        abort_unless($content->lesson_id === $lesson->id, 404);

        return view('teacher.contents.edit', compact('course','module','lesson','content'));
    }

    public function update(Request $request, Course $course, Module $module, Lesson $lesson, Content $content)
    {
        $this->authorizeCourse($course);
        abort_unless($module->course_id === $course->id, 404);
        abort_unless($lesson->module_id === $module->id, 404);
        abort_unless($content->lesson_id === $lesson->id, 404);

        $data = $request->validate([
            'type'      => 'required|in:text,file,video,quiz',
            'title'     => 'nullable|string|max:255',
            'body'      => 'nullable|string',
            'file_path' => 'nullable|file',
            'video_path'=> 'nullable|file',
            'quiz_id'   => 'nullable|exists:quizzes,id',
            'order'     => 'nullable|integer',
        ]);

        if ($request->hasFile('file_path')) {
            if ($content->file_path) {
                Storage::disk('public')->delete($content->file_path);
            }
            $data['file_path'] = $request->file('file_path')->store('course/files', 'public');
        }

        if ($request->hasFile('video_path')) {
            if ($content->video_path) {
                Storage::disk('public')->delete($content->video_path);
            }
            $data['video_path'] = $request->file('video_path')->store('course/videos', 'public');
        }

        $content->update($data);

        return redirect()->route('teacher.contents.index', [$course,$module,$lesson])
            ->with('success','Materi berhasil diupdate.');
    }

    public function destroy(Course $course, Module $module, Lesson $lesson, Content $content)
    {
        $this->authorizeCourse($course);
        abort_unless($module->course_id === $course->id, 404);
        abort_unless($lesson->module_id === $module->id, 404);
        abort_unless($content->lesson_id === $lesson->id, 404);

        if ($content->file_path) {
            Storage::disk('public')->delete($content->file_path);
        }
        if ($content->video_path) {
            Storage::disk('public')->delete($content->video_path);
        }

        $content->delete();

        return redirect()->route('teacher.contents.index', [$course,$module,$lesson])
            ->with('success','Materi berhasil dihapus.');
    }

    protected function authorizeCourse(Course $course): void
    {
        abort_unless($course->teacher_id === auth()->id(), 403);
    }
}
