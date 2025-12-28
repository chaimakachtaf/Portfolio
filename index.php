<?php include 'includes/header.php'; ?>

<!-- Loading Screen -->
<div class="loading-screen">
    <div class="loader"></div>
    <h3 class="text-white mt-3">Chargement...</h3>
</div>

<!-- Background Particles -->
<div id="particles-js"></div>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content">
                    <h1 class="hero-title animate-on-scroll" data-animation="fade-in" data-delay="200">
                        <?php echo $personal_info['name']; ?>
                    </h1>
                    <h2 class="hero-subtitle animate-on-scroll" data-animation="slide-in-left" data-delay="400">
                        <?php echo $personal_info['title']; ?>
                    </h2>
                    <p class="hero-description animate-on-scroll" data-animation="fade-in" data-delay="600">
                        <?php echo $personal_info['description']; ?>
                    </p>
                    
                   
                    
                    <div class="hero-buttons animate-on-scroll" data-animation="fade-in" data-delay="1000">
                        <a href="projects.php" class="btn btn-primary me-3 ripple">Voir mes projets</a>
                        <a href="contact.php" class="btn btn-outline-primary ripple">Me contacter</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="hero-image text-center animate-on-scroll" data-animation="slide-in-right" data-delay="400">
                    <div class="profile-img-container">
                        <img src="<?php echo $images_path; ?>profile.png" 
                             alt="<?php echo $personal_info['name']; ?>" 
                             class="profile-img float"
                             data-tooltip="Développeuse Full Stack">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Compétences Section -->
<section class="skills-section py-5">
    <div class="container">
        <h2 class="section-title animate-on-scroll" data-animation="fade-in">Mes Compétences</h2>
        <p class="section-subtitle animate-on-scroll" data-animation="fade-in" data-delay="200">
            Technologies et outils que j'utilise pour créer des solutions innovantes
        </p>
        
        <div class="skills-grid">
            <?php foreach ($skill_categories as $index => $skill): ?>
                <div class="skill-card card animate-on-scroll stagger-item" 
                     data-animation="flip-in" 
                     data-delay="<?php echo $index * 100; ?>">
                    <div class="card-body">
                        <div class="skill-icon">
                            <i class="<?php echo $skill['icon']; ?>"></i>
                        </div>
                        <h3 class="card-title"><?php echo $skill['title']; ?></h3>
                        <ul class="list-unstyled">
                            <?php foreach ($skill['items'] as $item): ?>
                                <li><i class="fas fa-check text-success me-2"></i><?php echo $item; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Projets Récents -->
<section class="projects-section py-5 bg-light">
    <div class="container">
        <h2 class="section-title animate-on-scroll" data-animation="fade-in">Projets Récents</h2>
        <p class="section-subtitle animate-on-scroll" data-animation="fade-in" data-delay="200">
            Quelques-uns de mes projets récents en développement web et mobile
        </p>
        
        <div class="projects-grid">
            <?php 
            $recent_projects = array_slice($projects, 0, 3);
            foreach ($recent_projects as $index => $project): 
            ?>
                <div class="project-card card animate-on-scroll" 
                     data-animation="scale-in" 
                     data-delay="<?php echo $index * 200; ?>">
                    <div class="project-image">
                        <img src="<?php echo $images_path . $project['image']; ?>" 
                             alt="<?php echo $project['title']; ?>"
                             data-src="<?php echo $images_path . $project['image']; ?>">
                        <div class="project-overlay">
                            <a href="<?php echo $project['github_url']; ?>" 
                               class="btn btn-light" 
                               target="_blank"
                               data-tooltip="Voir sur GitHub">
                                <i class="fab fa-github"></i>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <h3 class="card-title"><?php echo $project['title']; ?></h3>
                        <p class="card-text"><?php echo $project['description']; ?></p>
                        
                        <div class="tech-tags">
                            <?php foreach ($project['technologies'] as $tech): ?>
                                <span class="tech-tag"><?php echo $tech; ?></span>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="project-links">
                            <a href="<?php echo $project['github_url']; ?>" 
                               class="btn btn-outline-dark" 
                               target="_blank">
                                <i class="fab fa-github me-2"></i>Code Source
                            </a>
                            <a href="<?php echo $project['demo_url']; ?>" 
                               class="btn btn-primary" 
                               target="_blank">
                                <i class="fas fa-external-link-alt me-2"></i>Démo
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-5 animate-on-scroll" data-animation="fade-in" data-delay="600">
            <a href="projects.php" class="btn btn-primary btn-lg">
                Voir tous les projets <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Expériences -->
<section class="experience-section py-5">
    <div class="container">
        <h2 class="section-title animate-on-scroll" data-animation="fade-in">Expériences Professionnelles</h2>
        <p class="section-subtitle animate-on-scroll" data-animation="fade-in" data-delay="200">
            Mes stages et expériences en développement
        </p>
        
        <div class="row">
            <?php 
            $recent_experiences = array_slice($experiences, 0, 3);
            foreach ($recent_experiences as $index => $experience): 
            ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="experience-card card h-100 animate-on-scroll hover-lift"
                         data-animation="slide-in-up" 
                         data-delay="<?php echo $index * 150; ?>">
                        <div class="card-body">
                            <div class="experience-header mb-3">
                                <h4 class="mb-1"><?php echo $experience['company']; ?></h4>
                                <p class="text-muted mb-2"><?php echo $experience['location']; ?></p>
                                <span class="badge bg-primary"><?php echo $experience['type']; ?></span>
                            </div>
                            
                            <ul class="list-unstyled mb-3">
                                <?php foreach ($experience['missions'] as $mission): ?>
                                    <li class="mb-2">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <?php echo $mission; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            
                            <div class="tech-tags">
                                <?php foreach ($experience['technologies'] as $tech): ?>
                                    <span class="tech-tag"><?php echo $tech; ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>