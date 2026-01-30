<?php
header('Content-Type: text/html; charset=utf-8');
if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}

$pageTitle = 'Despre';
include __DIR__ . '/../src/config/database.php';
include __DIR__ . '/../src/models/User.php';
?>

<?php include __DIR__ . '/layouts/header.php'; ?>

<section class="py-5">
    <div class="container">
        <h1 class="mb-4">Despre SnowInfo</h1>

        <div class="row">
            <div class="col-md-8">
                <h2 class="h4 mb-3">Misiunea Noastră</h2>
                <p class="text-muted lead">
                    SnowInfo s-a născut din pasiunea pentru munții României și dorința de a crea o platformă unificată
                    pentru iubitorii de schi și snowboard. Misiunea noastră este să oferi informații de calitate,
                    actualizate în timp real, care să ajute pasionații să planifice aventurile lor în munți.
                </p>

                <h2 class="h4 mb-3 mt-4">Ce Oferim</h2>
                <ul class="list-unstyled text-muted">
                    <li class="mb-3">
                        <i class="fas fa-check text-success"></i>
                        <strong>Informații Actualizate în Timp Real</strong> - Starea fiecărei pârtii, deschideri și închideri
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-check text-success"></i>
                        <strong>Prognoza Meteo Detaliată</strong> - Temperatura, zăpada, vânt și altitudinea
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-check text-success"></i>
                        <strong>Galerie Foto Spectaculoasă</strong> - Imagini de pe pârtiile din România
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-check text-success"></i>
                        <strong>Comunitate Activă</strong> - Conectează-te cu alți entuziaști ai schiului și snowboardului
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-check text-success"></i>
                        <strong>Profiluri Detaliate</strong> - Informații complete despre fiecare stație de schi
                    </li>
                </ul>

                <h2 class="h4 mb-3 mt-4">Top 10 Pârtii de Schi din România</h2>
                <p class="text-muted">
                    Descoperă cele mai importante și spectaculoase pârtii de schi din România:
                </p>

                <h5 class="mb-3 mt-4">🏔️ Carpații Meridionali</h5>
                <div class="mb-4">
                    <ul class="list-unstyled text-muted">
                        <li class="mb-2">
                            <i class="fas fa-mountain text-primary"></i> <strong>1. Poiana Brașov - Bradul</strong> (1030m) - Cea mai lungă pârtie din Poiana Brașov (2900m).
                            Telecabină modernă, nivel mediu, vedere spectaculoasă asupra Brașovului.
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-mountain text-danger"></i> <strong>2. Poiana Brașov - Subteleferic</strong> (1030m) - Nivel avansat, 2000m lungime.
                            Una dintre cele mai provocatoare pârtii, pentru schiori experimentați.
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-mountain text-danger"></i> <strong>3. Bâlea Lac</strong> (2034-2505m) - <strong>Cea mai înaltă pârtie din România!</strong>
                            Acces cu telecabina, peisaj spectacular pe Transfăgărășan. Nivel avansat.
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-mountain text-primary"></i> <strong>4. Sinaia - Cota 1400</strong> (1400m) - Pârtie populară, 1800m lungime.
                            Nivel mediu, apropiată de oraș, facilități moderne.
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-mountain text-danger"></i> <strong>5. Sinaia - Cota 2000</strong> (2000m) - Cea mai înaltă din Sinaia.
                            Nivel avansat, 2200m lungime, panoramă excepțională asupra Văii Prahovei.
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-mountain text-success"></i> <strong>6. Păltiniș - Arena Platos</strong> (1440m) - Ideală pentru începători și familii.
                            1200m lungime, la 35km de Sibiu, atmosferă liniștită.
                        </li>
                    </ul>
                </div>

                <h5 class="mb-3 mt-4">🏔️ Alte Regiuni Montane</h5>
                <div class="mb-4">
                    <ul class="list-unstyled text-muted">
                        <li class="mb-2">
                            <i class="fas fa-mountain text-primary"></i> <strong>7. Straja - Lupeni</strong> (1450m, Hunedoara) - Una dintre cele mai moderne stații.
                            2000m lungime, telecabină 6 locuri, tunuri de zăpadă. Prețuri accesibile.
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-mountain text-primary"></i> <strong>8. Arena Platoș - Predeal</strong> (1100m, Brașov) - Compactă, 1000m lungime.
                            Iluminare nocturnă, posibilitate de schi seara. Ideal pentru sejururi scurte.
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-mountain text-danger"></i> <strong>9. Semenic - Vărmaga</strong> (1447m, Caraș-Severin) - Cea mai lungă din Semenic, 2000m.
                            Nivel avansat, telecabină modernă. Peisaj spectaculos în Munții Banatului.
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-mountain text-primary"></i> <strong>10. Cavnic - Igniș</strong> (1200m, Maramureș) - Stație modernă, 1500m lungime.
                            Tunuri de zăpadă, atmosferă autentică maramureșeană.
                        </li>
                    </ul>
                </div>

                <div class="alert alert-info">
                    <strong><i class="fas fa-info-circle"></i> Legendă Dificultate:</strong><br>
                    <i class="fas fa-circle text-success"></i> Verde = Ușoară (începători) |
                    <i class="fas fa-circle text-primary"></i> Albastru = Medie (intermediari) |
                    <i class="fas fa-circle text-danger"></i> Roșu = Grea (avansați)
                </div>

                <h2 class="h4 mb-3 mt-4">De Ce SnowInfo?</h2>
                <ul class="list-unstyled text-muted">
                    <li class="mb-2">✓ Platform securizată și ușor de utilizat</li>
                    <li class="mb-2">✓ Informații fiabile și actualizate constant</li>
                    <li class="mb-2">✓ Comunitate activă de iubitori ai schiului și snowboardului</li>
                    <li class="mb-2">✓ Galerie foto bogată cu imagini spectaculoase din pârtii</li>
                    <li class="mb-2">✓ Prognoze meteo precise pentru fiecare stație de schi</li>
                    <li class="mb-2">✓ Informații despre dificultatea pârtiilor și lungimea lor</li>
                </ul>

                <div class="mt-5 p-4 bg-light rounded">
                    <h5>Vrei să-ți planifico o vacanță de schi perfectă?</h5>
                    <p class="text-muted mb-3">
                        Creează-ți cont pe SnowInfo și accesează informații exclusive despre pârtiile din România,
                        condiții meteo în timp real și comunitate de pasionați!
                    </p>
                    <a href="<?php echo SITE_URL; ?>/views/registration.php" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Înregistrează-te Acum
                    </a>
                    <a href="<?php echo SITE_URL; ?>/views/slopes.php" class="btn btn-outline-primary ms-2">
                        <i class="fas fa-mountain"></i> Vezi Pârtiile
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Statistici SnowInfo</h5>
                        <p class="card-text mb-2">
                            <strong>Stații de schi:</strong> 10
                        </p>
                        <p class="card-text mb-2">
                            <strong>Pârtii acoperite:</strong> 10
                        </p>
                        <p class="card-text mb-2">
                            <strong>Regiuni:</strong> 6 (Brașov, Sibiu, Prahova, Hunedoara, Caraș-Severin, Maramureș)
                        </p>
                        <p class="card-text">
                            <strong>Utilizatori activi:</strong> 1200+
                        </p>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Contact și Informații</h5>
                        <p class="card-text small">
                            Avezi întrebări? Contactează echipa SnowInfo pentru mai multe informații despre pârtiile din România.
                        </p>
                        <p class="card-text">
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:info@snowinfo.ro">info@snowinfo.ro</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/layouts/footer.php'; ?>
