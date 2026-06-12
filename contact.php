<?php
/**
 * Culers World - Contact Page
 */
require_once 'config.php';

$userObj = new User();
$isLoggedIn = $userObj->isLoggedIn();
$loggedInUser = $userObj->getLoggedInUser();

$validator = new Validator();
$errors = [];
$successMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF check
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($csrfToken)) {
        die("Error de validación de seguridad (CSRF).");
    }

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Server-side validation
    $validator->required('name', $name, 'El nombre es obligatorio.');
    $validator->required('email', $email, 'El correo electrónico es obligatorio.');
    $validator->email('email', $email, 'El formato de correo electrónico no es válido.');
    $validator->required('message', $message, 'El mensaje es obligatorio.');
    $validator->minLength('message', $message, 15, 'El mensaje debe tener al menos 15 caracteres.');



    if (!$validator->hasErrors() && empty($errors)) {
        $successMsg = '¡Gracias por contactar con nosotros! Hemos recibido tu mensaje correctamente.';
        // Reset form variables
        $name = '';
        $email = '';
        $message = '';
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
    <title>Contáctanos - Culers World</title>
    <meta name="description" content="Ponte en contacto con el equipo de Culers World. Escríbenos tus sugerencias o dudas.">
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
                <li class="nav-item active"><a href="contact.php">Contáctanos</a></li>
                <li class="nav-item"><a href="sitemap.php">Mapa del sitio</a></li>
            </ul>

            <div class="nav-actions">

                
                <?php if ($isLoggedIn): ?>
                    <!-- Simulated Mailbox (Buzón) -->
                    <div style="position: relative;">
                        <button class="btn-secondary" id="mailboxBtn" style="padding: 0.5rem 1rem; border-radius: 50px; font-size: 0.85rem;">
                            Buzón 📩 <span id="unreadCount" style="background: var(--fcb-grana); color: white; border-radius: 50%; padding: 0.1rem 0.4rem; font-size: 0.7rem; font-weight: 800;">3</span>
                        </button>
                        <div class="mailbox-dropdown" id="mailboxDropdown">
                            <div class="mailbox-title">Notificaciones Culés</div>
                            <ul class="mailbox-list">
                                <li class="mailbox-item">
                                    <strong>¡Bienvenido, <?php echo esc($loggedInUser['username']); ?>!</strong> Gracias por registrarte en Culers World.
                                </li>
                                <li class="mailbox-item">
                                    <strong>Novedades Camp Nou:</strong> Las obras del Spotify Camp Nou siguen según el calendario previsto.
                                </li>
                                <li class="mailbox-item">
                                    <strong>Descuento exclusivo:</strong> Disfruta de un 10% en la tienda oficial del Barça con el código <code>CULER10</code>.
                                </li>
                            </ul>
                        </div>
                    </div>
                    <a href="logout.php" class="btn-nav-login" style="border-color: var(--error); color: var(--error);">Cerrar Sesión</a>
                <?php else: ?>
                    <a href="login.php" class="btn-nav-login">Iniciar Sesión</a>
                    <a href="register.php" class="btn-nav-register">Registrar</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <div style="max-width: 650px; margin: 0 auto;">
            <div class="glass-card">
                <h1 class="card-title">Ponte en contacto con nosotros</h1>
                
                <?php if (!empty($successMsg)): ?>
                    <div class="alert alert-success">
                        <span>✓</span> <?php echo esc($successMsg); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <span>✗</span> Hubo errores al validar tus datos.
                    </div>
                <?php endif; ?>

                <p style="color: var(--text-secondary); margin-bottom: 1.5rem; font-size: 0.95rem;">
                    ¿Tienes sugerencias para mejorar Culers World? ¿Quieres colaborar? Completa el formulario de abajo y nos comunicaremos contigo.
                </p>

                <form action="contact.php" method="POST" id="contactForm">
                    <!-- CSRF Token -->
                    <input type="hidden" name="csrf_token" value="<?php echo esc(generate_csrf_token()); ?>">
                    
                    <div class="form-group">
                        <label for="name" class="form-label">Tu Nombre</label>
                        <input type="text" id="name" name="name" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" placeholder="Introduce tu nombre" value="<?php echo esc($name ?? ($isLoggedIn ? $loggedInUser['username'] : '')); ?>" required>
                        <div class="feedback-msg <?php echo isset($errors['name']) ? 'active' : ''; ?>">
                            <?php echo esc($errors['name'] ?? ''); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="email" id="email" name="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" placeholder="ejemplo@correo.com" value="<?php echo esc($email ?? ($isLoggedIn ? $loggedInUser['email'] : '')); ?>" required>
                        <div class="feedback-msg <?php echo isset($errors['email']) ? 'active' : ''; ?>">
                            <?php echo esc($errors['email'] ?? ''); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="message" class="form-label">Mensaje</label>
                        <textarea id="message" name="message" class="form-control <?php echo isset($errors['message']) ? 'is-invalid' : ''; ?>" rows="5" placeholder="¿Qué nos quieres contar? (Mínimo 15 caracteres)" required><?php echo esc($message ?? ''); ?></textarea>
                        <div class="feedback-msg <?php echo isset($errors['message']) ? 'active' : ''; ?>">
                            <?php echo esc($errors['message'] ?? ''); ?>
                        </div>
                    </div>



                    <button type="submit" class="btn-primary" style="width: 100%; margin-top: 1rem;">Enviar Mensaje</button>
                </form>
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

            // Simulated Mailbox Toggle
            const mailboxBtn = document.getElementById('mailboxBtn');
            const mailboxDropdown = document.getElementById('mailboxDropdown');
            const unreadCount = document.getElementById('unreadCount');

            if (mailboxBtn && mailboxDropdown) {
                mailboxBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    mailboxDropdown.classList.toggle('active');
                    if (unreadCount) {
                        unreadCount.style.display = 'none';
                    }
                });

                document.addEventListener('click', (e) => {
                    if (!mailboxDropdown.contains(e.target) && e.target !== mailboxBtn) {
                        mailboxDropdown.classList.remove('active');
                    }
                });
            }



            // Initialize Form Validation
            const form = document.getElementById('contactForm');
            if (form) {
                new FormValidator(form);
            }
        });
    </script>
</body>
</html>
