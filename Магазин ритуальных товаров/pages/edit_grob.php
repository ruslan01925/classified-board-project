<?php
include("../modules/link.php");
$id = $_GET['id'];
$result = mysqli_query($link, "SELECT * FROM grobs WHERE id = $id");
  for ($grob = []; $row = mysqli_fetch_assoc($result); $grob[] = $row);
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Редактирование товара</h1>
    <form action="../scripts/edit_grob_script.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $grob[0]['id']; ?>">
        <input type="text" name="name" value="<?php echo $grob[0]['name']; ?>" placeholder="Название">
        <input type="text" name="description" value="<?php echo $grob[0]['description']; ?>" placeholder="Описание">
        <input type="text" name="price" value="<?php echo $grob[0]['price']; ?>" placeholder="Цена">
        <input type="text" name="material" value="<?php echo $grob[0]['material']; ?>" placeholder="Материал">
        <input type="text" name="size" value="<?php echo $grob[0]['size']; ?>" placeholder="Размер">
        <input type="text" name="images" value="<?php echo $grob[0]['images']; ?>" placeholder="Изображение">
        <input type="submit" value="Сохранить">
    </form>
</body>
</html>     