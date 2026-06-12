<?php
/**
 * Culers World - Help & FAQ Page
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
    <title>Ayuda & Preguntas Frecuentes - Culers World</title>
    <meta name="description" content="Centro de ayuda de Culers World. Preguntas frecuentes sobre registro, muro de comentarios y cuenta.">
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
                <li class="nav-item active"><a href="help.php">Ayuda</a></li>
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
        <div style="max-width: 800px; margin: 0 auto;">
            <div class="glass-card">
                <h1 class="card-title">Preguntas Frecuentes (FAQ)</h1>
                <p style="color: var(--text-secondary); margin-bottom: 2rem;">
                    ¿Tienes dudas sobre el funcionamiento de Culers World? Encuentra respuestas rápidas en nuestro centro de ayuda interactivo.
                </p>

                <!-- FAQ Accordion Container -->
                <div class="faq-container">
                    
                    <div class="faq-item">
                        <div class="faq-question">
                            <span>¿Qué es Culers World?</span>
                            <span class="faq-icon">+</span>
                        </div>
                        <div class="faq-answer">
                            <div class="faq-answer-inner">
                                Culers World es una plataforma web creada para aficionados del FC Barcelona. Su propósito es servir de punto de encuentro donde los fans puedan compartir comentarios en tiempo real, debatir sobre los partidos, elegir a sus jugadores favoritos y mantenerse en contacto.
                            </div>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <span>¿Cómo me registro en el sitio web?</span>
                            <span class="faq-icon">+</span>
                        </div>
                        <div class="faq-answer">
                            <div class="faq-answer-inner">
                                Registrarse es muy sencillo: ve a la página de <a href="register.php" style="color: var(--fcb-gold); text-decoration: underline;">Registro</a> desde el menú de navegación, introduce un nombre de usuario, correo electrónico, contraseña segura, selecciona tu jugador favorito del Barça actual y completa la validación de seguridad.
                            </div>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <span>¿Cómo puedo escribir en el Muro de Aficionados (Fan Wall)?</span>
                            <span class="faq-icon">+</span>
                        </div>
                        <div class="faq-answer">
                            <div class="faq-answer-inner">
                                Para poder publicar un mensaje en el Muro Culé es obligatorio tener una cuenta e iniciar sesión en el sistema. Una vez que ingreses con tus credenciales, aparecerá un cuadro de texto en la página principal para publicar tus opiniones.
                            </div>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <span>He olvidado mi contraseña, ¿cómo la recupero?</span>
                            <span class="faq-icon">+</span>
                        </div>
                        <div class="faq-answer">
                            <div class="faq-answer-inner">
                                Dirígete a la sección de <a href="recover-password.php" style="color: var(--fcb-gold); text-decoration: underline;">Recuperar Contraseña</a>, ingresa tu correo electrónico registrado y envíalo. El sistema generará una simulación de correo con un enlace único para redefinir tu contraseña de forma segura.
                            </div>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <span>¿El sitio realiza validaciones de seguridad?</span>
                            <span class="faq-icon">+</span>
                        </div>
                        <div class="faq-answer">
                            <div class="faq-answer-inner">
                                Sí. Culers World utiliza filtros de saneamiento XSS para evitar inyecciones de código malicioso, prepared statements de PDO para evitar inyección SQL, cookies de sesión con atributos HTTPOnly/Strict SameSite y tokens CSRF para validar la legitimidad de cada formulario enviado.
                            </div>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <span>¿Cómo funciona el buscador interno?</span>
                            <span class="faq-icon">+</span>
                        </div>
                        <div class="faq-answer">
                            <div class="faq-answer-inner">
                                En la esquina superior derecha dispones de un buscador. Al introducir una palabra clave (nombre de usuario, contenido del mensaje o jugador favorito), la base de datos filtrará instantáneamente los comentarios y actualizará la lista en el muro principal de la página de inicio.
                            </div>
                        </div>
                    </div>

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

            // FAQ Accordion Toggle Interaction
            const faqItems = document.querySelectorAll('.faq-item');
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');
                question.addEventListener('click', () => {
                    // Close other items if desired
                    faqItems.forEach(otherItem => {
                        if (otherItem !== item) {
                            otherItem.classList.remove('active');
                        }
                    });
                    
                    item.classList.toggle('active');
                });
            });
        });
    </script>
</body>
</html>
