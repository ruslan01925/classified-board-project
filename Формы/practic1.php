<?php
  //  var_export($_POST);
  //  $a = $_POST['password'];
  //  if ($a == 1234567890 ) {
  //   echo 'Пароль верный';
  //  }
  //  else {
  //   echo 'Пароль неверный';
  //  }
  var_export($_POST);
  $a = $_POST['year'];
  if ($a % 4 == 0 or $a % 400 == 0 and $a % 100 != 0) {
    echo 'да';
  }
 ?>