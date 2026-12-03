<?
include("link.php");
$result = mysqli_query($link, "SELECT * FROM workers");
for ($workers = []; $row = mysqli_fetch_assoc($result); $workers[] = $row);
  var_export($workers);
var_export($_POST);
$email = $_POST['email'];
$password = $_POST['password'];
for ($i=0; $i < count($workers); $i++) { 
    if ($email == $workers[$i]['email'] and $password == $workers[$i]['password']) {
        $id_profile = $workers[$i]['id'];
        echo 'да';
        setcookie('id_profile', $id_profile, time()+7200, "/");
        header('Location:../pages/profile.php');
    }
}
?>