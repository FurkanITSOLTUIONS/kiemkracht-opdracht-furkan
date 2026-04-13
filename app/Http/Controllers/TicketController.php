public function store(Request $request)
    {
        // Validatie: Zorg dat alleen toegestane formaten en redelijke bestandsgroottes worden geüpload
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'ticket' => 'required|file|mimes:png,jpg,pdf|max:2048',
        ]);

        $file = $request->file('ticket');
        
        // Security & Optimalisatie: UUID voorkomt dat bestanden met dezelfde naam elkaar overschrijven 
        // en verbergt de originele bestandsnaam voor de buitenwereld.
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        
        // Opslag in lokale storage map (niet direct in public) voor betere afscherming
        $path = $file->storeAs('tickets', $filename, 'local');

        Ticket::create([
            'name' => $request->name,
            'email' => $request->email,
            'ticket_path' => $path,
        ]);

        return back()->with('success', 'Uw ticket is succesvol geüpload!');
    }