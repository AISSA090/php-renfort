<?php
$modele= "";
$reference="";
$prix_jour= "";
if ($_SERVER['REQUEST_METHOD']== 'POST'){
    $modele=$_POST['modele'];
    $reference=$_POST['reference'];
    $prix_jour=$_POST['prix_jour'];
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post" action="">
        <input type="text" name="modele">
        <input type="text" name="reference">
        <input type="text" name="prix_jour">
        <button type="submit">
            Submit
        </button>

    </form>
    <?php if ($_SERVER['REQUEST_METHOD']==='POST'):?>
        <p> <?= htmlspecialchars($modele)?></p>
        <p> <?= htmlspecialchars($reference)?></p>
        <p> <?= htmlspecialchars($prix_jour)?></p>
    <?php endif;?>

    
</body>
</html>