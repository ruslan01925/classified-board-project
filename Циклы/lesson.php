<?php
   $arr = [5, 2, 9, 1, 4];
   foreach ($arr as $key => $value) {//Цикл для работы с массивами. В key записывается ключ элемента. В value сам элемент
    $b = $value * $value;
    echo $b.'<br>';
}
   foreach ($arr as $key => $value) {
    echo 'Ключ элемента = '.$key.' А сам элемент = '.$value.'<br>';
    }
    $c = 0;
    foreach ($arr as $key => $value) {
        $c = $c + $value;
     }
     echo $c;
     
     $a = 0;
     while ($a <= -1) {//цикл с предусловием
      echo $a.'<br>';
      $a++;
     }
     $a = 0;
     do {//цикл с постусловием(выполнится как минимум 1 раз)
      echo $a.'<br>';
      $a++;
     } while ($a <= -1);




     for ($i=20; $i >= 10; $i-=3) { //цикл общего типа
      echo $i * $i.'<br>';
     }
     $b = 0;
     for ($i=0; $i < count($arr) ; $i++) { 
      $b = $b + $arr[$i];
     }
     for ($i=0; $i <= 10 ; $i++) { 
      echo $i;
      if ($i == 5) {
         break;
      }
     }
?>