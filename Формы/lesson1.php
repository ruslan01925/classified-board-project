<?php 
  var_export($_POST);
  echo $_POST['name'] * $_POST['surname'] / $_POST['age'];
  header('Location:lesson.php')//Перенаправление на следующюю страницу
?>