<?php
{{-- filepath: resources/views/activities/index.blade.php --}}
@extends('layouts.app')

@section('content')
    <h1>Activités extrascolaires</h1>
    <ul>
        @foreach($activities as $activity)
            <li>
                <strong>{{ $activity->title }}</strong> ({{ $activity->activity_date }})<br>
                {{ $activity->description }}
            </li>
        @endforeach
    </ul>
@endsection