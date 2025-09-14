{{-- filepath: resources/views/welcome.blade.php --}}
@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
    <div class="portal-links">
        <div class="portal-card">
            <div class="icon"><i class="fas fa-graduation-cap"></i></div>
            <h2>Notes & Bulletins</h2>
            <p>Consultez vos notes, bulletins et appréciations par matière et par période.</p>
            <a href="{{ route('grades.index') }}">Voir mes notes</a>
        </div>
        <div class="portal-card">
            <div class="icon"><i class="fas fa-calendar-alt"></i></div>
            <h2>Emploi du temps</h2>
            <p>Visualisez l'emploi du temps de votre classe et les horaires des cours.</p>
            <a href="{{ route('timetables.index', ['classId' => 1]) }}">Voir l'emploi du temps</a>
        </div>
        <div class="portal-card">
            <div class="icon"><i class="fas fa-futbol"></i></div>
            <h2>Activités extrascolaires</h2>
            <p>Découvrez et inscrivez-vous aux activités sportives, culturelles et clubs.</p>
            <a href="{{ route('activities.index') }}">Voir les activités</a>
        </div>
        <div class="portal-card">
            <div class="icon"><i class="fas fa-envelope"></i></div>
            <h2>Messagerie</h2>
            <p>Échangez avec l'administration, les enseignants et les parents.</p>
            <a href="{{ route('messages.index') }}">Accéder à la messagerie</a>
        </div>
        <div class="portal-card">
            <div class="icon"><i class="fas fa-file-alt"></i></div>
            <h2>Documents</h2>
            <p>Téléchargez les documents officiels, devoirs et supports de cours.</p>
            <a href="{{ route('documents.index') }}">Voir les documents</a>
        </div>
    </div>
@endsection