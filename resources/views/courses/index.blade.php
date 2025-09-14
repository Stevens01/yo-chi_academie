<?php
{{-- filepath: resources/views/courses/index.blade.php --}}
@extends('layouts.app')

@section('content')
    <h1>Cours</h1>
    <ul>
        @foreach($courses as $course)
            <li>
                <strong>{{ $course->title }}</strong> <br>
                Matière : {{ $course->subject->name }} <br>
                Enseignant : {{ $course->teacher->user->name }} <br>
                Classe : {{ $course->class->name }}
            </li>
        @endforeach
    </ul>
@endsection 