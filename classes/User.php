<?php
/**
 * User Class - Handles Authentication, Registration, Password Recovery, and Comments
 */
class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Registers a new user.
     * @param string $username
     * @param string $email
     * @param string $password
     * @param string $favoritePlayer
     * @return bool
     */
    public function register($username, $email, $password, $favoritePlayer) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO users (username, email, password, favorite_player) VALUES (:username, :email, :password, :favorite_player)";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':password' => $hashedPassword,
            ':favorite_player' => $favoritePlayer
        ]);
    }

    /**
     * Authenticates a user and starts a secure session.
     * @param string $email
     * @param string $password
     * @return bool
     */
    public function login($email, $password) {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Regenerate session ID to prevent session hijacking
            session_regenerate_id(true);
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['favorite_player'] = $user['favorite_player'];
            
            return true;
        }
        return false;
    }

    /**
     * Logs the current user out.
     * @return bool
     */
    public function logout() {
        // Unset all session variables
        $_SESSION = [];

        // If it's desired to kill the session, also delete the session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // Destroy the session
        session_destroy();
        return true;
    }

    /**
     * Checks if the user is currently logged in.
     * @return bool
     */
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    /**
     * Gets current logged-in user data.
     * @return array|null
     */
    public function getLoggedInUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }

        $sql = "SELECT id, username, email, favorite_player, created_at FROM users WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $_SESSION['user_id']]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Requests a password reset by generating a secure token.
     * @param string $email
     * @return string|bool The token string if successful, false otherwise.
     */
    public function requestPasswordReset($email) {
        $sql = "SELECT id FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user) {
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

            $updateSql = "UPDATE users SET reset_token = :token, reset_token_expires = :expires WHERE id = :id";
            $updateStmt = $this->db->prepare($updateSql);
            $success = $updateStmt->execute([
                ':token' => $token,
                ':expires' => $expires,
                ':id' => $user['id']
            ]);

            return $success ? $token : false;
        }
        return false;
    }

    /**
     * Verifies the recovery token.
     * @param string $token
     * @return array|bool User data if token is valid, false otherwise.
     */
    public function verifyResetToken($token) {
        $sql = "SELECT id, email FROM users WHERE reset_token = :token AND reset_token_expires > NOW() LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':token' => $token]);
        return $stmt->fetch() ?: false;
    }

    /**
     * Resets the user's password using a valid token.
     * @param string $token
     * @param string $newPassword
     * @return bool
     */
    public function resetPassword($token, $newPassword) {
        $user = $this->verifyResetToken($token);
        if (!$user) {
            return false;
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password = :password, reset_token = NULL, reset_token_expires = NULL WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':password' => $hashedPassword,
            ':id' => $user['id']
        ]);
    }

    /**
     * Posts a new comment to the Culers Fan Wall.
     * @param int $userId
     * @param string $content
     * @return bool
     */
    public function postComment($userId, $content) {
        $sql = "INSERT INTO comments (user_id, content) VALUES (:user_id, :content)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':user_id' => $userId,
            ':content' => $content
        ]);
    }

    /**
     * Gets comments from all users.
     * @param string $searchTerm Optional keyword to search comments/usernames
     * @return array
     */
    public function getComments($searchTerm = '') {
        $sql = "SELECT c.id, c.content, c.created_at, u.username, u.favorite_player 
                FROM comments c 
                JOIN users u ON c.user_id = u.id";
        
        if (!empty($searchTerm)) {
            $sql .= " WHERE c.content LIKE :search OR u.username LIKE :search OR u.favorite_player LIKE :search";
        }
        
        $sql .= " ORDER BY c.created_at DESC";
        $stmt = $this->db->prepare($sql);
        
        if (!empty($searchTerm)) {
            $stmt->execute([':search' => '%' . $searchTerm . '%']);
        } else {
            $stmt->execute();
        }
        
        return $stmt->fetchAll();
    }
}
