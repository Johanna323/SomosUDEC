<!DOCTYPE html>
<html lang="en">
    <?php 
        if(isset($_GET['reg'])){
            if($_GET['reg'] == '0'){
                echo '<script language="javascript">';
                echo 'alert("Username Found! Choose another username.")';
                echo '</script>';
            }
        }
    ?>
    <head>
        <meta charset="UTF-8">
        <title>Edit Profile | Instaclone</title>
        <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
        <link rel="shortcut icon" href="images/UDEC_LOGO.ico" type="image/x-icon">
        <link href="css/style.css" rel="stylesheet">
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    </head>
    <body>
        <nav class="navigation">
            <a href="index.php">
                <img 
                    src="images/NavSomoUDeclogo.png"
                    alt="logo"
                    title="logo"
                    class="navigation__logo"
                />
            </a>
        </nav>
        <main class="edit-profile">
            <section class="profile-form">
                <header class="profile-form__header">
                <img 
                    src="images/NavSomoUDeclogo.png"
                    alt="logo"
                    title="logo"
                    class="navigation__logo"
                />
                </header>
                <form action="create_account.php" class="edit-profile__form" method="post" enctype="multipart/form-data">
                    <div class="edit-profile__form-row">
                        <label for="username" class="edit-profile__label">
                            Nombre de usuario
                        </label>
                        <input 
                            type="text"
                            id="username"
                            name = "username"
                            class="edit-profile__input"
                            required
                        />
                    </div>
                    <div class="edit-profile__form-row">
                        <label for="profilename" class="edit-profile__label">
                            Nombre Perfil
                        </label>
                        <input 
                            type="text"
                            name="profilename"
                            class="edit-profile__input"
                            id="phone-number"
                            required
                        />
                    </div>
                    <div class="edit-profile__form-row">
                        <label for="password" class="edit-profile__label">
                            Contraseña
                        </label>
                        <input
                            type="password"
                            id="password"
                            name = "password"
                            class="edit-profile__input"
                            required 
                            title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" 
                        />
                    </div>
                    <div class="edit-profile__form-row">
                        <label for="bio" class="edit-profile__label">
                            Descripcion
                        </label>
                        <textarea id="bio" name ="bio" class="edit-profile__textarea"></textarea>
                    </div>
                    <div class="edit-profile__form-row">
                        <label for="email" class="edit-profile__label">
                            Email
                        </label>
                        <input 
                            type="email"
                            class="edit-profile__input"
                            id="email"
                            name ="email"
                            required
                        />
                    </div>
                    <div class="edit-profile__form-row">
                        <label for="image" class="edit-profile__label">
                            Foto de perfil
                        </label>
                         <input type="file" name="image" id="image" />  
                     </div>
                    <div class="edit-profile__form-row">
                        <label class="edit-profile__label"></label>
                        <input type="submit" id="register" name="register" value="Registrar">
                    </div>
                </form>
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
        <script
  src="https://code.jquery.com/jquery-3.2.1.min.js"
  integrity="sha256-hwg4gsxgFZhOsEEamdOYGBf13FyQuiTwlAQgxVSNgt4="
  crossorigin="anonymous"></script>
        <script src="js/app.js"></script>
        <script src="js/loadpic.js"></script>
    </body>
</html>