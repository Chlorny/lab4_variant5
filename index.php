<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>лабораторна робота 4</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>

<h1>список студентів</h1>

<table>
    <?php
    $file = fopen("data.csv", "r");

    while (($row = fgetcsv($file, 0, ";", '"', "")) !== false) {
        echo "<tr>";

        foreach ($row as $value) {
            echo "<td>" . htmlspecialchars($value) . "</td>";
        }

        echo "</tr>";
    }

    fclose($file);
    ?>
</table>

</body>
</html>