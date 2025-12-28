// Configuration principale
const CONFIG = {
    particles: true,
    animations: true,
    parallax: true,
    smoothScroll: true
};

// État de l'application
const STATE = {
    isLoading: true,
    isMobile: window.innerWidth < 768,
    scrollPosition: 0,
};

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    initLoadingScreen();
    initParticles();
    initNavigation();
    initAnimations();
    initScrollEffects();
    initContactForm();
    initBackToTop();
    initCounters();
    initHoverEffects();
    initParallax();
    initPageTransitions();
});

// Écouteurs d'événements
window.addEventListener('load', handlePageLoad);
window.addEventListener('scroll', handleScroll);
window.addEventListener('resize', handleResize);

// ===== FONCTIONS PRINCIPALES =====

function initLoadingScreen() {
    const loadingScreen = document.querySelector('.loading-screen');
    if (!loadingScreen) return;

    setTimeout(() => {
        loadingScreen.classList.add('hidden');
        setTimeout(() => {
            loadingScreen.style.display = 'none';
            STATE.isLoading = false;
            initPageEnterAnimations();
        }, 500);
    }, 1000);
}

function initParticles() {
    if (!CONFIG.particles || !document.getElementById('particles-js')) return;

    particlesJS('particles-js', {
        particles: {
            number: {
                value: 80,
                density: {
                    enable: true,
                    value_area: 800
                }
            },
            color: {
                value: ["#6c63ff", "#4a44c6", "#667eea", "#764ba2"]
            },
            shape: {
                type: ["circle", "triangle", "polygon"],
                stroke: {
                    width: 0,
                    color: "#000000"
                },
                polygon: {
                    nb_sides: 6
                }
            },
            opacity: {
                value: 0.6,
                random: true,
                anim: {
                    enable: true,
                    speed: 1,
                    opacity_min: 0.1,
                    sync: false
                }
            },
            size: {
                value: 3,
                random: true,
                anim: {
                    enable: true,
                    speed: 4,
                    size_min: 0.1,
                    sync: false
                }
            },
            line_linked: {
                enable: true,
                distance: 150,
                color: "#6c63ff",
                opacity: 0.4,
                width: 1
            },
            move: {
                enable: true,
                speed: 2,
                direction: "none",
                random: true,
                straight: false,
                out_mode: "out",
                bounce: false,
                attract: {
                    enable: false,
                    rotateX: 600,
                    rotateY: 1200
                }
            }
        },
        interactivity: {
            detect_on: "canvas",
            events: {
                onhover: {
                    enable: true,
                    mode: "grab"
                },
                onclick: {
                    enable: true,
                    mode: "push"
                },
                resize: true
            },
            modes: {
                grab: {
                    distance: 200,
                    line_linked: {
                        opacity: 1
                    }
                },
                push: {
                    particles_nb: 4
                }
            }
        },
        retina_detect: true
    });
}

function initNavigation() {
    const navbar = document.querySelector('.navbar');
    const navLinks = document.querySelectorAll('.nav-link');
    const currentPage = window.location.pathname.split('/').pop();

    // Active link highlighting
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPage || 
            (currentPage === '' && href === 'index.php') ||
            (currentPage === 'index.php' && href === 'index.php')) {
            link.classList.add('active');
        }

        // Add ripple effect
        link.addEventListener('click', function(e) {
            createRippleEffect(e, this);
        });
    });

    // Scroll effect
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
}

function initAnimations() {
    if (!CONFIG.animations) return;

    // Intersection Observer pour animations au scroll
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Animation de base
                entry.target.classList.add('visible');
                
                // Animation spécifique selon data-animation
                const animation = entry.target.dataset.animation;
                if (animation) {
                    entry.target.classList.add(animation);
                }
                
                // Animation de délai
                const delay = entry.target.dataset.delay;
                if (delay) {
                    setTimeout(() => {
                        entry.target.style.opacity = 1;
                        entry.target.style.transform = 'none';
                    }, parseInt(delay));
                }
                
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observer tous les éléments avec animations
    document.querySelectorAll('.animate-on-scroll').forEach(el => {
        observer.observe(el);
    });

    // Animation au chargement
    initPageEnterAnimations();
}

function initPageEnterAnimations() {
    // Animation pour le hero
    const heroTitle = document.querySelector('.hero-title');
    if (heroTitle) {
        setTimeout(() => {
            heroTitle.classList.add('typewriter');
        }, 300);
    }

    // Animation pour les stats
    const stats = document.querySelectorAll('.stat-item');
    stats.forEach((stat, index) => {
        setTimeout(() => {
            stat.classList.add('scale-in');
        }, 500 + (index * 200));
    });

    // Animation pour les boutons
    const buttons = document.querySelectorAll('.hero-buttons .btn');
    buttons.forEach((btn, index) => {
        setTimeout(() => {
            btn.classList.add('slide-in-up');
        }, 800 + (index * 100));
    });
}

function initScrollEffects() {
    if (!CONFIG.smoothScroll) return;

    // Smooth scroll pour les ancres
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href.startsWith('#')) {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });

    // Barre de progression du scroll
    const progressBar = document.createElement('div');
    progressBar.className = 'scroll-progress';
    document.body.appendChild(progressBar);

    window.addEventListener('scroll', () => {
        const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = (winScroll / height) * 100;
        progressBar.style.width = scrolled + '%';
    });
}

function initContactForm() {
    const contactForm = document.getElementById('contactForm');
    if (!contactForm) return;

    // Animation des champs
    const inputs = contactForm.querySelectorAll('.form-control');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            if (!this.value) {
                this.parentElement.classList.remove('focused');
            }
        });
    });

    // Soumission du formulaire
    contactForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Validation
        let isValid = true;
        const formData = new FormData(this);
        
        contactForm.querySelectorAll('[required]').forEach(input => {
            if (!input.value.trim()) {
                isValid = false;
                input.classList.add('is-invalid');
                createShakeEffect(input);
            } else {
                input.classList.remove('is-invalid');
            }
        });

        if (isValid) {
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Animation du bouton
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Envoi en cours...';
            submitBtn.disabled = true;
            submitBtn.classList.add('pulse');

            // Simulation d'envoi
            setTimeout(async () => {
                try {
                    // Ici, vous pouvez ajouter votre logique d'envoi réelle
                    // Exemple avec fetch :
                    /*
                    const response = await fetch('send-email.php', {
                        method: 'POST',
                        body: formData
                    });
                    
                    if (response.ok) {
                        showNotification('Message envoyé avec succès!', 'success');
                        contactForm.reset();
                    } else {
                        throw new Error('Erreur lors de l\'envoi');
                    }
                    */
                    
                    // Simulation pour le développement
                    await new Promise(resolve => setTimeout(resolve, 1500));
                    
                    // Notification de succès
                    showNotification('Message envoyé avec succès! Je vous répondrai dans les plus brefs délais.', 'success');
                    
                    // Reset du formulaire avec animation
                    inputs.forEach(input => {
                        input.style.transform = 'translateY(20px)';
                        input.style.opacity = '0';
                        setTimeout(() => {
                            input.value = '';
                            input.style.transform = '';
                            input.style.opacity = '';
                        }, 300);
                    });
                    
                    // Effet de confirmation
                    contactForm.classList.add('submitted');
                    setTimeout(() => {
                        contactForm.classList.remove('submitted');
                    }, 2000);
                    
                } catch (error) {
                    showNotification('Une erreur est survenue. Veuillez réessayer.', 'error');
                    console.error('Erreur:', error);
                } finally {
                    // Réinitialisation du bouton
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('pulse');
                }
            }, 500);
        }
    });
}

function initBackToTop() {
    const backToTop = document.createElement('div');
    backToTop.className = 'back-to-top';
    backToTop.innerHTML = '<i class="fas fa-arrow-up"></i>';
    document.body.appendChild(backToTop);

    backToTop.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            backToTop.classList.add('visible');
        } else {
            backToTop.classList.remove('visible');
        }
    });
}

function initCounters() {
    const counters = document.querySelectorAll('.counter');
    if (!counters.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                startCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    });

    counters.forEach(counter => {
        observer.observe(counter);
    });
}

function startCounter(element) {
    const target = parseInt(element.dataset.count);
    const duration = 2000;
    const step = target / (duration / 16);
    let current = 0;
    
    const timer = setInterval(() => {
        current += step;
        if (current >= target) {
            element.textContent = target + '+';
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(current) + '+';
        }
    }, 16);
}

function initHoverEffects() {
    // Effet sur les cartes
    document.querySelectorAll('.card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-20px) scale(1.02)';
            this.style.boxShadow = '0 30px 60px rgba(0,0,0,0.15)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '';
        });
    });

    // Effet sur les boutons
    document.querySelectorAll('.btn').forEach(btn => {
        btn.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        
        btn.addEventListener('mouseleave', function() {
            this.style.transform = '';
        });
    });

    // Effet sur les liens
    document.querySelectorAll('a:not(.btn)').forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        link.addEventListener('mouseleave', function() {
            this.style.transform = '';
        });
    });
}

function initParallax() {
    if (!CONFIG.parallax || STATE.isMobile) return;

    const parallaxElements = document.querySelectorAll('.parallax');
    
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        
        parallaxElements.forEach(element => {
            const rate = element.dataset.rate || 0.5;
            const yPos = -(scrolled * rate);
            element.style.transform = `translate3d(0, ${yPos}px, 0)`;
        });
    });
}

function initPageTransitions() {
    // Ajouter une transition entre les pages
    document.querySelectorAll('a:not([target="_blank"])').forEach(link => {
        if (link.href.includes(window.location.hostname)) {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const href = this.href;
                
                // Animation de sortie
                document.body.classList.add('page-transition-out');
                
                setTimeout(() => {
                    window.location.href = href;
                }, 500);
            });
        }
    });
}

// ===== FONCTIONS UTILITAIRES =====

function handlePageLoad() {
    document.body.classList.add('loaded');
    
    // Animation du titre
    const title = document.querySelector('.hero-title');
    if (title) {
        title.style.animation = 'none';
        setTimeout(() => {
            title.style.animation = '';
        }, 10);
    }
}

function handleScroll() {
    STATE.scrollPosition = window.scrollY;
    
    // Effet parallaxe sur les sections
    document.querySelectorAll('section').forEach(section => {
        const rect = section.getBoundingClientRect();
        if (rect.top < window.innerHeight && rect.bottom > 0) {
            const scrolled = window.pageYOffset;
            const rate = section.dataset.parallaxRate || 0.3;
            const yPos = (rect.top + scrolled) * rate;
            section.style.backgroundPositionY = `${yPos}px`;
        }
    });
}

function handleResize() {
    STATE.isMobile = window.innerWidth < 768;
    
    // Ajuster les animations pour mobile
    if (STATE.isMobile) {
        document.body.classList.add('mobile');
    } else {
        document.body.classList.remove('mobile');
    }
}

function createRippleEffect(event, element) {
    const ripple = document.createElement('span');
    const rect = element.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const x = event.clientX - rect.left - size / 2;
    const y = event.clientY - rect.top - size / 2;
    
    ripple.style.cssText = `
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.7);
        transform: scale(0);
        animation: ripple-animation 0.6s linear;
        width: ${size}px;
        height: ${size}px;
        top: ${y}px;
        left: ${x}px;
        pointer-events: none;
    `;
    
    element.appendChild(ripple);
    
    setTimeout(() => {
        ripple.remove();
    }, 600);
}

function createShakeEffect(element) {
    element.classList.add('shake');
    setTimeout(() => {
        element.classList.remove('shake');
    }, 500);
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
            <span>${message}</span>
        </div>
        <button class="notification-close">
            <i class="fas fa-times"></i>
        </button>
    `;
    
    document.body.appendChild(notification);
    
    // Animation d'entrée
    setTimeout(() => {
        notification.classList.add('show');
    }, 10);
    
    // Bouton de fermeture
    notification.querySelector('.notification-close').addEventListener('click', () => {
        notification.classList.remove('show');
        setTimeout(() => {
            notification.remove();
        }, 300);
    });
    
    // Fermeture automatique
    setTimeout(() => {
        if (notification.parentNode) {
            notification.classList.remove('show');
            setTimeout(() => {
                notification.remove();
            }, 300);
        }
    }, 5000);
}

// CSS pour les notifications
const notificationStyles = document.createElement('style');
notificationStyles.textContent = `
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background: white;
        border-radius: 10px;
        padding: 15px 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        transform: translateX(120%);
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        z-index: 10000;
        display: flex;
        align-items: center;
        gap: 15px;
        min-width: 300px;
    }
    
    .notification.show {
        transform: translateX(0);
    }
    
    .notification-success {
        border-left: 4px solid #28a745;
    }
    
    .notification-error {
        border-left: 4px solid #dc3545;
    }
    
    .notification-content {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
    }
    
    .notification-content i {
        font-size: 1.2rem;
    }
    
    .notification-success .notification-content i {
        color: #28a745;
    }
    
    .notification-error .notification-content i {
        color: #dc3545;
    }
    
    .notification-close {
        background: none;
        border: none;
        color: #666;
        cursor: pointer;
        padding: 5px;
        border-radius: 50%;
        transition: all 0.3s ease;
    }
    
    .notification-close:hover {
        background: rgba(0,0,0,0.1);
        color: #333;
    }
`;

document.head.appendChild(notificationStyles);

// Initialisation des tooltips
function initTooltips() {
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', function(e) {
            const tooltip = document.createElement('div');
            tooltip.className = 'custom-tooltip';
            tooltip.textContent = this.dataset.tooltip;
            
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.top = `${rect.top - tooltip.offsetHeight - 10}px`;
            tooltip.style.left = `${rect.left + rect.width / 2 - tooltip.offsetWidth / 2}px`;
        });
        
        element.addEventListener('mouseleave', function() {
            const tooltip = document.querySelector('.custom-tooltip');
            if (tooltip) tooltip.remove();
        });
    });
}

// Ajout des styles pour tooltips
const tooltipStyles = document.createElement('style');
tooltipStyles.textContent = `
    .custom-tooltip {
        position: fixed;
        background: rgba(0,0,0,0.8);
        color: white;
        padding: 8px 15px;
        border-radius: 6px;
        font-size: 0.9rem;
        z-index: 10000;
        pointer-events: none;
        animation: fadeIn 0.3s ease;
    }
    
    .custom-tooltip::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        border: 6px solid transparent;
        border-top-color: rgba(0,0,0,0.8);
    }
`;

document.head.appendChild(tooltipStyles);

// Mode sombre automatique
if (STATE.isDarkMode) {
    document.body.classList.add('dark-mode');
}



document.body.appendChild(themeToggle);

// Animation au clic
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('ripple') || e.target.closest('.ripple')) {
        createRippleEffect(e, e.target.classList.contains('ripple') ? e.target : e.target.closest('.ripple'));
    }
});

// Gestion des erreurs
window.addEventListener('error', function(e) {
    console.error('Erreur:', e.error);
    showNotification('Une erreur est survenue. Veuillez rafraîchir la page.', 'error');
});

// Optimisation des performances
let ticking = false;
window.addEventListener('scroll', () => {
    if (!ticking) {
        window.requestAnimationFrame(() => {
            handleScroll();
            ticking = false;
        });
        ticking = true;
    }
});

// Préchargement des images
function preloadImages() {
    const images = document.querySelectorAll('img[data-src]');
    
    images.forEach(img => {
        const src = img.getAttribute('data-src');
        const image = new Image();
        image.src = src;
        image.onload = () => {
            img.src = src;
            img.classList.add('loaded');
        };
    });
}

// Initialisation finale
setTimeout(() => {
    initTooltips();
    preloadImages();
    
    // Animation de fin de chargement
    document.body.classList.add('page-loaded');
    
    // Envoyer un événement de chargement complet
    window.dispatchEvent(new Event('portfolioReady'));
}, 100);