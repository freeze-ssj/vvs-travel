<?php
include "config.php";

$error_message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$email = htmlspecialchars($_POST['identifiant']);
$mdp = htmlspecialchars($_POST['mdp']);

$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ? OR mot_de_passe = ?");
$stmt->execute([$email, $mdp]);
$user = $stmt->fetch();
if ($user) {
$_SESSION['user'] = $user['nom'];
header("location:index2.php");
exit;
} else {
$error_message = "<p style='color: red; font-size: 22px; font-weight: bold; background-color: orange; text-align: center; margin-top: 20px;'> Email ou mot de passe incorrect. </p>";
}
}
?>


<?php include('header.php'); ?>
<?php
                    if ($error_message) {
                        echo $error_message;
                    }
                    ?>
<div class="container-fluid min-vh-100 d-flex align-items-center bg-light" style="padding-top: 100px; padding-bottom: 50px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 shadow-lg rounded-5 overflow-hidden bg-white border-0">
                <div class="row">
                    
                    <div class="col-md-6 p-5">
                        <div class="mb-5">
                            <h2 class="fw-bold text-primary">Connectez-vous !</h2>
                            <p class="text-muted">Connectez-vous pour accéder à vos billets et colis.</p>
                        </div>

                        <form action="" method="POST">
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-uppercase">Email ou Numéro de téléphone</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-user text-muted"></i></span>
                                    <input type="text" name="identifiant" class="form-control bg-light border-0 p-3 shadow-none" placeholder="nom@exemple.com" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label small fw-bold text-uppercase">Mot de passe</label>
                                    <a href="#" class="small text-primary text-decoration-none fw-bold">Oublié ?</a>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="mdp" class="form-control bg-light border-0 p-3 shadow-none" placeholder="••••••••" required>
                                </div>
                            </div>

                            <div class="mb-4 form-check">
                                
                                <a class="form-check-label small text-primary" for="remember" href="admin.php">Se Connecté en tant que ADMINISTRATEUR</a>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-warning py-3 fw-bold rounded-pill shadow-sm text-uppercase text-primary">
                                    Se Connecter <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                                
                            </div>
                            
                        </form>

                        <div class="text-center mt-5">
                            <p class="small text-muted">Nouveau chez Global Voyage ? <a href="index15.php" class="text-primary fw-bold text-decoration-none border-bottom border-primary">Créer un compte</a></p>
                        </div>
                    </div>

                    <div class="col-md-6 d-none d-md-flex flex-column justify-content-end text-white p-5 text-end" 
                         style="background: linear-gradient(to top, rgba(10, 35, 81, 0.9), rgba(0,0,0,0.2)), url('photo-1570125909232-eb263c188f7e.jpg'); background-size: cover; background-position: center;">
                        <div class="mb-4">
                            <h3 class="fw-bold">Voyagez l'esprit léger.</h3>
                            <p class="opacity-75">Toutes vos informations de voyage centralisées en un seul endroit sécurisé.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>