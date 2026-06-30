<?php

 session_start();
 include "configx.php";

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['search'])) {
    
    $search = $_GET['search'];
    
    // Connexion à la base de données
    $con = new PDO("mysql:host=localhost;dbname=global_voyage;charset=utf8","root","",[
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    
    if (!$con) {
        die('Erreur de connexion: ' . mysqli_connect_error($con));
    }
    
    // Recherche dans les adhérents
    $query = "SELECT * FROM paiements WHERE nom LIKE '%$search%' OR prenom LIKE '%$search%'";
    
    $result = $con->query($query);
    
    if ($result->rowCount() > 0) {

        echo '<div style="position: fixed; top: 100px; right: 20px; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 300px; z-index: 100;">';

        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {

            //echo '<p>' . htmlspecialchars($row['nom'] ?? $row['prenom']) . '</p>';
            echo '<div style="position: fixed; top: 100px; right: 20px; background: white; padding: 20px; border-radius: 10px; z-index: 100; color: green;">Paiement trouvé ID-P : ' . $row['id_paiement'] . '</div>';
        }
        echo '</div>';
    } else {
        echo '<div style="position: fixed; top: 100px; right: 20px; background: white; padding: 20px; border-radius: 10px; z-index: 100; color: red;">Aucun résultat trouvé</div>';
    }
    
    //$con = null; // Fermer la connexion
}

$message = "";

//Requete
$sql = "SELECT * FROM paiements";

//Connexion
$con = new PDO("mysql:host=localhost;dbname=global_voyage;charset=utf8","root","",[
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

//Envoie de la requete
$result = $con->query($sql);

if ($result) {
     $message = "<script>Paiement ajouté avec succès</script>";
}

?> 


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Adherents</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" />
</head>
<body class="bg-light text-body">

<div style="position: fixed; top: 20px; right: 20px; z-index: 100;">
    <form method="GET" style="display: flex; gap: 10px;">
        <input type="text" name="search" placeholder="Rechercher..." 
               style="padding: 10px 15px; border-radius: 25px; border: none; width: 250px;">
        <button type="submit" style="padding: 10px 20px; background-color: #ff4757; color: white; 
                                      border: none; border-radius: 25px; cursor: pointer; font-weight: bold;">
            Rechercher
            
        </button>
    </form>
</div>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-primary">Paiements</h1><br><br>
            <a class="btn btn-link" href="index2.php">← Retour</a>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="h5 text-info">Nouveau paiement</h2>
                <form action="addpaiements.php" method="POST" class="row g-3 mt-2">
                    
                    <div class="col-md-4">
                        <input type="text" name="nom_adherent" class="form-control" placeholder="Nom de l'adherent" required />
                    </div>
                     <div class="col-md-4">
                        <input type="text" name="prenom_adherent" class="form-control" placeholder="Prenom de l'adherent" required />
                    </div>
                    <div class="col-md-4">
                        <input type="email" name="email" class="form-control" placeholder="Email" required />
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="telephone" class="form-control" placeholder="Telephone" required />
                    </div>
                    <div class="col-md-4">
                        <input type="date" name="date_inscription" class="form-control" placeholder="Date inscription" required />
                    </div>
                    
                     <div class="col-md-4" style='padding-left: 70px;'>
                        <label>Statut:</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <input type="radio" name="statut" value="actif"/><label>actif</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <input type="radio" name="statut" value="suspendu"/><label>suspendu</label>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary" name="register">Enregistrer</button>
                          <?php if ($message) : ?>
                            <span class="text-success fw-semibold ms-3"><?= $message?></span>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h5 text-danger">Historique des adherents</h2>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID-A</th>
                                <th>Nom</th>
                                <th>Prenom</th>
                                <th>Email</th>
                                <th>Telephone</th>
                                <th>Date</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        
                     <?php
                      if($result->rowCount() > 0) {
                                    while ($rows = $result->fetch(PDO::FETCH_ASSOC)) {
                     ?>

                            <tr>
                               
                               <td><?= $rows['id_adhere']?></td>
                               <td><?= $rows['nom']?></td>
                               <td><?= $rows['prenom']?></td>
                               <td><?= $rows['email']?></td>
                               <td><?= $rows['telephone']?></td>
                               <td><?= $rows['date_inscription']?></td>
                               <td><span class="badge bg-info text-dark"><?= $rows['statut']?></span></td>
                                
                                <td>
                                    <a href="editadherents.php?edit=<?= $rows['id_adhere'] ?>"  class="btn btn-sm btn-warning">Modifier</a>
                                    <a href="deladherents.php?delete=<?= $rows['id_adhere'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer cet Adherent ?')">Supprimer</a>
                                </td>
                                
                            </tr>
                        
                          <?php
                        }
                    }else{
                        echo "<p style='color: red;'>Aucun adherent trouvé</p>";
                    }
                ?> 
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
