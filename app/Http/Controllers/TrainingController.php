<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Training;

class TrainingController extends Controller
{
    public function index()
    {
        $trainings = Training::with('creator')->paginate(12);
        return view('trainings.index', compact('trainings'));
    }

    public function watch($id)
    {
        $training = Training::with('creator')->findOrFail($id);
        return view('trainings.watch', compact('training'));
    }
}
