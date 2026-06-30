<?php
 include 'configx.php';

 if (isset($_POST["depart"]) && isset($_POST["arrive"]) && isset($_POST["date"]) && isset($_POST["nbplace"])){
    $nom = $_POST["depart"];
    $prenom = $_POST["arrive"];
    $adresse = $_POST["date"];
    $email = $_POST["nbplace"];

    $stmt = $pdo->prepare("INSERT INTO trajets (depart, destination, date_reserv, places_dispo)
                            Values (?,?,?,?)");
   if($stmt->execute([$nom, $prenom, $adresse, $email])){

    header("location: index2.php");
 }else{
    echo "Veuillez remplie tout les champs";
 }
}
?>