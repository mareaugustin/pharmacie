<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <div class="text-center mb-4">
            <h1 class="mt-3">Bienvenue !!</h1>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-grid gap-3">
                                <a href="{{ route('login') }}" class="btn btn-primary">
                                    Connexion
                                </a>
                                <a href="{{ route('register') }}" class="btn btn-success">
                                    Inscription
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</body>
</html>