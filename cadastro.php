<?php

include("conexao.php");

$cpf = $_POST['cpf'];
$nome = $_POST['nome'];
$email = $_POST['email'];
$idade =$_POST['idade'];

if ($cpf){
    $sql = "UPDATE tabela01 SET nome=$nome, email = $email, idade=$idade WHERE cpf=$cpf";
    $conn->query($sql);
}
$sql ="INSERT INTO tabela01(cpf,nome,email,idade) VALUES (?,?,?,?)";

if ($stmt = $conn->prepare($sql)){
    
   $stmt->bind_param("sssd", $cpf,$nome,$email,$idade);
   $stmt->execute();
    //echo"Cadastro realizado com sucesso!";
   header('Location:  ./index.php?sucesso=1');
}
  else{
    echo "ERRO: ".$sql. "<br>" .$conn->error; 
  }
  $stmt->close();