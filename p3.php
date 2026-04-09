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
 
 
echo "<table border = '1'>";
echo "<tr>";
echo "<td>Pierwsze auto: $s1</th>";
echo "<td>Drugie auto: $s2</th>";
echo "<td>Trzecie auto: $s3</th>";
echo "<td>Czwarte auto: $s4</th>";
echo "</tr>";
echo "</table>";

 ?>
 
</body>
</html>