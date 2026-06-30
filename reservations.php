<?php 
    session_start();
    include "configx.php";
    // variable qui va contenir le message de confirmation
    $message = "";

    // requête pour récupérer tous les formateurs
    $sql = "SELECT * FROM trajets";

    // connexion à la base de données
     $pdo = new PDO("mysql:host=localhost;dbname=global_voyage;charset=utf8","root","",[
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    // exécution de la requête
    $results = $pdo->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <title>Reservations</title>
</head>
<body>
    <div class="container p-4">
        <div class="shadow bg-info p-3 mb-3 rounded">
            <h4 class="text-center mb-4">MES RESERVATIONS</h4>
        </div>
        <a class="btn btn-link" href="index2.php" style='margin-left: 1000px;'>← Retour</a>
    </div>

    <div class="container">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>DEPART</th>
                    <th>DESTINATION</th>
                    <th>DATE</th>
                    <th>NOMBRE PLACES</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>

                <?php
                                if($results->rowCount() > 0) {
                                    while ($rows = $results->fetch(PDO::FETCH_ASSOC)) {
                            ?>
                            <tr>
                                <td><?= $rows['id']?></td>
                                <td><?= $rows['depart']?></td>
                                <td><?= $rows['destination']?></td>
                                <td><?= $rows['date_reserv']?></td>
                                <td><?= $rows['places_dispo']?></td>
                                <td>
                                    <a href="editformateur.php?edit=<?= $rows['id'] ?>" class="btn btn-warning" >Modifier</a>
                                    <a href="deletereserv.php?delete=<?= $rows['id'] ?>" class="btn btn-danger" onclick="return confirm('Supprimer ce trajet ?');">Supprimer</a>
                                </td>
                            </tr>
                            <?php
                                    }
                                }else{
                                    echo "<span class='alert alert-info'>Aucun trajet trouvé</span>";
                                }
                            ?>

            </tbody>
        </table>
    </div>
    
</body>
<script src="bootstrap/js/bootstrap.min.js"></script>
</html>
                    