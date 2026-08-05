<?php 
 if(isset($_POST['enviar'])){

 setcookie("cidade",$_POST['cidade'],time() +36000,"/");
 }
 if(isset($_COOKIE['cidade'])){
    echo "Sua cidade:".$_COOKIE['cidade'];
 }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post"> <input type="text" required name="cidade">
<input type="submit" name="enviar" value="Enviar"></form>
</body>
</html>