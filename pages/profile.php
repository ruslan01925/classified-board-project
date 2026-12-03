<?
include('../assets/modules/link.php');
$id = $_COOKIE['id_profile'];
$result = mysqli_query($link, "SELECT * FROM profiles WHERE id=$id") or die(mysqli_error($link));
for ($profiles = []; $row = mysqli_fetch_assoc($result); $profiles[] = $row);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="../assets/scripts/exit_script.php">Выйти</a>
    <a href="../index.php">Главная</a>
    <p><?echo $profiles[0]['nickname']?></p>
    <p><?echo $profiles[0]['phone']?></p>
    <p><?echo $profiles[0]['email']?></p>
</body>
</html>