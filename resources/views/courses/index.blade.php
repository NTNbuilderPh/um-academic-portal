<h1>Courses - University of Mindanao</h1>
@foreach ($courses as $course)
    <a href="/courses/{{ $course->id }}">
        {{ $course->course_name }} </a><br>
@endforeach