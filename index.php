<?php
/**
 * Culers World - Home Page & Fan Wall
 */
require_once 'config.php';

$userObj = new User();
$isLoggedIn = $userObj->isLoggedIn();
$loggedInUser = $userObj->getLoggedInUser();

$errors = [];
$successMsg = '';
$searchTerm = trim($_GET['search'] ?? '');

// Handle comment posting
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $isLoggedIn) {
    // CSRF Check
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($csrfToken)) {
        die("Error de validación de seguridad (CSRF).");
    }

    $content = trim($_POST['comment_content'] ?? '');
    if (empty($content)) {
        $errors['comment'] = 'El comentario no puede estar vacío.';
    } elseif (mb_strlen($content) > 500) {
        $errors['comment'] = 'El comentario es demasiado largo (máximo 500 caracteres).';
    }

    if (empty($errors)) {
        if ($userObj->postComment($loggedInUser['id'], $content)) {
            $success = '¡Tu mensaje ha sido compartido en el Muro Culé!';
            header("Location: index.php?success=" . urlencode($success));
            exit;
        } else {
            $errors['comment'] = 'No se pudo publicar el comentario en este momento.';
        }
    }
}

if (isset($_GET['success'])) {
    $successMsg = $_GET['success'];
}

// Retrieve comments (with search filter if search query is provided)
try {
    $comments = $userObj->getComments($searchTerm);
} catch (Exception $e) {
    // If DB is not connected yet, show empty list to prevent crash
    $comments = [];
    $errors['db'] = 'No se pudo conectar a la base de datos de XAMPP. Por favor, asegúrate de importar el archivo schema.sql en phpMyAdmin y que MySQL esté activo.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Culers World - Comunidad Oficial de Aficionados del FC Barcelona</title>
    <meta name="description" content="Bienvenido a Culers World, el sitio definitivo para fans del FC Barcelona. Únete, comenta y comparte tu pasión.">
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
                <li class="nav-item active"><a href="index.php">Home</a></li>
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
        
        <!-- Hero Banner Custom Redesign -->
        <div class="hero-banner hero-custom">
            <div class="hero-bg-blur">
                <img src="imagenes/imagen1.jpg" alt="Background Blur">
            </div>
            
            <div class="hero-content-custom">
                <img src="imagenes/logobarcelona.png" alt="FC Barcelona Logo" class="hero-custom-logo">
                <h1 class="hero-main-title">COMUNICADO DEL FC BARCELONA</h1>
                <div class="hero-meta">
                    <span class="meta-tag"><span class="meta-dot">■</span> CLUB</span>
                    <span class="meta-time">⏱ Hace 6 h</span>
                </div>
            </div>
            
            <!-- Cards Section -->
            <div class="hero-cards-container">
                <div class="hero-card">
                    <img src="imagenes/imagen1.jpg" alt="Noticia 1">
                </div>
                <div class="hero-card">
                    <img src="imagenes/imagen2.jfif" alt="Noticia 2">
                </div>
                <div class="hero-card">
                    <img src="imagenes/imagen3.jfif" alt="Noticia 3">
                </div>
            </div>
        </div>

        <?php if (isset($errors['db'])): ?>
            <div class="alert alert-danger" style="margin-bottom: 2rem;">
                <span>✗</span> <?php echo esc($errors['db']); ?>
            </div>
        <?php endif; ?>

        <!-- Muro de Comentarios / Fan Wall -->
        <div class="glass-card">
            <div class="fan-wall-header">
                <h2 class="fan-wall-title">Muro de Aficionados (Fan Wall)</h2>
                <?php if (!empty($searchTerm)): ?>
                    <div style="font-size: 0.9rem; color: var(--text-secondary);">
                        Resultados de búsqueda para: "<strong><?php echo esc($searchTerm); ?></strong>" 
                        | <a href="index.php" style="color: var(--fcb-gold); text-decoration: underline;">Ver todos</a>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($successMsg)): ?>
                <div class="alert alert-success">
                    <span>✓</span> <?php echo esc($successMsg); ?>
                </div>
            <?php endif; ?>

            <!-- Post a Comment box -->
            <?php if ($isLoggedIn): ?>
                <div class="comment-post-box">
                    <form action="index.php" method="POST" id="commentForm">
                        <input type="hidden" name="csrf_token" value="<?php echo esc(generate_csrf_token()); ?>">
                        <div class="form-group">
                            <label for="comment_content" class="form-label">Escribe tu mensaje en el Muro Culé</label>
                            <textarea id="comment_content" name="comment_content" class="form-control <?php echo isset($errors['comment']) ? 'is-invalid' : ''; ?>" rows="3" placeholder="Comparte tu opinión sobre el último partido, el equipo o tu jugador preferido..." required></textarea>
                            <div class="feedback-msg <?php echo isset($errors['comment']) ? 'active' : ''; ?>">
                                <?php echo esc($errors['comment'] ?? ''); ?>
                            </div>
                        </div>
                        <button type="submit" class="btn-primary" style="margin-top: 0.5rem;">Publicar Mensaje</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="comment-post-box" style="text-align: center; border-style: dashed;">
                    <p style="color: var(--text-secondary); margin-bottom: 1rem;">Debes iniciar sesión para publicar mensajes en el Muro Culé.</p>
                    <a href="login.php" class="btn-secondary">Iniciar Sesión</a>
                    <a href="register.php" class="btn-primary">Registrarse</a>
                </div>
            <?php endif; ?>

            <!-- Comments Feed -->
            <div class="comments-feed">
                <?php if (!empty($comments)): ?>
                    <?php foreach ($comments as $comment): ?>
                        <div class="comment-card">
                            <div class="comment-avatar">
                                <?php echo esc(strtoupper(substr($comment['username'], 0, 1))); ?>
                            </div>
                            <div class="comment-body">
                                <div class="comment-meta">
                                    <span class="comment-author"><?php echo esc($comment['username']); ?></span>
                                    <span class="comment-player-badge">★ <?php echo esc($comment['favorite_player']); ?></span>
                                    <span class="comment-time">
                                        <?php echo date('d/m/Y H:i', strtotime($comment['created_at'])); ?>
                                    </span>
                                </div>
                                <div class="comment-text">
                                    <?php echo nl2br(esc($comment['content'])); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="text-align: center; padding: 3rem; color: var(--text-muted);">
                        No hay comentarios todavía. ¡Sé el primero en escribir tu mensaje!
                    </div>
                <?php endif; ?>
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

            // Simulated Mailbox (Buzón) Toggle
            const mailboxBtn = document.getElementById('mailboxBtn');
            const mailboxDropdown = document.getElementById('mailboxDropdown');
            const unreadCount = document.getElementById('unreadCount');

            if (mailboxBtn && mailboxDropdown) {
                mailboxBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    mailboxDropdown.classList.toggle('active');
                    if (unreadCount) {
                        // Mark as read (hide the count badge)
                        unreadCount.style.display = 'none';
                    }
                });

                document.addEventListener('click', (e) => {
                    if (!mailboxDropdown.contains(e.target) && e.target !== mailboxBtn) {
                        mailboxDropdown.classList.remove('active');
                    }
                });
            }

            // Initialize Comment Form Validation if present
            const commentForm = document.getElementById('commentForm');
            if (commentForm) {
                new FormValidator(commentForm);
            }
        });
    </script>
</body>
</html>
