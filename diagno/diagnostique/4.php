
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
       Price : <input type="text"  name="number">
        <button type="submit"> submit</button>
    
    </form>
        <?php 
        
         if ( $_SERVER["REQUEST_METHOD"] == "POST"){
         $number=trim($_POST["number"]);
         $flag=filter_var($number, FILTER_SANITIZE_NUMBER_INT);
            if (empty($number)){
                echo "empty";
            } else if ($flag!==false && $number>=1000 && $number<= 50000){
                echo " accepted ";
            }else  {
                echo "error , try to input a number bettween 1000 and 50000";
            }
         }
        ?>
</body>
</html>