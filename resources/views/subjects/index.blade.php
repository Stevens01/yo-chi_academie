<?php
{{-- filepath: resources/views/subjects/index.blade.php --}}
@extends('layouts.app')

@section('content')
    <h1>Matières</h1>
    <ul>
        @foreach($subjects as $subject)
            <li>{{ $subject->name }} - {{ $subject->description }}</li>
        @endforeach
    </ul>
@endsection