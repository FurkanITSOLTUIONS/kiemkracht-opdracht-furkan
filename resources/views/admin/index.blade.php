<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Tickets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand">Interne Werking - KiemKracht</span>
    </div>
</nav>

<main class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <section class="card shadow-sm">
        <header class="card-header d-flex justify-content-between align-items-center">
            <h1 class="h5 mb-0">Ingezonden Tickets</h1>
            <form action="/admin/tickets" method="GET" class="d-flex w-50">
                <input type="text" name="search" class="form-control me-2" placeholder="Zoek op naam of e-mail..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-outline-primary">Zoek</button>
            </form>
        </header>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Naam</th>
                        <th>E-mail</th>
                        <th>Ticket</th>
                        <th>Datum</th>
                        <th>Acties</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        <tr>
                            <td>{{ $ticket->name }}</td>
                            <td>{{ $ticket->email }}</td>
                            <td><a href="/admin/tickets/{{ $ticket->id }}/file" target="_blank">Bekijk bestand</a></td>
                            <td>{{ $ticket->created_at->format('d-m-Y H:i') }}</td>
                            <td>
                                <a href="/admin/tickets/{{ $ticket->id }}/edit" class="btn btn-sm btn-warning">Bewerk</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">Geen tickets gevonden.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>