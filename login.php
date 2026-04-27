<?php
require_once 'includes/config.php';

$errors = [];
$success = false;

// Si l'utilisateur est déjà connecté, le rediriger vers l'accueil
if (isAuthenticated()) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validation
    if (empty($email)) {
        $errors[] = 'L\'email est obligatoire';
    }
    if (empty($password)) {
        $errors[] = 'Le mot de passe est obligatoire';
    }

    // Si pas d'erreurs, vérifier les identifiants
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                // Connexion réussie
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ];
                
                $_SESSION['flash_message'] = 'Connexion réussie ! Bienvenue ' . htmlspecialchars($user['name']);
                
                // Redirection selon le rôle
                if ($user['role'] === 'admin') {
                    header('Location: admin/');
                } else {
                    header('Location: index.php');
                }
                exit;
            } else {
                $errors[] = 'Email ou mot de passe incorrect';
            }
        } catch (PDOException $e) {
            $errors[] = 'Erreur lors de la connexion';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - CARZEEL</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 2rem;
        }
        
        .auth-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 600px;
        }
        
        .auth-left {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        
        .auth-right {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .auth-logo {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 2rem;
        }
        
        .auth-left h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        
        .auth-left p {
            font-size: 1.1rem;
            opacity: 0.9;
            line-height: 1.6;
        }
        
        .auth-form h3 {
            font-size: 1.8rem;
            margin-bottom: 2rem;
            color: #333;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #555;
            font-weight: 500;
        }
        
        .form-group input {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .remember-me input[type="checkbox"] {
            width: auto;
        }
        
        .forgot-password {
            color: #667eea;
            text-decoration: none;
            font-size: 0.9rem;
        }
        
        .forgot-password:hover {
            text-decoration: underline;
        }
        
        .btn-auth {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s ease;
            margin-top: 1rem;
        }
        
        .btn-auth:hover {
            transform: translateY(-2px);
        }
        
        .auth-links {
            text-align: center;
            margin-top: 2rem;
            color: #666;
        }
        
        .auth-links a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        
        .auth-links a:hover {
            text-decoration: underline;
        }
        
        .errors {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border: 1px solid #f5c6cb;
        }
        
        .errors ul {
            margin: 0;
            padding-left: 1.5rem;
        }
        
        .demo-accounts {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }
        
        .demo-accounts h4 {
            color: #0066cc;
            margin-bottom: 0.5rem;
        }
        
        .demo-accounts p {
            margin: 0.25rem 0;
            color: #333;
        }
        
        @media (max-width: 768px) {
            .auth-card {
                grid-template-columns: 1fr;
                max-width: 500px;
            }
            
            .auth-left {
                padding: 2rem;
            }
            
            .auth-right {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-left">
                <?php if (file_exists('produits-images/LOGO.jpg')): ?>
                    <img src="produits-images/LOGO.jpg" alt="CARZEEL Logo" style="height: 80px; margin-bottom: 1rem; border-radius: 10px;">
                <?php endif; ?>
                <div class="auth-logo">CARZEEL</div>
                <h2>Bon retour !</h2>
                <p>Connectez-vous pour accéder à votre compte et découvrir nos dernières offres.</p>
                <p style="margin-top: 2rem; font-size: 0.9rem; opacity: 0.8;">
                    ✓ Accès à vos commandes<br>
                    ✓ Suivi de livraison<br>
                    ✓ Offres exclusives
                </p>
            </div>
            
            <div class="auth-right">
                <form class="auth-form" method="POST">
                    <h3>Se connecter</h3>
                    
                    <?php if (!empty($errors)): ?>
                        <div class="errors">
                            <ul>
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <div class="demo-accounts">
                        <h4>🔑 Comptes de démonstration</h4>
                        <p><strong>Admin:</strong> admin@carzeel.test</p>
                        <p><strong>Client:</strong> user@carzeel.test</p>
                        <p><strong>Mot de passe:</strong> password</p>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Mot de passe</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    
                    <div class="form-options">
                        <div class="remember-me">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">Se souvenir de moi</label>
                        </div>
                        <a href="#" class="forgot-password">Mot de passe oublié ?</a>
                    </div>
                    
                    <button type="submit" class="btn-auth">Se connecter</button>
                    
                    <div class="auth-links">
                        Pas encore de compte ? <a href="register.php">S'inscrire</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        // Auto-fill demo accounts
        document.addEventListener('DOMContentLoaded', function() {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            
            // Add click handlers for demo accounts
            document.querySelector('.demo-accounts').addEventListener('click', function(e) {
                if (e.target.textContent.includes('admin@carzeel.test')) {
                    emailInput.value = 'admin@carzeel.test';
                    passwordInput.value = 'password';
                } else if (e.target.textContent.includes('user@carzeel.test')) {
                    emailInput.value = 'user@carzeel.test';
                    passwordInput.value = 'password';
                }
            });
        });
    </script>
</body>
</html>
