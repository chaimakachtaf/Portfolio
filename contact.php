<?php include 'includes/header.php'; ?>

<section class="contact-section py-5">
    <div class="container">
        <h1 class="section-title text-center mb-5 animate-on-scroll">Contactez-moi</h1>
        
        <div class="row">
            <div class="col-lg-6 mb-4 animate-on-scroll">
                <div class="contact-info card h-100">
                    <div class="card-body">
                        <h3 class="card-title mb-4">Informations de contact</h3>
                        
                        <div class="contact-item d-flex mb-4">
                            <div class="contact-icon me-3">
                                <i class="fas fa-envelope fa-2x text-dark"></i>
                            </div>
                            <div>
                                <h5>Email</h5>
                                <p>chaimakechtaf7@gmail.com</p>
                            </div>
                        </div>
                        
                        <div class="contact-item d-flex mb-4">
                            <div class="contact-icon me-3">
                                <i class="fas fa-map-marker-alt fa-2x text-dark"></i>
                            </div>
                            <div>
                                <h5>Localisation</h5>
                                <p>Casablanca, Maroc</p>
                            </div>
                        </div>
                        
                        <div class="contact-item d-flex mb-4">
                            <div class="contact-icon me-3">
                                <i class="fab fa-github fa-2x text-dark"></i>
                            </div>
                            <div>
                                <h5>GitHub</h5>
                                <p>chaimakachtaf</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 animate-on-scroll">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title mb-4">Envoyez un message</h3>
                        <form id="contactForm" method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nom complet</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="subject" class="form-label">Sujet</label>
                                <input type="text" class="form-control" id="subject" name="subject" required>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Envoyer le message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>