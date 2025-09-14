<?php
{{-- filepath: resources/views/classes/index.blade.php --}}
@extends('layouts.app')

@section('content')
    <h1>Classes</h1>
    <ul>
        @foreach($classes as $class)
            <li>{{ $class->name }} - {{ $class->description }}</li>
        @endforeach
    </ul>
@endsection