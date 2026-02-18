<h2>{{ $student->first_name }} {{ $student->last_name }}</h2>
<p>Email: {{ $student->email }}</p>
<h3>Enrolled Courses:</h3>
<ul>
    @foreach ($student->courses as $course)
        <li>{{ $course->course_code }} - {{ $course->course_name }}</li>
    @endforeach
</ul>