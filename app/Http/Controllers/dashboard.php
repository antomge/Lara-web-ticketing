<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;

class dashboard extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalTickets  = Ticket::where('created_by', $user->id)->count();
        $openTickets   = Ticket::where('created_by', $user->id)->where('status', 'Ouvert')->count();
        $inProgTickets = Ticket::where('created_by', $user->id)->where('status', 'En cours')->count();
        $closedTickets = Ticket::where('created_by', $user->id)->where('status', 'Fermé')->count();
        $totalProjects = Project::where('created_by', $user->id)->count();

        $recentTickets = Ticket::where('created_by', $user->id)->latest()->limit(5)->get();

        return view('dashboard', compact(
            'user',
            'totalTickets',
            'openTickets',
            'inProgTickets',
            'closedTickets',
            'totalProjects',
            'recentTickets'
        ));
    }
}
