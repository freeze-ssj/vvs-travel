<?php include('header.php'); ?>
<div class="container my-5 py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-uppercase">Messagerie & <span class="text-warning">Colis</span></h2>
        <p class="text-muted">Des prix transparents selon le poids et la fragilité.</p>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-4 h-100">
                <i class="fas fa-envelope-open-text fa-3x text-warning mb-3"></i>
                <h4 class="fw-bold">Courrier Express</h4>
                <p class="text-muted">Enveloppes et documents officiels.</p>
                <h3 class="fw-bold text-primary">1 000 FCFA</h3>
                <button class="btn btn-outline-dark mt-3">Envoyer</button>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-4 h-100 border-top border-warning border-5">
                <i class="fas fa-box fa-3x text-warning mb-3"></i>
                <h4 class="fw-bold">Colis Moyen</h4>
                <p class="text-muted">Cartons jusqu'à 10kg.</p>
                <h3 class="fw-bold text-primary">3 500 FCFA</h3>
                <button class="btn btn-warning mt-3">Envoyer</button>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-4 h-100">
                <i class="fas fa-truck-loading fa-3x text-warning mb-3"></i>
                <h4 class="fw-bold">Encombrants</h4>
                <p class="text-muted">Meubles, Électroménager, etc.</p>
                <h3 class="fw-bold text-primary">Sur devis</h3>
                <button class="btn btn-outline-dark mt-3">Nous contacter</button>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>