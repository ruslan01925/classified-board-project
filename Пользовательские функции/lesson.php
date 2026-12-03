<?php
  function func1($a, $b){
    $c = $a + $b;
    return $c;
  }
  echo func1(5, 3);
//   Написать функцию которая находит ср арифмитическое трех цифр
function func2($a, $b, $c){
    $d = $a + $b + $c;
    $f = $d / 3;
    return $f;
}
echo func2(5, 8, 21).'<br>';
?>