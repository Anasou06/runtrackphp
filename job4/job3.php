<?php
ini_set("display_errors", 1);
$name = "document";

// if(!empty($_POST)){
//    var_dump($_POST);
// }


// if (isset($_POST["submit"])){
//       var_dump($_POST);

//      echo ($_POST["mdp"]) . " <br>";
//         echo ($_POST["nom"] . " <br>");
// }

// if(isset($_POST["mdp"]) && isset($_POST["nom"])){
//     foreach ($_POST as $key => $value) {
//         echo $key . " ". $value ;
//     }
// }

// if(!empty($_POST["mdp"]) && !empty($_POST["nom"])){
//     foreach ($_POST as $key => $value) {
//         echo $key . " ". $value ;
//     }
// }


// post


if (isset($_POST["submit"])){
      var_dump($_POST);

     echo ($_POST["mdp"]) . " <br>";
        echo ($_POST["nom"] . " <br>");
}

/* 
if (isset($_POST["submit"])){
      var_dump($_POST);

     echo ($_POST["mdp"]) . " <br>";
        echo ($_POST["nom"] . " <br>");
}

if(isset($_POST["mdp"]) && isset($_POST["nom"])){
    foreach ($_POST as $key => $value) {
        echo $key . " ". $value ;
    }
}

if(!empty($_POST["mdp"]) && !empty($_POST["nom"])){
    foreach ($_POST as $key => $value) {
        echo $key . " ". $value ;
    }
} */
    
echo count($_POST);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $name ?></title>
</head>
<body>
   <form action="" method="post">
    <input type="text" name="nom" placeholder="nom">
    <input type="password" name="mdp" placeholder="password">
    <input type="submit" name ="submit" value="envoyez">
   </form>

  <!--   <form action="" method="$_POST">
    <input type="text" name="nom" placeholder="nom">
    <input type="password" name="mdp" placeholder="password">
    <input type="submit" value="envoyez"> -->
   </form>
</body>
</html>