<?php
include("../assets/modules/link.php");
$id = $_GET['id'];
$result = mysqli_query($link, "SELECT * FROM profiles WHERE id = $id");
  for ($profiles = []; $row = mysqli_fetch_assoc($result); $profiles[] = $row);
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Редактирование профиля</h1>
    <form action="../assets/scripts/edit_profile_script.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $profiles[0]['id']; ?>">
        <input type="text" name="weight" value="<?php echo $profiles[0]['weight']; ?>" placeholder="Вес">
        <input type="text" name="talia" value="<?php echo $profiles[0]['talia']; ?>" placeholder="Талия">
        <input type="text" name="bedro" value="<?php echo $profiles[0]['bedro']; ?>" placeholder="Бедра">
        <input type="text" name="taz" value="<?php echo $profiles[0]['taz']; ?>" placeholder="Таз">
        <input type="submit" value="Сохранить">
    </form>
</body>
</html>