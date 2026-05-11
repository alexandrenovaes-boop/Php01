<?php
include("conexao.php");

$cpf = $_GET['cpf'];

$sql = "DELETE FROM tabela01 WHERE cpf = (?)";


if ($stmt = $conn->prepare($sql)){
    $stmt->bind_param("s",$cpf);
    $stmt->execute();
    header('Location:  ./index.php?sucesso=2');
}
  else{
    echo "ERRO: ".$sql. "<br>" .$conn->error; 
  }
  $stmt->close();
 

