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
    <p>
        <?php
        if (!empty($_SESSION["id"])) {
            $request_user = $bdd->prepare('SELECT nom FROM user WHERE id = ' . $_SESSION['id']);
            $request_user->execute([]);
            while ($data_user = $request_user->fetch()) {
                echo 'bienvenu ' . $data_user['nom'];
            }
        }
        ?>
    </p>
    <a href="destroy.php">déconnexion</a>
    <?php
    $request = $bdd->prepare('SELECT * FROM user');
    $request->execute([]);

    $request_film = $bdd->prepare('SELECT * FROM film ORDER BY id DESC LIMIT 3');
    $request_film->execute([]);

    while ($data_film = $request_film->fetch()) {
        echo '<p>' . $data_film['titre'] . ' ' . $data_film['realisateur'] . ' ' . $data_film['genre'] . ' ' . $data_film['duree'] . '</p>';
        if (!empty($data_film['affiche'])) {
            echo '<img src="' . $data_film['affiche'] . '" alt="' . $data_film['titre'] . '">';

        }
        if (!empty($_SESSION)) {
            if ($_SESSION['id'] == $data_film['user_id']) {
                echo '<a href="edit_film.php?user_id=' . $_SESSION['id'] . '&id=' . $data_film['id'] . '">Modifier </a>';
                echo '<a href="delete_film.php?user_id=' . $_SESSION['id'] . '&id=' . $data_film['id'] . '">Suppprimer </a>';
            }
        }

        echo '<a href="voirplus.php?id=' . $data_film['id'] . '">Voir plus </a>';
    }
    ?>
    <a href="list_film.php">afficher tout les film</a>
</body>

</html>