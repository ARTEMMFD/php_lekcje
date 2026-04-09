<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<!-- Napisz skrypt php który zawartość zmiennych $s1, $s2, $s3, $s4 które przechowują
 marki samochodów (wypełnij je dowolnymi markami) wyświetla w postaci listy
 wypunktowanej -->
 
 <?php
   $s1 = "Mercedes";
   $s2 = "BMW";
   $s3 = "OPEL";
   $s4 = "KIA";
 
    echo "<ul>";
    echo "<li>Pierwsze auto: $s1</li>";
    echo "<li>Drugie auto: $s2</li>";
    echo "<li>Trzecie auto: $s3</li>";
    echo "<li>Czwarte auto: $s4</li>";
    echo "</ul>";
 
 ?>
 
</body>
</html>