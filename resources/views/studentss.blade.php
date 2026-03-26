@extends('layouts.app')
 
@section('content')
<p>Welcome to your dashboard!</p>
<p>Lowercase: @lower('HELLO STUDENT')</p>
<p>Name: {{ $name }}</p>

<h3>Your Subjects:</h3>
<ul>
    @foreach ($subjects as $subject)
        <li>{{ $subject }}</li>
    @endforeach
</ul>

@endsection




 