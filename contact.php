<?php
require_once 'includes/header.php';
require_once 'includes/db.php';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $formation = $_POST['formation'] ?? null;
    $message = trim($_POST['message'] ?? '');
    
    if (empty($nom) || empty($email) || empty($message)) {
        $error_message = 'Tous les champs sont obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Email invalide.';
    } elseif (strlen($message) < 10) {
        $error_message = 'Message trop court.';
    } else {
        try {
            $sql = "INSERT INTO contacts (nom, email, formation, message) 
                    VALUES (:nom, :email, :formation, :message)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'nom' => $nom,
                'email' => $email,
                'formation' => $formation,
                'message' => $message
            ]); 

            $success_message = 'Message envoyé avec succès !';
            $_POST = [];

        } catch (PDOException $e) {
            $error_message = "Erreur : " . $e->getMessage();
        }
    }
}
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Contactez-nous</h1>
        <p>Nous sommes à votre disposition pour répondre à toutes vos questions</p>
    </div>
</section>

<!-- Section Contact -->
<section class="section">
    <div class="container">
        <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 3rem;">
            <!-- Formulaire de contact -->
            <div>
                <h2 style="color: var(--violet-fonce); margin-bottom: 2rem;">Envoyez-nous un message</h2>
                
                <?php if ($success_message): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_message); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($error_message): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>
                
                <form action="contact.php" method="POST" class="contact-form">
                    <div class="form-group">
                        <label for="nom">Nom complet *</label>
                        <input type="text" id="nom" name="nom" class="form-control" 
                               value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Adresse email *</label>
                        <input type="email" id="email" name="email" class="form-control"
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="formation">Formation d'intérêt (optionnel)</label>
                        <select id="formation" name="formation" class="form-control">
                            <option value="">Sélectionnez une formation</option>
                            <option value="MCO">MCO - Management Commercial Opérationnel</option>
                            <option value="GPME">GPME - Gestion de Petite et Moyenne Entreprise</option>
                            <option value="SIO">SIO - Services Informatiques aux Organisations</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" class="form-control" rows="6" required
                                  placeholder="Décrivez votre demande ou question..."><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Envoyer le message
                    </button>
                </form>
            </div>
            
            <!-- Informations de contact -->
            <div>
                <h2 style="color: var(--violet-fonce); margin-bottom: 2rem;">Nos Coordonnées</h2>
                
                <div class="card" style="margin-bottom: 2rem;">
                    <div style="display: flex; align-items: center; margin-bottom: 1.5rem;">
                        <i class="fas fa-map-marker-alt" style="color: var(--orange); font-size: 1.5rem; margin-right: 1rem; width: 30px;"></i>
                        <div>
                            <h4 style="color: var(--violet-fonce); margin-bottom: 0.5rem;">Adresse</h4>
                            <p style="color: var(--gris); margin: 0;">
                                SCHOLIA - École de Commerce & Informatique<br>
                                123 Avenue de la République<br>
                                94320 Thiais, France
                            </p>
                        </div>
                    </div>
                    
                    <div style="display: flex; align-items: center; margin-bottom: 1.5rem;">
                        <i class="fas fa-phone" style="color: var(--orange); font-size: 1.5rem; margin-right: 1rem; width: 30px;"></i>
                        <div>
                            <h4 style="color: var(--violet-fonce); margin-bottom: 0.5rem;">Téléphone</h4>
                            <p style="color: var(--gris); margin: 0;">
                                <a href="tel:+33188380253" style="color: var(--gris); text-decoration: none;">+33 1 88 38 02 53</a>
                            </p>
                        </div>
                    </div>
                    
                    <div style="display: flex; align-items: center; margin-bottom: 1.5rem;">
                        <i class="fas fa-envelope" style="color: var(--orange); font-size: 1.5rem; margin-right: 1rem; width: 30px;"></i>
                        <div>
                            <h4 style="color: var(--violet-fonce); margin-bottom: 0.5rem;">Email</h4>
                            <p style="color: var(--gris); margin: 0;">
                                <a href="mailto:contact@scholia.fr" style="color: var(--gris); text-decoration: none;">contact@scholia.fr</a>
                            </p>
                        </div>
                    </div>
                    
                    <div style="display: flex; align-items: center;">
                        <i class="fas fa-clock" style="color: var(--orange); font-size: 1.5rem; margin-right: 1rem; width: 30px;"></i>
                        <div>
                            <h4 style="color: var(--violet-fonce); margin-bottom: 0.5rem;">Horaires d'ouverture</h4>
                            <p style="color: var(--gris); margin: 0;">
                                Lundi - Vendredi: 9h00 - 17h00<br>
                                Samedi: Fermé<br>
                                Dimanche: Fermé
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Carte (placeholder) -->
               
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="section" style="background: var(--gris-clair);">
    <div class="container">
        <h2 class="section-title">Questions Fréquemment Posées</h2>
        <div class="grid grid-2">
            <div class="card">
                <h4 style="color: var(--violet-fonce); margin-bottom: 1rem;">
                    <i class="fas fa-question-circle" style="color: var(--orange); margin-right: 0.5rem;"></i>
                    Quelles sont les conditions d'admission ?
                </h4>
                <p style="color: var(--gris);">
                    Les conditions varient selon la formation. Généralement, il faut avoir un niveau Bac ou équivalent 
                    pour nos formations. Contactez-nous pour connaître les prérequis spécifiques à chaque programme.
                </p>
            </div>
            
            <div class="card">
                <h4 style="color: var(--violet-fonce); margin-bottom: 1rem;">
                    <i class="fas fa-question-circle" style="color: var(--orange); margin-right: 0.5rem;"></i>
                    Comment financer mes études ?
                </h4>
                <p style="color: var(--gris);">
                    Nous proposons différentes options de financement : paiement échelonné, aides de l'État, 
                    et partenariats avec des banques. Notre équipe administrative peut vous aider à trouver 
                    la meilleure solution pour votre situation.
                </p>
            </div>
            
            <div class="card">
                <h4 style="color: var(--violet-fonce); margin-bottom: 1rem;">
                    <i class="fas fa-question-circle" style="color: var(--orange); margin-right: 0.5rem;"></i>
                    Y a-t-il des stages obligatoires ?
                </h4>
                <p style="color: var(--gris);">
                    Oui, toutes nos formations incluent des stages en entreprise obligatoires. 
                    Ces stages permettent d'acquérir une expérience professionnelle concrète 
                    et facilitent l'insertion professionnelle après le diplôme.
                </p>
            </div>
            
            <div class="card">
                <h4 style="color: var(--violet-fonce); margin-bottom: 1rem;">
                    <i class="fas fa-question-circle" style="color: var(--orange); margin-right: 0.5rem;"></i>
                    Quel est le taux d'insertion professionnelle ?
                </h4>
                <p style="color: var(--gris);">
                    Notre taux d'insertion professionnelle est de 85% dans les 6 mois suivant l'obtention du diplôme. 
                    La plupart de nos diplômés trouvent un emploi dans leur domaine de formation.
                </p>
            </div>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>
