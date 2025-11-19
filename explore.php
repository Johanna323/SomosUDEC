<?php
include_once 'connect.php';

// ================================
//  VALIDAR PARÁMETROS
// ================================
$curr_us = $_GET['curr'] ?? null;
$for_us  = $_GET['for']  ?? null;
$get     = $_GET['get']  ?? 'search';

// Si no envían curr, algo está mal → evitar crash
if (!$curr_us){
    die("Error: falta el parámetro 'curr'.");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Explore | Instaclone</title>
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="images/UDEC_LOGO.ico" type="image/x-icon">
    <link href="css/style.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<nav class="navigation">
    <a href="feed.php?username=<?php echo $curr_us ?>">
        <img src="images/NavSomoUDeclogo.png" alt="logo" class="navigation__logo"/>
    </a>
    <div class="navigation__icons">
        <a href="explore.php?curr=<?php echo $curr_us ?>&get=search&for=" class="navigation__link">
            <i class="fa fa-compass"></i>
        </a>
        <a href="#" class="navigation__link">
            <i class="fa fa-heart-o"></i>
        </a>
        <a href="profile.php?curr_us=<?php echo $curr_us ?>&profile_for=<?php echo $curr_us ?>" class="navigation__link">
            <i class="fa fa-user-o"></i>
        </a>
    </div>
</nav>

<main class="explore">
<section class="people">
<ul class="people__list">

<?php

// ==============================================
//   SECCIÓN SQL SEGÚN EL MODO
// ==============================================

$result = null;

if ($get === "followings") {

    if (!$for_us) die("Error: falta 'for' para seguir esta vista");

    $sql = "
        SELECT
            followings.following AS usernamee,
            users.profile_name AS profile_name,
            users.profile_picture AS profile_picture,
            (
                SELECT 1 
                FROM followings 
                WHERE followings.username = '$curr_us'
                  AND followings.following = followings.following
            ) AS isFollowing
        FROM followings
        JOIN users ON users.username = followings.following
        WHERE followings.username = '$for_us'
    ";

    $result = mysqli_query($conn, $sql);

}

else if ($get === "followers") {

    if (!$for_us) die("Error: falta 'for' para seguidores");

    $sql = "
        SELECT
            followings.username AS usernamee,
            users.profile_name AS profile_name,
            users.profile_picture AS profile_picture,
            (
                SELECT 1 
                FROM followings 
                WHERE followings.username = '$curr_us'
                  AND followings.following = followings.username
            ) AS isFollowing
        FROM followings
        JOIN users ON users.username = followings.username
        WHERE followings.following = '$for_us'
    ";

    $result = mysqli_query($conn, $sql);

}

else if ($get === "search") {

    $for_us = $_POST['search_for'] ?? ($_GET['for'] ?? '');

    $sql = "
        SELECT
            users.username AS usernamee,
            users.profile_name AS profile_name,
            users.profile_picture AS profile_picture,
            (
                SELECT 1
                FROM followings
                WHERE followings.username = '$curr_us'
                  AND followings.following = users.username
            ) AS isFollowing
        FROM users
        WHERE users.username LIKE '%$for_us%'
           OR users.profile_name LIKE '%$for_us%'
    ";

    $result = mysqli_query($conn, $sql);

}
else {
    echo "<p style='padding:20px;'>Usa un modo válido (?get=followers, followings, search)</p>";
    exit;
}


// ===========================================
//  VERIFICAR QUERY
// ===========================================
if (!$result) {
    echo "<p>Error SQL: " . mysqli_error($conn) . "</p>";
    exit;
}


// ===========================================
//  MOSTRAR USUARIOS
// ===========================================

while ($row = mysqli_fetch_assoc($result)) {

    $usernamee       = $row['usernamee'];
    $profile_name    = $row['profile_name'];
    $profile_picture = $row['profile_picture'];
    $isFollowing     = $row['isFollowing'];

?>
    <li class="people__person">
        <a href="profile.php?curr_us=<?php echo $curr_us ?>&profile_for=<?php echo $usernamee ?>">
            <div class="photo__header">
                <div class="people__avatar-container">
                    <img
                        src="<?php echo ($profile_picture ? $profile_picture : 'images/avatar.svg'); ?>"
                        class="people__avatar"
                    />
                </div>

                <div class="people__info">
                    <span class="people__username">
                        <?php echo $usernamee ?>
                    </span>
                    <span class="people__full-name">
                        <?php echo $profile_name ?>
                    </span>
                </div>
            </div>
        </a>

        <div class="people__column">
        <?php if ($curr_us !== $usernamee): ?>
            <?php if ($isFollowing == 1): ?>
                <a href="unfollow.php?follower=<?php echo $curr_us ?>&unfollowing=<?php echo $usernamee ?>&for=<?php echo $for_us ?>&get=<?php echo $get ?>&return=explore">Siguiendo</a>
            <?php else: ?>
                <a href="follow.php?follower=<?php echo $curr_us ?>&following=<?php echo $usernamee ?>&for=<?php echo $for_us ?>&get=<?php echo $get ?>&return=explore">Seguir</a>
            <?php endif; ?>
        <?php endif; ?>
        </div>
    </li>
<?php
}
?>

</ul>
</section>
</main>

<footer class="footer">
            <nav class="footer__nav">
                <ul class="footer__list">
                    <li class="footer__list-item"><a href="#" class="footer__link">Sobre nosotros</a></li>
                    <li class="footer__list-item"><a href="#" class="footer__link">Sopoprte</a></li>
                    <li class="footer__list-item"><a href="#" class="footer__link">blog</a></li>
                    <li class="footer__list-item"><a href="#" class="footer__link">privacidad</a></li>
                    <li class="footer__list-item"><a href="#" class="footer__link">Terminos y condiciones</a></li>
                    <li class="footer__list-item"><a href="#" class="footer__link">Directorio</a></li>
                    <li class="footer__list-item"><a href="#" class="footer__link">Idioma</a></li>
            </nav>
            <span class="footer__copyright">© 2025 Universidad de Cundinamarca</span>
</footer>

<script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
<script src="js/app.js"></script>

</body>
</html>