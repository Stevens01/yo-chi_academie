<?php
{{-- filepath: resources/views/schools/index.blade.php --}}
@extends('layouts.app')

@section('content')
    <h1>Liste des écoles</h1>
    <ul>
        @foreach($schools as $school)
            <li>
                <a href="{{ route('schools.show', $school) }}">{{ $school->name }}</a>
                <span>{{ $school->address }}</span>
            </li>
        @endforeach
    </ul>
@endsection