<?php

$nom = $matricule = $mot_de_passe = '';
$erreurs = [];
$succes = false;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    
    $nom       = trim($_POST['nom'] ?? '');
    $matricule = trim($_POST['matricule'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? ''; 

    
    if (empty($nom))       $erreurs['nom'] = "Le nom est obligatoire.";
    if (empty($matricule)) $erreurs['matricule'] = "Le matricule est obligatoire.";

    
    if (empty($mot_de_passe)) {
        $erreurs['mot_de_passe'] = "Le mot de passe est obligatoire.";
    } elseif (strlen($mot_de_passe) < 8) {
        $erreurs['mot_de_passe'] = "Le mot de passe doit contenir au moins 8 caractères.";
    }

    
    if (empty($erreurs)) {
        $dsn = 'mysql:host=localhost;dbname=school;charset=utf8';
        $user = 'root';
        $password = ''; 

        try {
            $pdo = new PDO($dsn, $user, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            
            $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

            $sql = "INSERT INTO ecole (nom, matricule, mot_de_passe) VALUES (:nom, :matricule, :mot_de_passe)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nom' => $nom,
                ':matricule' => $matricule,
                ':mot_de_passe' => $hash
            ]);

            $succes = true;
            
            header('Location: inscriptionecole.php?success=1');
            exit;

        } catch (PDOException $e) {
            $erreurs['base'] = "Erreur technique, réessayez plus tard.";

        }
    }

    $mot_de_passe = '';
}

if (isset($_GET['success']) && $_GET['success'] == 1) {
    $succes = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Inscription école</title>
    <style>
        .erreur { color: red; font-size: 0.9em; }
        .succes { color: green; font-weight: bold; }
        div { margin-bottom: 10px; }
    </style>
</head>
<body>

<?php if ($succes): ?>
    <p class="succes">✅ Inscription réussie ! Vos données ont été enregistrées.</p>
<?php else: ?>

    <form method="post">
        <div>
            <label>Nom :</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($nom) ?>">
            <?php if (isset($erreurs['nom'])): ?>
                <span class="erreur"><?= $erreurs['nom'] ?></span>
            <?php endif; ?>
        </div>

        <div>
            <label>Matricule :</label>
            <input type="text" name="matricule" value="<?= htmlspecialchars($matricule) ?>">
            <?php if (isset($erreurs['matricule'])): ?>
                <span class="erreur"><?= $erreurs['matricule'] ?></span>
            <?php endif; ?>
        </div>

        <div>
            <label>Mot de passe :</label>
            
            <input type="password" name="mot_de_passe">
            <?php if (isset($erreurs['mot_de_passe'])): ?>
                <span class="erreur"><?= $erreurs['mot_de_passe'] ?></span>
            <?php endif; ?>
        </div>

        <button type="submit">S'inscrire</button>
    </form>

    <?php if (isset($erreurs['base'])): ?>
        <p class="erreur"><?= $erreurs['base'] ?></p>
    <?php endif; ?>

<?php endif; ?>

</body>
</html>