<?php include 'includes/header.php'; ?>

<section class="projects-section py-5">
    <div class="container">
        <h1 class="section-title text-center mb-5 animate-on-scroll">Mes Projets</h1>
        
        <div class="row">
            <?php
            $projects = [
                [
                    'title' => 'Site Web Association Mawaddah',
                    'description' => 'Développement et gestion de site web pour une association caritative avec Laravel et Bootstrap',
                    'technologies' => ['Laravel', 'PHP', 'Bootstrap', 'MySQL'],
                    'github' => '#',
                    'image' => 'project1.jpg'
                ],
                [
                    'title' => 'Application Mobile Oumaima Bois',
                    'description' => 'Application mobile pour la gestion et vente de cheminées et habillages muraux',
                    'technologies' => ['Flutter', 'Dart', 'Firebase'],
                    'github' => '#',
                    'image' => 'project2.jpg'
                ],
                [
                    'title' => 'Admin Panel MidJob',
                    'description' => 'Gestion d\'admin panel avec statistiques en temps réel',
                    'technologies' => ['Flutter', 'Dart', 'Supabase', 'PostgreSQL'],
                    'github' => '#',
                    'image' => 'project3.jpg'
                ],
                [
                    'title' => 'Application Mobile Access Point',
                    'description' => 'Application mobile intégrée à un site web avec API RESTful',
                    'technologies' => ['Flutter', 'Laravel', 'Node.js', 'REST API'],
                    'github' => '#',
                    'image' => 'project4.jpg'
                ]
            ];
            
            foreach ($projects as $project) {
                echo '<div class="col-md-6 col-lg-4 mb-4 animate-on-scroll">';
                echo '<div class="project-card card h-100">';
                echo '<div class="project-image">';
                echo '<img src="assets/images/'.$project['image'].'" class="card-img-top" alt="'.$project['title'].'">';
                echo '</div>';
                echo '<div class="card-body">';
                echo '<h3 class="card-title">'.$project['title'].'</h3>';
                echo '<p class="card-text">'.$project['description'].'</p>';
                echo '<div class="tech-tags mb-3">';
                foreach ($project['technologies'] as $tech) {
                    echo '<span class="badge bg-light text-dark me-1">'.$tech.'</span>';
                }
                echo '</div>';
                echo '<div class="project-links">';
                echo '<a href="'.$project['github'].'" class="btn btn-outline-dark" target="_blank">';
                echo '<i class="fab fa-github me-2"></i>Code Source</a>';
                echo '</div>';
                echo '</div></div></div>';
            }
            ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>