<?php
     session_start(); // начало сессии .писать до любого вывода на экран
     setcookie('test_cookie', 'Привет, мир', time() + 15, "/");
    // $_SESSION['test'] = 35; запись в сессию
    var_export($_SESSION); 
    $_SESSION['test_1'] = 'ghser';
    $_SESSION['test'] = $_SESSION['test'] + 1; 
    // session_destroy(); очищение всей сессии
    unset($_SESSION['test_1']); // очищение конкретного элемента сессии
?>