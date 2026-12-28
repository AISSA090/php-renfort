<?php 
$prices=array( 8000, 5000, 15000, 3000, 12000);
$counter= 0;
$sum= 0;
for ($i= 0; $i<count($prices); $i++){
    $sum+= $prices[$i];
     if ($prices[$i]> 7000){
        $counter++;
}

}
echo"prices over 7000 are ".$counter." and the sum is ".$sum;

?>