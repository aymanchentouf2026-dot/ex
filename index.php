<?php

echo "<h3 style='color: green;'>Exercice 1 -</h3>";

require __DIR__ . "/functions.php";
var_dump(statutStock(0));
echo "<br>";
var_dump(statutStock(3)); 
echo "<br>";
var_dump(statutStock(8, 10));
 echo "<br>";
var_dump(statutStock(25));

echo "<h3 style='color: green;'>Exercice 2 -</h3>";

var_dump(masquerEmail("ay@gmail.com"));
echo "<br>";
var_dump(masquerEmail("aymanchentouf@gmail.com"));

echo "<h3 style='color: green;'>Exercice 3 -</h3>";
var_dump(creerExtrait("Je m'appelle Ayman Chentouf, je suis étudiant en développement web à Solicode. Je suis actuellement en train de développer mes compétences en HTML, CSS, JavaScript, PHP et MySQL. Je suis passionné par les nouvelles technologies et la création de solutions digitales. J'aime apprendre de nouvelles choses, relever des défis et améliorer mes compétences à travers des projets pratiques. Mon objectif est de devenir un développeur web compétent, de participer à des projets innovants et de continuer à évoluer dans le domaine du développement informatique."));

echo "<h3 style='color: green;'>Exercice 4 -</h3>";

