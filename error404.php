<?php
/**
 * Culers World - Custom 404 Error Page
 */
require_once 'config.php';

$userObj = new User();
$isLoggedIn = $userObj->isLoggedIn();
$loggedInUser = $userObj->getLoggedInUser();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Fuera de Juego! - Error 404 - Culers World</title>
    <meta name="description" content="Página no encontrada en Culers World. Error 404 temático del FC Barcelona.">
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
        <div class="error-container glass-card">
            <div class="error-title">404</div>
            <div class="error-tagline">¡Fuera de Juego!</div>
            <p class="error-desc">
                Parece que te has adelantado a la defensa culé. La página que estás buscando no existe o ha sido movida a otra posición táctica.
            </p>

            <!-- CSS Soccer Pitch Visual Representation of Offside -->
            <div class="pitch-placeholder">
                <div class="pitch-line pitch-center-line"></div>
                <div class="pitch-line pitch-center-circle"></div>
                <div class="pitch-line pitch-penalty-area left"></div>
                <div class="pitch-line pitch-penalty-area right"></div>
                <div class="ball-offside"></div>
                <div class="referee-flag"></div>
            </div>

            <a href="index.php" class="btn-primary">Volver al saque de centro</a>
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
        });
    </script>
</body>
</html>
