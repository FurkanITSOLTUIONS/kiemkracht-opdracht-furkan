<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Bewerken - KiemKracht Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand">Interne Werking - KiemKracht</span>
        <a href="/admin/tickets" class="btn btn-outline-light btn-sm">Terug naar overzicht</a>
    </div>
</nav>

<main class="container">
    <section class="row justify-content-center">
        <article class="col-md-6 card shadow-sm p-0">
            <header class="card-header bg-warning">
                <h1 class="h5 mb-0">Gegevens Bewerken</h1>
            </header>
            
            <section class="card-body">
                <form action="/admin/tickets/{{ $ticket->id }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Naam</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $ticket->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">E-mailadres</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $ticket->email) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gekoppeld Kassaticket</label>
                        <p class="mb-0 text-muted small">Het originele bestand kan om veiligheidsredenen niet gewijzigd worden.</p>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Wijzigingen Opslaan</button>
                </form>
            </section>
        </article>
    </section>
</main>

</body>
</html>