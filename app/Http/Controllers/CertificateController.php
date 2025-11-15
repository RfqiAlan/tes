<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Course;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class CertificateController extends Controller
{
    public function show(Course $course)
    {
        $user = auth()->user();

        abort_unless($user->isStudent(), 403);

        // pastikan course sudah completed
        $isCompleted = $user->enrolledCourses()
            ->where('course_id', $course->id)
            ->wherePivot('is_completed', true)
            ->exists();

        abort_unless($isCompleted, 403);

        $certificate = Certificate::firstOrCreate(
            [
                'course_id'  => $course->id,
                'student_id' => $user->id,
            ],
            [
                'certificate_code' => (string) Str::uuid(),
                'issued_at'        => now(),
            ]
        );

        $data = compact('user', 'course', 'certificate');

        $pdf = Pdf::loadView('pdf.certificate', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->download('certificate-'.$course->slug.'.pdf');
    }
}
