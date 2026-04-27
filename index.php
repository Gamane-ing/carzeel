<?php
require_once 'includes/config.php';
$page_title = 'CARZEEL - Votre Centre Informatique de Confiance';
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
                <li><a href="about.php">À propos</a></li>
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
    <section class="hero">
        <div class="container">
            <?php flash(); ?>
            <h1>Bienvenue chez CARZEEL</h1>
            <p>Votre partenaire de confiance pour tout le matériel informatique et services numériques</p>
            <a href="#products" class="btn btn-primary" style="font-size: 1.2rem; padding: 1rem 2rem;">Découvrir nos produits</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2 class="section-title">Pourquoi nous choisir ?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🚚</div>
                    <h3>Livraison Rapide</h3>
                    <p>Livraison express partout au Sénégal sous 24-48h</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💎</div>
                    <h3>Qualité Garantie</h3>
                    <p>Produits authentiques avec garantie fabricant</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔧</div>
                    <h3>Support Technique</h3>
                    <p>Assistance technique 7j/7 par nos experts</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💳</div>
                    <h3>Paiement Sécurisé</h3>
                    <p>Paiement 100% sécurisé et multiple options</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products" id="products">
        <div class="container">
            <h2 class="section-title">Nos Produits Populaires</h2>
            
            <div class="products-grid">
                <!-- Product 1: Laptop -->
                <div class="product-card">
                    <img src="produits-images/2020_Apple_MacBook_Pro__13.3-inch_33.78_cm,_Apple_M1_chip_with_8‑core_CPU_and_8‑core_GPU,_8GB_RAM,_256GB_SSD__-_Space....jpg" 
                         alt="MacBook Pro" class="product-image">
                    <div class="product-info">
                        <h3 class="product-title">MacBook Pro M1</h3>
                        <div class="product-price">1 250 000 FCFA</div>
                        <p class="product-description">Puissant MacBook Pro avec puce M1, 8GB RAM, 256GB SSD</p>
                        <button class="btn btn-primary" style="width: 100%;">Ajouter au panier</button>
                    </div>
                </div>

                <!-- Product 2: Gaming Mouse -->
                <div class="product-card">
                    <img src="produits-images/Amazon.com__Redragon_M602_RGB_Wired_Gaming_Mouse_RGB_Spectrum_Backlit_Ergonomic_Mouse_Griffin_Programmable_with_7_Backlight_Modes_up_to_7200_DPI_for_Windows_PC_Gamers__White___Computers___Accessories.jpg" 
                         alt="Gaming Mouse" class="product-image">
                    <div class="product-info">
                        <h3 class="product-title">Souris Gaming Redragon M602</h3>
                        <div class="product-price">25 000 FCFA</div>
                        <p class="product-description">Souris gaming RGB avec 7200 DPI, 7 modes rétroéclairés</p>
                        <button class="btn btn-primary" style="width: 100%;">Ajouter au panier</button>
                    </div>
                </div>

                <!-- Product 3: External Hard Drive -->
                <div class="product-card">
                    <img src="produits-images/Toshiba_HDTB410EK3AA_1TB_Canvio_Basics_2.5-Inch_USB_3.0_Portable_External_Hard_Drive_-_Black.jpg" 
                         alt="External Hard Drive" class="product-image">
                    <div class="product-info">
                        <h3 class="product-title">Disque Dur Toshiba 1TB</h3>
                        <div class="product-price">45 000 FCFA</div>
                        <p class="product-description">Disque dur portable 1TB USB 3.0, compact et fiable</p>
                        <button class="btn btn-primary" style="width: 100%;">Ajouter au panier</button>
                    </div>
                </div>

                <!-- Product 4: USB Hub -->
                <div class="product-card">
                    <img src="produits-images/Amazon.com__Upgrow_USB_3.0_Hub_4-Port_USB_Hub_with_5_Gbps_USB_Splitter_for_Laptop_MacBook_Mac_Pro_Mac_Mini_iMac_Surface_Pro_XPS_PC_Flash_Drive_Mobile_HDD-Black___Everything_Else.jpg" 
                         alt="USB Hub" class="product-image">
                    <div class="product-info">
                        <h3 class="product-title">Hub USB 3.0 4 Ports</h3>
                        <div class="product-price">15 000 FCFA</div>
                        <p class="product-description">Hub USB 3.0 avec 4 ports, vitesse 5 Gbps</p>
                        <button class="btn btn-primary" style="width: 100%;">Ajouter au panier</button>
                    </div>
                </div>

                <!-- Product 5: Wireless Earphones -->
                <div class="product-card">
                    <img src="produits-images/Oraimo_Freepods_3.jpg" 
                         alt="Wireless Earphones" class="product-image">
                    <div class="product-info">
                        <h3 class="product-title">Oraimo Freepods 3</h3>
                        <div class="product-price">35 000 FCFA</div>
                        <p class="product-description">Écouteurs sans fil Bluetooth, qualité sonore exceptionnelle</p>
                        <button class="btn btn-primary" style="width: 100%;">Ajouter au panier</button>
                    </div>
                </div>

                <!-- Product 6: Laptop Charger -->
                <div class="product-card">
                    <img src="produits-images/CHARGEUR_PC_PORTABLE_HP_19.5V_3.33A(1).jpg" 
                         alt="Laptop Charger" class="product-image">
                    <div class="product-info">
                        <h3 class="product-title">Chargeur HP 19.5V</h3>
                        <div class="product-price">18 000 FCFA</div>
                        <p class="product-description">Chargeur original HP 19.5V 3.33A, haute qualité</p>
                        <button class="btn btn-primary" style="width: 100%;">Ajouter au panier</button>
                    </div>
                </div>

                <!-- Product 7: SSD External -->
                <div class="product-card">
                    <img src="produits-images/Boitier_Externe_Pour_disque_dur_SSD_M.2_NVME___NOIR.jpg" 
                         alt="SSD External" class="product-image">
                    <div class="product-info">
                        <h3 class="product-title">Boîtier SSD M.2 NVMe</h3>
                        <div class="product-price">22 000 FCFA</div>
                        <p class="product-description">Boîtier externe pour SSD M.2 NVMe, USB 3.0</p>
                        <button class="btn btn-primary" style="width: 100%;">Ajouter au panier</button>
                    </div>
                </div>

                <!-- Product 8: Power Bank -->
                <div class="product-card">
                    <img src="produits-images/Batterie_Externe_power_bank.jpg" 
                         alt="Power Bank" class="product-image">
                    <div class="product-info">
                        <h3 class="product-title">Batterie Externe</h3>
                        <div class="product-price">28 000 FCFA</div>
                        <p class="product-description">Power bank haute capacité 20000mAh, fast charging</p>
                        <button class="btn btn-primary" style="width: 100%;">Ajouter au panier</button>
                    </div>
                </div>
            </div>

            <div style="text-align: center; margin-top: 3rem;">
                <a href="#" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;">Voir tous les produits</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="features" id="about">
        <div class="container">
            <h2 class="section-title">À propos de CARZEEL</h2>
            <div style="max-width: 800px; margin: 0 auto; text-align: center;">
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 3rem; border-radius: 15px; margin-bottom: 3rem;">
                    <h3 style="font-size: 2rem; margin-bottom: 1rem;">Notre Histoire</h3>
                    <p style="font-size: 1.1rem; line-height: 1.8;">
                        Le centre informatique CARZEEL a été fondé en 2023 par l'ingénieur <strong>ABDELWEID MAHAMOUD</strong> 
                        avec pour mission de résoudre les problèmes liés à l'informatique et d'accompagner les entreprises 
                        et les particuliers dans leur transformation numérique.
                    </p>
                    <p style="font-size: 1.1rem; line-height: 1.8; margin-top: 1rem;">
                        Fort de son expertise technique et de sa vision pédagogique, CARZEEL s'est imposé comme 
                        un acteur incontournable dans le domaine des services informatiques au Sénégal.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="features" id="services">
        <div class="container">
            <h2 class="section-title">Nos Services</h2>
            
            <!-- Formations -->
            <div style="margin-bottom: 4rem;">
                <h3 style="text-align: center; color: #667eea; font-size: 1.8rem; margin-bottom: 2rem;">🎓 Formations Professionnelles</h3>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">💻</div>
                        <h3>Informatique Bureautique</h3>
                        <p>Maîtrise des outils bureautiques (Word, Excel, PowerPoint, etc.)</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">📊</div>
                        <h3>Analyse de Données</h3>
                        <p>Formation à l'analyse et au traitement des données professionnelles</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🔐</div>
                        <h3>Cybersécurité</h3>
                        <p>Protection des systèmes et sensibilisation aux menaces numériques</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🌐</div>
                        <h3>Accompagnement Numérique</h3>
                        <p>Initiation et perfectionnement aux outils numériques</p>
                    </div>
                </div>
            </div>

            <!-- Services Techniques -->
            <div style="margin-bottom: 4rem;">
                <h3 style="text-align: center; color: #667eea; font-size: 1.8rem; margin-bottom: 2rem;">🔧 Services Techniques</h3>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">🖥️</div>
                        <h3>Réparation Ordinateur</h3>
                        <p>Diagnostic et réparation de tous types d'ordinateurs et périphériques</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🛡️</div>
                        <h3>Sécurisation</h3>
                        <p>Installation antivirus et sécurisation complète des données</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🏢</div>
                        <h3>Maintenance Entreprise</h3>
                        <p>Contrats de maintenance et support technique pour entreprises</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">📱</div>
                        <h3>Dépannage à Domicile</h3>
                        <p>Intervention rapide à domicile ou au bureau</p>
                    </div>
                </div>
            </div>

            <!-- Services Bureautiques -->
            <div>
                <h3 style="text-align: center; color: #667eea; font-size: 1.8rem; margin-bottom: 2rem;">📋 Services Bureautiques</h3>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">🖨️</div>
                        <h3>Impression</h3>
                        <p>Services d'impression noir et blanc et couleur</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">⌨️</div>
                        <h3>Saisie de Documents</h3>
                        <p>Saisie et mise en forme de tous types de documents</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">📄</div>
                        <h3>Création de CV</h3>
                        <p>Création de CV professionnels et modernes</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🎓</div>
                        <h3>Accompagnement Jeunes</h3>
                        <p>Accompagnement des jeunes dans le numérique</p>
                    </div>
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
                    <p>Votre centre informatique de confiance depuis 2020. Nous proposons des produits de qualité et des services professionnels.</p>
                </div>
                
                <div class="footer-section">
                    <h3>Liens utiles</h3>
                    <ul>
                        <li><a href="index.php">Accueil</a></li>
                        <li><a href="#products">Produits</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#contact">Contact</a></li>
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
                        <li>🕐 Lun-Sam: 8h-18h</li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Suivez-nous</h3>
                    <ul>
                        <li>🎵 <a href="https://www.tiktok.com/@CARZEEL" target="_blank" style="color: #ccc;">TikTok: @CARZEEL</a></li>
                        <li>📷 Instagram: @carzeel_officiel</li>
                        <li>📘 Facebook: CARZEEL</li>
                        <li>📧 Email: info@carzeel.td</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 CARZEEL. Tous droits réservés. | Développé avec ❤️ au Tchad</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Cart functionality
        let cartCount = 0;
        document.querySelectorAll('.product-card .btn-primary').forEach(button => {
            button.addEventListener('click', function() {
                if (this.textContent.includes('Ajouter au panier')) {
                    cartCount++;
                    document.querySelector('.cart-count').textContent = cartCount;
                    this.textContent = '✓ Ajouté';
                    this.style.background = '#28a745';
                    
                    setTimeout(() => {
                        this.textContent = 'Ajouter au panier';
                        this.style.background = '';
                    }, 2000);
                }
            });
        });
    </script>
</body>
</html>
