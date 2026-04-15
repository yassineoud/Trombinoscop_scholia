<?php
// Script de test pour l'upload d'images sécurisé
echo "<h1>Test d'upload d'images sécurisé</h1>";

// Vérifier si le dossier d'upload existe
$upload_dir = "uploads/students/";
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
    echo "<p style='color: green;'>Dossier d'upload créé : $upload_dir</p>";
} else {
    echo "<p style='color: blue;'>Dossier d'upload existe déjà : $upload_dir</p>";
}

// Traitement de l'upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['test_image'])) {
    $file = $_FILES['test_image'];
    
    // Validation basique
    if ($file['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (in_array($mime_type, $allowed_types)) {
            // Générer un nom unique
            $filename = uniqid('test_') . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
            $target_path = $upload_dir . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $target_path)) {
                echo "<p style='color: green;'>Fichier uploadé avec succès : $filename</p>";
                echo "<img src='$target_path' style='max-width: 300px; border: 1px solid #ccc;'>";
            } else {
                echo "<p style='color: red;'>Erreur lors du déplacement du fichier</p>";
            }
        } else {
            echo "<p style='color: red;'>Type de fichier non autorisé : $mime_type</p>";
        }
    } else {
        echo "<p style='color: red;'>Erreur upload : " . $file['error'] . "</p>";
    }
}

// Afficher les fichiers existants
echo "<h2>Fichiers dans le dossier d'upload</h2>";
$files = glob($upload_dir . "*");
if (count($files) > 0) {
    echo "<ul>";
    foreach ($files as $file) {
        if (is_file($file)) {
            echo "<li>" . basename($file) . " (" . filesize($file) . " octets)</li>";
        }
    }
    echo "</ul>";
} else {
    echo "<p>Aucun fichier trouvé</p>";
}
?>

<form method="POST" enctype="multipart/form-data" style="margin-top: 20px;">
    <h3>Tester l'upload d'une image</h3>
    <input type="file" name="test_image" accept="image/*" required>
    <br><br>
    <input type="submit" value="Uploader">
</form>

<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    h1 { color: #333; }
    h2 { color: #666; margin-top: 30px; }
    h3 { color: #888; }
    ul { list-style-type: disc; margin-left: 20px; }
    li { margin: 5px 0; }
    form { border: 1px solid #ccc; padding: 20px; border-radius: 5px; background: #f9f9f9; }
    input[type="file"] { margin: 10px 0; }
    input[type="submit"] { background: #007cba; color: white; padding: 10px 20px; border: none; border-radius: 3px; cursor: pointer; }
    input[type="submit"]:hover { background: #005a87; }
</style>
