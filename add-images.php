<?php
/**
 * Script pentru adăugare imagini în baza de date
 * Accesează: http://localhost/SnowInfo/add-images.php
 */

header('Content-Type: text/html; charset=UTF-8');
require_once __DIR__ . '/src/config/database.php';

echo "<!DOCTYPE html>
<html lang='ro'>
<head>
    <meta charset='UTF-8'>
    <title>Adăugare Imagini - SnowInfo</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    <style>
        body { background: #f5f5f5; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 8px; max-width: 900px; margin: 0 auto; }
        .success { color: green; background: #d4edda; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .error { color: red; background: #f8d7da; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .info { color: #004085; background: #d1ecf1; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .image-preview { max-width: 200px; margin: 10px 0; border: 2px solid #ddd; border-radius: 4px; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>📸 Adăugare Imagini pentru Pârtii</h1>
        <p class='info'>Adaugă imagini pentru pârtiile din baza de date. Poți folosi fie fișiere locale, fie URL-uri externe.</p>
        <hr>";

try {
    // Verificăm dacă avem date POST (formular trimis)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_image'])) {
        $slope_id = (int)$_POST['slope_id'];
        $caption = trim($_POST['caption']);
        $image_source = $_POST['image_source'];

        if ($image_source === 'url' && !empty($_POST['image_url'])) {
            // Adăugare din URL
            $file_path = trim($_POST['image_url']);

            $stmt = $pdo->prepare("INSERT INTO images (slope_id, type, filename, caption, upload_date) VALUES (?, 'slope', ?, ?, NOW())");
            $stmt->execute([$slope_id, $file_path, $caption]);

            echo "<div class='success'>✓ Imagine adăugată cu succes din URL!</div>";
            echo "<img src='$file_path' class='image-preview' alt='Preview'>";

        } elseif ($image_source === 'file' && isset($_FILES['image_file']) && $_FILES['image_file']['error'] === 0) {
            // Upload fișier
            $upload_dir = __DIR__ . '/public/images/slopes/';
            $file_name = basename($_FILES['image_file']['name']);
            $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            // Validare extensie
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array($file_extension, $allowed_extensions)) {
                throw new Exception("Extensie nevalidă. Folosește: " . implode(', ', $allowed_extensions));
            }

            // Generează nume unic
            $unique_name = 'slope-' . $slope_id . '-' . time() . '.' . $file_extension;
            $upload_path = $upload_dir . $unique_name;

            // Mută fișierul
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $upload_path)) {
                $file_path = 'public/images/slopes/' . $unique_name;

                $stmt = $pdo->prepare("INSERT INTO images (slope_id, type, filename, caption, upload_date) VALUES (?, 'slope', ?, ?, NOW())");
                $stmt->execute([$slope_id, $file_path, $caption]);

                echo "<div class='success'>✓ Imagine uploadată și adăugată cu succes!</div>";
                echo "<img src='$file_path' class='image-preview' alt='Preview'>";
            } else {
                throw new Exception("Eroare la upload fișier");
            }
        }
    }

    // Obținem lista de pârtii pentru dropdown
    $slopes_stmt = $pdo->query("SELECT id, name FROM slopes ORDER BY name");
    $slopes = $slopes_stmt->fetchAll();

    echo "
    <h2>Adaugă Imagine Nouă</h2>
    <form method='POST' enctype='multipart/form-data' class='mb-5'>
        <input type='hidden' name='add_image' value='1'>

        <div class='mb-3'>
            <label class='form-label'>Selectează Pârtia:</label>
            <select name='slope_id' class='form-select' required>
                <option value=''>-- Alege pârtia --</option>";

    foreach ($slopes as $slope) {
        echo "<option value='{$slope['id']}'>" . htmlspecialchars($slope['name'], ENT_QUOTES, 'UTF-8') . "</option>";
    }

    echo "</select>
        </div>

        <div class='mb-3'>
            <label class='form-label'>Descriere Imagine:</label>
            <input type='text' name='caption' class='form-control' placeholder='Ex: Vedere generală pârtie' required>
        </div>

        <div class='mb-3'>
            <label class='form-label'>Sursă Imagine:</label>
            <div class='form-check'>
                <input class='form-check-input' type='radio' name='image_source' id='source_url' value='url' checked onclick='toggleSource()'>
                <label class='form-check-label' for='source_url'>URL Extern</label>
            </div>
            <div class='form-check'>
                <input class='form-check-input' type='radio' name='image_source' id='source_file' value='file' onclick='toggleSource()'>
                <label class='form-check-label' for='source_file'>Upload Fișier</label>
            </div>
        </div>

        <div class='mb-3' id='url_input'>
            <label class='form-label'>URL Imagine:</label>
            <input type='url' name='image_url' class='form-control' placeholder='https://example.com/image.jpg'>
            <small class='text-muted'>Ex: https://images.unsplash.com/photo-ski-resort.jpg</small>
        </div>

        <div class='mb-3' id='file_input' style='display:none;'>
            <label class='form-label'>Selectează Fișier:</label>
            <input type='file' name='image_file' class='form-control' accept='image/*'>
            <small class='text-muted'>Formate acceptate: JPG, PNG, GIF, WebP (max 5MB)</small>
        </div>

        <button type='submit' class='btn btn-primary'>📸 Adaugă Imagine</button>
    </form>

    <script>
    function toggleSource() {
        const sourceUrl = document.getElementById('source_url').checked;
        document.getElementById('url_input').style.display = sourceUrl ? 'block' : 'none';
        document.getElementById('file_input').style.display = sourceUrl ? 'none' : 'block';
    }
    </script>

    <hr>
    <h2>📋 Imagini Existente în Baza de Date</h2>";

    // Afișăm imaginile existente
    $images_stmt = $pdo->query("
        SELECT i.id, i.filename, i.caption, s.name AS slope_name, i.upload_date
        FROM images i
        JOIN slopes s ON i.slope_id = s.id
        WHERE i.type = 'slope'
        ORDER BY s.name, i.id
    ");
    $images = $images_stmt->fetchAll();

    if (count($images) > 0) {
        echo "<table class='table table-striped'>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pârtie</th>
                    <th>Imagine</th>
                    <th>Descriere</th>
                    <th>Data</th>
                    <th>Acțiuni</th>
                </tr>
            </thead>
            <tbody>";

        foreach ($images as $img) {
            $img_preview = htmlspecialchars($img['filename'], ENT_QUOTES, 'UTF-8');
            echo "<tr>
                <td>{$img['id']}</td>
                <td>" . htmlspecialchars($img['slope_name'], ENT_QUOTES, 'UTF-8') . "</td>
                <td><img src='$img_preview' style='max-width: 100px;' alt='Preview'></td>
                <td>" . htmlspecialchars($img['caption'], ENT_QUOTES, 'UTF-8') . "</td>
                <td>" . date('d.m.Y H:i', strtotime($img['upload_date'])) . "</td>
                <td>
                    <form method='POST' style='display:inline;' onsubmit='return confirm(\"Sigur ștergi?\")'>
                        <input type='hidden' name='delete_image' value='{$img['id']}'>
                        <button type='submit' class='btn btn-sm btn-danger'>🗑️ Șterge</button>
                    </form>
                </td>
            </tr>";
        }

        echo "</tbody></table>";

        // Statistici
        echo "<div class='info'>
            <strong>Total imagini:</strong> " . count($images) . "<br>
            <strong>Imagini per pârtie:</strong><br>";

        $stats_stmt = $pdo->query("
            SELECT s.name, COUNT(i.id) AS cnt
            FROM slopes s
            LEFT JOIN images i ON s.id = i.slope_id
            GROUP BY s.id, s.name
            ORDER BY cnt DESC
        ");

        while ($stat = $stats_stmt->fetch()) {
            echo "• " . htmlspecialchars($stat['name'], ENT_QUOTES, 'UTF-8') . ": " . $stat['cnt'] . " imagini<br>";
        }

        echo "</div>";

    } else {
        echo "<div class='info'>Nu există imagini în baza de date. Adaugă prima imagine folosind formularul de mai sus!</div>";
    }

    // Șterge imagine
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_image'])) {
        $image_id = (int)$_POST['delete_image'];

        // Obținem calea fișierului
        $img_stmt = $pdo->prepare("SELECT filename FROM images WHERE id = ?");
        $img_stmt->execute([$image_id]);
        $img_data = $img_stmt->fetch();

        if ($img_data) {
            // Ștergem din baza de date
            $delete_stmt = $pdo->prepare("DELETE FROM images WHERE id = ?");
            $delete_stmt->execute([$image_id]);

            // Încercăm să ștergem fișierul fizic dacă este local
            if (strpos($img_data['filename'], 'public/images/') === 0) {
                $file_to_delete = __DIR__ . '/' . $img_data['filename'];
                if (file_exists($file_to_delete)) {
                    unlink($file_to_delete);
                }
            }

            echo "<div class='success'>✓ Imagine ștearsă cu succes!</div>";
            echo "<meta http-equiv='refresh' content='2'>";
        }
    }

    echo "<hr>
    <h3>💡 Tips pentru Imagini</h3>
    <ul>
        <li><strong>Surse gratuite de imagini:</strong>
            <ul>
                <li><a href='https://unsplash.com/s/photos/ski-resort' target='_blank'>Unsplash</a> - Fotografii gratuite de calitate</li>
                <li><a href='https://www.pexels.com/search/skiing/' target='_blank'>Pexels</a> - Imagini stock gratuite</li>
                <li><a href='https://pixabay.com/images/search/ski/' target='_blank'>Pixabay</a> - Resurse gratuite</li>
            </ul>
        </li>
        <li><strong>Dimensiuni recomandate:</strong> 1200x800px sau mai mare</li>
        <li><strong>Format preferat:</strong> JPG pentru fotografii, PNG pentru grafice</li>
        <li><strong>Optimizare:</strong> Comprimă imaginile înainte de upload (TinyPNG.com)</li>
    </ul>

    <div class='mt-4'>
        <a href='views/slopes.php' class='btn btn-secondary'>← Înapoi la Pârtii</a>
        <a href='views/gallery.php' class='btn btn-info'>🖼️ Vezi Galeria</a>
        <a href='index.php' class='btn btn-success'>🏠 Acasă</a>
    </div>";

} catch (Exception $e) {
    echo "<div class='error'>❌ Eroare: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</div>";
}

echo "</div>
</body>
</html>";
?>
