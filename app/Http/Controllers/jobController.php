<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class jobController extends Controller
{

    public function index()
    {
        $jobs = \App\Models\Job::getAllJobs();
        $name = 'Munem';
        return view('job.index', compact('jobs', 'name'));
    }
}
