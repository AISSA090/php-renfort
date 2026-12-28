<?php
$pdo = new PDO("mysql:host=localhost;dbname=velo_nador;charset=utf8", "root", "aissa12458");

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $price = $_POST["price"];

    $sql = "UPDATE velos SET prix_jour = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$price, $id]);

    header("Location: 5.php");
    exit;
}

$sql = "SELECT prix_jour FROM velos WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$bike = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Bike</title>
</head>
<body>
    <form method="POST">
        price : <input type="text" name="price" value="<?= htmlspecialchars($bike['prix_jour']) ?>">
        <button type="submit">submit</button>
    </form>
</body>
</html>