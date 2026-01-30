<?php
header('Content-Type: text/html; charset=utf-8');
if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}

$pageTitle = 'Galerie';
include __DIR__ . '/../src/config/database.php';
include __DIR__ . '/../src/models/User.php';
include __DIR__ . '/../src/models/Image.php';

$image = new Image($pdo);
$currentUser = User::getCurrentUser();

// Obține imagini din galerie
$galleryImages = $image->getGalleryImages();
?>

<?php include __DIR__ . '/layouts/header.php'; ?>

<section class="py-5">
    <div class="container">
        <h1 class="mb-4">
            <i class="fas fa-images"></i> Galerie Foto - Pârtiile din România
        </h1>

        <p class="lead text-muted mb-5">
            Descoperă frumusețea pârtiilor din România prin colecția noastră de fotografii spectaculoase.
            De la Poiana Brașov la Bâlea Lac, fiecare imagine captează magia munților noștri.
        </p>

        <?php if (empty($galleryImages)): ?>
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle"></i> Nu există imagini în galerie momentan.
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($galleryImages as $img): ?>
                    <?php
                    // Determină calea imaginii (URL extern sau local)
                    $imageSrc = $img['filename'];
                    if (strpos($imageSrc, 'http') !== 0) {
                        // Dacă nu începe cu http, e cale locală
                        $imageSrc = SITE_URL . '/' . $imageSrc;
                    }
                    ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="card shadow-sm h-100">
                            <img src="<?php echo htmlspecialchars($imageSrc); ?>"
                                 class="card-img-top"
                                 alt="<?php echo htmlspecialchars($img['description'] ?? 'Imagine din galerie'); ?>"
                                 style="height: 250px; object-fit: cover;">

                            <div class="card-body">
                                <?php if (isset($img['description'])): ?>
                                    <p class="card-text text-muted">
                                        <?php echo htmlspecialchars($img['description']); ?>
                                    </p>
                                <?php endif; ?>

                                <?php if (isset($img['location'])): ?>
                                    <p class="card-text small">
                                        <i class="fas fa-map-marker-alt text-primary"></i>
                                        <?php echo htmlspecialchars($img['location']); ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <div class="card-footer bg-light">
                                <button class="btn btn-sm btn-primary w-100"
                                        data-bs-toggle="modal"
                                        data-bs-target="#imageModal<?php echo $img['id']; ?>">
                                    <i class="fas fa-expand"></i> Vizualizează
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Modal pentru imagine -->
                    <div class="modal fade" id="imageModal<?php echo $img['id']; ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        <?php echo htmlspecialchars($img['description'] ?? 'Imagine din galerie'); ?>
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <img src="<?php echo htmlspecialchars($imageSrc); ?>"
                                         class="img-fluid w-100"
                                         alt="<?php echo htmlspecialchars($img['description'] ?? 'Imagine'); ?>">
                                    <?php if (isset($img['location']) && $img['location'] !== 'Diverse'): ?>
                                        <p class="mt-3 text-center">
                                            <i class="fas fa-map-marker-alt text-primary"></i>
                                            <strong><?php echo htmlspecialchars($img['location']); ?></strong>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Secțiune informativă -->
        <div class="mt-5 p-4 bg-light rounded">
            <h3 class="mb-3">Despre Galeria Noastră</h3>
            <p class="text-muted">
                Galeria noastră prezintă cele mai frumoase imagini de la pârtiile din România.
                Fiecare fotografie surprinde atmosfera unică a stațiilor de schi românești,
                de la peisajele montane până la instalațiile moderne.
            </p>
            <p class="text-muted mb-0">
                Vrei să contribui cu propriile tale fotografii?
                <a href="<?php echo SITE_URL; ?>/views/registration.php">Înregistrează-te</a>
                și trimite-ne cele mai bune imagini din aventurile tale la schi!
            </p>
        </div>
    </div>
</section>

<?php include __DIR__ . '/layouts/footer.php'; ?>
