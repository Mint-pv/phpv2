<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>ใบงานที่ 3</title>
</head>
<body>

<h3>ผลลัพท์</h3>

<?php
    $a = 3;
    $b = 4;
    $sum = $a + $b;

    echo "ค่าของ \$a คือ " . $a;
    echo "<br>";
    echo "ค่าของ \$b คือ " . $b;
    echo "<br>";
    echo "ผลรวมของ \$a และ \$b คือ " . $sum;
?>

<h3>ผลลัพท์</h3>

<?php
    $A = "B";
    $$A = 20.5;

    echo "\$A=" . $A;
    echo "<br>";
    echo "\$\$A=" . $$A;
    echo "<br>";
    echo "\$B=" . $B;
?>

</body>
</html>