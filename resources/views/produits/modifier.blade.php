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
            <div class="container py-5">
                <div class="text-center mb-4">
                    <h1>Modifier le produit</h1>
                    
                    <form action="{{ route('produits.update', $produit) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label for="nom">Nom du produit</label>
                            <input type="text" class="form-control" id="nom" name="nom" value="{{ $produit->nom }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ $produit->description }}</textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="prix">Prix</label>
                            <input type="number" step="0.01" class="form-control" id="prix" name="prix" value="{{ $produit->prix }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="stock">Stock</label>
                            <input type="number" class="form-control" id="stock" name="stock" value="{{ $produit->stock }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="categorie">Catégorie</label>
                            <input type="text" class="form-control" id="categorie" name="categorie" value="{{ $produit->categorie }}" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary mt-3">Mettre à jour</button>
                        <a href="{{ route('produits.afficher') }}" class="btn btn-secondary mt-3">Annuler</a>
                    </form>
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