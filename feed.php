<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Feed | Instaclone</title>
        <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
        <link rel="shortcut icon" href="images/UDEC_LOGO.ico" type="image/x-icon">
        <link href="css/style.css" rel="stylesheet">
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    </head> 
    <body>
    <?php
        include_once 'connect.php';
        $us = $_GET['username'];
    ?>

        <nav class="navigation">
            <a href="feed.php?username=<?php echo $us?>">
                <img 
                    src="images/NavSomoUDeclogo.png"
                    alt="logo"
                    title="logo"
                    class="navigation__logo"
                />
            </a>
            <form action="explore.php?curr=<?php echo $us?>&for=_&get=search" class="navigation__search-container" method="post">
                <div class="navigation__search-container">
                    <i class="fa fa-search"></i>
                    <input type="text" name="search_for" placeholder="Buscar">
                    <input type="submit" id="search" name="search" value="Ir">
                </div>
            </form>
            <div class="navigation__icons">
                <a href="explore.php?curr=<?php echo $us ?>" class="navigation__link">
                     <i class="fa fa-compass"></i>
                </a>
                <a href="post.php?username=<?php echo $us?>" class="navigation__link">
                    <img
                        class=" "
                            src= <?php echo "images/plus.svg"?>
                            style="width:17px; height:17px"
                        />
                </a>
                <a href="profile.php?curr_us=<?php echo $us ?>&profile_for=<?php echo $us ?>" class="navigation__link">
                    <i class="fa fa-user-o"></i>
                </a>
            </div>
        </nav>
        <main class="feed">
            <?php

                $result = mysqli_query($conn, "SELECT 
                                                    followings.following                AS follower,
                                                    (
                                                        SELECT users.profile_picture
                                                        FROM users
                                                        WHERE username = followings.following
                                                    )                                   AS following_dp,
                                                    posts.post_id                       AS post_id,
                                                    posts.photo                         AS photo, 
                                                    likes,
                                                    (
                                                        SELECT 1
                                                        FROM likes
                                                        WHERE likes.post_id = posts.post_id
                                                                AND
                                                              likes.likername = followings.username
                                                    )                                   AS is_liked,
                                                    comments,
                                                    datediff(now(), posts.time_stamp)   AS time_stamp
                                                    
                                                from followings
                                                join posts
                                                on posts.post_id =  (
                                                                        SELECT posts.post_id
                                                                        FROM posts
                                                                        WHERE posts.username = followings.following
                                                                        ORDER BY posts.time_stamp DESC
                                                                        LIMIT 1
                                                                    )
                                                where followings.username = '$us'
                                                group by followings.following; "
                                        );

                while($row = mysqli_fetch_array($result)){
                    $follower       = $row['follower'];
                    $following_dp   = $row['following_dp'];
                    $post_id        = $row['post_id'];
                    $photo          = $row['photo'];
                    $likes          = $row['likes'];
                    $is_liked       = $row['is_liked'];
                    $comments_count = $row['comments'];
                    $created_at     = $row['time_stamp'];

            ?>
            <section class="photo">
                <header class="photo__header">
                    <div class="photo__header-column">
                        <img
                            class="photo__avatar"
                            src= <?php 
                                    if($following_dp == null)
                                        echo "images/avatar.svg";
                                    else
                                        echo $following_dp;
                                 ?>
                            style="width:30px;height:30px"
                        />
                    </div>
                    <div class="photo__header-column">
                        <a href = "profile.php?curr_us=<?php echo $us?>&profile_for=<?php echo $follower?>">
                            <?php echo $follower?>
                            <img height = "13" width = "13"src = "images\verified.png" />
                        </a>
                    </div>
                </header>
                <div class="photo__file-container">
                    <a href="image-detail.php?post_id=<?php echo $post_id?>&curr_us=<?php echo $us ?>"> <img class="photo__file" src=<?php echo $photo?> ></a>
                </div>
                <div class="photo__info">
                    <div class="photo__icons">
                        <span class="photo__icon">
                             
                        <a href="like.php?is_liked=<?php echo $is_liked ?>&post_id=<?php echo $post_id ?>&username=<?php echo $us ?>">
                            <?php 
                                if($is_liked == 1)
                                    echo "<i class = \"fa heart fa-lg heart-red fa-heart\"></i>";
                                else
                                    echo "<i class = \"fa fa-heart-o heart fa-lg\"></i>";
                             ?>
                        </a> 
                        
                        <a href="image-detail.php?post_id=<?php echo $post_id?>&curr_us=<?php echo $us ?>"> 
                            <i class="fa fa-comment-o fa-lg"></i>
                        </a>
                    </div>
                    <span class="photo__likes"><?php echo $likes ?> Me gusta</span>
                    <ul class="photo__comments">

                    <?php
                        $result2 = mysqli_query($conn, "SELECT 
                                                            comments.commentername AS 'commenter_name', 
                                                            comments.comment_text  AS 'comment_text'
                                                        FROM comments
                                                        WHERE post_id = $post_id
                                                        ORDER BY time_stamp DESC
                                                        LIMIT 2"
                                                );
                        
                        while($row2 = mysqli_fetch_array($result2)){
                            $commenter_name = $row2['commenter_name'];
                            $comment_text   = $row2['comment_text'];
                    ?>
                        <li class="photo__comment">
                            <span class="photo__comment-author"><?php echo $commenter_name ?></span><?php echo $comment_text ?>
                        </li>
                    <?php
                        }
                    ?>    

                    <a href="image-detail.php?post_id=<?php echo $post_id?>&curr_us=<?php echo $us ?>"> 
                        <li class="photo__comment">
                            <span class="photo__comment-author">
                            <?php 
                                if($comments_count != 0 && $comments_count != 1)
                                    echo $comments_count-2; 
                                else if($comments_count == 1 || $comments_count == 0)
                                    echo "No";
                                else
                                    echo $comments_count;
                            ?> 
                            mas comentarios...</span>
                        </li>
                    </a>

                    </ul>
                    <span class="photo__time-ago"><?php echo $created_at ?> Dias</span>
                        <div class="photo__add-comment-container">
                        <form action="comment.php?post_id=<?php echo $post_id ?>&username=<?php echo $us ?>&return_to=feed" method="POST">
                            <textarea name = "comment" placeholder="Agregar comentario..." class="photo__add-comment"></textarea>
                            <input type = "submit" class="fa fa-ellipsis-h"></input>
                        </form>
                        </div>
                </div>
            </section>
            <?php
                }
            ?>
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
        <script
  src="https://code.jquery.com/jquery-3.2.1.min.js"
  integrity="sha256-hwg4gsxgFZhOsEEamdOYGBf13FyQuiTwlAQgxVSNgt4="
  crossorigin="anonymous"></script>
        <script src="js/app.js"></script>
    </body>
</html>