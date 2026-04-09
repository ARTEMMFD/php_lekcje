<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $s1 = "Mercedes";
    $s2 = "BMW";
    $s3 = "KIA";
    $s4 = "Opel";
 
    $m1 = "Benz";
    $m2 = "M4";
    $m3 = "Stonic";
    $m4 = "Astra";
 
   
echo  "<table style = 'border: 2px solid black '>";
echo  "<tr><th>Marka</th><th>Model</th></tr>";
echo  "<tr><td style = 'border: 2px solid black'>$s1</td><td style = 'border: 2px solid black'>$m1</td></tr>";
echo  "<tr><td style = 'border: 2px solid black'>$s2</td><td style = 'border: 2px solid black'>$m2</td></tr>";
echo  "<tr><td style = 'border: 2px solid black'>$s3</td><td style = 'border: 2px solid black'>$m3</td></tr>";
echo  "<tr><td style = 'border: 2px solid black'>$s4</td><td style = 'border: 2px solid black'>$m4</td></tr>";
echo "</table>";
    ?>
</body>
</html>