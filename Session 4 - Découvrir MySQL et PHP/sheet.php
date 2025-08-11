<?php
// Code PHP ici
?>

<?php
// Commencent par $ (ex: $nom).
// Typage dynamique (pas besoin de déclarer le type).
?>

<?php
  echo "Bonjour, " . $prenom . " !"; // Bonjour, Alice !
  print($age); // 25
?>

<?php
  if ($age >= 18) {
    echo "Majeur";
  } else {
    echo "Mineur";
  }
?>

<?php
  for ($i = 0; $i < 5; $i++) {
    echo $i . " "; // 0 1 2 3 4
  }
?>

<?php
    $i = 0;
    while ($i < 3) {
        echo "Hello ";
        $i++;
    }
    // Hello Hello Hello
?>


<?php
    // Tableau Simple : 
    $fruits = array("Pomme", "Banane", "Orange");
    // ou en syntaxe courte :
    $fruits = ["Pomme", "Banane", "Orange"];
    echo $fruits[1]; // Banane
?>

<?php
    // Tableau Associative : 
    $utilisateur = [
        "nom" => "Alice",
        "email" => "alice@exemple.com"
    ];
    echo $utilisateur["email"]; // alice@exemple.com
?>
