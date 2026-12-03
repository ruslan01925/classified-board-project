<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
     for ($i=1; $i <= 10 ; $i++) { ?> 
        <p>Номер <?php echo $i; ?></p>
     <?php 
     }
     $arr = [ 'Циклы' => 'lesson.php',  'Условия'=> 'lesson.php',  'Функции'=> 'lesson.php' ];
     var_export($arr);
     foreach ($arr as $key => $value) {?>
        <a href="../<?php echo $key.'/'.$value; ?>"><?php echo 'Перейти в урок '.$key; ?></a>
    <?php 
    }
    ?>
   


    
    
</body>

</html>


<?php
     for ($i=1; $i <= 10 ; $i++) { 
        echo '<p>Номер '.$i.'</p>';
     }
    ?>