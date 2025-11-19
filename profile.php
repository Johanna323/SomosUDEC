<!DOCTYPE html>
<?php
    $curr_us = $_GET['curr_us'];
    $us = $_GET['profile_for'];
?>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Profile | Instaclone</title>
        <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
        <link rel="shortcut icon" href="images/UDEC_LOGO.ico" type="image/x-icon">
        <link href="css/style.css" rel="stylesheet">
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    </head>
    <body>
        <nav class="navigation">
            <a href="feed.php?username=<?php echo $curr_us?>">
                <img 
                    src="images/NavSomoUDeclogo.png"
                    alt="logo"
                    title="logo"
                    class="navigation__logo"
                />
            </a>
            <div class="navigation__icons">
                <a href="explore.php?curr=<?php echo $us ?>" class="navigation__link">
                     <i class="fa fa-compass"></i>
                </a>
                <a href="#" class="navigation__link">
                    <i class="fa fa-heart-o"></i>
                </a>
                <a href="profile.php?username=<?php echo $us ?>" class="navigation__link">
                    <i class="fa fa-user-o"></i>
                </a>
            </div>
        </nav>
        <main class="profile-container">
        <?php
            include_once 'connect.php';

            $result = mysqli_query($conn,  "SELECT
                                                (
                                                    SELECT 1 
                                                    FROM followings
                                                    WHERE username = '$curr_us' 
                                                            AND 
                                                          following = '$us'
                                                )                                       
                                                AS is_follower,
                                                profile_name,
                                                profile_picture,
                                                bio, 												
                                                posts,
                                                followings,
                                                followers
                                            from users
                                            where username = '$us' "
                                  );
            $row = mysqli_fetch_array($result);
            
            $is_follower     = $row['is_follower'];
            $profile_name    = $row['profile_name'];
            $profile_picture = $row['profile_picture'];
            $bio             = $row['bio'];
            $posts           = $row['posts'];
            $followers       = $row['followers'];
            $followings      = $row['followings'];
        ?>

            <section class="profile">
                <header class="profile__header">
                    <div class="profile__avatar-container">
                        <img 
                            src=<?php 
                                    if($profile_picture == null)
                                        echo "images/avatar.svg";
                                    else
                                        echo $profile_picture;
                                ?>
                            class="profile__avatar"
                         />
                    </div>
                    <div class="profile__info">
                        
                        <div class="profile__name">
                            <h1 class="profile__title"><?php echo $us ?>
                                <img src = "images\verified.png" />
                            </h1>
                            <?php 
                                if($curr_us == $us){
                            ?>
                                    <a href="edit-profile.php?username=<?php echo $curr_us?>" class="profile__button u-fat-text">Editar perfil</a>
                                    <i class="fa fa-cog fa-2x" id="cog"></i>
                            <?php
                                } else{
                                    if($is_follower == 1){
                            ?>
                                        <a href="unfollow.php?follower=<?php echo $curr_us?>&unfollowing=<?php echo $us?>&return=profile" class="profile__button u-fat-text">Siguiendo</a>
                        
                            <?php
                                    } else{
                            ?>
                                        <a href="follow.php?follower=<?php echo $curr_us?>&following=<?php echo $us?>&return=profile" class="profile__button u-fat-text">Seguir</a>
                            <?php
                                    }
                                }
                            ?>
                        </div>

                        <ul class="profile__numbers">
                            <li class="profile__posts">
                                <span class="profile__number u-fat-text"><?php echo $posts ?></span> Publicaciones
                            </li>
                            <li class="profile__followers">
                                <a href="explore.php?curr=<?php echo $curr_us?>&for=<?php echo $us?>&get=followers" class="profile__number u-fat-text">
                                    <?php echo $followers ?> Seguidores
                                </a>
                            </li>
                            <li class="profile__following">
                                <a href="explore.php?curr=<?php echo $curr_us?>&for=<?php echo $us?>&get=followings" class="profile__number u-fat-text">
                                    <?php echo $followings ?> Siguiendo
                                </a>
                            </li>
                        </ul>
                        <div class="profile__bio">
                            <span class="profile__full-name u-fat-text"><?php echo $profile_name ?></span>
                            <?php echo "<br>" ?>
                            <p class="profile__full-bio"><?php echo $bio ?></p>
                        </div>
                    </div>
                </header>
                
                <div class="profile__pictures">
        
                <?php
                    include_once 'connect.php';
                    $result = mysqli_query($conn, "SELECT 
                                                        post_id,
                                                        photo,
                                                        likes,
                                                        comments,
                                                        datediff(now(), time_stamp) AS created_at
                                                    FROM posts
                                                    WHERE username = '$us'
                                                    ORDER BY time_stamp DESC; "
                                           );

                    while($row = mysqli_fetch_array($result)){

                        $post_id         =  $row['post_id'];
                        $photo           =  $row['photo'];
                        $likes           =  $row['likes'];
                        $comments        =  $row['comments'];
                        $created_at      =  $row['created_at'];
                
                ?>

                    <a href="image-detail.php?post_id=<?php echo $post_id ?>&curr_us=<?php echo $curr_us?>" class="profile-picture">
                        <img
                            height = "300"
                            width = "300"
                            src="<?php echo $photo ?>"
                            class="profile-picture__picture"
                        />
                        <div class="profile-picture__overlay">
                            <span class="profile-picture__number">
                                <i class="fa fa-heart"></i> <?php echo $likes?>
                            </span>
                            <span class="profile-picture__number">
                                <i class="fa fa-comment"></i> <?php echo $comments?>
                            </span>
                        </div>
                    </a>
                
                <?php
                    }
                ?>
                </div>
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
        <div class="popUp">
            <i class="fa fa-times fa-2x" id="closePopUp"></i>
            <div class="popUp__container">
                <div class="popUp__buttons">
                    <a href="index.php" class="popUp__button">Cerrar sesion</a>
                    <a href="#" class="popUp__button" id="cancelPopUp">Cancelar</a>
                </div>
            </div>
        </div>
        <script
  src="https://code.jquery.com/jquery-3.2.1.min.js"
  integrity="sha256-hwg4gsxgFZhOsEEamdOYGBf13FyQuiTwlAQgxVSNgt4="
  crossorigin="anonymous"></script>
        <script src="js/app.js"></script>
    </body>
</html>