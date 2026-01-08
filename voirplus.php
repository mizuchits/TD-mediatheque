<?php
session_start();
$bdd = new PDO("mysql:host=localhost;dbname=mediatheque;charset=utf8", "root", "");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
    include("include/header.php");
    ?>
    <?php 
    $request = $bdd->prepare('SELECT * FROM film WHERE id = '.$_GET['id'].'');
    $request->execute([]);

    while ($data = $request->fetch()) {
        echo '<h1>'.$data['titre'].'</h1>';
        if (!empty($data['affiche'])) {
            echo '<img src="'.$data['affiche'].'" alt="'.$data['titre'].'">';
        }
        echo '<p>'.$data['synopsis'].'</p>';
        if ($_SESSION['id'] == $data_film['user_id']) {
        echo'<a href="edit_film.php?user_id='.$data_film['user_id'].'&id='.$data_film['id'].'">Modifier</a>';
        echo'<a href="delete_film.php?user_id='.$data_film['user_id'].'&id='.$data_film['id'].'">Suppprimer</a>';
        }
    }
    ?>
    
</body>
</html>