<?php
/**
 * Culers World - Recover Password Page
 */
require_once 'config.php';

$userObj = new User();
if ($userObj->isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$validator = new Validator();
$errors = [];
$successMsg = '';
$simulatedEmailLink = '';
$token = $_GET['token'] ?? '';
$isValidToken = false;
$tokenUser = null;

if (!empty($token)) {
    // Verifying token
    $tokenUser = $userObj->verifyResetToken($token);
    if ($tokenUser) {
        $isValidToken = true;
    } else {
        $errors['token'] = 'El enlace de recuperación es inválido o ha expirado.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF check
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($csrfToken)) {
        die("Error de validación de seguridad (CSRF).");
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'request') {
        $email = trim($_POST['email'] ?? '');
        $validator->required('email', $email, 'El correo electrónico es obligatorio.');
        $validator->email('email', $email, 'El formato de correo electrónico no es válido.');

        if (!$validator->hasErrors()) {
            $resetToken = $userObj->requestPasswordReset($email);
            if ($resetToken) {
                $successMsg = 'Simulación de Envío: Hemos generado el token de recuperación.';
                
                // Construct mock URL
                $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
                $host = $_SERVER['HTTP_HOST'];
                $dir = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
                $simulatedEmailLink = "{$protocol}://{$host}{$dir}/recover-password.php?token={$resetToken}";
            } else {
                $errors['email'] = 'No existe ningún Culé registrado con ese correo electrónico.';
            }
        } else {
            $errors = $validator->getErrors();
        }
    } elseif ($action === 'reset') {
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $submittedToken = $_POST['token'] ?? '';

        $validator->required('password', $password, 'La contraseña es obligatoria.');
        $validator->minLength('password', $password, 8, 'La contraseña debe tener al menos 8 caracteres.');
        $validator->required('confirm_password', $confirmPassword, 'Debe confirmar su contraseña.');
        $validator->matches('confirm_password', $password, $confirmPassword, 'Las contraseñas no coinciden.');

        if (!$validator->hasErrors()) {
            if ($userObj->resetPassword($submittedToken, $password)) {
                $successMsg = '¡Tu contraseña ha sido restablecida correctamente! Redirigiendo a inicio de sesión...';
                $isValidToken = false; // Close the form
                header("refresh:2.5;url=login.php");
            } else {
                $errors['token'] = 'El token de restablecimiento es inválido o ha expirado.';
            }
        } else {
            $errors = $validator->getErrors();
            $isValidToken = true; // Keep form visible on validation error
            $token = $submittedToken;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - Culers World</title>
    <meta name="description" content="Recupera la contraseña de acceso a Culers World.">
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
                
                <?php if (!$isValidToken): ?>
                    <!-- Request Reset Link Form -->
                    <h1 class="card-title">Recuperar Contraseña</h1>
                    
                    <?php if (!empty($successMsg)): ?>
                        <div class="alert alert-success" style="flex-direction: column; align-items: flex-start; gap: 0.5rem;">
                            <div><strong>✓</strong> <?php echo esc($successMsg); ?></div>
                            <div style="font-size: 0.8rem; background: rgba(0,0,0,0.2); padding: 0.6rem; border-radius: 4px; word-break: break-all; width: 100%;">
                                Simulación de Email enviado. Clic en este enlace para cambiar contraseña:<br><br>
                                <a href="<?php echo esc($simulatedEmailLink); ?>" style="color: var(--fcb-gold); text-decoration: underline; font-weight: 600;"><?php echo esc($simulatedEmailLink); ?></a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($errors['email'])): ?>
                        <div class="alert alert-danger">
                            <span>✗</span> <?php echo esc($errors['email']); ?>
                        </div>
                    <?php endif; ?>

                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 1.5rem;">
                        Introduce tu correo electrónico y te enviaremos una simulación de enlace para restablecer tu contraseña.
                    </p>

                    <form action="recover-password.php" method="POST" id="recoverForm">
                        <input type="hidden" name="csrf_token" value="<?php echo esc(generate_csrf_token()); ?>">
                        <input type="hidden" name="action" value="request">
                        
                        <div class="form-group">
                            <label for="email" class="form-label">Correo Electrónico</label>
                            <input type="email" id="email" name="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" placeholder="ejemplo@correo.com" required>
                            <div class="feedback-msg <?php echo isset($errors['email']) ? 'active' : ''; ?>">
                                <?php echo esc($errors['email'] ?? ''); ?>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary" style="width: 100%; margin-top: 1rem;">Enviar Enlace</button>
                    </form>

                <?php else: ?>
                    <!-- Reset Password Form (Token is Valid) -->
                    <h1 class="card-title">Nueva Contraseña</h1>
                    
                    <?php if (isset($errors['token'])): ?>
                        <div class="alert alert-danger">
                            <span>✗</span> <?php echo esc($errors['token']); ?>
                        </div>
                    <?php endif; ?>

                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 1.5rem;">
                        Token verificado correctamente. Por favor, introduce tu nueva contraseña.
                    </p>

                    <form action="recover-password.php" method="POST" id="resetForm">
                        <input type="hidden" name="csrf_token" value="<?php echo esc(generate_csrf_token()); ?>">
                        <input type="hidden" name="action" value="reset">
                        <input type="hidden" name="token" value="<?php echo esc($token); ?>">
                        
                        <div class="form-group">
                            <label for="password" class="form-label">Nueva Contraseña</label>
                            <input type="password" id="password" name="password" class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>" placeholder="Mínimo 8 caracteres" required>
                            <div class="feedback-msg <?php echo isset($errors['password']) ? 'active' : ''; ?>">
                                <?php echo esc($errors['password'] ?? ''); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="confirm_password" class="form-label">Confirmar Contraseña</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control <?php echo isset($errors['confirm_password']) ? 'is-invalid' : ''; ?>" placeholder="Repite tu contraseña" required>
                            <div class="feedback-msg <?php echo isset($errors['confirm_password']) ? 'active' : ''; ?>">
                                <?php echo esc($errors['confirm_password'] ?? ''); ?>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary" style="width: 100%; margin-top: 1rem;">Actualizar Contraseña</button>
                    </form>
                <?php endif; ?>

                <?php if (isset($errors['token']) && !$isValidToken): ?>
                    <div class="alert alert-danger" style="margin-top: 1.5rem;">
                        <span>✗</span> <?php echo esc($errors['token']); ?>
                    </div>
                <?php endif; ?>

                <div class="form-links">
                    <a href="login.php">Volver al login</a>
                    <a href="register.php">Registrarse</a>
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
            const requestForm = document.getElementById('recoverForm');
            if (requestForm) {
                new FormValidator(requestForm);
            }
            
            const resetForm = document.getElementById('resetForm');
            if (resetForm) {
                new FormValidator(resetForm);
            }
        });
    </script>
</body>
</html>
