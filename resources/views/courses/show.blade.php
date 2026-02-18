<h2>{{ $course->course_name }}</h2>
<p>Capacity: {{ $course->capacity }}</p>

<h3>Enrolled Students:</h3>
<ul>
    @foreach ($course->students as $student)
        <li>{{ $student->first_name }} {{ $student->last_name }}</li>
    @endforeach
</ul>