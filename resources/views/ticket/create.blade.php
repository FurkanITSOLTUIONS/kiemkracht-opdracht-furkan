<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kassaticket Uploaden - KiemKracht</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<main class="container mt-5">
    <section class="row justify-content-center">
        <article class="col-md-6 card shadow-sm p-0">
            <header class="card-header bg-success text-white">
                <h1 class="h4 mb-0">Kassaticket Uploaden</h1>
            </header>
            
            <section class="card-body">
                @if(session('success'))
                    <p class="alert alert-success">{{ session('success') }}</p>
                @endif

                <form action="/upload" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Naam</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">E-mailadres</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="ticket" class="form-label">Kassaticket (PNG, JPG, PDF)</label>
                        <input type="file" class="form-control @error('ticket') is-invalid @enderror" id="ticket" name="ticket" accept=".png,.jpg,.jpeg,.pdf" required>
                        @error('ticket') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="btn btn-success w-100">Verzenden</button>
                </form>
            </section>
        </article>
    </section>
</main>

</body>
</html>