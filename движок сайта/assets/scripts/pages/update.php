<?
include('../scripts/link.php');
$id = $_POST['id'];
$result = mysqli_query($link, "SELECT * FROM workers WHERE id=$id");
for ($workers = []; $row = mysqli_fetch_assoc($result); $workers[] = $row);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="../scripts/update_script.php" method="POST">
      <input type="text" name="name" value="<? echo $workers[0]['name'] ?>" placeholder="Введите Имя">
      <input type="text" name="age" value="<? echo $workers[0]['age'] ?>" placeholder="Введите возраст">
      <input type="text" name="phone" value="<? echo $workers[0]['phone'] ?>" placeholder="Введите телефон">
      <input type="text" name="salary" value="<? echo $workers[0]['salary'] ?>" placeholder="Введите зарплату">
      <input type="email" name="email" value="<? echo $workers[0]['email'] ?>" placeholder="Введите электронную почту">
      <input type="hidden" name="id" value="<? echo $workers[0]['id']?>">
      <input type="submit"> 

   </form>
</body>
</html>