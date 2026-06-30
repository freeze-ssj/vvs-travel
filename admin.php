<?php
$message_error = "";
require "configx.php";
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit']) && !empty($_POST['email']) && !empty($_POST['motdepasse'])) {
$email = $_POST['email'];
$password = $_POST['motdepasse'];

$ucme = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ? AND mot_de_passe = ?");
$ucme->execute([$email, $password]);
$user = $ucme->fetch();
if ($user) {
header("location: dashbord.php");
exit;
} else {
$message_error = "VOUS N'AVEZ PAS LE DROIT D'ACCES A CETTE PAGE.";
}
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>

    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Connexion - Centre de formation</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" />
</head>

<body class="bg-info text-light"><br>
    <?php if(!empty($message_error)){ ?>
                        <div style='color: red; text-align:center; background-color: orange; font-size: 22px; font-weight: bold;'><?php echo $message_error; ?></div>
                    <?php } ?>
    <div class="min-vh-100 d-flex align-items-center justify-content-center p-3">
        <div class="card shadow-lg border-0 text-center" style="width: 600px;">
            <div class="card-body" style="box-shadow: 2px 2px 3px blue;">
                <h1 class="card-title mb-2 text-danger">ADMINISTRATEUR</h1>
                <p class="mb-4 text-primary" style='text-align: center;'>Gestion des utilisateurs et trajets.</p>
                <form method="POST" novalidate class="d-flex flex-column gap-3">
                    <input type="text" name="email" class="form-control" placeholder="Email" required />
                    <!-- <?php if(!empty($message1)){ ?>
                        <div style='color: red;'><?php echo $message1; ?></div>
                    <?php } ?> -->
                    <input type="password" name="motdepasse" class="form-control" placeholder="Mot de passe" required />
                    
                    <br>
                    <button type="submit" name="submit" class="btn btn-warning fw-semibold text-white" style='margin-bottom: 20px;' >Se connecter</button>

                   
                </form>                
            </div>
        </div>
    </div>
    <script src="bootstrap/js/bootstrap.min.js"></script>
</body>
</html>