<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Grade;

class GradeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $grades = Grade::with(['course.subject'])
                       ->where('student_id', $user->id)
            ->get();

        return view('grades.index', compact('grades'));
    }
}
