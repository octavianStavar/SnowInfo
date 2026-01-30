<?php
/**
 * User Model
 * Gestionare utilizatori și autentificare
 */

class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Crează un nou utilizator
     */
    public function register($username, $email, $password, $fullName) {
        // Validare inițială
        if (!$this->validateUsername($username)) {
            return ['success' => false, 'error' => 'Username invalid'];
        }

        if (!$this->validateEmail($email)) {
            return ['success' => false, 'error' => 'Email invalid'];
        }

        // Verifică daca username-ul sau email-ul există
        if ($this->userExists($username, $email)) {
            return ['success' => false, 'error' => 'Username sau email deja înregistrat'];
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO users (username, email, password, full_name, created_at)
                 VALUES (:username, :email, :password, :full_name, NOW())"
            );

            $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':password' => $hashedPassword,
                ':full_name' => $fullName
            ]);

            return ['success' => true, 'message' => 'Utilizator înregistrat cu succes'];
        } catch (PDOException $e) {
            return ['success' => false, 'error' => 'Eroare bază de date: ' . $e->getMessage()];
        }
    }

    /**
     * Autentificare utilizator
     */
    public function login($username, $password) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT id, username, email, full_name, password FROM users WHERE username = :username"
            );
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch();

            if (!$user) {
                return ['success' => false, 'error' => 'Username sau password incorect'];
            }

            if (!password_verify($password, $user['password'])) {
                return ['success' => false, 'error' => 'Username sau password incorect'];
            }

            // Creează sesiune
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['full_name'] = $user['full_name'];

            return ['success' => true, 'message' => 'Autentificare reușită'];
        } catch (PDOException $e) {
            return ['success' => false, 'error' => 'Eroare bază de date: ' . $e->getMessage()];
        }
    }

    /**
     * Logout
     */
    public function logout() {
        session_destroy();
        return ['success' => true];
    }

    /**
     * Verifică dacă utilizatorul este autentificat
     */
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    /**
     * Obține datele utilizatorului curent
     */
    public static function getCurrentUser() {
        if (!self::isLoggedIn()) {
            return null;
        }
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'email' => $_SESSION['email'],
            'full_name' => $_SESSION['full_name']
        ];
    }

    /**
     * Validare username
     */
    private function validateUsername($username) {
        return preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username);
    }

    /**
     * Validare email
     */
    private function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    /**
     * Verifică dacă utilizatorul deja există
     */
    private function userExists($username, $email) {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM users WHERE username = :username OR email = :email"
        );
        $stmt->execute([':username' => $username, ':email' => $email]);
        return $stmt->fetchColumn() > 0;
    }
}
