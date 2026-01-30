<?php
header('Content-Type: text/html; charset=utf-8');
if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}

$pageTitle = 'Pârtii';
include __DIR__ . '/../src/config/database.php';
include __DIR__ . '/../src/models/User.php';
include __DIR__ . '/../src/models/Slope.php';

$slope = new Slope($pdo);
$currentUser = User::getCurrentUser();

// Filtrare
$difficulty = $_GET['difficulty'] ?? null;
$status = $_GET['status'] ?? null;
$location = $_GET['location'] ?? null;

if ($difficulty || $status || $location) {
    $slopes = $slope->filterSlopes($difficulty, $status, $location);
} else {
    $slopes = $slope->getAllSlopes();
}
?>

<?php include __DIR__ . '/layouts/header.php'; ?>

<section class="py-5">
    <div class="container">
        <h1 class="mb-4">
            <i class="fas fa-mountain"></i> Pârtii din România
        </h1>

        <!-- Filtru -->
        <div class="card mb-4 p-4 bg-light">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="difficulty" class="form-label">Dificultate</label>
                    <select name="difficulty" id="difficulty" class="form-select">
                        <option value="">Toate</option>
                        <option value="Ușoară" <?php echo $difficulty === 'Ușoară' ? 'selected' : ''; ?>>Ușoară</option>
                        <option value="Medie" <?php echo $difficulty === 'Medie' ? 'selected' : ''; ?>>Medie</option>
                        <option value="Grea" <?php echo $difficulty === 'Grea' ? 'selected' : ''; ?>>Grea</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Toate</option>
                        <option value="deschisă" <?php echo $status === 'deschisă' ? 'selected' : ''; ?>>deschisă</option>
                        <option value="Închisă" <?php echo $status === 'Închisă' ? 'selected' : ''; ?>>Închisă</option>
                        <option value="Parțial deschisă" <?php echo $status === 'Parțial deschisă' ? 'selected' : ''; ?>>Parțial deschisă</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="location" class="form-label">Locație</label>
                    <input type="text" name="location" id="location" class="form-control" placeholder="ex. Brașov" value="<?php echo htmlspecialchars($location ?? ''); ?>">
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Filtrare
                    </button>
                    <a href="<?php echo SITE_URL; ?>/views/slopes.php" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Tabel Pârtii -->
        <?php if (empty($slopes)): ?>
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle"></i> Nu au fost găsite Pârtii cu criteriile selectate.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Nume</th>
                            <th>Locație</th>
                            <th>Altitudine</th>
                            <th>Dificultate</th>
                            <th>Lungime (km)</th>
                            <th>Status</th>
                            <th>Acțiuni</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($slopes as $s): ?>
                            <tr>
                                <td>
                                    <i class="fas fa-snowflake text-info me-2"></i>
                                    <strong><?php echo htmlspecialchars($s['name']); ?></strong>
                                </td>
                                <td><?php echo htmlspecialchars($s['location']); ?></td>
                                <td><?php echo $s['altitude']; ?> m</td>
                                <td>
                                    <?php
                                    $difficulty = $s['difficulty'];
                                    $badgeClass = $difficulty === 'Ușoară' ? 'success' : ($difficulty === 'Medie' ? 'warning' : 'danger');
                                    ?>
                                    <span class="badge bg-<?php echo $badgeClass; ?>">
                                        <?php echo htmlspecialchars($difficulty); ?>
                                    </span>
                                </td>
                                <td><?php echo $s['length']; ?> km</td>
                                <td>
                                    <?php
                                    $status = $s['status'];
                                    $statusClass = $status === 'deschisă' ? 'success' : ($status === 'Parțial deschisă' ? 'warning' : 'danger');
                                    ?>
                                    <span class="badge bg-<?php echo $statusClass; ?>">
                                        <i class="fas fa-circle-notch"></i> <?php echo htmlspecialchars($status); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?php echo SITE_URL; ?>/views/slope-details.php?id=<?php echo $s['id']; ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> Detalii
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/layouts/footer.php'; ?>
