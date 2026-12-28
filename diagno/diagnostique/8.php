<?php 
$pdo = new PDO("mysql:host=localhost;dbname=velo_nador;charset=utf8", "root", "aissa12458");
$sql = "Select locations.client ,velos.modele , locations.prix_total
From locations 
Join velos ON locations.velo_id  = velos.id";
 $rentals = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1">
        <tr>
            <th>Client</th>
            <th>Model</th>
            <th>Total Price</th>
        </tr>
        <?php foreach ($rentals as $rental): ?>
            <tr>
                <td><?= htmlspecialchars($rental['client']) ?></td>
                <td><?= htmlspecialchars($rental['modele']) ?></td>
                <td><?= htmlspecialchars($rental['prix_total']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>