<!DOCTYPE html>
<?php 
include_once './conexaobasedados.php';
/*Consulta*/
if (isset ($_POST['submit-tabela-consulta']))
{
$id_consulta = $_POST['id_consulta'];
$id_medico = $_POST['id_medico'];
$id_cliente = $_POST['id_cliente'];
$data = $_POST['data'];
$farmacos = $_POST['farmacos'];


if (isset ($_POST['submit-tabela-consulta'])) {    
             
   $sql = "INSERT INTO `consulta` (`codconsulta`, `codmedico`, `codcliente`, `data`, `farmacos`) VALUES ('$id_consulta', '$id_medico', '$id_cliente', '$data', '$farmacos') ";
           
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
  <a href="especialidade.php">Especialidade</a>
  <a href="medico.php">Medico</a>
  <a href="cliente.php">Cliente</a>
  <a class="active" href="consulta.php">Consulta</a>
  <a href="eliminar.php">Eliminar</a>
  <a href="editar.php">Editar</a>
</div>

        <div class="w3-container w3-content">
        <form action="consulta.php" method="post">
            <br><br>
            <h2>Nesta página poderá inserir dados na base de bados</h2>
		<br>
        
        <h3><b>Tabela Consultas</b></h3>
            
        <label for="nome">Nº de ID</label>
        <input type="text" name="id_consulta" ><br>
        <label for="nome">Data</label>
        <input type="date" name="data" ><br>
        <label for="nome">Farmacos</label>
        <input type="text" name="farmacos" ><br>
        	
			<?php $resultM = mysqli_query($_conn,"SELECT * FROM `medico`"); ?>
		
		<label for="nome">ID do Medico</label>
		
		<select type="text" name="id_medico">
			<?php while($row1 = mysqli_fetch_array($resultM)):;?>
			<option value= <?php echo $row1[0] ?>> <?php echo $row1[0]?> </option>
			<?php endwhile; ?>
		</select>
		<br>
			
        
     <?php $resultC = mysqli_query($_conn,"SELECT * FROM `cliente`"); ?>
		
		<label for="nome">ID do Cliente</label>
		
		<select type="text" name="id_cliente">
			<?php while($row1 = mysqli_fetch_array($resultC)):;?>
			<option value= <?php echo $row1[0] ?>> <?php echo $row1[0]?> </option>
			<?php endwhile; ?>
		</select>
		<br>
        
		<button type="submit" name="submit-tabela-consulta">Submeter</button>
		
        <br>
        <br>
         
        </form>
     </div>
    </body>
</html>
