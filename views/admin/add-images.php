<?php
/**
 * Admin: Adăugare Imagini pentru Pârtii
 * Permite upload și gestionare imagini pentru pârtii
 *
 * Acces: http://localhost/SnowInfo/views/admin/add-images.php
 */

// Încărcare dependențe și configurare
require_once __DIR__ . '/../../src/bootstrap.php';

// TODO: Implementare verificare admin în viitor
// if (!isAdmin()) { redirect(SITE_URL); }

$pageTitle = 'Adăugare Imagini';
$message = '';
$messageType = '';

// Procesare formular upload imagini
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_image'])) {
    $slopeId = (int)$_POST['slope_id'];
    $caption = sanitize($_POST['caption']);
    $imageSource = $_POST['image_source'];

    try {
        $image = new Image($pdo);

        if ($imageSource === 'url' && !empty($_POST['image_url'])) {
            // Adăugare imagine din URL
            $imageUrl = trim($_POST['image_url']);

            if ($image->addImage('slope', $imageUrl, $caption, $slopeId)) {
                $message = '✓ Imagine adăugată cu succes din URL!';
                $messageType = 'success';
            } else {
                $message = '✗ Eroare la adăugarea imaginii!';
                $messageType = 'danger';
            }

        } elseif ($imageSource === 'file' && isset($_FILES['image_file']) && $_FILES['image_file']['error'] === 0) {
            // Upload fișier local
            $uploadDir = __DIR__ . '/../../public/images/slopes/';

            // Verificare și creare folder dacă nu există
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // Validare tip fișier
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $fileType = $_FILES['image_file']['type'];

            if (!in_array($fileType, $allowedTypes)) {
                throw new Exception('Tip fișier invalid! Folosește: JPG, PNG, GIF sau WebP');
            }

            // Validare dimensiune (max 5MB)
            if ($_FILES['image_file']['size'] > 5 * 1024 * 1024) {
                throw new Exception('Fișierul este prea mare! Maxim 5MB');
            }

            // Generare nume unic pentru fișier
            $extension = pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION);
            $filename = 'slope-' . $slopeId . '-' . time() . '-' . rand(1000, 9999) . '.' . $extension;
            $targetPath = $uploadDir . $filename;
            $dbPath = 'public/images/slopes/' . $filename;

            // Upload fișier
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $targetPath)) {
                if ($image->addImage('slope', $dbPath, $caption, $slopeId)) {
                    $message = '✓ Imagine uploadată și adăugată cu succes!';
                    $messageType = 'success';
                } else {
                    throw new Exception('Eroare la salvarea în baza de date');
                }
            } else {
                throw new Exception('Eroare la upload fișier');
            }
        } else {
            throw new Exception('Te rog selectează o sursă validă pentru imagine');
        }
    } catch (Exception $e) {
        $message = '✗ Eroare: ' . $e->getMessage();
        $messageType = 'danger';
    }
}

// Obține lista pârtiilor pentru dropdown
$slope = new Slope($pdo);
$slopes = $slope->getAllSlopes();

// Obține imaginile existente
$image = new Image($pdo);
$stmt = $pdo->query("
    SELECT i.id, i.filename, i.caption, s.name AS slope_name, i.upload_date
    FROM images i
    JOIN slopes s ON i.slope_id = s.id
    WHERE i.type = 'slope'
    ORDER BY s.name, i.id
");
$existingImages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - SnowInfo Admin</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { background: #f8f9fa; }
        .admin-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 2rem 0; margin-bottom: 2rem; }
        .image-preview { max-width: 100px; height: auto; border-radius: 4px; }
        .back-link { position: absolute; top: 20px; left: 20px; }
    </style>
</head>
<body>

<!-- Header Admin -->
<div class="admin-header">
    <div class="container">
        <a href="<?php echo SITE_URL; ?>/index.php" class="btn btn-light btn-sm back-link">
            <i class="fas fa-arrow-left"></i> Înapoi la Site
        </a>
        <h1 class="text-center"><i class="fas fa-images"></i> <?php echo $pageTitle; ?></h1>
        <p class="text-center mb-0">Administrare imagini pentru pârtii</p>
    </div>
</div>

<div class="container">

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show">
            <?php echo htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Formular Adăugare Imagine -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-plus-circle"></i> Adaugă Imagine Nouă</h5>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="add_image" value="1">

                <div class="mb-3">
                    <label class="form-label">Selectează Pârtia:</label>
                    <select name="slope_id" class="form-select" required>
                        <option value="">-- Alege pârtia --</option>
                        <?php foreach ($slopes as $s): ?>
                            <option value="<?php echo $s['id']; ?>">
                                <?php echo htmlspecialchars($s['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descriere Imagine:</label>
                    <input type="text" name="caption" class="form-control"
                           placeholder="Ex: Vedere generală pârtie" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sursă Imagine:</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="image_source"
                               id="source_url" value="url" checked onclick="toggleSource()">
                        <label class="form-check-label" for="source_url">
                            URL Extern
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="image_source"
                               id="source_file" value="file" onclick="toggleSource()">
                        <label class="form-check-label" for="source_file">
                            Upload Fișier
                        </label>
                    </div>
                </div>

                <div class="mb-3" id="url_input">
                    <label class="form-label">URL Imagine:</label>
                    <input type="url" name="image_url" class="form-control"
                           placeholder="https://example.com/image.jpg">
                    <small class="text-muted">Ex: https://images.unsplash.com/photo-ski-resort.jpg</small>
                </div>

                <div class="mb-3" id="file_input" style="display: none;">
                    <label class="form-label">Upload Fișier:</label>
                    <input type="file" name="image_file" class="form-control" accept="image/*">
                    <small class="text-muted">Formate: JPG, PNG, GIF, WebP (max 5MB)</small>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Adaugă Imagine
                </button>
            </form>
        </div>
    </div>

    <!-- Lista Imagini Existente -->
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0"><i class="fas fa-list"></i> Imagini Existente (<?php echo count($existingImages); ?>)</h5>
        </div>
        <div class="card-body">
            <?php if (empty($existingImages)): ?>
                <p class="text-muted">Nu există imagini în baza de date.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pârtie</th>
                                <th>Preview</th>
                                <th>Descriere</th>
                                <th>Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($existingImages as $img): ?>
                                <tr>
                                    <td><?php echo $img['id']; ?></td>
                                    <td><?php echo htmlspecialchars($img['slope_name']); ?></td>
                                    <td>
                                        <img src="<?php echo SITE_URL . '/' . htmlspecialchars($img['filename']); ?>"
                                             class="image-preview" alt="Preview">
                                    </td>
                                    <td><?php echo htmlspecialchars($img['caption']); ?></td>
                                    <td><?php echo date('d.m.Y', strtotime($img['upload_date'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle între URL și Upload File
    function toggleSource() {
        const sourceUrl = document.getElementById('source_url').checked;
        document.getElementById('url_input').style.display = sourceUrl ? 'block' : 'none';
        document.getElementById('file_input').style.display = sourceUrl ? 'none' : 'block';
    }
</script>

</body>
</html>
