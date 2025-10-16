<?php
include('conexao.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$nome = $_POST ['nome'];
$email = $_POST ['senha'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT) ;
$endreço = $_POST ['endereco'];
$cpf = $_POST ['cpf'];
$cep = $_POST['cep'];
 
$sql = "INSERT INTO usuarios (nome, email, senha, endereco, cpf, cep)
        VALUES ('$nome', '$email', '$senha', '$endereco', '$cpf', '$cep')";
 
 if ($conn->query($sql) === TRUE) {
 
 echo "<script>alert('Cadastro realizado com sucesso!'); window.location.href='login.html';</script>";
 } else {
 echo "Erro ao cadastrar: " . $conn->error;
 }
 $conn->close(); 
}
?>
 





