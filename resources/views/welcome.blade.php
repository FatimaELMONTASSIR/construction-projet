<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SARL ATLAS BOUGAFER - Entreprise de Construction</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #e74c3c;
            --accent: #3498db;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Roboto', sans-serif;
            color: #333;
            line-height: 1.6;
            overflow-x: hidden;
            background-color: #f9f9f9;
        }
        
        h1, h2, h3, h4, h5 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--primary);
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header Styles */
        header {
            background: linear-gradient(135deg, var(--primary) 0%, #1a2530 100%);
            color: white;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow);
        }
        
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            font-size: 1.8rem;
            font-weight: 700;
        }
        
        .logo i {
            color: var(--secondary);
            margin-right: 10px;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
        }
        
        .nav-links li {
            margin-left: 2rem;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }
        
        .nav-links a:hover {
            color: var(--secondary);
        }
        
        /* Hero Section */
        .hero {
            height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1503387762-592deb58ef4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80') no-repeat center center/cover;
            color: white;
            text-align: center;
            padding-top: 80px;
        }
        
        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            animation: fadeIn 1.5s ease-in-out;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            color: white;
        }
        
        .hero p {
            font-size: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .btn {
            display: inline-block;
            background: var(--secondary);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: 600;
            transition: var(--transition);
        }
        
        .btn:hover {
            background: #c0392b;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        
        /* About Section */
        .about {
            padding: 100px 0;
            background: white;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            display: inline-block;
            position: relative;
        }
        
        .section-title h2:after {
            content: '';
            position: absolute;
            width: 50%;
            height: 4px;
            background: var(--secondary);
            bottom: -10px;
            left: 25%;
        }
        
        .about-content {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .about-text {
            flex: 1;
            min-width: 300px;
            padding-right: 30px;
        }
        
        .about-image {
            flex: 1;
            min-width: 300px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }
        
        .about-image img {
            width: 100%;
            height: auto;
            transition: var(--transition);
        }
        
        .about-image:hover img {
            transform: scale(1.05);
        }
        
        /* Services Section */
        .services {
            padding: 100px 0;
            background: var(--light);
        }
        
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }
        
        .service-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            text-align: center;
            padding: 30px;
        }
        
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .service-icon {
            font-size: 3rem;
            color: var(--secondary);
            margin-bottom: 20px;
        }
        
        /* Projects Section */
        .projects {
            padding: 100px 0;
        }
        
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }
        
        .project-card {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--shadow);
            height: 250px;
        }
        
        .project-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }
        
        .project-card:hover img {
            transform: scale(1.1);
        }
        
        .project-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
            padding: 20px;
            color: white;
            transform: translateY(100%);
            transition: var(--transition);
        }
        
        .project-card:hover .project-overlay {
            transform: translateY(0);
        }
        
        /* Stats Section */
        .stats {
            padding: 80px 0;
            background: linear-gradient(135deg, var(--primary) 0%, #1a2530 100%);
            color: white;
            text-align: center;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }
        
        .stat-item {
            padding: 20px;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--secondary);
        }
        
        /* Management System Section */
        .management-system {
            padding: 100px 0;
            background: white;
        }
        
        .management-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }
        
        .management-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            text-align: center;
            padding: 30px;
        }
        
        .management-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .management-icon {
            font-size: 3rem;
            color: var(--accent);
            margin-bottom: 20px;
        }
        
        /* Contact Section */
        .contact {
            padding: 100px 0;
            background: var(--light);
        }
        
        .contact-content {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }
        
        .contact-info {
            flex: 1;
            min-width: 300px;
        }
        
        .contact-form {
            flex: 1;
            min-width: 300px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
        }
        
        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            padding: 50px 0 20px;
            text-align: center;
        }
        
        .footer-content {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            margin-bottom: 30px;
        }
        
        .footer-section {
            flex: 1;
            min-width: 250px;
            margin-bottom: 30px;
        }
        
        .footer-bottom {
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }
        
        .animate.animated {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero p {
                font-size: 1.2rem;
            }
            
            .nav-links {
                display: none;
            }
            
            .about-content, .contact-content {
                flex-direction: column;
            }
            
            .about-text {
                padding-right: 0;
                margin-bottom: 30px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav>
                <div class="logo">
                    <i class="fas fa-building"></i>
                    <span>ATLAS BOUGAFER</span>
                </div>
                <ul class="nav-links">
                    <li><a href="#about">À Propos</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#projects">Projets</a></li>
                    <li><a href="#management">Gestion</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <li><a href="{{ route('login') }}">Se Connecter</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>SARL ATLAS BOUGAFER</h1>
                <p>Votre partenaire de confiance pour des constructions d'exception</p>
                <a href="#contact" class="btn">Nous Contacter</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <div class="section-title">
                <h2>À Propos de Nous</h2>
            </div>
            <div class="about-content">
                <div class="about-text">
                    <h3>Notre Histoire</h3>
                    <p>Fondée en 2005, SARL ATLAS BOUGAFER s'est imposée comme un leader dans le secteur de la construction. Notre engagement envers l'excellence et l'innovation nous a permis de réaliser des centaines de projets avec succès.</p>
                    <p>Notre équipe d'experts passionnés travaille sans relâche pour dépasser les attentes de nos clients et livrer des projets qui allient qualité, durabilité et esthétique.</p>
                    <p>Chez ATLAS BOUGAFER, nous croyons que chaque projet est unique et mérite une attention particulière, depuis la conception jusqu'à la réalisation finale.</p>
                </div>
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Équipe ATLAS BOUGAFER">
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services">
        <div class="container">
            <div class="section-title">
                <h2>Nos Services</h2>
            </div>
            <div class="services-grid">
                <div class="service-card animate">
                    <div class="service-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3>Construction Résidentielle</h3>
                    <p>Maisons individuelles, immeubles résidentiels et appartements de standing.</p>
                </div>
                <div class="service-card animate">
                    <div class="service-icon">
                        <i class="fas fa-city"></i>
                    </div>
                    <h3>Construction Commerciale</h3>
                    <p>Bureaux, centres commerciaux, et espaces professionnels sur mesure.</p>
                </div>
                <div class="service-card animate">
                    <div class="service-icon">
                        <i class="fas fa-hard-hat"></i>
                    </div>
                    <h3>Construction Industrielle</h3>
                    <p>Usines, entrepôts et installations industrielles fonctionnelles.</p>
                </div>
                <div class="service-card animate">
                    <div class="service-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>Rénovation</h3>
                    <p>Transformation et modernisation de bâtiments existants.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="projects">
        <div class="container">
            <div class="section-title">
                <h2>Nos Projets Récents</h2>
            </div>
            <div class="projects-grid">
                <div class="project-card animate">
                    <img src="https://images.unsplash.com/photo-1448630360428-65456885c650?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Projet Résidentiel">
                    <div class="project-overlay">
                        <h3>Résidence Les Jardins</h3>
                        <p>20 appartements de standing avec espaces verts</p>
                    </div>
                </div>
                <div class="project-card animate">
                    <img src="https://images.unsplash.com/photo-1497366811353-6870744d04b2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Projet Commercial">
                    <div class="project-overlay">
                        <h3>Centre Commercial Atlas</h3>
                        <p>Espace commercial moderne de 5000m²</p>
                    </div>
                </div>
                <div class="project-card animate">
                    <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Projet Industriel">
                    <div class="project-overlay">
                        <h3>Complexe Industriel</h3>
                        <p>Usine high-tech avec bureaux intégrés</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item animate">
                    <div class="stat-number" data-count="250">0</div>
                    <div class="stat-title">Projets Réalisés</div>
                </div>
                <div class="stat-item animate">
                    <div class="stat-number" data-count="18">0</div>
                    <div class="stat-title">Années d'Expérience</div>
                </div>
                <div class="stat-item animate">
                    <div class="stat-number" data-count="75">0</div>
                    <div class="stat-title">Employés</div>
                </div>
                <div class="stat-item animate">
                    <div class="stat-number" data-count="98">0</div>
                    <div class="stat-title">Clients Satisfaits</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Management System Section -->
    <section id="management" class="management-system">
        <div class="container">
            <div class="section-title">
                <h2>Système de Gestion</h2>
                <p>Gérez efficacement vos projets, employés et clients avec notre système intégré</p>
            </div>
            
            <div class="management-cards">
                <div class="management-card animate">
                    <div class="management-icon">
                        <i class="fas fa-city"></i>
                    </div>
                    <h3>Gestion de Entreprise</h3>
                    <p>Centralisez la gestion de notre entreprises de construction</p>
                    <a class="btn" href="{{ route('entreprise_constructions.index') }}">Accéder</a>
                </div>
                
                <div class="management-card animate">
                    <div class="management-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <h3>Gestion des Projets</h3>
                    <p>Suivez et gérez l'ensemble de vos projets de construction</p>
                    <a class="btn" href="{{ route('projects.index') }}">Accéder</a>
                </div>
                
                <div class="management-card animate">
                    <div class="management-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Gestion des Employés</h3>
                    <p>Administrez votre main-d'œuvre et optimisez les ressources</p>
                    <a class="btn" href="{{ route('employees.index') }}">Accéder</a>
                </div>
                
                <div class="management-card animate">
                    <div class="management-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3>Gestion des Clients</h3>
                    <p>Maintenez des relations clients solides et durables</p>
                    <a class="btn" href="{{ route('clients.index') }}">Accéder</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <div class="section-title">
                <h2>Contactez-Nous</h2>
            </div>
            <div class="contact-content">
                <div class="contact-info">
                    <h3>Nos Coordonnées</h3>
                    <p><i class="fas fa-map-marker-alt"></i> 123 Avenue Mohammed V, Ouarzazate, Maroc</p>
                    <p><i class="fas fa-phone"></i> +212 5 22 123 456</p>
                    <p><i class="fas fa-envelope"></i> contact@atlasbougafer.com</p>
                    <p><i class="fas fa-clock"></i> Lun-Ven: 8h-18h | Sam: 9h-13h</p>
                </div>
                <div class="contact-form">
                    <h3>Envoyez un Message</h3>
                    <form>
                        <div class="form-group">
                            <label for="name">Nom Complet</label>
                            <input type="text" id="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn">Envoyer</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>ATLAS BOUGAFER</h3>
                    <p>Votre partenaire de confiance pour des constructions d'exception depuis 2005.</p>
                </div>
                <div class="footer-section">
                    <h3>Liens Rapides</h3>
                    <p><a href="#about">À Propos</a></p>
                    <p><a href="#services">Services</a></p>
                    <p><a href="#projects">Projets</a></p>
                    <p><a href="#management">Gestion</a></p>
                    <p><a href="#contact">Contact</a></p>
                </div>
                <div class="footer-section">
                    <h3>Suivez-Nous</h3>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 SARL ATLAS BOUGAFER. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script>
        // Animation au défilement
        document.addEventListener('DOMContentLoaded', function() {
            const animatedElements = document.querySelectorAll('.animate');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animated');
                        
                        // Animation des statistiques
                        if (entry.target.querySelector('.stat-number')) {
                            const statNumber = entry.target.querySelector('.stat-number');
                            const target = parseInt(statNumber.getAttribute('data-count'));
                            let count = 0;
                            const duration = 2000; // en ms
                            const increment = target / (duration / 16);
                            
                            const updateCount = () => {
                                if (count < target) {
                                    count += increment;
                                    statNumber.textContent = Math.round(count);
                                    setTimeout(updateCount, 16);
                                } else {
                                    statNumber.textContent = target;
                                }
                            };
                            
                            updateCount();
                        }
                    }
                });
            }, { threshold: 0.1 });
            
            animatedElements.forEach(element => {
                observer.observe(element);
            });
            
            // Navigation fluide
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>