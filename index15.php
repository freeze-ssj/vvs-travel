<?php
// Connexion à la base de données
$db = new PDO('mysql:host=localhost;dbname=global_voyage', 'root', '');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $tel = $_POST['tel'];
    $mdp = password_hash($_POST['mdp'], PASSWORD_BCRYPT); // Sécurité : hachage du mot de passe

    $sql = "INSERT INTO utilisateurs (nom, email, telephone, mot_de_passe) VALUES (?, ?, ?, ?)";
    $stmt = $db->prepare($sql);
    
    if ($stmt->execute([$nom, $email, $tel, $mdp])) {
        header('Location: connexion.php');
    } else {
        echo "Erreur lors de l'inscription.";
    }
}

?>

<?php include('header.php'); ?>

<div class="container-fluid min-vh-100 d-flex align-items-center bg-light" style="padding-top: 100px; padding-bottom: 50px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 shadow-lg rounded-5 overflow-hidden bg-white border-0">
                <div class="row">
                    <div class="col-md-6 d-none d-md-flex flex-column justify-content-center text-white p-5" 
                         style="background: linear-gradient(rgba(10, 35, 81, 0.8), rgba(10, 35, 81, 0.8) ), url('photo-1544620347-c4fd4a3d5957 (1).jpg'); background-size: cover; background-position: center;">
                        <h2 class="fw-bold display-5 mb-4">Rejoignez la <span class="text-warning">Famille</span> Global.</h2>
                        <p class="lead">Créez un compte pour gérer vos réservations, suivre vos colis en temps réel et bénéficier de réductions exclusives sur vos trajets au Cameroun.</p>
                        <div class="mt-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-ticket-alt text-warning me-3 fa-2x"></i>
                                <span>Historique de voyage complet</span>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-box text-warning me-3 fa-2x"></i>
                                <span>Suivi de colis prioritaire</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 p-5">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold text-primary">Créer un compte</h3>
                            <p class="text-muted small">C'est rapide et gratuit.</p>
                        </div>

                        <form action="" method="POST" class="needs-validation">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label small fw-bold">NOM COMPLET</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i class="fas fa-user text-muted"></i></span>
                                        <input type="text" name="nom" class="form-control bg-light border-0 p-3" placeholder="Ex: Jean Emmanuel" required>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-bold">ADRESSE EMAIL</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i class="fas fa-envelope text-muted"></i></span>
                                        <input type="email" name="email" class="form-control bg-light border-0 p-3" placeholder="exemple@mail.com" required>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-bold">NUMÉRO DE TÉLÉPHONE</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i class="fas fa-phone text-muted"></i></span>
                                        <input type="tel" name="tel" class="form-control bg-light border-0 p-3" placeholder="+237 6xx xxx xxx" required>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-bold">MOT DE PASSE</label>
                                    <div class="input-group border-0">
                                        <span class="input-group-text bg-light border-0"><i class="fas fa-lock text-muted"></i></span>
                                        <input type="password" name="mdp" id="passwordField" class="form-control bg-light border-0 p-3" placeholder="••••••••" required>
                                        <button class="btn btn-light border-0" type="button" id="togglePassword"><i class="fas fa-eye"></i></button>
                                    </div>
                                </div>

                                <div class="col-12 d-grid mt-4">
                                    <button type="submit" class="btn btn-warning py-3 fw-bold rounded-pill shadow-sm text-uppercase">
                                        S'inscrire Maintenant
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <p class="small text-muted">Vous avez déjà un compte ? <a href="connexion.php" class="text-primary fw-bold text-decoration-none">Connectez-vous</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#passwordField');

    togglePassword.addEventListener('click', function (e) {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.querySelector('i').classList.toggle('fa-eye-slash');
    });
</script>

<?php include('footer.php'); ?>