
<?php 
include_once './conexaobasedados.php';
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
  <a href="especialidade.php">Especialidade</a>
  <a href="medico.php">Medico</a>
  <a href="cliente.php">Cliente</a>
  <a href="consulta.php">Consulta</a>
  <a class="active" href="eliminar.php">Eliminar</a>
  <a href="editar.php">Editar</a>
</div>

        <div class="w3-container w3-content">
            <br><br>
            <h2>Nesta página poderá eliminar dados da base de bados</h2>
		<br>
       	
		
     </div>
    </body>
</html>
<table border="2">
<tr>
<th>ID da consulta</th>
<th>ID do medico</th>
<th>ID do cliente</th>
<th>Data</th>
<th>farmacos</th>
<th>Eliminar</th>
</tr>

<?php 
 $eliminarconsulta = mysqli_query($_conn,"SELECT * FROM `consulta`");
 while($data = mysqli_fetch_array($eliminarconsulta)) 
{
	?>
	<tr>
	
	<td><?php echo $data['codconsulta'];?></td>
	<td><?php echo $data['codmedico'];?></td>
	<td><?php echo $data['codcliente'];?></td>
	<td><?php echo $data['data'];?></td>
	<td><?php echo $data['farmacos'];?></td>
	<td><a href="eliminar.php?Eliminar=<?php echo $data['codconsulta'];?>">Eliminar</a></td>
	
<tr>	
	
	
	<?php

}
	if(isset($_GET['Eliminar'])){
		$eliminar_consulta = $_GET['Eliminar'];
		mysqli_query($_conn,"DELETE FROM `consulta` WHERE codconsulta = '$eliminar_consulta'");

	}
?>

	
</table>
<br>
<a href="consulta.php">Adicionar Consultas</a>

<br><br>

<table border="2">
<tr>
<th>Id Cliente</th>
<th>Nome do cliente</th>
<th>Morada</th>
<th>Data de nascimento</th>
<th>Eliminar</th>
</tr>

<?php 
 $eliminarcliente = mysqli_query($_conn,"SELECT * FROM `cliente`");
 while($data = mysqli_fetch_array($eliminarcliente )) 
{
	?>
	<tr>
	
	<td><?php echo $data['codcliente'];?></td>
	<td><?php echo $data['nome'];?></td>
	<td><?php echo $data['morada'];?></td>
	<td><?php echo $data['datadenascimento'];?></td>
	<td><a href="eliminar.php?Eliminar=<?php echo $data['codcliente'];?>">Eliminar</a></td>
	
<tr>	
	
	
	<?php

}
	if(isset($_GET['Eliminar'])){
		$eliminar_cliente = $_GET['Eliminar'];
		mysqli_query($_conn,"DELETE FROM `cliente` WHERE codcliente = '$eliminar_cliente'");

	}
?>

	
</table>
<br>
<a href="cliente.php">Adicionar Clientes</a>

<br><br>
<table border="2">
<tr>
<th>ID da Especialidade</th>
<th>Nome da Especialidade</th>
<th>Eliminar</th>
</tr>

<?php 
 $eliminarespecialidade = mysqli_query($_conn,"SELECT * FROM `especialidade`");
 while($data = mysqli_fetch_array($eliminarespecialidade)) 
{
	?>
	<tr>
	
	<td><?php echo $data['codespecialidade'];?></td>
	<td><?php echo $data['nomedaespecialidade'];?></td>
	<td><a href="eliminar.php?Eliminar=<?php echo $data['codespecialidade'];?>">Eliminar</a></td>
	
<tr>	
	
	
	<?php

}
	if(isset($_GET['Eliminar'])){
		$eliminar_especialidade = $_GET['Eliminar'];
		mysqli_query($_conn,"DELETE FROM `especialidade` WHERE codespecialidade = '$eliminar_especialidade'");

	}
?>

	
</table>
<br>
<a href="consulta.php">Adicionar Especialidade</a>

<br><br>
<table border="2">
<tr>
<th>ID do medico</th>
<th>ID da especialidade</th>
<th>nome</th>
<th>morada</th>
<th>telefone</th>
<th>Eliminar</th>
</tr>

<?php 
 $eliminarmedico = mysqli_query($_conn,"SELECT * FROM `medico`");
 while($data = mysqli_fetch_array($eliminarmedico)) 
{
	?>
	<tr>
	
	<td><?php echo $data['codmedico'];?></td>
	<td><?php echo $data['codespecialidade'];?></td>
	<td><?php echo $data['nome'];?></td>
	<td><?php echo $data['morada'];?></td>
	<td><?php echo $data['telefone'];?></td>
	<td><a href="eliminar.php?Eliminar=<?php echo $data['codmedico'];?>">Eliminar</a></td>
	
<tr>	
	
	
	<?php

}
	if(isset($_GET['Eliminar'])){
		$eliminar_medico = $_GET['Eliminar'];
		mysqli_query($_conn,"DELETE FROM `medico` WHERE codmedico = '$eliminar_medico'");

	}
?>

	
</table>
<br>
<a href="medico.php">Adicionar Medico</a>
