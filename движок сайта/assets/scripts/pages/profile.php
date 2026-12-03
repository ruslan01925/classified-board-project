<?
   include("../scripts/link.php");
   $id = $_COOKIE['id_profile'];
   $result = mysqli_query($link, "SELECT * FROM workers WHERE id=$id");
  for ($arr_profile = []; $row = mysqli_fetch_assoc($result); $arr_profile[] = $row);
    echo $arr_profile[0]['name'].'<br>';
    echo $arr_profile[0]['phone'].'<br>';
    echo $arr_profile[0]['email'].'<br>';
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <a href="../scripts/exit_script.php">Выйти</a>
</body>
</html>