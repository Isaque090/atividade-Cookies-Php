<?php
if(isset($_POST['enviar'])){
    $_POST['email'];
    $_POST['senha'];
    setcookie("email",$_POST['email'],time()+3600,"/");
        setcookie("senha",$_POST['senha'],time()+3600,"/");
}

if(isset($_COOKIE['email']) && isset($_COOKIE['senha']) ){
    echo "Email:".$_COOKIE['email']."<br>."."Senha:".$_COOKIE['senha'];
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
    <form action="" method="post">
        <label for="">email</label>
        <input type="email" name="email" id="">
        <label for="">senha</label>
        <input type="password" name="senha">
        <input type="submit" name="enviar" value="enviar">
    </form>
</body>
</html>