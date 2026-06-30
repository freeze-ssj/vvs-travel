<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Voyage | Admin Dashboard</title>
    
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="dashboardstyle.css">

</head>
<body>

    <button class="btn btn-dark d-lg-none m-3 position-fixed" style="z-index: 1001;" onclick="document.querySelector('.sidebar').classList.toggle('show')">
        <i class="bi bi-list"></i>
    </button>

    <nav class="sidebar d-flex flex-column">
        <div class="brand-logo">
            <i class="bi bi-globe-americas me-2"></i>GLOBAL<span style="color:var(--accent)">VOYAGE</span>
        </div>
        
        <div class="flex-grow-1">
            <a href="#" class="nav-link active"><i class="bi bi-speedometer2"></i> Tableau de bord</a>
            <a href="reservations.php" class="nav-link"><i class="bi bi-geo-alt"></i> Trajets & Bus</a>
            <a href="users.php" class="nav-link"><i class="bi bi-people"></i> Passagers</a>
            <a href="paiements.php" class="nav-link"><i class="bi bi-ticket-perforated"></i> Réservations</a>
            <a href="index2.php" class="nav-link"><i class="bi bi-house-door"></i> Retour à l'acceuil</a>
        </div>

        <div class="p-3">
            <div class="glass-card p-3 d-flex align-items-center">
                <img src="150" class="rounded-circle me-3" width="40" height="40" alt="Admin">
                <div>
                    <h6 class="mb-0 text-white" style="font-size: 0.9rem;">Chef d'Agence</h6>
                    <small style="color: var(--accent);">En ligne</small>
                </div>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3">
            <div>
                <h2 class="fw-bold mb-1">Tableau de Bord</h2>
                <p class="text-secondary mb-0">Bienvenue chez Global Voyage. État du réseau : <span class="text-success">Fluide</span></p>
            </div>
            <button class="btn btn-glow rounded-pill px-4 py-2" data-bs-toggle="modal" data-bs-target="#addTripModal">
                <i class="bi bi-plus-lg me-2"></i>Nouveau Trajet
            </button>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6 col-lg-3">
                <div class="glass-card d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-secondary mb-1">Passagers (Jour)</p>
                        <h3 class="fw-bold mb-0">1,245</h3>
                    </div>
                    <div class="stat-icon" style="background: rgba(56, 189, 248, 0.1); color: var(--accent);">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="glass-card d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-secondary mb-1">Bus en Route</p>
                        <h3 class="fw-bold mb-0">18</h3>
                    </div>
                    <div class="stat-icon" style="background: rgba(74, 222, 128, 0.1); color: var(--success);">
                        <i class="bi bi-bus-front-fill"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="glass-card d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-secondary mb-1">Tickets Vendus</p>
                        <h3 class="fw-bold mb-0">854</h3>
                    </div>
                    <div class="stat-icon" style="background: rgba(251, 191, 36, 0.1); color: var(--warning);">
                        <i class="bi bi-ticket-fill"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="glass-card d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-secondary mb-1">Recettes (FCFA)</p>
                        <h3 class="fw-bold mb-0">4.5M</h3>
                    </div>
                    <div class="stat-icon" style="background: rgba(244, 63, 94, 0.1); color: #f43f5e;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="glass-card h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold text-white mb-0">Départs Récents & En Cours</h5>
                        <a href="#" class="text-decoration-none" style="color: var(--accent); font-size: 0.9rem;">Voir tout</a>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-custom align-middle">
                            <thead>
                                <tr>
                                    <th>Trajet</th>
                                    <th>Chauffeur</th>
                                    <th>Départ</th>
                                    <th>Passagers</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody id="tripsTableBody">
                                <tr>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="text-white fw-medium">Douala ➝ Yaoundé</span>
                                            <small style="font-size: 0.75rem;">Bus #GV-042</small>
                                        </div>
                                    </td>
                                    <td>Jean M.</td>
                                    <td>08:00</td>
                                    <td>
                                        <div class="progress" style="height: 6px; width: 80px; background: rgba(255,255,255,0.1);">
                                            <div class="progress-bar bg-success" style="width: 90%"></div>
                                        </div>
                                        <small>65/70</small>
                                    </td>
                                    <td><span class="badge badge-soft-warning">En Route</span></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="text-white fw-medium">Bafoussam ➝ Douala</span>
                                            <small style="font-size: 0.75rem;">Bus #GV-019</small>
                                        </div>
                                    </td>
                                    <td>Paul K.</td>
                                    <td>07:30</td>
                                    <td>
                                        <div class="progress" style="height: 6px; width: 80px; background: rgba(255,255,255,0.1);">
                                            <div class="progress-bar bg-primary" style="width: 100%"></div>
                                        </div>
                                        <small>70/70</small>
                                    </td>
                                    <td><span class="badge badge-soft-success">Arrivé</span></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="text-white fw-medium">Yaoundé ➝ Kribi</span>
                                            <small style="font-size: 0.75rem;">Bus #GV-102</small>
                                        </div>
                                    </td>
                                    <td>Eric S.</td>
                                    <td>10:00</td>
                                    <td>
                                        <div class="progress" style="height: 6px; width: 80px; background: rgba(255,255,255,0.1);">
                                            <div class="progress-bar bg-warning" style="width: 45%"></div>
                                        </div>
                                        <small>32/70</small>
                                    </td>
                                    <td><span class="badge badge-soft-danger">Retard (15m)</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="glass-card h-100">
                    <h5 class="fw-bold text-white mb-4">Affluence Hebdomadaire</h5>
                    <canvas id="salesChart" height="220"></canvas>
                    
                    <div class="mt-4 pt-3 border-top border-secondary border-opacity-25">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary">VIP Class</span>
                            <span class="text-white fw-bold">35%</span>
                        </div>
                        <div class="progress mb-3" style="height: 6px; background: rgba(255,255,255,0.1);">
                            <div class="progress-bar bg-primary" style="width: 35%"></div>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary">Classique</span>
                            <span class="text-white fw-bold">65%</span>
                        </div>
                        <div class="progress" style="height: 6px; background: rgba(255,255,255,0.1);">
                            <div class="progress-bar bg-info" style="width: 65%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="modal fade" id="addTripModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: #1e293b; border: 1px solid var(--glass-border); color: white;">
                <div class="modal-header border-bottom border-secondary border-opacity-25">
                    <h5 class="modal-title">Planifier un nouveau trajet</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="tripForm">
                        <div class="mb-3">
                            <label class="form-label text-secondary">Route</label>
                            <div class="d-flex gap-2">
                                <input type="text" class="form-control form-control-glass" placeholder="Départ (ex: Douala)" id="depInput" required>
                                <span class="align-self-center">➝</span>
                                <input type="text" class="form-control form-control-glass" placeholder="Arrivée (ex: Bertoua)" id="arrInput" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label text-secondary">Chauffeur</label>
                                <input type="text" class="form-control form-control-glass" id="driverInput" placeholder="Nom">
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label text-secondary">Heure</label>
                                <input type="time" class="form-control form-control-glass" id="timeInput" value="12:00">
                            </div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-glow">Valider et Publier</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="dashboardscript.js"></script>
</body>
</html>