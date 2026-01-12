<?php
$numbers = [26, 37, 88, 111];

for ($i = 0; $i <= 1337; $i++) {
    if (in_array($i, $numbers)) {
        echo "<br>";
    } else {
        echo $i . "<br>";
    }
}
?>
