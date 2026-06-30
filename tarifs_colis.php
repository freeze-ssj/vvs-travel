<?php
// Connexion BDD
$db = new PDO('mysql:host=localhost;dbname=global_voyage', 'root', '');
$query = $db->query("SELECT * FROM tarifs_colis");
$tarifs = $query->fetchAll();
?>

<div class="container my-5" id="tarifs">
    <h2 class="text-center mb-5">Tarifs d'Expédition</h2>
    <div class="row">
        <?php foreach($tarifs as $tarif): ?>
        <div class="col-md-4 mb-3">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title"><?= $tarif['categorie'] ?></h5>
                    <p class="display-6 text-warning fw-bold"><?= number_format($tarif['prix'], 0, ',', ' ') ?> FCFA</p>
                    <p class="text-muted">Jusqu'à <?= $tarif['poids_max'] ?>kg</p>
                    <button class="btn btn-dark btn-sm">Sélectionner</button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>