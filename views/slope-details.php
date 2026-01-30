<?php
header('Content-Type: text/html; charset=utf-8');
if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}

$pageTitle = 'Detalii Pârtie';
include __DIR__ . '/../src/config/database.php';
include __DIR__ . '/../src/models/User.php';
include __DIR__ . '/../src/models/Slope.php';
include __DIR__ . '/../src/models/Image.php';

$slope = new Slope($pdo);
$image = new Image($pdo);
$currentUser = User::getCurrentUser();

$slopeId = $_GET['id'] ?? null;

if (!$slopeId || !is_numeric($slopeId)) {
    header('Location: ' . SITE_URL . '/views/slopes.php');
    exit;
}

$slopeData = $slope->getSlopeById($slopeId);

if (!$slopeData) {
    header('Location: ' . SITE_URL . '/views/slopes.php');
    exit;
}

$images = $image->getImagesBySlope($slopeId);
?>

<?php include __DIR__ . '/layouts/header.php'; ?>

<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Imagini și Galerie -->
            <div class="col-md-8 mb-4">
                <?php if (!empty($images)): ?>
                    <div id="slopeCarousel" class="carousel slide shadow-lg mb-4" data-bs-ride="carousel" style="border-radius: 8px;">
                        <div class="carousel-inner">
                            <?php foreach ($images as $index => $img): ?>
                                <?php
                                // Determină calea imaginii
                                $imageSrc = $img['filename'];
                                if (strpos($imageSrc, 'http') !== 0) {
                                    $imageSrc = SITE_URL . '/' . $imageSrc;
                                }
                                ?>
                                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                    <img src="<?php echo htmlspecialchars($imageSrc); ?>"
                                         alt="<?php echo htmlspecialchars($img['caption']); ?>"
                                         class="d-block w-100">
                                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded p-3">
                                        <p class="mb-0"><?php echo htmlspecialchars($img['caption']); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#slopeCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#slopeCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                <?php else: ?>
                    <div class="bg-light p-5 rounded text-center text-muted mb-4">
                        <i class="fas fa-image" style="font-size: 3rem;"></i>
                        <p>Nu sunt imagini disponibile pentru această pârtie</p>
                    </div>
                <?php endif; ?>

                <!-- Descriere -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">
                            <i class="fas fa-info-circle"></i> Descriere
                        </h3>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">
                            <?php echo htmlspecialchars($slopeData['description']); ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Informații Laterale -->
            <div class="col-md-4">
                <div class="card shadow-lg mb-4">
                    <div class="card-body">
                        <h2 class="card-title mb-4">
                            <i class="fas fa-mountain"></i> <?php echo htmlspecialchars($slopeData['name']); ?>
                        </h2>

                        <div class="mb-3">
                            <label class="text-muted fw-bold">Locație</label>
                            <p>
                                <i class="fas fa-map-marker-alt text-danger"></i>
                                <?php echo htmlspecialchars($slopeData['location']); ?>
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted fw-bold">Altitudine</label>
                            <p>
                                <i class="fas fa-arrow-up text-info"></i>
                                <?php echo $slopeData['altitude']; ?> metri
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted fw-bold">Dificultate</label>
                            <p>
                                <?php
                                $difficulty = $slopeData['difficulty'];
                                $badgeClass = $difficulty === 'Ușoară' ? 'success' : ($difficulty === 'Medie' ? 'warning' : 'danger');
                                ?>
                                <span class="badge bg-<?php echo $badgeClass; ?> fs-6">
                                    <?php echo htmlspecialchars($difficulty); ?>
                                </span>
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted fw-bold">Lungime</label>
                            <p>
                                <i class="fas fa-ruler"></i>
                                <?php echo $slopeData['length']; ?> km
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted fw-bold">Status</label>
                            <p>
                                <?php
                                $status = $slopeData['status'];
                                $statusClass = $status === 'Deschisă' ? 'success' : ($status === 'Parțial deschisă' ? 'warning' : 'danger');
                                ?>
                                <span class="badge bg-<?php echo $statusClass; ?> fs-6">
                                    <i class="fas fa-circle-notch"></i> <?php echo htmlspecialchars($status); ?>
                                </span>
                            </p>
                        </div>

                        <hr>

                        <div class="d-grid gap-2">
                            <?php if ($currentUser): ?>
                                <button class="btn btn-primary btn-lg">
                                    <i class="fas fa-heart"></i> Adaugă la Favorite
                                </button>
                                <button class="btn btn-secondary btn-lg">
                                    <i class="fas fa-star"></i> Evaluează
                                </button>
                            <?php else: ?>
                                <p class="alert alert-info">
                                    <i class="fas fa-lock"></i>
                                    <a href="<?php echo SITE_URL; ?>/views/login.php">Loghează-te</a>
                                    pentru a adăuga la favorite
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Condiții Meteo -->
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="fas fa-cloud"></i> Condiții Meteo
                        </h5>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-2">
                            <i class="fas fa-thermometer-half" style="font-size: 2rem; color: #ff6b6b;"></i>
                            <p>-5°C</p>
                        </div>
                        <div class="mb-2">
                            <i class="fas fa-snowflake" style="font-size: 2rem; color: #74c0fc;"></i>
                            <p>Zăpadă 120 cm</p>
                        </div>
                        <small class="text-muted">Actualizat acum 2 ore</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Butoane Navigare -->
        <div class="mt-4">
            <a href="<?php echo SITE_URL; ?>/views/slopes.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left"></i> Înapoi la Pârtii
            </a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/layouts/footer.php'; ?>
