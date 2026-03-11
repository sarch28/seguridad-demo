<?php

$password = "123456";

// crear hash seguro
$hash = password_hash($password, PASSWORD_ARGON2ID);

echo "Hash generado: ".$hash;

echo "<br><br>";

// verificar contraseña
if(password_verify("123456", $hash)){
    echo "Login correcto";
}else{
    echo "Contraseña incorrecta";
}

?>