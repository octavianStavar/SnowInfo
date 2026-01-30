<?php
/**
 * Image Model
 * Gestionare imagini
 */

class Image {
    private $pdo;
    private $uploadDir = __DIR__ . '/../../public/images/';

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Obține imagini pentru galerie
     */
    public function getGalleryImages() {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT i.id, i.filename, i.caption as description,
                 CASE
                    WHEN i.slope_id IS NOT NULL THEN s.name
                    ELSE 'Diverse'
                 END as location,
                 i.upload_date
                 FROM images i
                 LEFT JOIN slopes s ON i.slope_id = s.id
                 WHERE i.type IN ('gallery', 'carousel', 'slope')
                 ORDER BY i.upload_date DESC"
            );
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error in getGalleryImages: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obține imagini după tip
     */
    public function getImagesByType($type) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT id, filename, caption, slope_id FROM images WHERE type = :type ORDER BY upload_date DESC"
            );
            $stmt->execute([':type' => $type]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Obține imagini pentru o pârtie
     */
    public function getImagesBySlope($slopeId) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT id, filename, caption FROM images WHERE slope_id = :slope_id AND type = 'slope'"
            );
            $stmt->execute([':slope_id' => $slopeId]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Adaugă o nouă imagine în bază de date
     */
    public function addImage($type, $filename, $caption, $slopeId = null) {
        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO images (type, filename, caption, slope_id, upload_date)
                 VALUES (:type, :filename, :caption, :slope_id, NOW())"
            );

            return $stmt->execute([
                ':type' => $type,
                ':filename' => $filename,
                ':caption' => $caption,
                ':slope_id' => $slopeId
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Obține calea unei imagini
     */
    public function getImagePath($filename) {
        return $this->uploadDir . $filename;
    }
}
