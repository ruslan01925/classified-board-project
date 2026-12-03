<?php
  $host = 'localhost';
  $user = 'root';
  $password = 'root';
  $bd_name = 'test_db';
  $link = mysqli_connect($host, $user, $password, $bd_name);
  // Добавление информации в базу данных
  mysqli_query($link, "INSERT INTO students (name, age, phone) VALUES ('Семен', 15, '89358742173')") or die(mysqli_error($link));


  // Забирает информацию из базы данных
  $result = mysqli_query($link, "SELECT * FROM students WHERE id>5 AND age <= 15") or die(mysqli_error($link));
  for ($arr = []; $row = mysqli_fetch_assoc($result); $arr[] = $row);
    var_export($arr);
  
// Обновление информации в базе данных
    mysqli_query($link, "UPDATE students SET name = 'Иван', age = 16 WHERE id = 7") or die(mysqli_error($link));

// Удаление из базы данных
    mysqli_query($link, "DELETE FROM students WHERE id = 10") or die(mysqli_error($link));
?>