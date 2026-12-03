<?
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <form action="../assets/scripts/autorization_script.php" method="POST">
        <h1>Авторизация</h1>
        <input type="email" name="email" placeholder="Email">
        <input type="password" name="password" placeholder="Password">
        <input type="submit" value="Войти">
        <a href="add_profile.php">Зарегистрироваться</a>
    </form>
    <?
    if (isset($_SESSION['error']) and $_SESSION['error'] != '') {
       echo $_SESSION['error'];
        unset($_SESSION['error']);
    }
    ?>
 </body>
</html>