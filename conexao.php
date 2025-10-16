<?php


$servidor = "localhost" ;
$usuario  = "root" ;
$senha = "";
$banco = "bd_receitas" ;


$conn = new mysql($servidor , $usuario , $senha, $banco) ;

if ($conn->connect_error) {

    die( "erro na conexão: ". $conn->connect_error);

}

$conn->set_charset("utf8");
?> 