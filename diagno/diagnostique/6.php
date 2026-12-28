<body><?php
$pdo = new PDO("mysql:host=localhost;dbname=velo_nador;charset=utf8", "root", "aissa12458");
$bikes = $pdo->query("SELECT modele, prix_jour FROM velos")->fetchAll(PDO::FETCH_ASSOC);
if ( $_SERVER["REQUEST_METHOD"] == "POST"){
    $velo=$_POST["velo"];
    $reference=$_POST["reference"];
    $prix=$_POST["price"];
    
    $sql="INSERT INTO velos (modele, reference, prix_jour) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$velo, $reference, $prix]);
    header("Location: 5.php");
   exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<form method="POST">
  velo :<input type="text" name="velo">
  reference : <input type="text" name="reference">
  price : <input type="text" name="price">
  <button type="submit">submit</button>

</form>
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