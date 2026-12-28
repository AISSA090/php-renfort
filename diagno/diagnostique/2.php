<?php 
 function format_numbre($numbre) {
  $mad = $numbre/100;
  return number_format($mad,2,".","");
 }
?>