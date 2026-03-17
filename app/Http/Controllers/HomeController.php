<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $projects = Project::ordered()->get();
        $featuredProjects = Project::featured()->ordered()->get();
        $skills = Skill::ordered()->get()->groupBy('category');

        return view('home', compact('projects', 'featuredProjects', 'skills'));
    }
}
