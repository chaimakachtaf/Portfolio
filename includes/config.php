<?php
// ============================================
// CONFIGURATION DU PORTFOLIO - Chaimaa Elkachtaf
// ============================================

// 1. INFORMATIONS PERSONNELLES
define('SITE_NAME', 'Portfolio | Chaimaa Elkachtaf');
define('SITE_URL', 'http://localhost/portfolio'); // Modifier selon votre hébergement

$personal_info = [
    'name' => 'Chaimaa Elkachtaf',
    'title' => 'Développeuse Full Stack',
    'email' => 'chaimakechtaf7@gmail.com',
    'location' => 'Casablanca, Maroc',
    'github' => 'chaimakachtaf',
    'linkedin' => '', // À remplir
    'twitter' => '',  // À remplir
    'description' => 'Je suis une personne motivée et organisée, désireuse d\'appliquer mes compétences techniques. Grâce à ma formation, j\'ai acquis une bonne capacité à résoudre les défis liés au développement.'
];

// 2. FORMATIONS
$educations = [
    [
        'degree' => 'Licence Professionnelle: Génie Informatique',
        'institution' => 'Faculté Polydisciplinaire Taroudant',
        'year' => '2024'
    ],
    [
        'degree' => 'Diplôme d\'Études Universitaire Professionnelle: Génie Informatique',
        'institution' => 'Faculté Polydisciplinaire Taroudant',
        'year' => '2023'
    ],
    [
        'degree' => 'Baccalauréat Sciences Physiques',
        'institution' => 'Institut Mohammed 5, Taroudant',
        'year' => '2018'
    ]
];

// 3. EXPÉRIENCES PROFESSIONNELLES
$experiences = [
    [
        'company' => 'NajahIT',
        'location' => 'Damman, Arabie Saoudite',
        'type' => 'Stage',
        'period' => '',
        'missions' => [
            'Développement et gestion de site web pour une association caritative',
            'Développement et gestion de site web et application mobile pour un événement technologique'
        ],
        'tasks' => [
            'Réalisation des interfaces front-end du site de l\'association avec Laravel et Bootstrap',
            'Développement complet (front-end et back-end) d\'un site web pour un événement à Bahreïn',
            'Collaboration via Git et GitHub pour le versioning et le travail en équipe',
            'Intégration responsive et optimisation des performances'
        ],
        'technologies' => ['Laravel', 'PHP', 'Bootstrap', 'MySQL', 'Git', 'GitHub', 'Flutter', 'Dart', 'WordPress']
    ],
    
    [
        'company' => 'MidJob',
        'location' => 'Paris, France',
        'type' => 'Stage',
        'period' => '',
        'missions' => ['Gestion d\'Admin Panel de MidJob'],
        'tasks' => [
            'Gestion des Utilisateurs, d\'annonces d\'emploi, des candidatures et de statistiques en temps réel',
            'Tester et optimiser les performances de l\'application'
        ],
        'technologies' => ['Flutter', 'Dart', 'Supabase', 'PostgreSQL']
    ],
    [
        'company' => 'OUMAIMA BOIS',
        'location' => 'Casablanca, Maroc',
        'type' => 'Stage de fin d\'études',
        'period' => '',
        'missions' => ['Développement d\'une application mobile pour la gestion et la vente de cheminées et d\'habillages muraux'],
        'tasks' => [
            'Participer à l\'étude et à la conception de l\'application mobile',
            'Développer les fonctionnalités de gestion des produits et des commandes',
            'Tester et optimiser les performances de l\'application'
        ],
        'technologies' => ['Flutter', 'Dart', 'Firebase']
    ],
    [
        'company' => 'Access Point',
        'location' => 'Taroudannt, Maroc',
        'type' => 'Stage',
        'period' => '',
        'missions' => ['Développement d\'une application mobile Android intégrée à un site web'],
        'tasks' => [
            'Développer une application mobile en Flutter et Dart',
            'Intégrer l\'application avec un site web Laravel via des API RESTful',
            'Tester les interactions entre l\'application mobile et le site web'
        ],
        'technologies' => ['Flutter', 'Dart', 'Laravel', 'Node.js', 'Tailwind CSS', 'REST API']
    ],
    [
        'company' => 'Faculté Polydisciplinaire de Taroudant',
        'location' => 'Taroudannt, Maroc',
        'type' => 'Projet Academique',
        'period' => '',
        'missions' => ['Développement d\'une application mobile Android de produits cosmétiques'],
        'tasks' => [
             'Participer à l\'étude et à la conception de l\'application mobile',
            'Développer les fonctionnalités de gestion des produits et des commandes',
            'Tester et optimiser les performances de l\'application'
        ],
        'technologies' => ['Java', 'firebase']
    ]
];

// 4. COMPÉTENCES TECHNIQUES
$skills = [
    'programming' => ['C', 'C++', 'Java', 'PHP', 'HTML', 'CSS', 'JavaScript', 'JEE', 'Dart', 'PL/SQL', 'Node.js'],
    'frameworks' => ['Flutter', 'JavaFX', 'Bootstrap', 'Laravel', 'Tailwind CSS', 'ReactJS'],
    'databases' => ['MySQL', 'Firebase', 'Oracle', 'Supabase', 'PostgreSQL'],
    'tools' => ['Git', 'GitHub', 'Figma', 'StarUML', 'Postman', 'FileZilla'],
    'environments' => ['VS Code', 'Eclipse', 'IntelliJ', 'Android Studio', 'XAMPP', 'Laragon']
];

// 5. CATÉGORIES DE COMPÉTENCES POUR LES CARDS
$skill_categories = [
    [
        'title' => 'Frontend',
        'icon' => 'fas fa-code',
        'items' => ['HTML5', 'CSS3', 'JavaScript', 'ReactJS', 'Bootstrap', 'Tailwind CSS']
    ],
    [
        'title' => 'Backend',
        'icon' => 'fas fa-server',
        'items' => ['PHP', 'Node.js', 'Laravel', 'Java', 'C++','JavaFX', 'JEE',]
    ],
    [
        'title' => 'Mobile',
        'icon' => 'fas fa-mobile-alt',
        'items' => ['Flutter', 'Dart', 'Android Studio']
    ],
    [
        'title' => 'Bases de données',
        'icon' => 'fas fa-database',
        'items' => ['MySQL', 'Firebase', 'Oracle', 'PostgreSQL', 'Supabase', 'PL/SQL']
    ],
    [
        'title' => 'Outils',
        'icon' => 'fas fa-tools',
        'items' => ['Git/GitHub', 'Figma', 'Postman', 'VS Code', 'FileZilla']
    ],
    [
        'title' => 'CMS & Autres',
        'icon' => 'fas fa-cog',
        'items' => ['WordPress']
    ]
];

// 6. PROJETS
$projects = [
    [
        'id' => 1,
        'title' => 'Mon Portfolio ',
        'description' => 'Développement de mon portfolio  ',
        'full_description' => 'Réalisation complète d’un site web pour un évenement à Bahreïn : gestion des exposants, des événements et des inscriptions',
        'technologies' => ['PHP', 'Bootstrap', 'Javascript', 'Vercel'],
        'github_url' => 'https://github.com/chaimakachtaf', // Remplacer par le lien réel
        'demo_url' => 'https:///',
        'image' => '',
        'category' => 'Web'
    ],
    [
        'id' => 2,
        'title' => 'Application Siraj',
        'description' => 'Application mobile islamique ',
        'full_description' => 'Siraj a été conçue pour accompagner les musulmans dans leur pratique spirituelle en rassemblant plusieurs fonctionnalités',
        'technologies' => ['Flutter', 'Dart', 'APIs', 'SQLite', 'Firebase App Distribution'],
        'github_url' => 'https://github.com/chaimakachtaf', // Remplacer par le lien réel
        'demo_url' => 'https://appdistribution.firebase.google.com/pub/i/6d1aabe5af0c930c',
        'image' => '',
        'category' => 'Web'
    ],
    [
        'id' => 3,
        'title' => 'Application Mobile Oumaima Bois',
        'description' => 'Application mobile pour la gestion et vente de cheminées et habillages muraux',
        'full_description' => 'Application complète de gestion commerciale avec catalogue produits, panier et suivi des commandes.',
        'technologies' => ['Flutter', 'Dart', 'Firebase'],
        'github_url' => 'https://github.com/chaimakachtaf',
        'demo_url' => '#',
        'image' => 'project2.jpg',
        'category' => 'Mobile'
    ],
    [
        'id' => 4,
        'title' => 'Admin Panel Wapply (MIDLJOB)',
        'description' => 'Gestion d\'admin panel avec statistiques en temps réel',
        'full_description' => 'Participation en réalisation du panel d\'administration pour plateforme d\'emploi avec gestion des utilisateurs, annonces et analytiques.',
        'technologies' => ['Flutter', 'Dart', 'Supabase', 'PostgreSQL'],
        'github_url' => 'https://github.com/chaimakachtaf',
        'demo_url' => 'https://play.google.com/store/apps/details?id=com.midljob&hl=fr',
        'image' => 'project3.jpg',
        'category' => 'Mobile'
    ],
    [
        'id' => 5,
        'title' => 'Application Mobile Access Point',
        'description' => 'Application mobile intégrée à un site web avec API RESTful',
        'full_description' => 'Synchronisation complète entre application mobile et site web via API REST.',
        'technologies' => ['Flutter', 'Laravel', 'Node.js', 'REST API', 'Tailwind CSS'],
        'github_url' => 'https://github.com/chaimakachtaf',
        'demo_url' => '{',
        'image' => 'project4.jpg',
        'category' => 'Full Stack'
    ],
    [
        'id' => 5,
        'title' => 'Application Mobile Access Point',
        'description' => 'Application mobile intégrée à un site web avec API RESTful',
        'full_description' => 'Synchronisation complète entre application mobile et site web via API REST.',
        'technologies' => ['Flutter', 'Laravel', 'Node.js', 'REST API', 'Tailwind CSS'],
        'github_url' => 'https://github.com/chaimakachtaf',
        'demo_url' => '{',
        'image' => 'project4.jpg',
        'category' => 'Full Stack'
    ],
];

// 7. LANGUES
$languages = [
    ['name' => 'Français', 'level' => 'Courant', 'percentage' => 95],
    ['name' => 'Anglais', 'level' => 'Intermédiaire', 'percentage' => 75],
    ['name' => 'Arabe', 'level' => 'Langue Maternelle', 'percentage' => 100]
];

// 8. QUALITÉS PERSONNELLES
$qualities = [
    'L\'esprit d\'équipe',
    'Communication',
    'Bénévolat',
    'Capacité d\'adaptation',
    'Analyse et résolution de problèmes',
    'Créativité',
    'Motivation',
    'Organisation'
];

// 9. PARAMÈTRES DU SITE
$site_settings = [
    'theme_color' => '#6c63ff',
    'secondary_color' => '#4a44c6',
    'contact_email' => 'chaimakechtaf7@gmail.com',
    'contact_form_subject' => 'Nouveau message depuis le portfolio',
    'enable_contact_form' => true,
    'google_analytics_id' => '', // À ajouter si nécessaire
    'meta_description' => 'Portfolio de Chaimaa Elkachtaf, Développeuse Full Stack. Compétences en PHP, Laravel, Flutter, JavaScript, React, et plus.',
    'meta_keywords' => 'développeur, full stack, PHP, Laravel, Flutter, portfolio, Maroc, Casablanca'
];

// 10. FONCTIONS UTILITAIRES
function getCurrentPage() {
    $page = basename($_SERVER['PHP_SELF']);
    return $page;
}

function isActivePage($pageName) {
    return (getCurrentPage() == $pageName) ? 'active' : '';
}

function generateSkillBadges($skills) {
    $html = '';
    foreach ($skills as $skill) {
        $html .= '<span class="badge bg-primary me-1 mb-1">' . htmlspecialchars($skill) . '</span>';
    }
    return $html;
}

function getProjectCount() {
    global $projects;
    return count($projects);
}

function getExperienceCount() {
    global $experiences;
    return count($experiences);
}

function getCurrentYear() {
    return date('Y');
}

// 11. CONFIGURATION DU FORMULAIRE DE CONTACT
$contact_config = [
    'to_email' => 'chaimakechtaf7@gmail.com',
    'subject_prefix' => '[Portfolio] ',
    'success_message' => 'Merci ! Votre message a été envoyé avec succès.',
    'error_message' => 'Une erreur est survenue. Veuillez réessayer.',
    'required_fields' => ['name', 'email', 'message']
];

// 12. SÉCURITÉ - Protection contre les injections et validation
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// 13. DÉMARRAGE DE SESSION POUR LES MESSAGES FLASH
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 14. FONCTION POUR LES MESSAGES FLASH
function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

// 15. GESTION DU FORMULAIRE DE CONTACT (à intégrer dans contact.php)
function processContactForm() {
    global $contact_config;
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
        $name = sanitizeInput($_POST['name']);
        $email = sanitizeInput($_POST['email']);
        $subject = sanitizeInput($_POST['subject']);
        $message = sanitizeInput($_POST['message']);
        
        // Validation
        $errors = [];
        
        if (empty($name)) {
            $errors[] = 'Le nom est requis';
        }
        
        if (!validateEmail($email)) {
            $errors[] = 'Email invalide';
        }
        
        if (empty($message)) {
            $errors[] = 'Le message est requis';
        }
        
        // Si pas d'erreurs, envoyer l'email
        if (empty($errors)) {
            $to = $contact_config['to_email'];
            $headers = "From: $name <$email>\r\n";
            $headers .= "Reply-To: $email\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            
            $full_subject = $contact_config['subject_prefix'] . $subject;
            $email_body = "
                <html>
                <body>
                <h2>Nouveau message depuis votre portfolio</h2>
                <p><strong>Nom:</strong> $name</p>
                <p><strong>Email:</strong> $email</p>
                <p><strong>Sujet:</strong> $subject</p>
                <p><strong>Message:</strong></p>
                <p>$message</p>
                </body>
                </html>
            ";
            
            // Envoi de l'email (à décommenter en production)
            /*
            if (mail($to, $full_subject, $email_body, $headers)) {
                setFlashMessage('success', $contact_config['success_message']);
                return true;
            } else {
                setFlashMessage('error', 'Erreur lors de l\'envoi de l\'email.');
                return false;
            }
            */
            
            // Pour le développement, on simule l'envoi
            setFlashMessage('success', $contact_config['success_message']);
            return true;
        } else {
            setFlashMessage('error', implode('<br>', $errors));
            return false;
        }
    }
    return null;
}

// 16. CONFIGURATION DU META TITLE DYNAMIQUE
function getPageTitle($page_name = '') {
    global $personal_info;
    
    $titles = [
        'index.php' => 'Accueil - ' . $personal_info['name'],
        'about.php' => 'À propos - ' . $personal_info['name'],
        'projects.php' => 'Projets - ' . $personal_info['name'],
        'contact.php' => 'Contact - ' . $personal_info['name']
    ];
    
    if (empty($page_name)) {
        $page_name = basename($_SERVER['PHP_SELF']);
    }
    
    return isset($titles[$page_name]) ? $titles[$page_name] : $personal_info['name'];
}

// 17. GESTION DES MÉTADONNÉES
function getMetaDescription($page_name = '') {
    global $personal_info, $site_settings;
    
    $descriptions = [
        'index.php' => 'Portfolio de ' . $personal_info['name'] . ' - ' . $personal_info['title'] . '. ' . $personal_info['description'],
        'about.php' => 'Découvrez le parcours, les compétences et les formations de ' . $personal_info['name'],
        'projects.php' => 'Explorez les projets réalisés par ' . $personal_info['name'] . ' en développement web et mobile',
        'contact.php' => 'Contactez ' . $personal_info['name'] . ' pour vos projets de développement web et mobile'
    ];
    
    if (empty($page_name)) {
        $page_name = basename($_SERVER['PHP_SELF']);
    }
    
    return isset($descriptions[$page_name]) ? $descriptions[$page_name] : $site_settings['meta_description'];
}

// 18. CONFIGURATION DES CHEMINS
$base_path = $_SERVER['DOCUMENT_ROOT'] . '/portfolio/';
$assets_path = 'assets/';
$css_path = $assets_path . 'css/';
$js_path = $assets_path . 'js/';
$images_path = $assets_path . 'images/';

// 19. VERSIONNING POUR CACHE BUSTING
$version = '1.0.0';

// 20. MODE DEBUG (à mettre à false en production)
define('DEBUG_MODE', true);

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// ============================================
// FIN DE LA CONFIGURATION
// ============================================
?>