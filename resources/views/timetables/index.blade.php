{{-- filepath: resources/views/timetables/index.blade.php --}}
@extends('layouts.app')

@section('content')
    <h1>Emploi du temps de la classe {{ $class->name }}</h1>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Début</th>
                <th>Fin</th>
                <th>Cours</th>
                <th>Enseignant</th>
            </tr>
        </thead>
        <tbody>
            @foreach($timetables as $timetable)
                <tr>
                    <td>{{ $timetable->date }}</td>
                    <td>{{ $timetable->start_time }}</td>
                    <td>{{ $timetable->end_time }}</td>
                    <td>{{ $timetable->course->title }}</td>
                    <td>{{ $timetable->course->teacher->user->name }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection