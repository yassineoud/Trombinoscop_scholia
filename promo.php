<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// Récupérer tous les étudiants
try {
    $stmt = $pdo->query("SELECT * FROM students ORDER BY nom, prenom");
    $students = $stmt->fetchAll();
} catch(PDOException $e) {
    $error = "Erreur lors de la récupération des étudiants : " . $e->getMessage();
    $students = [];
}
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Trombinoscope</h1>
        <p>Découvrez nos étudiants et leurs formations</p>
    </div>
</section>


<!-- Trombinoscope -->
<section class="section">
    <div class="container">
        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <?php echo $error; ?>
            </div>
        <?php elseif (empty($students)): ?>
            <div class="card" style="text-align: center; padding: 3rem;">
                <i class="fas fa-users" style="color: var(--orange); font-size: 3rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--violet-fonce); margin-bottom: 1rem;">Aucun étudiant trouvé</h3>
                <p style="color: var(--gris); margin-bottom: 2rem;">
                    Les étudiants seront bientôt ajoutés au trombinoscope.
                </p>
                <a href="admin.php" class="btn">Ajouter des étudiants</a>
            </div>
        <?php else: ?>
            <div class="student-grid" id="student-grid">
                <?php foreach ($students as $student): ?>
                    <div class="student-card" data-formation="<?php echo htmlspecialchars($student['formation']); ?>">
                        <img src="<?php echo htmlspecialchars($student['photo']); ?>" 
                             alt="<?php echo htmlspecialchars($student['prenom'] . ' ' . $student['nom']); ?>"
                             onerror="this.src='https://i.pravatar.cc/150?img=" + Math.floor(Math.random() * 70) + 1;">
                        <div class="student-info">
                            <h3><?php echo htmlspecialchars($student['prenom'] . ' ' . $student['nom']); ?></h3>
                            <div class="formation"><?php echo htmlspecialchars($student['formation']); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Statistiques -->
<section class="section" style="background: var(--gris-clair);">
    <div class="container">
        <h2 class="section-title">Statistiques de la Promotion</h2>
        <div class="grid grid-4">
            <div class="card" style="text-align: center;">
                <i class="fas fa-users" style="color: var(--orange); font-size: 2rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--violet-fonce); font-size: 2rem;">
                    <?php 
                    $total_students = count($students);
                    echo $total_students; 
                    ?>
                </h3>
                <p style="color: var(--gris);">Total Étudiants</p>
            </div>
            <div class="card" style="text-align: center;">
                <i class="fas fa-chart-line" style="color: var(--orange); font-size: 2rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--violet-fonce); font-size: 2rem;">
                    <?php 
                    $mco_count = array_filter($students, function($s) { return $s['formation'] === 'MCO'; });
                    echo count($mco_count); 
                    ?>
                </h3>
                <p style="color: var(--gris);">Formation MCO</p>
            </div>
            <div class="card" style="text-align: center;">
                <i class="fas fa-store" style="color: var(--orange); font-size: 2rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--violet-fonce); font-size: 2rem;">
                    <?php 
                    $gpme_count = array_filter($students, function($s) { return $s['formation'] === 'GPME'; });
                    echo count($gpme_count); 
                    ?>
                </h3>
                <p style="color: var(--gris);">Formation GPME</p>
            </div>
            <div class="card" style="text-align: center;">
                <i class="fas fa-laptop-code" style="color: var(--orange); font-size: 2rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--violet-fonce); font-size: 2rem;">
                    <?php 
                    $sio_count = array_filter($students, function($s) { return $s['formation'] === 'SIO'; });
                    echo count($sio_count); 
                    ?>
                </h3>
                <p style="color: var(--gris);">Formation SIO</p>
            </div>
            <div class="card" style="text-align: center;">
                <i class="fas fa-store" style="color: var(--orange); font-size: 2rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--violet-fonce); font-size: 2rem;">
                    <?php 
                    $sio_count = array_filter($students, function($s) { return $s['formation'] === 'MUM'; });
                    echo count($sio_count); 
                    ?>
                </h3>
                <p style="color: var(--gris);">Formation MUM</p>
            </div>
            <div class="card" style="text-align: center;">
                <i class="fas fa-chart-line" style="color: var(--orange); font-size: 2rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--violet-fonce); font-size: 2rem;">
                    <?php 
                    $sio_count = array_filter($students, function($s) { return $s['formation'] === 'RDC'; });
                    echo count($sio_count); 
                    ?>
                </h3>
                <p style="color: var(--gris);">Formation RDC</p>
            </div>
            <div class="card" style="text-align: center;">
                <i class="fas fa-laptop-code" style="color: var(--orange); font-size: 2rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--violet-fonce); font-size: 2rem;">
                    <?php 
                    $sio_count = array_filter($students, function($s) { return $s['formation'] === 'CDA'; });
                    echo count($sio_count); 
                    ?>
                </h3>
                <p style="color: var(--gris);">Formation CDA</p>
            </div>
            <div class="card" style="text-align: center;">
                <i class="fas fa-store" style="color: var(--orange); font-size: 2rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--violet-fonce); font-size: 2rem;">
                    <?php 
                    $sio_count = array_filter($students, function($s) { return $s['formation'] === 'REM'; });
                    echo count($sio_count); 
                    ?>
                </h3>
                <p style="color: var(--gris);">Formation REM</p>
            </div>
            <div class="card" style="text-align: center;">
                <i class="fas fa-chart-line" style="color: var(--orange); font-size: 2rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--violet-fonce); font-size: 2rem;">
                    <?php 
                    $sio_count = array_filter($students, function($s) { return $s['formation'] === 'MBU'; });
                    echo count($sio_count); 
                    ?>
                </h3>
                <p style="color: var(--gris);">Formation MBU</p>
            </div>
            <div class="card" style="text-align: center;">
                <i class="fas fa-chart-line" style="color: var(--orange); font-size: 2rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--violet-fonce); font-size: 2rem;">
                    <?php 
                    $sio_count = array_filter($students, function($s) { return $s['formation'] === 'MA'; });
                    echo count($sio_count); 
                    ?>
                </h3>
                <p style="color: var(--gris);">Formation MA</p>
            </div>
        </div>
    </div>
</section>

<!-- Appel à l'action -->
<section class="section">
    <div class="container">
        <div class="card" style="text-align: center; padding: 3rem;">
            <h2 style="color: var(--violet-fonce); margin-bottom: 1rem;">Vous aussi, rejoignez SCHOLIA !</h2>
            <p style="color: var(--gris); margin-bottom: 2rem;">
                Découvrez nos formations et devenez le prochain membre de notre grande famille.
            </p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="presentation.php" class="btn">Découvrir nos formations</a>
                <a href="contact.php" class="btn btn-outline">Nous contacter</a>
            </div>
        </div>
    </div>
</section>

<script>

</script>

<?php
require_once 'includes/footer.php';
?>
