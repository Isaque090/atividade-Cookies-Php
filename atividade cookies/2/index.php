<?php
$indice=0;
if(isset($_COOKIE['contador'])){

$contador=$_COOKIE['contador']+1;
}else{
    
$contador=$indice+1;
}

setcookie("contador",$contador,time()+3600,"/");
echo $_COOKIE['contador'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>