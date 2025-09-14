{{-- filepath: resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Yoichi Académie')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
</head>
<body>
    <div class="sidebar">
        <h2>Yoichi</h2>
        <a href="{{ url('/') }}"><i class="fas fa-home"></i><span>Accueil</span></a>
        <a href="{{ route('grades.index') }}"><i class="fas fa-graduation-cap"></i><span>Notes</span></a>
        <a href="{{ route('timetables.index', ['classId' => 1]) }}"><i class="fas fa-calendar-alt"></i><span>Emploi du temps</span></a>
        <a href="{{ route('activities.index') }}"><i class="fas fa-futbol"></i><span>Activités</span></a>
        <a href="{{ route('messages.index') }}"><i class="fas fa-envelope"></i><span>Messagerie</span></a>
        <a href="{{ route('documents.index') }}"><i class="fas fa-file-alt"></i><span>Documents</span></a>
    </div>
    <div class="header">
        <h1>Yoichi Académie</h1>
        <p>Portail scolaire moderne : notes, emploi du temps, activités, documents et communication.</p>
    </div>
    <div class="main-content">
        @yield('content')
        <form method="POST" action="{{ route('logout') }}" style="margin-top:2rem;">
            @csrf
            <button type="submit" style="background:#e53e3e; color:#fff; border:none; padding:0.6rem 1.2rem; border-radius:0.5rem; cursor:pointer;">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </button>
        </form>
        <div class="footer">
            &copy; {{ date('Y') }} Yoichi Académie. Tous droits réservés.
        </div>
    </div>
</body>
</html>