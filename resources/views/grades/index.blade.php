{{-- filepath: resources/views/grades/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Mes notes')

@section('content')
    <h1>Notes de {{ Auth::user()->name }}</h1>
    <h5>Classe de :</h5>
   
        <table style="width:100%; border-collapse: collapse;">
            <thead>
                <tr style="background:#f1f5f9;">
                    <th style="padding:8px; border:1px solid #e2e8f0;">Matière</th>
                    <th style="padding:8px; border:1px solid #e2e8f0;">Cours</th>
                    <th style="padding:8px; border:1px solid #e2e8f0;">Note</th>
                    <th style="padding:8px; border:1px solid #e2e8f0;">Commentaire</th>
                </tr>
            </thead>
            <tbody>
                @foreach($grades as $grade)
                    <tr>
                        <td style="padding:8px; border:1px solid #e2e8f0;">
                            {{ $grade->course->subject->name ?? '-' }}
                        </td>
                        <td style="padding:8px; border:1px solid #e2e8f0;">
                            {{ $grade->course->title ?? '-' }}
                        </td>
                        <td style="padding:8px; border:1px solid #e2e8f0;">
                            {{ $grade->value }}
                        </td>
                        <td style="padding:8px; border:1px solid #e2e8f0;">
                            {{ $grade->comment }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
@endsection