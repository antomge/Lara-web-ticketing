<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;

class profile extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Nombre de tickets et projets pour les stats du profil
        $totalTickets  = Ticket::where('created_by', $user->id)->count();
        $totalProjects = Project::where('created_by', $user->id)->count();

        return view('profile', compact('user', 'totalTickets', 'totalProjects'));
    }
}
