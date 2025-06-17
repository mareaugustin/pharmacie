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
            <div class="container py-5">
                <h1>Effectuer un Achat de Produit</h1>
                <form action="{{ route('achats.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="id_produit" class="form-label">Produit</label>
                        <select class="form-select" id="id_produit" name="id_produit" required>
                            <option value="">-- Sélectionner un produit --</option>
                            @foreach($produits as $produit)
                                <option value="{{ $produit->id }}">
                                    {{ old('id_produit', $produitSelectionne->id ?? '') == $produit->id ? 'selected' : '' }}
                                    {{ $produit->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="stock" class="form-label">Quantité</label>
                        <input type="number" class="form-control" id="stock" name="stock" min="1" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Acheter</button>
                    <a href="{{ route('produits.afficher') }}" class="btn btn-secondary">Annuler</a>
                </form>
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