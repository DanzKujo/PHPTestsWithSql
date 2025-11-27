<!DOCTYPE html>

<?php 
include_once './conexaobasedados.php';
 /*Especialidade*/
 if (isset ($_POST['submit-tabela-especialidade']))
 {
 $id_especialidade = $_POST['id_especialidade'];
 $especialidade_nome = $_POST['especialidade_nome'];


 


if (isset ($_POST['submit-tabela-especialidade'])) {    
             
   $sql = "INSERT INTO `especialidade` (`codespecialidade`, `nomedaespecialidade`) VALUES ('$id_especialidade', '$especialidade_nome') ";
           
    $enviarcoisas = mysqli_query($_conn, $sql); 
}
 
 }
?>

<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>

body {
  margin: 0;
  font-family: Arial, Helvetica, sans-serif;
}

.topnav {
  overflow: hidden;
  background-color: #333;
}

.topnav a {
  float: left;
  color: #f2f2f2;
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
  font-size: 17px;
}

.topnav a:hover {
  background-color: #ddd;
  color: black;
}

.topnav a.active {
  background-color: #4CAF50;
  color: white;
}
</style>
</head>
<body>

<div class="topnav">
  <a class="active" href="especialidade.php">Especialidade</a>
  <a href="medico.php">Medico</a>
  <a href="cliente.php">Cliente</a>
  <a href="consulta.php">Consulta</a>
  <a href="eliminar.php">Eliminar</a>
  <a href="editar.php">editar</a>
</div>


        <div class="w3-container w3-content">
        <form action="especialidade.php" method="post">
            <br><br>
            <h2>Nesta página poderá inserir dados na base de bados</h2>
            
		<br>
        
        <h3><b>Tabela Especialidade</b></h3>
            
        <label for="nome">ID Especialidade</label>
        <input type="text" name="id_especialidade" ><br>
        <label for="nome">Nome da Especialidade</label>
        <input type="text" name="especialidade_nome" ><br>
		<button type="submit" name="submit-tabela-especialidade">Submeter</button>
		
		
     </div>
</body>
</html>
