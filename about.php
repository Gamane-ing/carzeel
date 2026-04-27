<?php
require_once 'includes/config.php';
$page_title = 'À propos - CARZEEL';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .about-hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .about-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('produits-images/100_Cool_Tech_Gadgets_in_2020_-_Best_Tech_Products_You_Need.jpg') center/cover;
            opacity: 0.2;
            z-index: 0;
        }
        
        .about-hero .container {
            position: relative;
            z-index: 1;
        }
        
        .about-hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .about-hero p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .about-content {
            padding: 80px 0;
            background: #f8f9fa;
        }
        
        .about-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }
        
        .about-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .about-card:hover {
            transform: translateY(-5px);
        }
        
        .about-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .services-list {
            list-style: none;
            padding: 0;
        }
        
        .services-list li {
            padding: 0.5rem 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .services-list i {
            color: #28a745;
        }
        
        .location-info {
            margin-top: 1rem;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin: 0.5rem 0;
        }
        
        .info-item i {
            color: #667eea;
        }
        
        .timeline {
            position: relative;
            padding-left: 2rem;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #667eea;
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 2rem;
        }
        
        .timeline-year {
            position: absolute;
            left: -3rem;
            top: 0;
            background: #667eea;
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
        }
        
        .values-section {
            padding: 80px 0;
            background: white;
        }
        
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }
        
        .value-card {
            text-align: center;
            padding: 2rem;
            border-radius: 10px;
            transition: transform 0.3s ease;
        }
        
        .value-card:hover {
            transform: translateY(-10px);
        }
        
        .value-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            margin: 0 auto 1.5rem;
        }
        
        .stats-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            text-align: center;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .cta-section {
            background: #f8f9fa;
            padding: 80px 0;
            text-align: center;
        }
        
        .cta-content h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #333;
        }
        
        .cta-content p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            color: #666;
        }
        
        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-lg {
            padding: 1rem 2rem;
            font-size: 1.1rem;
        }
        
        .text-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .full-width {
            grid-column: 1 / -1;
        }
        
        @media (max-width: 768px) {
            .about-hero h1 {
                font-size: 2rem;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <nav class="container">
            <a href="index.php" class="logo">
                <?php if (file_exists('produits-images/LOGO.jpg')): ?>
                    <img src="produits-images/LOGO.jpg" alt="CARZEEL Logo" style="height: 40px; margin-right: 10px; border-radius: 5px;">
                <?php endif; ?>
                CARZEEL
            </a>
            
            <ul class="nav-links">
                <li><a href="index.php">Accueil</a></li>
                <li><a href="#products">Produits</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="about.php" class="active">À propos</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            
            <div class="nav-actions">
                <div class="cart-icon">
                    🛒
                    <span class="cart-count">0</span>
                </div>
                <?php if (isAuthenticated()): ?>
                    <a href="profile.php" class="btn btn-secondary">Mon Compte</a>
                    <?php if (isAdmin()): ?>
                        <a href="admin/" class="btn btn-secondary">Admin</a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn btn-secondary">Déconnexion</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-secondary">Connexion</a>
                    <a href="register.php" class="btn btn-primary">S'inscrire</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="about-hero">
        <div class="container">
            <h1>Découvrez <span class="text-gradient">CARZEEL</span></h1>
            <p>Votre partenaire de confiance en informatique et fournitures scolaires depuis 2023</p>
        </div>
    </section>

    <!-- About Content -->
    <section class="about-content">
        <div class="container">
            <div class="about-grid">
                <!-- Mission Section -->
                <div class="about-card">
                    <div class="about-icon">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>
                    <h2>Notre Mission</h2>
                    <p>
                        Le Centre CARZEEL a pour mission de fournir des services informatiques de qualité, 
                        vendre des produits informatiques fiables et offrir des fournitures scolaires adaptées 
                        aux besoins de notre communauté.
                    </p>
                </div>

                <!-- Services Section -->
                <div class="about-card">
                    <div class="about-icon">
                        <i class="fa-solid fa-cogs"></i>
                    </div>
                    <h2>Nos Services</h2>
                    <ul class="services-list">
                        <li><i class="fa-solid fa-check"></i> Prestation des services informatiques</li>
                        <li><i class="fa-solid fa-check"></i> Vente des produits informatiques</li>
                        <li><i class="fa-solid fa-check"></i> Fourniture scolaire</li>
                        <li><i class="fa-solid fa-check"></i> Support technique et maintenance</li>
                        <li><i class="fa-solid fa-check"></i> Conseil en équipement</li>
                    </ul>
                </div>

                <!-- Location Section -->
                <div class="about-card">
                    <div class="about-icon">
                        <i class="fa-solid fa-map-marker-alt"></i>
                    </div>
                    <h2>Notre Localisation</h2>
                    <p>
                        Le Centre CARZEEL est fièrement situé à <strong>Abéché, au Tchad</strong>, 
                        où nous servons notre communauté avec engagement et professionnalisme.
                    </p>
                    <div class="location-info">
                        <div class="info-item">
                            <i class="fa-solid fa-city"></i>
                            <span>Ville: Abéché</span>
                        </div>
                        <div class="info-item">
                            <i class="fa-solid fa-flag"></i>
                            <span>Pays: Tchad</span>
                        </div>
                    </div>
                </div>

                <!-- Founder Section -->
                <div class="about-card">
                    <div class="about-icon">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <h2>Notre Fondateur</h2>
                    <div class="founder-info">
                        <div class="founder-details">
                            <h3>Ingénieur Abdelwaid Mahamoud</h3>
                            <p class="founder-title">Fondateur & Directeur Général</p>
                            <p>
                                Visionnaire et passionné d'informatique, l'Ingénieur Abdelwaid Mahamoud 
                                a fondé le Centre CARZEEL en 2023 avec l'objectif de rendre la technologie 
                                accessible à tous dans la région d'Abéché.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- History Section -->
                <div class="about-card full-width">
                    <div class="about-icon">
                        <i class="fa-solid fa-history"></i>
                    </div>
                    <h2>Notre Histoire</h2>
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-year">2023</div>
                            <div class="timeline-content">
                                <h4>Fondation du Centre CARZEEL</h4>
                                <p>
                                    Création du centre par l'Ingénieur Abdelwaid Mahamoud avec pour mission 
                                    de servir la communauté d'Abéché en matière d'informatique et de fournitures scolaires.
                                </p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-year">2024</div>
                            <div class="timeline-content">
                                <h4>Expansion et Croissance</h4>
                                <p>
                                    Développement de nos services et élargissement de notre catalogue de produits 
                                    pour mieux répondre aux besoins de nos clients.
                                </p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-year">Aujourd'hui</div>
                            <div class="timeline-content">
                                <h4>Engagement Continu</h4>
                                <p>
                                    Nous continuons à offrir des services de qualité avec la même passion 
                                    et le même engagement depuis nos débuts.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <h2 class="section-title">Nos <span class="text-gradient">Valeurs</span></h2>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fa-solid fa-handshake"></i>
                    </div>
                    <h3>Confiance</h3>
                    <p>Nous bâtissons des relations durables basées sur la confiance et la transparence.</p>
                </div>

                <div class="value-card">
                    <div class="value-icon">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <h3>Qualité</h3>
                    <p>Nous offrons des produits et services de haute qualité pour garantir votre satisfaction.</p>
                </div>

                <div class="value-card">
                    <div class="value-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h3>Service Client</h3>
                    <p>Nous mettons nos clients au centre de toutes nos décisions et actions.</p>
                </div>

                <div class="value-card">
                    <div class="value-icon">
                        <i class="fa-solid fa-lightbulb"></i>
                    </div>
                    <h3>Innovation</h3>
                    <p>Nous restons à la pointe des technologies pour vous offrir les meilleures solutions.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">2023</div>
                    <div class="stat-label">Année de création</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">1000+</div>
                    <div class="stat-label">Clients satisfaits</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Produits disponibles</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">2</div>
                    <div class="stat-label">Années d'expérience</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Prêt à collaborer avec nous ?</h2>
                <p>Découvrez nos produits et services ou contactez-nous pour plus d'informations</p>
                <div class="cta-buttons">
                    <a href="index.php#products" class="btn btn-primary btn-lg">
                        <i class="fa-solid fa-shopping-bag"></i> Nos Produits
                    </a>
                    <a href="index.php#contact" class="btn btn-secondary btn-lg">
                        <i class="fa-solid fa-envelope"></i> Nous Contacter
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>À propos de CARZEEL</h3>
                    <p>Votre centre informatique de confiance depuis 2023. Nous proposons des produits de qualité et des services professionnels.</p>
                </div>
                
                <div class="footer-section">
                    <h3>Liens utiles</h3>
                    <ul>
                        <li><a href="index.php">Accueil</a></li>
                        <li><a href="index.php#products">Produits</a></li>
                        <li><a href="index.php#services">Services</a></li>
                        <li><a href="about.php">À propos</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Services</h3>
                    <ul>
                        <li><a href="#">Vente matériel</a></li>
                        <li><a href="#">Réparation</a></li>
                        <li><a href="#">Formation</a></li>
                        <li><a href="#">Maintenance</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Contact</h3>
                    <ul>
                        <li>📍 Abèche, Tchad</li>
                        <li>📞 61154545 / 91154545</li>
                        <li>💬 WhatsApp: 61154545</li>
                        <li>✉️ info@carzeel.td</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 CARZEEL. Tous droits réservés. | Développé avec ❤️ au Tchad</p>
            </div>
        </div>
    </footer>
</body>
</html>
