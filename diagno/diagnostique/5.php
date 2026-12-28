<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body><?php
$pdo = new PDO("mysql:host=localhost;dbname=velo_nador;charset=utf8", "root", "aissa12458");
$bikes = $pdo->query("SELECT modele, prix_jour FROM velos")->fetchAll(PDO::FETCH_ASSOC);
?>
<table border="1">
    <tr>
        <th>Model</th>
        <th>Price</th>
    </tr>
    <?php foreach ($bikes as $bike): ?>
        <tr>
            <td><?= htmlspecialchars($bike['modele']) ?></td>
            <td><?= htmlspecialchars($bike['prix_jour']/100) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
    
</body>
</html>