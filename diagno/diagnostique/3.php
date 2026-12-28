<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
       nom : <input type="text" aria-label="entrer votre nom" name="nom">
        <button type="submit"> submit</button>
    
    </form>
        <?php 
        
         if ( $_SERVER["REQUEST_METHOD"] == "POST"){
         $nom=htmlspecialchars($_POST["nom"]);
            if (empty($nom)){
                echo "empty";
            } else {
                
                echo "hello ".$nom;
            }
         }
        ?>
</body>
</html>