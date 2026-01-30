<?php
header('Content-Type: text/html; charset=utf-8');
if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}

$pageTitle = 'Login';
include __DIR__ . '/../src/config/database.php';
include __DIR__ . '/../src/models/User.php';

$error = '';
$currentUser = User::getCurrentUser();

// Dacă utilizatorul este deja logat, redirecționează
if ($currentUser) {
    header('Location: ' . SITE_URL . '/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username și parolă sunt obligatorii';
    } else {
        $user = new User($pdo);
        $result = $user->login($username, $password);

        if ($result['success']) {
            header('Location: ' . SITE_URL . '/index.php');
            exit;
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
            <div class="col-md-5">
                <div class="card shadow-lg">
                    <div class="card-body p-5">
                        <h2 class="text-center mb-4">
                            <i class="fas fa-sign-in-alt text-primary"></i> Login
                        </h2>

                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" id="loginForm">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Parolă</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="rememberMe" name="remember">
                                <label class="form-check-label" for="rememberMe">
                                    Ține-mă minte
                                </label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mb-3">
                                <i class="fas fa-unlock"></i> Login
                            </button>
                        </form>

                        <hr>

                        <p class="text-center text-muted mb-2">
                            Nu ai cont?
                        </p>
                        <a href="<?php echo SITE_URL; ?>/views/registration.php" class="btn btn-outline-primary w-100">
                            <i class="fas fa-user-plus"></i> Înregistrează-te
                        </a>

                        <p class="text-center text-muted mt-3">
                            <a href="<?php echo SITE_URL; ?>/index.php" class="text-decoration-none">
                                Înapoi la Home
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/layouts/footer.php'; ?>
