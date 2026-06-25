<?php

namespace App\Http\Controllers;

use App\Models\Training;
use Illuminate\View\View;

class TrainingController extends Controller
{
    public function index(): View
    {
        $trainings = Training::with('creator')->paginate(12);
        return view('trainings.index', compact('trainings'));
    }

    public function watch(Training $training): View
    {
        $training->load('creator');
        return view('trainings.watch', compact('training'));
    }
}
