<?php
/**
 * Culers World - Sitemap Page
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
    <title>Mapa del Sitio - Culers World</title>
    <meta name="description" content="Mapa del sitio de Culers World. Accede a todas las secciones públicas y privadas desde una vista jerárquica.">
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
                <li class="nav-item active"><a href="sitemap.php">Mapa del sitio</a></li>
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
        <div class="glass-card">
            <h1 class="card-title">Mapa del Sitio</h1>
            <p style="color: var(--text-secondary); margin-bottom: 2.5rem; font-size: 0.95rem;">
                Utiliza este sitemap visual para navegar libremente por todas las rutas del portal Culers World.
            </p>

            <div class="sitemap-grid">
                
                <!-- Public Area -->
                <div class="sitemap-category">
                    <h3>🌐 Páginas Públicas</h3>
                    <ul class="sitemap-list">
                        <li class="sitemap-item">
                            <a href="index.php">
                                <span class="sitemap-link-title">Home (index.php)</span>
                                <span class="sitemap-link-desc">Página de inicio y Muro de Aficionados.</span>
                            </a>
                        </li>
                        <li class="sitemap-item">
                            <a href="help.php">
                                <span class="sitemap-link-title">Ayuda (help.php)</span>
                                <span class="sitemap-link-desc">Preguntas frecuentes y soporte interactivo.</span>
                            </a>
                        </li>
                        <li class="sitemap-item">
                            <a href="contact.php">
                                <span class="sitemap-link-title">Contáctanos (contact.php)</span>
                                <span class="sitemap-link-desc">Formulario de contacto y sugerencias.</span>
                            </a>
                        </li>
                        <li class="sitemap-item">
                            <a href="sitemap.php">
                                <span class="sitemap-link-title">Mapa del Sitio (sitemap.php)</span>
                                <span class="sitemap-link-desc">Estructura jerárquica de la plataforma actual.</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Authentication Area -->
                <div class="sitemap-category">
                    <h3>🔑 Área de Autenticación</h3>
                    <ul class="sitemap-list">
                        <li class="sitemap-item">
                            <a href="register.php">
                                <span class="sitemap-link-title">Registro (register.php)</span>
                                <span class="sitemap-link-desc">Formulario de creación de cuenta Culé.</span>
                            </a>
                        </li>
                        <li class="sitemap-item">
                            <a href="login.php">
                                <span class="sitemap-link-title">Iniciar Sesión (login.php)</span>
                                <span class="sitemap-link-desc">Acceso a la plataforma de usuarios.</span>
                            </a>
                        </li>
                        <li class="sitemap-item">
                            <a href="recover-password.php">
                                <span class="sitemap-link-title">Recuperar Contraseña (recover-password.php)</span>
                                <span class="sitemap-link-desc">Formulario de recuperación por email token.</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Member Only Area -->
                <div class="sitemap-category">
                    <h3>🏆 Muro y Funciones de Miembro</h3>
                    <ul class="sitemap-list">
                        <li class="sitemap-item">
                            <a href="index.php">
                                <span class="sitemap-link-title">Publicar Comentarios</span>
                                <span class="sitemap-link-desc">Disponible en Home solo tras iniciar sesión.</span>
                            </a>
                        </li>
                        <li class="sitemap-item">
                            <a href="#" onclick="alert('El buzón de notificaciones se abre desde el menú superior al iniciar sesión.'); return false;">
                                <span class="sitemap-link-title">Buzón de Notificaciones (Simulado)</span>
                                <span class="sitemap-link-desc">Acceso a mensajes privados de la comunidad.</span>
                            </a>
                        </li>
                        <li class="sitemap-item">
                            <a href="logout.php">
                                <span class="sitemap-link-title">Cerrar Sesión (logout.php)</span>
                                <span class="sitemap-link-desc">Destrucción segura de sesión activa.</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- System Pages -->
                <div class="sitemap-category" style="grid-column: 1 / -1;">
                    <h3>🛠️ Páginas del Sistema</h3>
                    <ul class="sitemap-list" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                        <li class="sitemap-item">
                            <a href="error404.php">
                                <span class="sitemap-link-title">Error 404 (error404.php)</span>
                                <span class="sitemap-link-desc">Página de error temática del Barça (Fuera de Juego).</span>
                            </a>
                        </li>
                        <li class="sitemap-item">
                            <a href="config.php">
                                <span class="sitemap-link-title">config.php</span>
                                <span class="sitemap-link-desc">Fichero central de conexión local a XAMPP y seguridad.</span>
                            </a>
                        </li>
                    </ul>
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
