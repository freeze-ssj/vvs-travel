<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Voyage | Transport Interurbain Cameroun</title>
    <!-- <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"> -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;800&display=swap" rel="stylesheet">
    <link href="docboostrap/boostrapps.css" rel="stylesheet">
    <link href="headerstyle.css" rel="stylesheet">
    <style>
        :root { --primary: #0a2351; --accent: #ffc107; }
        body { font-family: 'Montserrat', sans-serif; background-color: #f4f7f6; }
        .navbar { background-color: var(--primary) !important; border-bottom: 3px solid var(--accent); }
        .hero-slider .carousel-item { height: 60vh; background-size: cover; background-position: center; }
        .btn-warning { font-weight: bold; text-transform: uppercase; }
        .card-agence img { height: 200px; object-fit: cover; transition: 0.3s; }
        .card-agence:hover img { transform: scale(1.05); }
        footer { background: #111; border-top: 4px solid var(--accent); }
        ul li::backdrop{
            background-color: #f4f7f6;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-extrabold" href="index.php"><i class="fas fa-bus">&nbsp;&nbsp; </i>GLOBAL <span class="text-warning">VOYAGE</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link px-3" href="index.php">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="agences.php">Nos Agences</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="tarifs.php">Tarifs</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="bus.php">Bus Disponibles</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="contact.php">Contacts</a></li>
                    <li class="nav-item ms-lg-4"><a class="btn btn-outline-light btn-sm px-3" href="connexion.php"><i class="fas fa-sign-in-alt"></i> Connexion</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-warning btn-sm px-3" href="index15.php"><i class="fas fa-user-plus ms-2"></i> S'inscrire</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>