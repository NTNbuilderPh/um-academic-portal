<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;

class EnrollmentController extends Controller
{
    public function enroll($studentId, $courseId)
    {
        $student = Student::findOrFail($studentId);
        $course = Course::findOrFail($courseId);

       if($student->courses()->where('course_id', $courseId)->exists()) {
            return back()->with('error', 'Student is already enrolled in this course.');
        }

        if($course->students()->count() >= $course->capacity) {
            return back()->with('error', 'Course capacity reached.');
        }

        $student->courses()->attach($courseId);
        return back()->with('success', 'Enrollment successful.');
    }
}
