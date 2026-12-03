<?php
session_start();
include("assets/scripts/link.php");
if (isset($_GET['pagin']) and $_GET['pagin'] != '') {
   $pagin = $_GET['pagin'];
} else {
   $pagin = 0;
}
$result = mysqli_query($link, "SELECT * FROM workers LIMIT $pagin,3");
for ($workers = []; $row = mysqli_fetch_assoc($result); $workers[] = $row);
var_export($workers);
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>
</head>

<body>
   <?if (isset($_COOKIE['id_profile']) and $_COOKIE['id_profile'] != 0) {?>
     <a href="assets/pages/profile.php">Войти</a>
   <?}
   else {?>
      <a href="assets/pages/autorization.php">Войти</a>
   <?}?>
   
   <table border="1">
      <tr>
         <th>id</th>
         <th>имя</th>
         <th>возраст</th>
         <th>зарплата</th>
         <th>телефон</th>
         <th>email</th>
      </tr>
      <?
      for ($i = 0; $i < count($workers); $i++) { ?>
         <tr>
            <td><? echo $workers[$i]['id'] ?></td>
            <td><? echo $workers[$i]['name'] ?></td>
            <td><? echo $workers[$i]['age'] ?></td>
            <td><? echo $workers[$i]['salary'] ?></td>
            <td><? echo $workers[$i]['phone'] ?></td>
            <td><? echo $workers[$i]['email'] ?></td>
            <td>
               <?if ( $workers[$i]['access'] == 1 or $workers[$i]['access'] == 2) { ?>
               <form action="assets/pages/update.php" method="POST">
                  <input type="hidden" name="id" value="<? echo $workers[$i]['id'] ?>">
                  <input type="submit" value="Изменить">
               </form>
                <?  
               }?>
            </td>
            <td>
               <?if ( $workers[$i]['access'] == 1) {?>
                  <a href="assets/scripts/delete_script.php?id=<? echo $workers[$i]['id'] ?>">Удалить</a>
                  <?
               }?>
               
            </td>
         </tr>
      
      <? }
      ?>
   </table>
   <?
   $a = 1;
   $result = mysqli_query($link, "SELECT * FROM workers ");
   for ($workers1 = []; $row = mysqli_fetch_assoc($result); $workers1[] = $row);
   for ($i = 0; $i < count($workers1); $i += 3) { ?>
      <a href="?pagin=<? echo $i ?>"><? echo $a ?></a>
   <?
      $a++;
   }
   ?> 
   <form action="assets/scripts/add_script.php" method="POST">
      <input type="text" name="name" placeholder="Введите Имя">
      <input type="text" name="age" placeholder="Введите возраст">
      <input type="text" name="phone" placeholder="Введите телефон">
      <input type="text" name="salary" placeholder="Введите зарплату">
      <input type="email" name="email" placeholder="Введите электронную почту">
      <input type="password" name="password" placeholder="Введите пароль">
      <input type="password" name="check_password" placeholder="Повторите пароль">
      <select name="access" id="">
         <option value="2">менеджер</option>
         <option value="3">рабочий</option>
      </select>
      <input type="submit">
   </form>
   <?
   if (isset($_SESSION['error']) and $_SESSION['error'] != '') {
      echo $_SESSION['error'];
   }
   $_SESSION['error'] = NULL;
   ?>

</body>

</html>