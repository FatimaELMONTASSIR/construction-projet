<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, var(--primary) 0%, var(--dark) 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 420px;
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: var(--transition);
        }

        .header {
            background: var(--primary);
            color: white;
            padding: 25px 30px;
            text-align: center;
            position: relative;
        }

        .header h2 {
            font-weight: 600;
            font-size: 24px;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 14px;
            opacity: 0.8;
        }

        .header::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80%;
            height: 20px;
            background: var(--secondary);
            border-radius: 50%;
            filter: blur(10px);
            opacity: 0.3;
        }

        .form-container {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
            display: flex;
            align-items: center;
        }

        .form-group label i {
            margin-right: 10px;
            color: var(--accent);
        }

        .form-control {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 2px solid var(--light);
            border-radius: 8px;
            font-size: 16px;
            transition: var(--transition);
            color: var(--dark);
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
            outline: none;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 40px;
            color: var(--primary);
            opacity: 0.6;
        }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .remember {
            display: flex;
            align-items: center;
        }

        .remember input {
            margin-right: 8px;
            accent-color: var(--accent);
        }

        .forgot {
            color: var(--accent);
            text-decoration: none;
            transition: var(--transition);
        }

        .forgot:hover {
            color: var(--secondary);
            text-decoration: underline;
        }

        .btn {
            background: var(--accent);
            color: white;
            border: none;
            padding: 14px 20px;
            width: 100%;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .btn i {
            margin-left: 8px;
        }

        .btn:hover {
            background: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .separator {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 25px 0;
            color: var(--dark);
            opacity: 0.7;
            font-size: 14px;
        }

        .separator::before,
        .separator::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid var(--light);
        }

        .separator::before {
            margin-right: .5em;
        }

        .separator::after {
            margin-left: .5em;
        }

        .social-login {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .social-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            background: var(--light);
            color: var(--dark);
            border: none;
            cursor: pointer;
            transition: var(--transition);
            font-size: 18px;
        }

        .social-btn:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }

        .facebook:hover {
            background: #3b5998;
            color: white;
        }

        .google:hover {
            background: #db4a39;
            color: white;
        }

        .twitter:hover {
            background: #00acee;
            color: white;
        }

        .signup {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: var(--dark);
        }

        .signup a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .signup a:hover {
            color: var(--secondary);
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .container {
                width: 90%;
            }
            
            .form-container {
                padding: 20px;
            }
            
            .options {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Connexion</h2>
            <p>Accédez à votre espace personnel</p>
        </div>
        
        <div class="form-container">
            <form id="loginForm" >
                 @csrf
                <div class="form-group">
                    <label for="email"><i class="fas fa-user"></i> Identifiant</label>
                    <input type="text" id="email" name="email" class="form-control" placeholder="Votre email ou nom d'utilisateur" required>
                    <i class="fas fa-envelope input-icon"></i>
                </div>
                
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Mot de passe</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Votre mot de passe" required>
                    <i class="fas fa-key input-icon"></i>
                </div>
                
                <div class="options">
                    <div class="remember">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Se souvenir de moi</label>
                    </div>
                    <a href="#" class="forgot">Mot de passe oublié?</a>
                </div>
                
                <button type="submit" class="btn">Se connecter <i class="fas fa-arrow-right"></i></button>
                
                <div class="separator">Ou connectez-vous avec</div>
                
                <div class="social-login">
                    <button type="button" class="social-btn facebook"><i class="fab fa-facebook-f"></i></button>
                    <button type="button" class="social-btn google"><i class="fab fa-google"></i></button>
                    <button type="button" class="social-btn twitter"><i class="fab fa-twitter"></i></button>
                </div>
                
                <div class="signup">
                    Pas encore inscrit? <a href="#">Créer un compte</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Animation de chargement
            const btn = this.querySelector('.btn');
            btn.innerHTML = 'Connexion... <i class="fas fa-circle-notch fa-spin"></i>';
            btn.disabled = true;
            
            // Simuler un délai de connexion
            setTimeout(function() {
                // Soumettre le formulaire (redirection vers welcome.blade.php)
                document.getElementById('loginForm').submit();
            }, 1500);
        });
        
        // Ajouter des interactions aux boutons sociaux
        document.querySelectorAll('.social-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                this.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i>';
                
                setTimeout(() => {
                    alert('Fonctionnalité sociale non implémentée. Redirection vers la page de connexion standard.');
                    this.innerHTML = this.classList.contains('facebook') ? 
                        '<i class="fab fa-facebook-f"></i>' : 
                        this.classList.contains('google') ? 
                        '<i class="fab fa-google"></i>' : 
                        '<i class="fab fa-twitter"></i>';
                }, 1000);
            });
        });
    </script>
</body>
</html>