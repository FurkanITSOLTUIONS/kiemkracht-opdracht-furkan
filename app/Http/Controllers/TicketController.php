<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    // KLANT FUNCTIES

    public function create()
    {
        return view('ticket.create');
    }

    public function store(Request $request)
    {
        // Validatie: Ondersteuning voor PNG, JPG en PDF toegevoegd
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'ticket' => 'required|file|mimes:png,jpg,jpeg,pdf|max:2048',
        ]);

        $file = $request->file('ticket');
        
        // Security: Unieke UUID bestandsnaam genereren
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        
        // Veilig opslaan in de 'local' disk (niet publiekelijk toegankelijk)
        $path = $file->storeAs('tickets', $filename, 'local');

        Ticket::create([
            'name' => $request->name,
            'email' => $request->email,
            'ticket_path' => $path,
        ]);

        return back()->with('success', 'Uw ticket is succesvol geüpload!');
    }

    // ADMIN FUNCTIES (Interne Werking)

    public function index(Request $request)
    {
        $query = Ticket::query();

        // Zoekfunctionaliteit op naam of e-mail
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        }

        $tickets = $query->latest()->get();

        return view('admin.index', compact('tickets'));
    }

    public function edit(Ticket $ticket)
    {
        return view('admin.edit', compact('ticket'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        // Validatie bij het bewerken
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        // Werk de gegevens bij in de database
        $ticket->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Gebruik een harde relatieve link om localhost-fouten in Codespaces te voorkomen
        return redirect('/admin/tickets')->with('success', 'Gegevens succesvol bijgewerkt.');
    }

    // Haal het bestand veilig op voor de admin
    public function showFile(Ticket $ticket)
    {
        if (Storage::disk('local')->exists($ticket->ticket_path)) {
            return Storage::disk('local')->response($ticket->ticket_path);
        }
        
        abort(404, 'Bestand niet gevonden op de server.');
    }
}