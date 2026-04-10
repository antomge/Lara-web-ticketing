<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class tickets extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::where('created_by', Auth::id())->latest();

        $search = trim($request->input('q', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $status = trim($request->input('status', ''));
        if ($status !== '' && $status !== 'all') {
            $query->where('status', $status);
        }

        $priority = trim($request->input('priority', ''));
        if ($priority !== '' && $priority !== 'all') {
            $query->where('priority', $priority);
        }

        $tickets = $query->paginate(20)->withQueryString();

        return view('tickets', compact('tickets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'           => ['required', 'string', 'max:255'],
            'description'     => ['required', 'string'],
            'priority'        => ['required', 'in:Faible,Moyenne,Haute,Urgente'],
            'type'            => ['required', 'in:inclus,facturable'],
            'estimated_hours' => ['nullable', 'numeric', 'min:0'],
        ]);

        Ticket::create([
            'title'           => $validated['title'],
            'description'     => $validated['description'],
            'priority'        => $validated['priority'],
            'type'            => $validated['type'],
            'estimated_hours' => $validated['estimated_hours'] ?? null,
            'spent_hours'     => 0,
            'status'          => 'Ouvert',
            'created_by'      => Auth::id(),
        ]);

        return redirect()->route('tickets')->with('success', 'Ticket créé.');
    }

    public function show(Ticket $ticket)
    {
        return view('ticket-detail', compact('ticket'));
    }

    #valide et enregistre les modif d'un ticket
    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'title'           => ['required', 'string', 'max:255'],
            'description'     => ['required', 'string'],
            'status'          => ['required', 'in:Ouvert,En cours,Fermé'],
            'priority'        => ['required', 'in:Faible,Moyenne,Haute,Urgente'],
            'type'            => ['required', 'in:inclus,facturable'],
            'estimated_hours' => ['nullable', 'numeric', 'min:0'],
            'spent_hours'     => ['required', 'numeric', 'min:0'],
        ]);

        $ticket->update($validated);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket mis à jour.');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();

        return redirect()->route('tickets')->with('success', 'Ticket supprimé.');
    }

    public function storeApi(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'           => ['required', 'string', 'max:255'],
            'description'     => ['required', 'string'],
            'priority'        => ['required', 'in:Faible,Moyenne,Haute,Urgente'],
            'type'            => ['required', 'in:inclus,facturable'],
            'estimated_hours' => ['nullable', 'numeric', 'min:0'],
        ]);

        $ticket = Ticket::create([
            'title'           => $validated['title'],
            'description'     => $validated['description'],
            'priority'        => $validated['priority'],
            'type'            => $validated['type'],
            'estimated_hours' => $validated['estimated_hours'] ?? null,
            'spent_hours'     => 0,
            'status'          => 'Ouvert',
            'created_by'      => Auth::id(),
        ]);

        return response()->json($ticket, 201);
    }
}
