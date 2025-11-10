<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Étudiants</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --accent-color: #1abc9c;
            --light-color: #ecf0f1;
            --dark-color: #34495e;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }
        
        .navbar-brand {
            font-weight: bold;
        }
        
        .sidebar {
            background-color: var(--secondary-color);
            min-height: calc(100vh - 56px);
            color: white;
        }
        
        .sidebar .nav-link {
            color: var(--light-color);
            padding: 10px 15px;
            margin: 5px 0;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-radius: 10px 10px 0 0 !important;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }
        
        .btn-success {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
        }
        
        .btn-success:hover {
            background-color: #16a085;
            border-color: #16a085;
        }
        
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }
        
        .login-card {
            width: 100%;
            max-width: 400px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        
        .welcome-section {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .table th {
            background-color: var(--secondary-color);
            color: white;
        }
        
        .action-buttons .btn {
            margin: 0 2px;
        }
        
        .page-title {
            color: var(--secondary-color);
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        /* Notifications */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 8px;
            color: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 10000;
            max-width: 400px;
            transform: translateX(400px);
            transition: transform 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.success {
            background-color: #28a745;
            border-left: 4px solid #1e7e34;
        }

        .notification.error {
            background-color: #dc3545;
            border-left: 4px solid #c82333;
        }

        .notification.warning {
            background-color: #ffc107;
            color: #212529;
            border-left: 4px solid #e0a800;
        }

        .notification.info {
            background-color: #17a2b8;
            border-left: 4px solid #138496;
        }

        .notification-close {
            background: none;
            border: none;
            color: inherit;
            font-size: 18px;
            cursor: pointer;
            margin-left: 15px;
            opacity: 0.8;
        }

        .notification-close:hover {
            opacity: 1;
        }

        /* Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .modal-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            max-width: 500px;
            width: 90%;
            transform: translateY(-50px);
            transition: transform 0.3s ease;
        }

        .modal-overlay.show .modal-content {
            transform: translateY(0);
        }

        .modal-header {
            padding: 20px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: between;
            align-items: center;
        }

        .modal-header h3 {
            margin: 0;
            color: var(--secondary-color);
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #6c757d;
        }

        .modal-close:hover {
            color: var(--secondary-color);
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            padding: 20px;
            border-top: 1px solid #dee2e6;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

    </style>
</head>
<body>
    <!-- Page de connexion -->
    <div id="login-page" class="login-container">
        <div class="login-card">
            <div class="welcome-section">
                <h2><i class="fas fa-graduation-cap"></i> GestionÉtudiants</h2>
                <p class="mt-3">Bienvenue dans GestionÉtudiants, une mini application de gestion des étudiants.</p>
            </div>
            <div class="card-body p-4">
                <h4 class="text-center mb-4">Connexion</h4>
                <form id="login-form">
                    <div class="mb-3">
                        <label for="identifiant" class="form-label">Identifiant</label>
                        <input type="text" class="form-control" id="identifiant" required>
                    </div>
                    <div class="mb-3">
                        <label for="motdepasse" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" id="motdepasse" required>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Se souvenir de moi</label>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Se connecter</button>
                    </div>
                    <div class="text-center mt-3">
                        <a href="#" class="text-decoration-none">Mot de passe oublié ?</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Interface principale (cachée par défaut) -->
    <div id="main-app" style="display: none;">
        <!-- Barre de navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">
                    <i class="fas fa-graduation-cap me-2"></i>GestionÉtudiants
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i> Administrateur
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Paramètres</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#" id="logout-btn"><i class="fas fa-sign-out-alt me-2"></i>Déconnexion</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                    <div class="position-sticky pt-3">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link active" href="#" data-page="dashboard">
                                    <i class="fas fa-tachometer-alt"></i> Tableau de bord
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#" data-page="etudiants">
                                    <i class="fas fa-users"></i> Étudiants
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#" data-page="filieres">
                                    <i class="fas fa-book"></i> Filières
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#" data-page="ajout-etudiant">
                                    <i class="fas fa-user-plus"></i> Ajouter un étudiant
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#" data-page="ajout-filiere">
                                    <i class="fas fa-plus-circle"></i> Ajouter une filière
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Contenu principal -->
                <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                    <!-- Tableau de bord -->
                    <div id="dashboard-page" class="page-content">
                        <h2 class="page-title">Tableau de bord</h2>
                        <div class="row">
                            <div class="col-md-3 mb-4">
                                <div class="card text-white bg-primary">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h4 id="total-etudiants">0</h4>
                                                <p>Étudiants</p>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-users fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-4">
                                <div class="card text-white bg-success">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h4 id="total-filieres">0</h4>
                                                <p>Filières</p>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-book fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-4">
                                <div class="card text-white bg-warning">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h4>5</h4>
                                                <p>Nouveaux inscrits</p>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-user-plus fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-4">
                                <div class="card text-white bg-info">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h4>85%</h4>
                                                <p>Taux de remplissage</p>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-chart-pie fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Derniers étudiants ajoutés</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Nom</th>
                                                        <th>Prénom</th>
                                                        <th>Filière</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="recent-students">
                                                    <!-- Rempli dynamiquement -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Répartition par filière</h5>
                                    </div>
                                    <div class="card-body">
                                        <div id="filiere-chart">
                                            <!-- Graphique de répartition -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Liste des étudiants -->
                    <div id="etudiants-page" class="page-content" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2 class="page-title">Liste des étudiants</h2>
                            <button class="btn btn-primary" data-page="ajout-etudiant">
                                <i class="fas fa-plus me-1"></i> Ajouter un étudiant
                            </button>
                        </div>
                        
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Nom</th>
                                                <th>Prénom</th>
                                                <th>Année d'étude</th>
                                                <th>Filière</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="students-table">
                                            <!-- Rempli dynamiquement -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Liste des filières -->
                    <div id="filieres-page" class="page-content" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2 class="page-title">Liste des filières</h2>
                            <button class="btn btn-primary" data-page="ajout-filiere">
                                <i class="fas fa-plus me-1"></i> Ajouter une filière
                            </button>
                        </div>
                        
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Nom</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="filieres-table">
                                            <!-- Rempli dynamiquement -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Formulaire d'ajout d'étudiant -->
                    <div id="ajout-etudiant-page" class="page-content" style="display: none;">
                        <h2 class="page-title">Ajouter un étudiant</h2>
                        
                        <div class="card">
                            <div class="card-body">
                                <form id="add-student-form">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="nom" class="form-label">Nom *</label>
                                                <input type="text" class="form-control" id="nom" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="prenom" class="form-label">Prénom *</label>
                                                <input type="text" class="form-control" id="prenom" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="date_naissance" class="form-label">Date de naissance *</label>
                                                <input type="date" class="form-control" id="date_naissance" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="lieu_naissance" class="form-label">Lieu de naissance *</label>
                                                <input type="text" class="form-control" id="lieu_naissance" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="sexe" class="form-label">Sexe *</label>
                                                <select class="form-select" id="sexe" required>
                                                    <option value="">Sélectionner</option>
                                                    <option value="M">Masculin</option>
                                                    <option value="F">Féminin</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="filiere" class="form-label">Filière *</label>
                                                <select class="form-select" id="filiere" required>
                                                    <option value="">Sélectionner une filière</option>
                                                    <!-- Rempli dynamiquement -->
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="adresse" class="form-label">Adresse *</label>
                                        <textarea class="form-control" id="adresse" rows="2" required></textarea>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="ville" class="form-label">Ville *</label>
                                                <input type="text" class="form-control" id="ville" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="pays" class="form-label">Pays *</label>
                                                <input type="text" class="form-control" id="pays" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="telephone" class="form-label">Téléphone *</label>
                                                <input type="tel" class="form-control" id="telephone" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="email" class="form-label">Email *</label>
                                                <input type="email" class="form-control" id="email" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="niveau_etudes" class="form-label">Niveau d'études</label>
                                                <input type="text" class="form-control" id="niveau_etudes">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="parcours" class="form-label">Parcours</label>
                                        <input type="text" class="form-control" id="parcours">
                                    </div>
                                    
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <button type="button" class="btn btn-secondary me-md-2" data-page="etudiants">Annuler</button>
                                        <button type="submit" class="btn btn-primary">Ajouter l'étudiant</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Formulaire d'ajout de filière -->
                    <div id="ajout-filiere-page" class="page-content" style="display: none;">
                        <h2 class="page-title">Ajouter une filière</h2>
                        
                        <div class="card">
                            <div class="card-body">
                                <form id="add-filiere-form">
                                    <div class="mb-3">
                                        <label for="nom_filiere" class="form-label">Nom de la filière *</label>
                                        <input type="text" class="form-control" id="nom_filiere" required>
                                    </div>
                                    
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <button type="button" class="btn btn-secondary me-md-2" data-page="filieres">Annuler</button>
                                        <button type="submit" class="btn btn-primary">Ajouter la filière</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Formulaire de modification d'étudiant -->
                    <div id="modifier-etudiant-page" class="page-content" style="display: none;">
                        <h2 class="page-title">Modifier un étudiant</h2>
                        
                        <div class="card">
                            <div class="card-body">
                                <form id="edit-student-form">
                                    <input type="hidden" id="edit-student-id">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="edit-nom" class="form-label">Nom *</label>
                                                <input type="text" class="form-control" id="edit-nom" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="edit-prenom" class="form-label">Prénom *</label>
                                                <input type="text" class="form-control" id="edit-prenom" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="edit-date_naissance" class="form-label">Date de naissance *</label>
                                                <input type="date" class="form-control" id="edit-date_naissance" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="edit-lieu_naissance" class="form-label">Lieu de naissance *</label>
                                                <input type="text" class="form-control" id="edit-lieu_naissance" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="edit-sexe" class="form-label">Sexe *</label>
                                                <select class="form-select" id="edit-sexe" required>
                                                    <option value="">Sélectionner</option>
                                                    <option value="M">Masculin</option>
                                                    <option value="F">Féminin</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="edit-filiere" class="form-label">Filière *</label>
                                                <select class="form-select" id="edit-filiere" required>
                                                    <option value="">Sélectionner une filière</option>
                                                    <!-- Rempli dynamiquement -->
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="edit-adresse" class="form-label">Adresse *</label>
                                        <textarea class="form-control" id="edit-adresse" rows="2" required></textarea>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="edit-ville" class="form-label">Ville *</label>
                                                <input type="text" class="form-control" id="edit-ville" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="edit-pays" class="form-label">Pays *</label>
                                                <input type="text" class="form-control" id="edit-pays" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="edit-telephone" class="form-label">Téléphone *</label>
                                                <input type="tel" class="form-control" id="edit-telephone" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="edit-email" class="form-label">Email *</label>
                                                <input type="email" class="form-control" id="edit-email" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="edit-niveau_etudes" class="form-label">Niveau d'études</label>
                                                <input type="text" class="form-control" id="edit-niveau_etudes">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="edit-parcours" class="form-label">Parcours</label>
                                        <input type="text" class="form-control" id="edit-parcours">
                                    </div>
                                    
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <button type="button" class="btn btn-secondary me-md-2" data-page="etudiants">Annuler</button>
                                        <button type="submit" class="btn btn-primary">Modifier l'étudiant</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Formulaire de modification de filière -->
                    <div id="modifier-filiere-page" class="page-content" style="display: none;">
                        <h2 class="page-title">Modifier une filière</h2>
                        
                        <div class="card">
                            <div class="card-body">
                                <form id="edit-filiere-form">
                                    <input type="hidden" id="edit-filiere-id">
                                    <div class="mb-3">
                                        <label for="edit-nom_filiere" class="form-label">Nom de la filière *</label>
                                        <input type="text" class="form-control" id="edit-nom_filiere" required>
                                    </div>
                                    
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <button type="button" class="btn btn-secondary me-md-2" data-page="filieres">Annuler</button>
                                        <button type="submit" class="btn btn-primary">Modifier la filière</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // URL de base de l'API
        const API_BASE = '';

        // Système de modals
        const ModalManager = {
            // Afficher un modal de confirmation
            confirm: function(title, message, confirmText = 'Confirmer', cancelText = 'Annuler') {
                return new Promise((resolve) => {
                    const modal = document.createElement('div');
                    modal.className = 'modal-overlay';
                    modal.innerHTML = `
                        <div class="modal-content">
                            <div class="modal-header">
                                <h3>${title}</h3>
                                <button class="modal-close">&times;</button>
                            </div>
                            <div class="modal-body">
                                <p style="margin: 0; line-height: 1.5;">${message}</p>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-secondary" id="modal-cancel">${cancelText}</button>
                                <button class="btn btn-primary" id="modal-confirm">${confirmText}</button>
                            </div>
                        </div>
                    `;

                    document.body.appendChild(modal);

                    setTimeout(() => modal.classList.add('show'), 100);

                    const closeModal = (result) => {
                        modal.classList.remove('show');
                        setTimeout(() => {
                            if (modal.parentNode) {
                                modal.parentNode.removeChild(modal);
                            }
                            resolve(result);
                        }, 300);
                    };

                    modal.querySelector('.modal-close').addEventListener('click', () => closeModal(false));
                    modal.querySelector('#modal-cancel').addEventListener('click', () => closeModal(false));
                    modal.querySelector('#modal-confirm').addEventListener('click', () => closeModal(true));
                    modal.addEventListener('click', (e) => {
                        if (e.target === modal) closeModal(false);
                    });
                });
            },
        
            // Afficher un modal d'information
            alert: function(title, message, buttonText = 'OK') {
                return new Promise((resolve) => {
                    const modal = document.createElement('div');
                    modal.className = 'modal-overlay';
                    modal.innerHTML = `
                        <div class="modal-content">
                            <div class="modal-header">
                                <h3>${title}</h3>
                                <button class="modal-close">&times;</button>
                            </div>
                            <div class="modal-body">
                                <p style="margin: 0; line-height: 1.5;">${message}</p>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-primary" id="modal-ok">${buttonText}</button>
                            </div>
                        </div>
                    `;

                    document.body.appendChild(modal);

                    setTimeout(() => modal.classList.add('show'), 100);

                    const closeModal = () => {
                        modal.classList.remove('show');
                        setTimeout(() => {
                            if (modal.parentNode) {
                                modal.parentNode.removeChild(modal);
                            }
                            resolve();
                        }, 300);
                    };

                    modal.querySelector('.modal-close').addEventListener('click', closeModal);
                    modal.querySelector('#modal-ok').addEventListener('click', closeModal);
                    modal.addEventListener('click', (e) => {
                        if (e.target === modal) closeModal();
                    });
                });
            },
        
            // Afficher un modal de formulaire
            prompt: function(title, fields, submitText = 'Envoyer', cancelText = 'Annuler') {
                return new Promise((resolve) => {
                    const modal = document.createElement('div');
                    modal.className = 'modal-overlay';

                    let formHTML = '';
                    fields.forEach(field => {
                        formHTML += `
                            <div class="form-group">
                                <label for="modal-field-${field.name}">${field.label}${field.required ? ' *' : ''}</label>
                                <input type="${field.type || 'text'}" 
                                       class="form-control" 
                                       id="modal-field-${field.name}"
                                       ${field.required ? 'required' : ''}
                                       ${field.placeholder ? `placeholder="${field.placeholder}"` : ''}>
                            </div>
                        `;
                    });

                    modal.innerHTML = `
                        <div class="modal-content">
                            <div class="modal-header">
                                <h3>${title}</h3>
                                <button class="modal-close">&times;</button>
                            </div>
                            <div class="modal-body">
                                <form class="modal-form" id="modal-form">
                                    ${formHTML}
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-secondary" id="modal-cancel">${cancelText}</button>
                                <button type="submit" class="btn btn-primary" id="modal-submit">${submitText}</button>
                            </div>
                        </div>
                    `;

                    document.body.appendChild(modal);

                    setTimeout(() => modal.classList.add('show'), 100);

                    const closeModal = (result = null) => {
                        modal.classList.remove('show');
                        setTimeout(() => {
                            if (modal.parentNode) {
                                modal.parentNode.removeChild(modal);
                            }
                            resolve(result);
                        }, 300);
                    };

                    const form = modal.querySelector('#modal-form');
                    const submitBtn = modal.querySelector('#modal-submit');

                    form.addEventListener('submit', (e) => {
                        e.preventDefault();
                        const formData = {};
                        fields.forEach(field => {
                            formData[field.name] = document.getElementById(`modal-field-${field.name}`).value;
                        });
                        closeModal(formData);
                    });

                    submitBtn.addEventListener('click', () => {
                        form.dispatchEvent(new Event('submit'));
                    });

                    modal.querySelector('.modal-close').addEventListener('click', () => closeModal());
                    modal.querySelector('#modal-cancel').addEventListener('click', () => closeModal());
                    modal.addEventListener('click', (e) => {
                        if (e.target === modal) closeModal();
                    });
                });
            }
        };

        // Fonctions pour les notifications
        function showNotification(message, type = 'success') {
            const existingNotifications = document.querySelectorAll('.notification');
            existingNotifications.forEach(notif => notif.remove());

            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <span>${message}</span>
                <button class="notification-close">&times;</button>
            `;

            document.body.appendChild(notification);

            setTimeout(() => notification.classList.add('show'), 100);

            const autoClose = setTimeout(() => {
                closeNotification(notification);
            }, 5000);

            const closeBtn = notification.querySelector('.notification-close');
            closeBtn.addEventListener('click', () => {
                clearTimeout(autoClose);
                closeNotification(notification);
            });
        }

        function closeNotification(notification) {
            notification.classList.remove('show');
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }

        // Fonctions API
        async function apiCall(endpoint, options = {}) {
            try {
                const response = await fetch(endpoint, {
                    headers: {
                        'Content-Type': 'application/json',
                        ...options.headers
                    },
                    ...options
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const result = await response.json();
                return result;

            } catch (error) {
                console.error('Erreur API:', error);
                return { success: false, message: 'Erreur de connexion au serveur' };
            }
        }

        // Fonction pour vérifier la session au chargement
        async function checkSession() {
            console.log("🔍 Vérification de la session...");

            try {
                const response = await fetch('api_auth.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'check_session'
                    })
                });

                const result = await response.json();
                console.log("📋 Résultat vérification session:", result);

                if (result.success) {
                    console.log("✅ Session active détectée pour:", result.user.nom);
                    document.getElementById('login-page').style.display = 'none';
                    document.getElementById('main-app').style.display = 'block';
                    showPage('dashboard');
                    return true;
                } else {
                    console.log("❌ Aucune session active");
                    // Forcer l'affichage de la page de login
                    document.getElementById('login-page').style.display = 'flex';
                    document.getElementById('main-app').style.display = 'none';
                    return false;
                }
            } catch (error) {
                console.log("❌ Erreur vérification session:", error);
                // En cas d'erreur, afficher la page de login
                document.getElementById('login-page').style.display = 'flex';
                document.getElementById('main-app').style.display = 'none';
                return false;
            }
        }

        // Fonction pour mot de passe oublié avec modal
        async function showForgotPasswordModal() {
            const result = await ModalManager.prompt(
                'Mot de passe oublié',
                [
                    {
                        name: 'identifiant',
                        label: 'Votre identifiant',
                        type: 'text',
                        placeholder: 'Entrez votre identifiant',
                        required: true
                    }
                ],
                'Générer le lien',
                'Annuler'
            );

            if (result) {
                const apiResult = await apiCall('api_auth.php', {
                    method: 'POST',
                    body: JSON.stringify({ 
                        action: 'forgot_password',
                        email: result.identifiant
                    })
                });

                if (apiResult.success) {
                    await ModalManager.alert('Lien généré', apiResult.message, 'Fermer');
                } else {
                    await ModalManager.alert('Erreur', apiResult.message, 'Fermer');
                }
            }
        }

        // Fonction pour charger les étudiants
        async function loadStudentsTable() {
            const data = await apiCall('api_etudiants.php');
            const tableBody = document.getElementById('students-table');
            tableBody.innerHTML = '';

            if (data.success === false) {
                tableBody.innerHTML = '<tr><td colspan="6" class="text-center">Erreur de chargement</td></tr>';
                return;
            }

            data.forEach(etudiant => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${etudiant.id}</td>
                    <td>${etudiant.nom}</td>
                    <td>${etudiant.prenom}</td>
                    <td>${etudiant.niveau_etudes || '-'}</td>
                    <td>${etudiant.filiere_nom}</td>
                    <td class="action-buttons">
                        <button class="btn btn-sm btn-warning edit-student" data-id="${etudiant.id}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger delete-student" data-id="${etudiant.id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                `;
                tableBody.appendChild(row);
            });

            document.querySelectorAll('.edit-student').forEach(button => {
                button.addEventListener('click', function() {
                    const studentId = this.getAttribute('data-id');
                    editStudent(studentId);
                });
            });

            document.querySelectorAll('.delete-student').forEach(button => {
                button.addEventListener('click', function() {
                    const studentId = this.getAttribute('data-id');
                    deleteStudent(studentId);
                });
            });
        }

        // Fonction pour charger les filières
        async function loadFilieresTable() {
            const data = await apiCall('api_filieres.php');
            const tableBody = document.getElementById('filieres-table');
            tableBody.innerHTML = '';

            if (data.success === false) {
                tableBody.innerHTML = '<tr><td colspan="3" class="text-center">Erreur de chargement</td></tr>';
                return;
            }

            data.forEach(filiere => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${filiere.id}</td>
                    <td>${filiere.nom}</td>
                    <td class="action-buttons">
                        <button class="btn btn-sm btn-warning edit-filiere" data-id="${filiere.id}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger delete-filiere" data-id="${filiere.id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                `;
                tableBody.appendChild(row);
            });

            document.querySelectorAll('.edit-filiere').forEach(button => {
                button.addEventListener('click', function() {
                    const filiereId = this.getAttribute('data-id');
                    editFiliere(filiereId);
                });
            });

            document.querySelectorAll('.delete-filiere').forEach(button => {
                button.addEventListener('click', function() {
                    const filiereId = this.getAttribute('data-id');
                    deleteFiliere(filiereId);
                });
            });
        }

        // Fonction pour charger les options de filière
        async function loadFiliereOptions() {
            const data = await apiCall('api_filieres.php');
            const filiereSelect = document.getElementById('filiere');
            const editFiliereSelect = document.getElementById('edit-filiere');

            if (data.success === false) return;

            if (filiereSelect) {
                filiereSelect.innerHTML = '<option value="">Sélectionner une filière</option>';
                data.forEach(filiere => {
                    const option = document.createElement('option');
                    option.value = filiere.id;
                    option.textContent = filiere.nom;
                    filiereSelect.appendChild(option);
                });
            }

            if (editFiliereSelect) {
                editFiliereSelect.innerHTML = '<option value="">Sélectionner une filière</option>';
                data.forEach(filiere => {
                    const option = document.createElement('option');
                    option.value = filiere.id;
                    option.textContent = filiere.nom;
                    editFiliereSelect.appendChild(option);
                });
            }
        }

        // Fonction pour ajouter un étudiant
        async function addStudent(studentData) {
            return await apiCall('api_etudiants.php', {
                method: 'POST',
                body: JSON.stringify(studentData)
            });
        }

        // Fonction pour modifier un étudiant
        async function updateStudent(studentData) {
            return await apiCall('api_etudiants.php', {
                method: 'PUT',
                body: JSON.stringify(studentData)
            });
        }

        // Fonction pour supprimer un étudiant avec confirmation modal
        async function deleteStudent(id) {
            const etudiant = await apiCall(`api_etudiants.php?id=${id}`);

            if (etudiant.success === false) {
                showNotification("Erreur lors de la récupération de l'étudiant", "error");
                return;
            }

            const confirm = await ModalManager.confirm(
                'Supprimer l\'étudiant',
                `Êtes-vous sûr de vouloir supprimer l'étudiant <strong>${etudiant.prenom} ${etudiant.nom}</strong> ? Cette action est irréversible.`,
                'Supprimer',
                'Annuler'
            );

            if (!confirm) return;

            const result = await apiCall(`api_etudiants.php?id=${id}`, {
                method: 'DELETE'
            });

            if (result.success) {
                showNotification("Étudiant supprimé avec succès !", "success");
                loadStudentsTable();
                loadDashboard();
            } else {
                showNotification("Erreur lors de la suppression", "error");
            }
        }

        // Fonction pour ajouter une filière
        async function addFiliere(nom) {
            return await apiCall('api_filieres.php', {
                method: 'POST',
                body: JSON.stringify({ nom })
            });
        }

        // Fonction pour modifier une filière
        async function updateFiliere(filiereData) {
            return await apiCall('api_filieres.php', {
                method: 'PUT',
                body: JSON.stringify(filiereData)
            });
        }

        // Fonction pour supprimer une filière avec confirmation modal
        async function deleteFiliere(id) {
            const filiere = await apiCall(`api_filieres.php?id=${id}`);

            if (filiere.success === false) {
                showNotification("Erreur lors de la récupération de la filière", "error");
                return;
            }

            // Vérifier si la filière est utilisée
            const etudiantsData = await apiCall('api_etudiants.php');
            const etudiantsDansFiliere = etudiantsData.filter(e => e.filiere_id == id);

            if (etudiantsDansFiliere.length > 0) {
                await ModalManager.alert(
                    'Impossible de supprimer',
                    `La filière <strong>${filiere.nom}</strong> est utilisée par ${etudiantsDansFiliere.length} étudiant(s). Vous devez d'abord réaffecter ou supprimer ces étudiants.`,
                    'Fermer'
                );
                return;
            }

            const confirm = await ModalManager.confirm(
                'Supprimer la filière',
                `Êtes-vous sûr de vouloir supprimer la filière <strong>${filiere.nom}</strong> ? Cette action est irréversible.`,
                'Supprimer',
                'Annuler'
            );

            if (!confirm) return;

            const result = await apiCall(`api_filieres.php?id=${id}`, {
                method: 'DELETE'
            });

            if (result.success) {
                showNotification("Filière supprimée avec succès !", "success");
                loadFilieresTable();
                loadDashboard();
            } else {
                showNotification(result.message || "Erreur lors de la suppression", "error");
            }
        }

        // Fonction pour charger le tableau de bord
        async function loadDashboard() {
            const [etudiantsData, filieresData] = await Promise.all([
                apiCall('api_etudiants.php'),
                apiCall('api_filieres.php')
            ]);

            if (etudiantsData.success !== false) {
                document.getElementById('total-etudiants').textContent = etudiantsData.length;

                const recentStudents = document.getElementById('recent-students');
                recentStudents.innerHTML = '';

                const recent = [...etudiantsData].slice(0, 5);
                recent.forEach(etudiant => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${etudiant.nom}</td>
                        <td>${etudiant.prenom}</td>
                        <td>${etudiant.filiere_nom}</td>
                    `;
                    recentStudents.appendChild(row);
                });
            }

            if (filieresData.success !== false) {
                document.getElementById('total-filieres').textContent = filieresData.length;
            }
        }

        // Fonction pour éditer un étudiant
        async function editStudent(id) {
            const data = await apiCall(`api_etudiants.php?id=${id}`);

            if (data.success === false) {
                showNotification("Erreur lors du chargement de l'étudiant", "error");
                return;
            }

            const etudiant = data;

            document.getElementById('edit-student-id').value = etudiant.id;
            document.getElementById('edit-nom').value = etudiant.nom;
            document.getElementById('edit-prenom').value = etudiant.prenom;
            document.getElementById('edit-date_naissance').value = etudiant.date_naissance;
            document.getElementById('edit-lieu_naissance').value = etudiant.lieu_naissance;
            document.getElementById('edit-sexe').value = etudiant.sexe;
            document.getElementById('edit-adresse').value = etudiant.adresse;
            document.getElementById('edit-ville').value = etudiant.ville;
            document.getElementById('edit-pays').value = etudiant.pays;
            document.getElementById('edit-telephone').value = etudiant.telephone;
            document.getElementById('edit-email').value = etudiant.email;
            document.getElementById('edit-parcours').value = etudiant.parcours || '';
            document.getElementById('edit-niveau_etudes').value = etudiant.niveau_etudes || '';

            await loadFiliereOptions();

            setTimeout(() => {
                document.getElementById('edit-filiere').value = etudiant.filiere_id;
            }, 100);

            showPage('modifier-etudiant');
        }

        // Fonction pour éditer une filière
        async function editFiliere(id) {
            const data = await apiCall(`api_filieres.php?id=${id}`);

            if (data.success === false) {
                showNotification("Erreur lors du chargement de la filière", "error");
                return;
            }

            const filiere = data;

            document.getElementById('edit-filiere-id').value = filiere.id;
            document.getElementById('edit-nom_filiere').value = filiere.nom;

            showPage('modifier-filiere');
        }

        // Fonction pour afficher une page spécifique
        function showPage(pageId) {
            document.querySelectorAll('.page-content').forEach(page => {
                page.style.display = 'none';
            });

            document.getElementById(pageId + '-page').style.display = 'block';

            document.querySelectorAll('.sidebar .nav-link').forEach(link => {
                link.classList.remove('active');
            });

            const activeLink = document.querySelector(`.sidebar .nav-link[data-page="${pageId}"]`);
            if (activeLink) {
                activeLink.classList.add('active');
            }

            if (pageId === 'dashboard') {
                loadDashboard();
            } else if (pageId === 'etudiants') {
                loadStudentsTable();
            } else if (pageId === 'filieres') {
                loadFilieresTable();
            } else if (pageId === 'ajout-etudiant') {
                loadFiliereOptions();
            }
        }

        // Initialisation de l'application
        document.addEventListener('DOMContentLoaded', function() {
            // Vérifier la session au chargement
            checkSession();

            // Gestion de la connexion
            document.getElementById('login-form').addEventListener('submit', async function(e) {
                e.preventDefault();

                const identifiant = document.getElementById('identifiant').value;
                const motdepasse = document.getElementById('motdepasse').value;

                console.log("🔐 Tentative de connexion:", { identifiant });

                // Désactiver le bouton pendant la requête
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.textContent;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Connexion...';

                try {
                    const response = await fetch('api_auth.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ 
                            identifiant, 
                            motdepasse
                        })
                    });

                    const result = await response.json();
                    console.log("📋 Réponse serveur:", result);

                    if (result.success) {
                        document.getElementById('login-page').style.display = 'none';
                        document.getElementById('main-app').style.display = 'block';
                        showPage('dashboard');
                        showNotification("Connexion réussie !", "success");
                    } else {
                        showNotification(result.message || 'Identifiant ou mot de passe incorrect !', "error");
                    }
                } catch (error) {
                    console.error('Erreur fetch:', error);
                    showNotification('Erreur de connexion au serveur', "error");
                } finally {
                    // Réactiver le bouton
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
            });

            // Gestion de la déconnexion - AVEC DESTRUCTION SESSION SERVEUR
            document.getElementById('logout-btn').addEventListener('click', async function() {
                try {
                    // Appeler l'API pour détruire la session côté serveur
                    const response = await fetch('api_auth.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            action: 'logout'
                        })
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        console.log("✅ Session serveur détruite");
                    }
                } catch (error) {
                    console.error("Erreur lors de la déconnexion serveur:", error);
                }
                
                // Redirection côté client
                document.getElementById('main-app').style.display = 'none';
                document.getElementById('login-page').style.display = 'flex';
                document.getElementById('login-form').reset();
                showNotification("Déconnexion réussie", "info");
            });

            // Gestion du mot de passe oublié avec modal
            document.querySelector('a[href="#"]').addEventListener('click', function(e) {
                e.preventDefault();
                showForgotPasswordModal();
            });

            // Gestion de la navigation
            document.querySelectorAll('.nav-link[data-page], button[data-page]').forEach(link => {
                link.addEventListener('click', function() {
                    const page = this.getAttribute('data-page');
                    showPage(page);
                });
            });

            // Gestion de l'ajout d'un étudiant
            document.getElementById('add-student-form').addEventListener('submit', async function(e) {
                e.preventDefault();

                const nom = document.getElementById('nom').value;
                const prenom = document.getElementById('prenom').value;
                const date_naissance = document.getElementById('date_naissance').value;
                const lieu_naissance = document.getElementById('lieu_naissance').value;
                const sexe = document.getElementById('sexe').value;
                const adresse = document.getElementById('adresse').value;
                const ville = document.getElementById('ville').value;
                const pays = document.getElementById('pays').value;
                const telephone = document.getElementById('telephone').value;
                const email = document.getElementById('email').value;
                const parcours = document.getElementById('parcours').value;
                const niveau_etudes = document.getElementById('niveau_etudes').value;
                const filiere_id = document.getElementById('filiere').value;

                const studentData = {
                    nom,
                    prenom,
                    date_naissance,
                    lieu_naissance,
                    sexe,
                    adresse,
                    ville,
                    pays,
                    telephone,
                    email,
                    parcours,
                    niveau_etudes,
                    filiere_id: parseInt(filiere_id)
                };

                const result = await addStudent(studentData);

                if (result.success) {
                    this.reset();
                    showNotification("Étudiant ajouté avec succès !", "success");
                    showPage('etudiants');
                } else {
                    showNotification("Erreur lors de l'ajout de l'étudiant", "error");
                }
            });

            // Gestion de l'ajout d'une filière
            document.getElementById('add-filiere-form').addEventListener('submit', async function(e) {
                e.preventDefault();

                const nom = document.getElementById('nom_filiere').value;

                const result = await addFiliere(nom);

                if (result.success) {
                    this.reset();
                    showNotification("Filière ajoutée avec succès !", "success");
                    showPage('filieres');
                } else {
                    showNotification("Erreur lors de l'ajout de la filière", "error");
                }
            });

            // Gestion de la modification d'un étudiant
            document.getElementById('edit-student-form').addEventListener('submit', async function(e) {
                e.preventDefault();

                const id = parseInt(document.getElementById('edit-student-id').value);

                const nom = document.getElementById('edit-nom').value;
                const prenom = document.getElementById('edit-prenom').value;
                const date_naissance = document.getElementById('edit-date_naissance').value;
                const lieu_naissance = document.getElementById('edit-lieu_naissance').value;
                const sexe = document.getElementById('edit-sexe').value;
                const adresse = document.getElementById('edit-adresse').value;
                const ville = document.getElementById('edit-ville').value;
                const pays = document.getElementById('edit-pays').value;
                const telephone = document.getElementById('edit-telephone').value;
                const email = document.getElementById('edit-email').value;
                const parcours = document.getElementById('edit-parcours').value;
                const niveau_etudes = document.getElementById('edit-niveau_etudes').value;
                const filiere_id = document.getElementById('edit-filiere').value;

                const studentData = {
                    id,
                    nom,
                    prenom,
                    date_naissance,
                    lieu_naissance,
                    sexe,
                    adresse,
                    ville,
                    pays,
                    telephone,
                    email,
                    parcours,
                    niveau_etudes,
                    filiere_id: parseInt(filiere_id)
                };

                const result = await updateStudent(studentData);

                if (result.success) {
                    showNotification("Étudiant modifié avec succès !", "success");
                    showPage('etudiants');
                } else {
                    showNotification("Erreur lors de la modification de l'étudiant", "error");
                }
            });

            // Gestion de la modification d'une filière
            document.getElementById('edit-filiere-form').addEventListener('submit', async function(e) {
                e.preventDefault();

                const id = parseInt(document.getElementById('edit-filiere-id').value);
                const nom = document.getElementById('edit-nom_filiere').value;

                const filiereData = {
                    id,
                    nom
                };

                const result = await updateFiliere(filiereData);

                if (result.success) {
                    showNotification("Filière modifiée avec succès !", "success");
                    showPage('filieres');
                } else {
                    showNotification("Erreur lors de la modification de la filière", "error");
                }
            });

            // Charger les options de filière au démarrage
            loadFiliereOptions();
        });
    </script>
</body>
</html> 