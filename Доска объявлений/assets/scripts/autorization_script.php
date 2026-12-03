<?
session_start();
 include("../modules/link.php");
 $result = mysqli_query($link, "SELECT * FROM profiles");
  for ($profiles = []; $row = mysqli_fetch_assoc($result); $profiles[] = $row);
    var_export($profiles);
    $login = $_POST['login'];
    $password = $_POST['password'];
    $flag = false;
    for ($i=0; $i < count($profiles); $i++) { 
        if ($login == $profiles[$i]['login'] and $password == $profiles[$i]['password']) {
            $id_profile = $profiles[$i]['id'];
            setcookie('id_profile', $id_profile, time()+3600, "/");
            $flag = $id_profile;
            break;
        }
        
    }
    if ($flag) {
        
            header('Location:../../pages/profile.php');
    }
    else {
        $_SESSION['error'] = 'Неверный логин или пароль';
        header('Location:../../pages/autorization.php');
    }
    echo $flag;
?>