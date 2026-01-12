<?php
function calcul($n1, $n2, $n3) {
    if ($n2=="-"){
        return $n1-$n3;
    }
    elseif ($n2=="+"){
        return $n1+$n3;
    }
     if ($n2=="/"){
        return $n1/$n3;
    }
     if ($n2=="*"){
        return $n1*$n3;
    }
     if ($n2=="%"){
        return $n1%$n3;
    }
}
echo calcul(2, "-", 1)."<br>";
echo calcul(3, "*", 3);

?>