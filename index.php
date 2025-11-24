<?php
// Définition du dossier de stockage
$dossierStockage = 'fichiers_utilisateurs/';

// Assurez-vous que le dossier de stockage existe.
// Si ce n'est pas le cas, essayez de le créer.
if (!is_dir($dossierStockage)) {
    mkdir($dossierStockage, 0755, true);
}

$message = '';

// --- PARTIE TRAITEMENT PHP ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Récupérer les données du formulaire
    $nomFichier = trim($_POST['nom_fichier'] ?? '');
    $contenu = $_POST['contenu_fichier'] ?? '';

    // 2. Validation de base
    if (empty($nomFichier) || empty($contenu)) {
        $message = '<div class="erreur">Erreur : Veuillez remplir tous les champs.</div>';
    } elseif (!preg_match('/^[a-zA-Z0-9_\-]+\.[a-zA-Z0-9]+$/', $nomFichier)) {
        // Validation simple du format du nom de fichier (ex: fichier.txt, mon_script.js)
        $message = '<div class="erreur">Erreur : Le format du nom de fichier est invalide.</div>';
    } else {
        // 3. Chemin complet du fichier
        $cheminComplet = $dossierStockage . $nomFichier;

        // 4. Écrire le contenu dans le fichier
        // file_put_contents est une fonction simple pour écrire dans un fichier.
        if (file_put_contents($cheminComplet, $contenu) !== false) {
            $message = '<div class="succes">Fichier <strong>' . htmlspecialchars($nomFichier) . '</strong> créé et sauvegardé avec succès dans le dossier : <code>' . htmlspecialchars($dossierStockage) . '</code></div>';
        } else {
            $message = '<div class="erreur">Erreur : Impossible d\'écrire le fichier. Vérifiez les permissions du dossier.</div>';
        }
    }
}
// --- FIN PARTIE TRAITEMENT PHP ---
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créateur de Fichiers en PHP</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 8px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input[type="text"], textarea { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        textarea { height: 150px; }
        button { background-color: #4CAF50; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; margin-top: 20px; }
        .succes { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .erreur { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
    </style>
</head>
<body>

    <h1>📝 Créer et Sauvegarder un Fichier</h1>

    <?php echo $message; ?>

    <form method="POST" action="index.php">
        <label for="nom_fichier">Nom du fichier (ex: script.js ou style.css) :</label>
        <input type="text" id="nom_fichier" name="nom_fichier" required>

        <label for="contenu_fichier">Contenu du fichier (le code) :</label>
        <textarea id="contenu_fichier" name="contenu_fichier" required></textarea>

        <button type="submit">Créer et Enregistrer le Fichier</button>
    </form>

</body>
</html>
