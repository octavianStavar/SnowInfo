<?php
/**
 * Pagină Înregistrare Utilizator
 * Permite crearea unui cont nou în sistem
 */

// Încărcare dependențe și configurare
require_once __DIR__ . '/../src/bootstrap.php';

$pageTitle = 'Înregistrare';
$error = '';
$success = '';

// Procesare formular la submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Colectare și curățare date din formular
    $username = sanitize($_POST['username'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $fullName = sanitize($_POST['full_name'] ?? '');

    // Validare câmpuri
    if (empty($username) || empty($email) || empty($password) || empty($fullName)) {
        $error = 'Toate câmpurile sunt obligatorii';
    } elseif ($password !== $confirmPassword) {
        $error = 'Parolele nu se potrivesc';
    } elseif (strlen($password) < 6) {
        $error = 'Parola trebuie să aibă minim 6 caractere';
    } else {
        // Înregistrare utilizator
        $user = new User($pdo);
        $result = $user->register($username, $email, $password, $fullName);

        if ($result['success']) {
            $success = 'Înregistrare reușită! Redirecționare...';
            header('Refresh: 2; url=' . SITE_URL . '/views/login.php');
        } else {
            $error = $result['error'];
        }
    }
}
?>

<?php include __DIR__ . '/layouts/header.php'; ?>

<section class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg">
                    <div class="card-body p-5">
                        <h2 class="text-center mb-4">
                            <i class="fas fa-user-plus text-primary"></i> Înregistrare
                        </h2>

                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" id="registrationForm">
                            <div class="mb-3">
                                <label for="fullName" class="form-label">Nume Complet</label>
                                <input type="text" class="form-control" id="fullName" name="full_name" required>
                                <small class="text-muted">ex. Ion Popescu</small>
                            </div>

                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                                <small class="text-muted">3-20 caractere (litere, numere, underscore)</small>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Parolă</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                <small class="text-muted">Minim 6 caractere</small>
                            </div>

                            <div class="mb-3">
                                <label for="confirmPassword" class="form-label">Confirmare Parolă</label>
                                <input type="password" class="form-control" id="confirmPassword" name="confirm_password" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mb-3">
                                <i class="fas fa-check"></i> Înregistrare
                            </button>
                        </form>

                        <p class="text-center text-muted">
                            Ai deja cont?
                            <a href="<?php echo SITE_URL; ?>/views/login.php" class="text-primary fw-bold">Login</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/layouts/footer.php'; ?>
