<?php

function validerVelo($data) {
    $erreurs = [];

    if (mb_strlen($data['modele']) < 2 || mb_strlen($data['modele']) > 40) {
        $erreurs[] = 'Invalid modele';
    }

    if (!preg_match('/^VEL-[0-9]{3}$/', $data['reference'])) {
        $erreurs[] = 'Invalid reference';
    }

    if (filter_var($data['prix_jour'], FILTER_VALIDATE_INT, [
        'options' => [
            'min_range' => 1000,
            'max_range' => 50000
        ]
    ]) === false) {
        $erreurs[] = 'Invalid prix';
    }

    return $erreurs;
}

$modele = "";
$reference = "";
$prix_jour = "";
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $modele = $_POST['modele'];
    $reference = $_POST['reference'];
    $prix_jour = $_POST['prix_jour'];

    $erreurs = validerVelo($_POST);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Velo</title>
</head>
<body>

    <?php

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (count($erreurs) > 0) {
            echo "<ul>";

            foreach ($erreurs as $erreur) {
                echo "<li>$erreur</li>";
            }

            echo "</ul>";
        } else {
            echo "Valid bike";
        }
    }

    ?>

    <form method="post" action="">

        <input type="text" name="modele"
               value="<?= htmlspecialchars($modele) ?>">

        <input type="text" name="reference"
               value="<?= htmlspecialchars($reference) ?>">

        <input type="text" name="prix_jour"
               value="<?= htmlspecialchars($prix_jour) ?>">

        <button type="submit">Submit</button>

    </form>

</body>
</html>