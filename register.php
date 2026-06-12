<?php
/**
 * Culers World - Register Page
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF verification
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($csrfToken)) {
        die("Error de validación de seguridad (CSRF).");
    }

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $favoritePlayer = trim($_POST['favorite_player'] ?? '');

    // Verificar Google reCAPTCHA
    $recaptchaSecret = '6LcPdAMtAAAAAPCn0Orj2BFDK3mL15R953DhVS8m';
    $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';

    if (empty($recaptchaResponse)) {
        $errors['recaptcha'] = 'Por favor completa el reCAPTCHA.';
    } else {
        $verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
        $data = [
            'secret'   => $recaptchaSecret,
            'response' => $recaptchaResponse,
            'remoteip' => $_SERVER['REMOTE_ADDR']
        ];
        $options = [
            'http' => [
                'method'  => 'POST',
                'content' => http_build_query($data)
            ]
        ];
        $context = stream_context_create($options);
        $result  = file_get_contents($verifyUrl, false, $context);
        $json    = json_decode($result, true);

        if (!$json['success']) {
            $errors['recaptcha'] = 'Error en la verificación del reCAPTCHA. Intenta de nuevo.';
        }
    }

    // Server-side validation checks
    $validator->required('username', $username, 'El nombre de usuario es obligatorio.');
    $validator->required('email', $email, 'El correo electrónico es obligatorio.');
    $validator->email('email', $email, 'El formato de correo electrónico no es válido.');
    $validator->required('password', $password, 'La contraseña es obligatoria.');
    $validator->minLength('password', $password, 8, 'La contraseña debe tener al menos 8 caracteres.');
    $validator->required('confirm_password', $confirmPassword, 'Debe confirmar su contraseña.');
    $validator->matches('confirm_password', $password, $confirmPassword, 'Las contraseñas no coinciden.');
    $validator->required('favorite_player', $favoritePlayer, 'Seleccionar tu jugador favorito es obligatorio.');

    if (!$validator->getError('email')) {
        $db = Database::getInstance()->getConnection();
        $validator->uniqueEmail('email', $email, $db, 'Este correo electrónico ya está registrado.');
    }

    if (!$validator->hasErrors() && empty($errors)) {
        if ($userObj->register($username, $email, $password, $favoritePlayer)) {
            $successMsg = '¡Te has registrado con éxito! Serás redirigido al login.';
            header("refresh:2;url=login.php");
        } else {
            $errors['db'] = 'Error al registrar el usuario en el sistema.';
        }
    } else {
        $errors = array_merge($validator->getErrors(), $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Culers World</title>
    <meta name="description" content="Regístrate en la comunidad Culers World del FC Barcelona.">
    <link rel="stylesheet" href="css/style.css">
    <!-- Google reCAPTCHA v2 -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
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
        <div style="max-width: 600px; margin: 0 auto;">
            <div class="glass-card">
                <h1 class="card-title">Crea tu cuenta Culé</h1>
                
                <?php if (!empty($successMsg)): ?>
                    <div class="alert alert-success">
                        <span>✓</span> <?php echo esc($successMsg); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <span>✗</span> Revisa los errores del formulario.
                    </div>
                <?php endif; ?>

                <form action="register.php" method="POST" id="registerForm">
                    <!-- CSRF Token -->
                    <input type="hidden" name="csrf_token" value="<?php echo esc(generate_csrf_token()); ?>">
                    
                    <div class="form-group">
                        <label for="username" class="form-label">Nombre de Usuario</label>
                        <input type="text" id="username" name="username" class="form-control <?php echo isset($errors['username']) ? 'is-invalid' : ''; ?>" placeholder="Tu apodo Culé" value="<?php echo esc($username ?? ''); ?>" required>
                        <div class="feedback-msg <?php echo isset($errors['username']) ? 'active' : ''; ?>">
                            <?php echo esc($errors['username'] ?? ''); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="email" id="email" name="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" placeholder="ejemplo@correo.com" value="<?php echo esc($email ?? ''); ?>" required>
                        <div class="feedback-msg <?php echo isset($errors['email']) ? 'active' : ''; ?>">
                            <?php echo esc($errors['email'] ?? ''); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Contraseña</label>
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

                    <div class="form-group">
                        <label for="favorite_player" class="form-label">Jugador Favorito</label>
                        <select id="favorite_player" name="favorite_player" class="form-control <?php echo isset($errors['favorite_player']) ? 'is-invalid' : ''; ?>" required>
                            <option value="">Selecciona uno...</option>
                            <option value="Lamine Yamal" <?php echo (isset($favoritePlayer) && $favoritePlayer === 'Lamine Yamal') ? 'selected' : ''; ?>>Lamine Yamal</option>
                            <option value="Pedri" <?php echo (isset($favoritePlayer) && $favoritePlayer === 'Pedri') ? 'selected' : ''; ?>>Pedri</option>
                            <option value="Gavi" <?php echo (isset($favoritePlayer) && $favoritePlayer === 'Gavi') ? 'selected' : ''; ?>>Gavi</option>
                            <option value="Robert Lewandowski" <?php echo (isset($favoritePlayer) && $favoritePlayer === 'Robert Lewandowski') ? 'selected' : ''; ?>>Robert Lewandowski</option>
                            <option value="Raphinha" <?php echo (isset($favoritePlayer) && $favoritePlayer === 'Raphinha') ? 'selected' : ''; ?>>Raphinha</option>
                            <option value="Dani Olmo" <?php echo (isset($favoritePlayer) && $favoritePlayer === 'Dani Olmo') ? 'selected' : ''; ?>>Dani Olmo</option>
                            <option value="Frenkie de Jong" <?php echo (isset($favoritePlayer) && $favoritePlayer === 'Frenkie de Jong') ? 'selected' : ''; ?>>Frenkie de Jong</option>
                            <option value="Ronald Araujo" <?php echo (isset($favoritePlayer) && $favoritePlayer === 'Ronald Araujo') ? 'selected' : ''; ?>>Ronald Araujo</option>
                            <option value="Marc-André ter Stegen" <?php echo (isset($favoritePlayer) && $favoritePlayer === 'Marc-André ter Stegen') ? 'selected' : ''; ?>>Marc-André ter Stegen</option>
                            <option value="Otro / Leyenda" <?php echo (isset($favoritePlayer) && $favoritePlayer === 'Otro / Leyenda') ? 'selected' : ''; ?>>Otro / Leyenda</option>
                        </select>
                        <div class="feedback-msg <?php echo isset($errors['favorite_player']) ? 'active' : ''; ?>">
                            <?php echo esc($errors['favorite_player'] ?? ''); ?>
                        </div>
                    </div>

                    <!-- Google reCAPTCHA v2 -->
                    <div class="form-group">
                        <div class="g-recaptcha" data-sitekey="6LcPdAMtAAAAAHebSEqrDENBS0QYeGTFqox54mpa"></div>
                        <?php if (isset($errors['recaptcha'])): ?>
                            <div class="feedback-msg active">
                                <?php echo esc($errors['recaptcha']); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn-primary" style="width: 100%; margin-top: 1rem;">Registrarme</button>
                </form>

                <div class="form-links">
                    <span>¿Ya tienes cuenta? <a href="login.php">Inicia Sesión</a></span>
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
            const menuToggle = document.getElementById('menuToggle');
            const navLinks = document.getElementById('navLinks');
            if (menuToggle && navLinks) {
                menuToggle.addEventListener('click', () => {
                    navLinks.classList.toggle('active');
                });
            }

            const form = document.getElementById('registerForm');
            if (form) {
                new FormValidator(form);
            }
        });
    </script>
</body>
</html>