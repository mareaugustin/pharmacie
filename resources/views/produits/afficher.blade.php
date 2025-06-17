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
                    <button type="submit" class="btn btn-danger w-100"> Déconnexion</button>
                </form>
            </div>
        @endauth

        <!-- Contenu principal -->
        <div class="content">
            <div class="container">
                    <h1 class="mb-4">Liste des Médicaments</h1>
                    <div class="col-md-6 mb-3">
                        <form method="get" class="input-group">
                            <input type="text" name="search" placeholder="Rechercher un produit..." 
                                class="form-control" value="{{ $search }}">
                            <button type="submit" class="btn btn-primary">
                                Rechercher
                            </button>
                        </form>
                    </div>
                    @if(auth()->user()->role === 'pharmacien')
                        <a href="{{ route('produits.ajouter') }}" class="btn btn-primary mb-3">Ajouter un produit</a>
                    @endif
                    <table class="table-responsive">
                        <table class="table table-striped table-bordered align-middle">
                            <thead class="table-dark">
                                </tr>
                                    <th>Nom</th>
                                    <th>Prix</th>
                                    <th>Description</th>
                                    <th>Categorie</th>
                                    <th>Stock</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($produits as $produit)
                                <tr>
                                    <td>{{ $produit->nom }}</td>
                                    <td>{{ $produit->prix }} Fcfa</td>
                                    <td>{{ $produit->description }}</td>
                                    <td>{{ $produit->categorie }}</td>
                                    <td>
                                        <span class="{{ $produit->stock <= 5 ? 'text-danger fw-bold' : '' }}">
                                            {{ $produit->stock }}
                                        </span>
                                    </td>
                                    @if(auth()->user()->role === 'pharmacien')
                                    <td>
                                        <a href="{{ route('produits.modifier', $produit->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                                        <a href="{{ route('produits.confirmDelete', $produit->id) }}" class="btn btn-sm btn-danger">Supprimer</a>
                                    </td>
                                    @else
                                    <td>
                                        <a href="{{ route('achats.ajouter', $produit->id) }}" class="btn btn-sm btn-warning">Acheter</a>
                                    </td>
                                    @endif
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">Medicaments indisponibles</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });
    </script>

</body>
</html>