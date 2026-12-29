<?php
function validate($data) {
    $erreur = [];
    if ( mb_strlen($data['modele'])>=2 || mb_strlen($data['modele']<=40)) {
        $erreur[] = 'invalid modele';
    }
     if (!preg_match('/^VEL-[0-9]{3}$/', $data['reference'])) {
        $erreur[] = 'invalid refernece';
     }
     if(FILTER_var($data['prix'], FILTER_VALIDATE_INT , [
        'options'=>[
            'min_range'=>1000,
            'max_range'=> 50000
        ]
     ])===false) {
        $erreur[] = 'invalid prix';
  }
 return $erreur;
}
?>