<?php
{{-- filepath: resources/views/parents/index.blade.php --}}
@extends('layouts.app')

@section('content')
    <h1>Liste des parents</h1>
    <ul>
        @foreach($parents as $parent)
            <li>
                {{ $parent->user->name }}
                <ul>
                    @foreach($parent->students as $student)
                        <li>{{ $student->user->name }}</li>
                    @endforeach
                </ul>
            </li>
        @endforeach
    </ul>
@endsection