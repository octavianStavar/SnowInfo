    </main>

    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-4">
                    <h5><?php echo SITE_NAME; ?></h5>
                    <p class="text-white">Informații actualizate despre pârtiile din România.</p>
                </div>
                <div class="col-md-4">
                    <h5>Linkuri Rapide</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo SITE_URL; ?>/index.php" class="text-decoration-none text-white">Home</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/views/slopes.php" class="text-decoration-none text-white">Pârtii</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/views/gallery.php" class="text-decoration-none text-white">Galerie</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/views/about.php" class="text-decoration-none text-white">Despre</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact</h5>
                    <p class="text-white">
                        <i class="fas fa-envelope"></i> <?php echo ADMIN_EMAIL; ?><br>
                        <i class="fas fa-phone"></i> +40 XXX XXX XXX
                    </p>
                </div>
            </div>
            <hr class="bg-secondary">
            <div class="text-center text-white">
                <p>&copy; 2026 <?php echo SITE_NAME; ?>. Toate drepturile rezervate.</p>
                <?php if ($_SERVER['HTTP_HOST'] === 'localhost' || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false): ?>
                    <p class="mt-2">
                        <a href="http://localhost/phpmyadmin" target="_blank" class="text-warning" title="Database Management">
                            <i class="fas fa-database"></i> phpMyAdmin
                        </a>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script src="<?php echo SITE_URL; ?>/public/js/carousel.js"></script>
    <script src="<?php echo SITE_URL; ?>/public/js/validation.js"></script>

    <?php if (isset($customJS)) echo $customJS; ?>
</body>
</html>
