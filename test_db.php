<?php
// Fichier de test pour vérifier la connexion et les données
require_once 'includes/db.php';

echo "<h1>Test de la base de données SCHOLIA</h1>";

try {
    // Test de connexion
    echo "<p style='color: green;'>✅ Connexion à la base de données réussie</p>";
    
    // Vérification de la table
    $stmt = $pdo->query("SHOW TABLES LIKE 'students'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✅ Table 'students' existe</p>";
        
        // Compter les étudiants
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM students");
        $count = $stmt->fetch();
        echo "<p>📊 Nombre d'étudiants : " . $count['total'] . "</p>";
        
        // Afficher quelques étudiants
        $stmt = $pdo->query("SELECT id, prenom, nom, formation FROM students LIMIT 5");
        $students = $stmt->fetchAll();
        
        echo "<h3>🎓 Exemples d'étudiants :</h3>";
        echo "<table border='1' style='border-collapse: collapse; margin: 20px 0;'>";
        echo "<tr><th>ID</th><th>Prénom</th><th>Nom</th><th>Formation</th></tr>";
        
        foreach ($students as $student) {
            echo "<tr>";
            echo "<td>" . $student['id'] . "</td>";
            echo "<td>" . htmlspecialchars($student['prenom']) . "</td>";
            echo "<td>" . htmlspecialchars($student['nom']) . "</td>";
            echo "<td>" . htmlspecialchars($student['formation']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Test d'insertion
        echo "<h3>🧪 Test d'insertion :</h3>";
        $test_prenom = "Test";
        $test_nom = "User" . date('His');
        $test_formation = "MCO";
        $test_photo = "https://i.pravatar.cc/150?img=99";
        
        $stmt = $pdo->prepare("INSERT INTO students (prenom, nom, formation, photo) VALUES (?, ?, ?, ?)");
        $result = $stmt->execute([$test_prenom, $test_nom, $test_formation, $test_photo]);
        
        if ($result) {
            echo "<p style='color: green;'>✅ Insertion test réussie</p>";
            
            // Supprimer le test
            $pdo->query("DELETE FROM students WHERE nom = '$test_nom'");
            echo "<p style='color: orange;'>🗑️ Test nettoyé</p>";
        }
        
    } else {
        echo "<p style='color: red;'>❌ Table 'students' n'existe pas</p>";
        echo "<p><a href='database.sql'>📄 Importer le script SQL</a></p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur : " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='admin.php'>🔐 Administration</a> | <a href='promo.php'>🎓 Trombinoscope</a> | <a href='index.php'>🏠 Accueil</a></p>";
?>
