<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Project;
use App\Models\Skill;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'projects'        => Project::count(),
            'messages'        => Message::count(),
            'unread_messages' => Message::unread()->count(),
            'skills'          => Skill::count(),
        ];

        $recentMessages = Message::latest()->take(5)->get();
        $projects = Project::ordered()->get();

        return view('admin.dashboard', compact('stats', 'recentMessages', 'projects'));
    }
}
