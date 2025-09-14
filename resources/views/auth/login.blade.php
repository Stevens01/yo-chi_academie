@extends('layouts.mini_app')
@php
$invalid = $errors->any() ? 'is-invalid' : '';
@endphp

@section('content')
<div class="content-wrapper d-flex align-items-center justify-content-center auth theme-one" style="background-image: url({{ url('assets/images/auth/login_1.jpg') }}); background-size: cover;">
    <div class="row w-100">
       
           <div class="login-container">
                <h1>Connexion</h1>
                <form method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email" required>

                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required>

                    <button type="submit">Se connecter</button>
                </form>
                <div class="forgot-password">
                    <a href="#">Mot de passe oublié ?</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
