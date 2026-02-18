<h1>Students - University of Mindanao</h1>

@foreach ($students as $student)
    <a href="/students/{{ $student->id }}">{{ $student->first_name }} 
    {{ $student->last_name }}
</a><br>
@endforeach