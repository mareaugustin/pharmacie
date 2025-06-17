<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .wrapper {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }
        .sidebar {
            width: 250px;
            background: #343a40;
            color: white;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }
        @media (max-width: 768px) {
            .sidebar {
                position: absolute;
                left: -250px;
                transition: left 0.3s;
                z-index: 1000;
            }
            .sidebar.active {
                left: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Barre de navigation -->
    <nav class="navbar navbar-dark bg-dark d-md-none">
        <div class="container-fluid">
            <button class="btn btn-outline-light" id="toggleSidebar">☰</button>
            <span class="navbar-brand">Tableau de Bord</span>
        </div>
    </nav>

    <!-- Conteneur principal -->
    <div class="wrapper">
        @auth
            <!-- Sidebar -->
            <div class="sidebar p-3 d-flex flex-column position-relative h-100" id="sidebar">
                <h4 class="mb-4">Pharmacie</h4>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2"><a href="{{ route('dashboard.afficher') }}" class="nav-link">🏠 Tableau de bord</a></li>
                    <li class="nav-item mb-2"><a href="{{ route('produits.afficher') }}" class="nav-link">💊 Produits</a></li>
                    @if(auth()->user()->role === 'pharmacien')
                    <li class="nav-item mb-2"><a href="{{ route('users.afficher') }}" class="nav-link">🧑‍🤝‍🧑 Utilisateurs</a></li>
                    @else
                        <li class="nav-item mb-2"><a href="{{ route('achats.afficher') }}" class="nav-link">🛒 Achats</a></li>
                    @endif
                </ul>
                <form method="POST" action="{{ route('logout') }}" class="mt-auto position-absolute bottom-0 start-0 w-100 p-3">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100">Déconnexion</button>
                </form>
            </div>
        @endauth
        <!-- Contenu principal -->
        <div class="content">
            <h1>Bienvenue sur votre tableau de bord {{ auth()->user()->nom }}</h1>
            <p>Voici un aperçu de vos données.</p>
            <div class="row">
                @auth
                    @if(auth()->user()->role === 'pharmacien')
                    <div class="col-md-4 mb-3">
                        <div class="card text-bg-primary">
                            <div class="card-body">
                                <h5 class="card-title">Produits en stock</h5>
                                <p class="card-text">{{ $stats['total_produits'] }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card text-bg-success">
                            <div class="card-body">
                                <h5 class="card-title">Médicaments en stock faible</h5>
                                <p class="card-text">{{ $stats['produits_faible_stock'] }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card text-bg-warning">
                            <div class="card-body">
                                <h5 class="card-title">Utilisateurs actifs</h5>
                                <p class="card-text">{{ $stats['total_users'] }}</p>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="col-md-6 mb-3">
                        <div class="card text-bg-primary">
                            <div class="card-body">
                                <h5 class="card-title">Total achats</h5>
                                <p class="card-text">{{ $stats['total_achats'] }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card text-bg-success">
                            <div class="card-body">
                                <h5 class="card-title">Total dépenses</h5>
                                <p class="card-text">{{ $stats['total_depense'] }} Fcfa</p>
                            </div>
                        </div>
                    </div>
                    @endif
                @endauth
            </div>
            <div class="row py-3">
                @auth
                    @if(auth()->user()->role === 'pharmacien')
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Achats par quantité</h5>
                                <canvas id="achatsChart"
                                    data-labels="{{ json_encode($stats['labels_achats']) }}"
                                    data-values="{{ json_encode($stats['data_achats']) }}">
                                </canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Médicaments par categorie</h5>
                                <canvas id="produitsChart"
                                    data-labels="{{ json_encode($stats['labels_produits']) }}"
                                    data-values="{{ json_encode($stats['data_produits']) }}">
                                </canvas>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="col-md-8 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">5 derniers Achats</h5>
                                <table class="table-responsive">
                                    <table class="table table-striped table-bordered align-middle">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Nom du médicament</th>
                                                <th>Quantité</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($achats as $achat)
                                                <tr>
                                                    <td>{{ $achat->produit->nom}}</td>
                                                    <td>{{ $achat->stock }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="2" class="text-center">Aucun achat effectué</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Médicaments les plus achetés</h5>
                                <canvas id="achatsChart2"
                                    data-labels="{{ json_encode($stats['labels_achats2']) }}"
                                    data-values="{{ json_encode($stats['data_achats2']) }}">
                                </canvas>
                            </div>
                        </div>
                    </div>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <!-- Scripts Bootstrap + Toggle Sidebar -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('js/chart.js') }}"></script>
    <script>
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });
    </script>

</body>
</html>
