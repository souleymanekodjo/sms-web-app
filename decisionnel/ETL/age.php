<?php 
// Calcule l'âge à partir d'une date de naissance jj/mm/aaaa
function age($date) { 
    $anne = date('Y', strtotime($date));

    $age = date('Y') - $anne;  
    
   if (date('md') < date('md', strtotime($date))) { 
       return $age - 1; 
   } 
   return $age; 
} 

echo age('1989-03-13');
?>