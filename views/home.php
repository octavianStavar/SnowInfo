<?php
header('Content-Type: text/html; charset=utf-8');
if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}

$pageTitle = 'Home';
include __DIR__ . '/../src/config/database.php';
include __DIR__ . '/../src/models/User.php';
include __DIR__ . '/../src/models/Slope.php';
include __DIR__ . '/../src/models/Image.php';

$slope = new Slope($pdo);
$stats = $slope->getStatistics();
$currentUser = User::getCurrentUser();
?>

<?php include __DIR__ . '/layouts/header.php'; ?>

<!-- Hero Section cu Carusel -->
<section class="hero-section">
    <div id="carouselHero" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="<?php echo SITE_URL; ?>/public/images/carousel/poiana-brasov.jpg" alt="Poiana Brașov" class="d-block w-100">
                <div class="carousel-caption d-none d-md-block">
                    <h1>Bine venit la <?php echo SITE_NAME; ?></h1>
                    <p>Descoperă Pârtiile din România</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="<?php echo SITE_URL; ?>/public/images/carousel/bela-lac.jpg" alt="Bâlea Lac" class="d-block w-100">
                <div class="carousel-caption d-none d-md-block">
                    <h1>Pârtiile din Transilvania</h1>
                    <p>Stații de schi de nivel mondial</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="<?php echo SITE_URL; ?>/public/images/carousel/semenic.jpg" alt="Semenic" class="d-block w-100">
                <div class="carousel-caption d-none d-md-block">
                    <h1>Aventuri în Munți</h1>
                    <p>Condiții meteo actualizate în timp real</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselHero" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselHero" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</section>

<!-- Statistici -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="stat-card p-4 bg-white rounded shadow-sm">
                    <h3 class="text-primary">
                        <i class="fas fa-mountain"></i> <?php echo $stats['total_slopes'] ?? 0; ?>
                    </h3>
                    <p class="text-muted">Pârtii Total</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="stat-card p-4 bg-white rounded shadow-sm">
                    <h3 class="text-success">
                        <i class="fas fa-check-circle"></i> <?php echo $stats['open_slopes'] ?? 0; ?>
                    </h3>
                    <p class="text-muted">Pârtii Deschise</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="stat-card p-4 bg-white rounded shadow-sm">
                    <h3 class="text-info">
                        <i class="fas fa-users"></i> 1200+
                    </h3>
                    <p class="text-muted">Utilizatori Activi</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Descriere Detaliată -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h2 class="mb-4">Despre SnowInfo</h2>
                <p class="text-muted lead">
                    SnowInfo este platforma ta de referință pentru informații complete despre pârtiile de schi din România.
                    Îți oferim actualizări în timp real despre condiții meteo, starea pârtiilor și disponibilitatea instalațiilor.
                </p>
                <h4 class="mt-4">Pârtiile Principale din România:</h4>
                <ul class="text-muted">
                    <li><strong>Poiana Brașov</strong> - Cea mai dezvoltată și modernă stație de schi din țară</li>
                    <li><strong>Bâlea Lac</strong> - Cea mai înaltă pârtie din România, la 2.505 m altitudine</li>
                    <li><strong>Semenic</strong> - Destinație pentru schiori avansați</li>
                    <li><strong>Păltiniș</strong> - Stație accesibilă lângă Sibiu</li>
                    <li><strong>Transalpina</strong> - Pârtii în zonele Museteaza și Urdele</li>
                </ul>
                <a href="<?php echo SITE_URL; ?>/views/about.php" class="btn btn-primary mt-4">
                    <i class="fas fa-arrow-right"></i> Citește mai mult
                </a>
            </div>
            <div class="col-md-6">
                <img src="<?php echo SITE_URL; ?>/public/images/carousel/hero-image.jpg" alt="Pârtii România" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Call To Action -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="mb-4">Planifică-ți următoarea aventură în schi!</h2>
        <p class="lead mb-4">Accesează informații exclusive despre toate pârtiile din România, condiții meteo și disponibilitate în timp real</p>
        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
            <?php if ($currentUser): ?>
                <a href="<?php echo SITE_URL; ?>/views/slopes.php" class="btn btn-light btn-lg">
                    <i class="fas fa-snowflake"></i> Exploreaza pârtiile
                </a>
                <a href="<?php echo SITE_URL; ?>/views/profile.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-user"></i> Profilul meu
                </a>
            <?php else: ?>
                <a href="<?php echo SITE_URL; ?>/views/registration.php" class="btn btn-light btn-lg">
                    <i class="fas fa-user-plus"></i> Înregistrează-te acum
                </a>
                <a href="<?php echo SITE_URL; ?>/views/login.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-sign-in-alt"></i> Deja ai cont? Login
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/layouts/footer.php'; ?>
