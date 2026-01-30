<?php
header('Content-Type: text/html; charset=utf-8');
if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}

$pageTitle = 'Profil';
include __DIR__ . '/../src/config/database.php';
include __DIR__ . '/../src/models/User.php';

$currentUser = User::getCurrentUser();

// Dacă utilizatorul nu este logat, redirecționează
if (!$currentUser) {
    header('Location: ' . SITE_URL . '/views/login.php');
    exit;
}
?>

<?php include __DIR__ . '/layouts/header.php'; ?>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h1 class="mb-4">
                    <i class="fas fa-user-circle"></i> Profilul Meu
                </h1>

                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">Informații Personale</h3>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="fw-bold text-muted">Nume Complet</label>
                                <p><?php echo htmlspecialchars($currentUser['full_name']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted">Username</label>
                                <p><?php echo htmlspecialchars($currentUser['username']); ?></p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="fw-bold text-muted">Email</label>
                                <p><?php echo htmlspecialchars($currentUser['email']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted">ID Utilizator</label>
                                <p><?php echo $currentUser['id']; ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-lg mt-4">
                    <div class="card-header bg-info text-white">
                        <h3 class="mb-0">Pârtii Favorite</h3>
                    </div>
                    <div class="card-body">
                        <p class="text-muted text-center py-4">
                            <i class="fas fa-heart"></i> Nu ai încă Pârtii favorite.
                            <a href="<?php echo SITE_URL; ?>/views/slopes.php">Exploreaza Pârtii</a>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-lg">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">Acțiuni Rapide</h5>
                    </div>
                    <div class="card-body d-grid gap-2">
                        <a href="<?php echo SITE_URL; ?>/views/slopes.php" class="btn btn-primary">
                            <i class="fas fa-mountain"></i> Exploreaza Pârtii
                        </a>
                        <a href="<?php echo SITE_URL; ?>/views/gallery.php" class="btn btn-info">
                            <i class="fas fa-images"></i> Galerie Foto
                        </a>
                        <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editModal">
                            <i class="fas fa-edit"></i> Editează Profil
                        </button>
                        <a href="<?php echo SITE_URL; ?>/views/actions/logout.php" class="btn btn-danger">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Editare Profil -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editează Profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label for="fullName" class="form-label">Nume Complet</label>
                        <input type="text" class="form-control" id="fullName" value="<?php echo htmlspecialchars($currentUser['full_name']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" value="<?php echo htmlspecialchars($currentUser['email']); ?>">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anulează</button>
                <button type="button" class="btn btn-primary">Salvează Modificări</button>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layouts/footer.php'; ?>
