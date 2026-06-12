<?php
/**
 * Culers World - Login Page
 */
require_once 'config.php';

$userObj = new User();
if ($userObj->isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$validator = new Validator();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF verification
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($csrfToken)) {
        die("Error de validación de seguridad (CSRF).");
    }

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Server-side validation
    $validator->required('email', $email, 'El correo electrónico es obligatorio.');
    $validator->email('email', $email, 'El formato de correo electrónico no es válido.');
    $validator->required('password', $password, 'La contraseña es obligatoria.');

    if (!$validator->hasErrors()) {
        if ($userObj->login($email, $password)) {
            header("Location: index.php");
            exit;
        } else {
            $errors['auth'] = 'Las credenciales introducidas son incorrectas.';
        }
    } else {
        $errors = $validator->getErrors();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Culers World</title>
    <meta name="description" content="Inicia sesión en Culers World. Conéctate con otros aficionados del FC Barcelona.">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Sticky Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-brand">
                <img src="imagenes/logobarcelona.png" alt="FC Barcelona Logo" class="nav-logo-img">
                <span>Culers World</span>
            </a>
            
            <button class="menu-toggle" id="menuToggle" aria-label="Abrir menú">☰</button>
            
            <ul class="nav-links" id="navLinks">
                <li class="nav-item"><a href="index.php">Home</a></li>
                <li class="nav-item"><a href="help.php">Ayuda</a></li>
                <li class="nav-item"><a href="contact.php">Contáctanos</a></li>
                <li class="nav-item"><a href="sitemap.php">Mapa del sitio</a></li>
            </ul>

            <div class="nav-actions">

                <a href="login.php" class="btn-nav-login">Iniciar Sesión</a>
                <a href="register.php" class="btn-nav-register">Registrar</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <div style="max-width: 480px; margin: 0 auto; padding-top: 1rem;">
            <div class="glass-card">
                <h1 class="card-title">Inicia Sesión</h1>
                
                <?php if (isset($errors['auth'])): ?>
                    <div class="alert alert-danger">
                        <span>✗</span> <?php echo esc($errors['auth']); ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST" id="loginForm">
                    <!-- CSRF Token -->
                    <input type="hidden" name="csrf_token" value="<?php echo esc(generate_csrf_token()); ?>">
                    
                    <div class="form-group">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="email" id="email" name="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" placeholder="ejemplo@correo.com" value="<?php echo esc($email ?? ''); ?>" required>
                        <div class="feedback-msg <?php echo isset($errors['email']) ? 'active' : ''; ?>">
                            <?php echo esc($errors['email'] ?? ''); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" id="password" name="password" class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>" placeholder="Introduce tu contraseña" required>
                        <div class="feedback-msg <?php echo isset($errors['password']) ? 'active' : ''; ?>">
                            <?php echo esc($errors['password'] ?? ''); ?>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary" style="width: 100%; margin-top: 1rem;">Entrar al Camp Nou</button>
                </form>

                <div class="form-links">
                    <a href="recover-password.php">¿Olvidaste tu contraseña?</a>
                    <span>¿No tienes cuenta? <a href="register.php">Regístrate</a></span>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-motto">Més que un club</div>
            <div class="footer-text">&copy; <?php echo date('Y'); ?> Culers World. Creado con pasión por el FC Barcelona.</div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="js/validator.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Mobile Menu Toggle
            const menuToggle = document.getElementById('menuToggle');
            const navLinks = document.getElementById('navLinks');
            if (menuToggle && navLinks) {
                menuToggle.addEventListener('click', () => {
                    navLinks.classList.toggle('active');
                });
            }

            // Initialize Form Validation
            const form = document.getElementById('loginForm');
            if (form) {
                new FormValidator(form);
            }
        });
    </script>
</body>
</html>
