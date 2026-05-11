<?php
include("conexao.php");


    $sql = "SELECT * FROM tabela01 where cpf = (?)";
    $result = $conn->query($sql);

    if(isset($_GET['editar'])){
       $cpf = intval ($_GET['editar']);

       $sql = "SELECT * FROM tabela01 WHERE cpf = $cpf";
       $result = $conn->query($sql);
    if ($result-> num_rows > 0){
       $UsuarioEditar = $result -> fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Cadastro</title>
</head>
<body>
    
<!--form em php-->
<form action="cadastro.php" method="post">
   
Nome: <input type="text" name="nome" value="<?=htmlspecialchars($UsuarioEditar['nome']) ??''?>"><br>
Email: <input type="text" name="email" value="<?=htmlspecialchars($UsuarioEditar['email']) ??''?>"><br>

CPF: <input type="text" name="cpf" value="<?=htmlspecialchars($UsuarioEditar['cpf']) ??''?>"><br>
Idade:<input type="text" name="idade" value="<?=htmlspecialchars($UsuarioEditar['idade']) ??''?>"><br>
<input type="Submit" value="Submit">
</form>


<?php
$sql = "Select * from tabela01 ";

$result = $conn->query($sql);

if($result->num_rows>0){
    ?>
    <!--comandos html-->
    <table>
            <th>
                    CPF
            </th>
             <th>
                    Nome
            </th>
             <th>
                    Email
            </th>
             <th>
                    Idade
            </th>
   
    <?php
    while($row = $result->fetch_assoc()){
        
        //echo "cpf: ".$row["cpf"]. " Nome: ".$row["nome"]." Email: ".$row["email"]." Idade: ".$row["idade"]."<br>";
        ?>
            <tr>
                <td>
                    <?=htmlspecialchars($row["cpf"])?>
                </td>
                <td>
                    <?=htmlspecialchars($row["nome"]) ?>
                </td>
                <td>
                    <?=htmlspecialchars($row["email"]) ?>
                </td>
                <td>
                    <?=htmlspecialchars($row["idade"]) ?>
                </td>
                <td>
                    <button onclick= "window.location.href= '?editar=<?= htmlspecialchars($row['cpf']) ?>'">Editar</button>
                </td>
                <td>
                  <a href="./delete.php?cpf=<?=htmlspecialchars($row["cpf"]) ?>"> <button>Deletar</button></a>
                </td>
            </tr>
        <?php
    }

    ?>
   </table>
    <?php
} else {
    echo "0 resultados";
}
if ( isset($_GET['sucesso']) &&$_GET['sucesso'] ==1 )
{
    echo  '<script>alert("Cadastro realizado com sucesso!");</script>';
}
elseif ( isset($_GET['sucesso']) &&$_GET['sucesso'] == 2 )
{

     echo '<script>alert("Deletado com sucesso!");</script>';
}

?>
</body>
</html>

<?php
 $conn->close();

 ?>
