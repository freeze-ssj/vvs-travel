<?php include('header.php'); ?>
<div class="container my-5 py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10 bg-white shadow-lg rounded-4 overflow-hidden p-0">
            <div class="row g-0">
                <div class="col-md-4 bg-primary text-white p-5">
                    <h3 class="fw-bold mb-4">Contact Info</h3>
                    <div class="d-flex mb-4">
                        <i class="fas fa-phone-alt me-3 text-warning"></i>
                        <p class="mb-0">+237 600 000 000<br>+237 200 000 000</p>
                    </div>
                    <div class="d-flex mb-4">
                        <i class="fas fa-envelope me-3 text-warning"></i>
                        <p class="mb-0">contact@globalvoyage.cm</p>
                    </div>
                    <div class="d-flex mb-4">
                        <i class="fas fa-headset me-3 text-warning"></i>
                        <p class="mb-0">Service client ouvert 24h/7</p>
                    </div>
                </div>
                <div class="col-md-8 p-5">
                    <h3 class="fw-bold mb-4">Écrivez-nous</h3>
                    <form class="row g-3" action="mailto:lefureurxmuzan007@gmail.com" method="post" enctype="text/plain">
                        <div class="col-md-6"><input type="text" class="form-control bg-light border-0 p-3" placeholder="Nom Complet"></div>
                        <div class="col-md-6"><input type="email" class="form-control bg-light border-0 p-3" placeholder="Email"></div>
                        <div class="col-12"><textarea class="form-control bg-light border-0 p-3" rows="4" placeholder="Votre message..."></textarea></div>
                        <div class="col-12"><button class="btn btn-warning px-5 py-3 fw-bold rounded-pill">ENVOYER LE MESSAGE</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include('footer.php'); ?>