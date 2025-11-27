<?php 
include_once './conexaobasedados.php';
?>
<?php
if (isset ($_POST['editar-tabela-cliente']))
{
 $id_cliente = $_POST['id_cliente'];
 $nome_cliente = $_POST['nome_cliente'];
 $nome_morada = $_POST['nome_morada'];
 $datadenascimento_cliente = $_POST['datadenascimento_cliente'];
 
             
   $editar_cliente = "UPDATE `cliente` SET `nome`= '$nome_cliente' ,`morada`= '$nome_morada' ,`datadenascimento`= '$datadenascimento_cliente' WHERE `codcliente` = '$id_cliente'";
	
	$editarcoisas = mysqli_query($_conn, $editar_cliente);
	
	if(!$editar_cliente){
		
		echo mysql_error();
		
	}
	else
	{
		echo " DADOS FORAM INSERIDOS";
	}



}
?>
<?php
if (isset ($_POST['editar-tabela-consulta']))
{
$id_consulta = $_POST['id_consulta'];
$id_medico = $_POST['id_medico'];
$id_cliente = $_POST['id_cliente'];
$data = $_POST['data'];
$farmacos = $_POST['farmacos'];
 
             
   $editar_cliente = "UPDATE `consulta` SET `codconsulta`= '$id_consulta' ,`codmedico`= '$id_medico' ,`codcliente`= '$id_cliente',`data`= '$data',`farmacos`= 'farmacos' WHERE `codcliente` = '$id_cliente'";
	
	$editarcoisas = mysqli_query($_conn, $editar_consulta);
	
	if(!$editar_consulta){
		
		echo mysql_error();
		
	}
	else
	{
		echo " DADOS FORAM INSERIDOS";
	}



}
?>
<?php
if (isset ($_POST['editar-tabela-especialidade']))
{
 $id_especialidade = $_POST['id_especialidade'];
 $especialidade_nome = $_POST['especialidade_nome'];
 
             
   $editar_cliente = "UPDATE `especialidade` SET `codespecialidade`= '$id_especialidade' ,`nomedaespecialidade`= '$especialidade_nome'  WHERE `codespecialidade` = '$id_especialidade'";
	
	$editarcoisas = mysqli_query($_conn, $editar_especialidade);
	
	if(!$editar_especialidade){
		
		echo mysql_error();
		
	}
	else
	{
		echo " DADOS FORAM INSERIDOS";
	}



}
?>
<?php
if (isset ($_POST['editar-tabela-medico']))
{
$id_medico = $_POST['id_medico'];
$cod_especialidade = $_POST['cod_especialidade'];
$nome_medico = $_POST['nome_medico'];
$morada_medico = $_POST['morada_medico'];
$telefone_medico = $_POST['telefone_medico'];
 
             
   $editar_cliente = "UPDATE `medico` SET `codmedico`= '$id_medico' ,`codespecialidade`= '$cod_especialidade' ,`nome`= '$nome_medico',`morada`= '$morada_medico',`telefone`= '$telefone_medico' WHERE `codmedico` = '$id_medico'";
	
	$editarcoisas = mysqli_query($_conn, $editar_medico);
	
	if(!$editar_medico){
		
		echo mysql_error();
		
	}
	else
	{
		echo " DADOS FORAM INSERIDOS";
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
  <a href="consulta.php">Consulta</a>
   <a href="eliminar.php">Eliminar</a>
  <a class="active" href="editar.php">Editar</a>
</div>

        <div class="w3-container w3-content">
            <br><br>
            <h2>Editar Clientes</h2>
		<br>
       	
		 <form action="editar.php" method="POST">
			
		<?php $resultC = mysqli_query($_conn,"SELECT * FROM `cliente`"); ?>
		
		<label for="nome">ID do Cliente</label>
		
		<select type="text" name="id_cliente">
			<?php while($row1 = mysqli_fetch_array($resultC)):;?>
			<option value= <?php echo $row1[0] ?>> <?php echo $row1[0]?> </option>
			<?php endwhile; ?>
		</select>
		<label for="nome">Nome Cliente</label>
        <input type="text" name="nome_cliente" ><br>		
        <label for="nome">Morada</label>
        <input type="text" name="nome_morada" ><br>
        <label for="nome">Data de Nascimento</label>
        <input type="date" name="datadenascimento_cliente" ><br>
		
        <button type="submit" name="editar-tabela-cliente">Editar</button>
		 
		 </form>
     </div>
	        <div class="w3-container w3-content">
        <form action="consulta.php" method="post">
            <br><br>
			<hr>
            <h2>Editar Consultas</h2>
		<br>
            
        <?php $resultO = mysqli_query($_conn,"SELECT * FROM `consulta`"); ?>
		
		<label for="nome">ID do Cliente</label>
		
		<select type="text" name="id_consulta">
			<?php while($row1 = mysqli_fetch_array($resultO)):;?>
			<option value= <?php echo $row1[0] ?>> <?php echo $row1[0]?> </option>
			<?php endwhile; ?>
		</select>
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
	 <div class="w3-container w3-content">
        <form action="especialidade.php" method="post">
            <br><br>
			<hr>
            <h2>Editar Especialidade</h2>
            
		<br>
            
        <?php $resultE = mysqli_query($_conn,"SELECT * FROM `especialidade`"); ?>
		
		<label for="nome">Nome Da Especialidade</label>
		
		<select type="text" name="cod_especialidade">
			<?php while($row1 = mysqli_fetch_array($resultE)):;?>
			<option value= <?php echo $row1[0] ?>> <?php echo $row1[1]?> </option>
			<?php endwhile; ?>
		</select>
        <label for="nome">Nome da Especialidade</label>
        <input type="text" name="especialidade_nome" ><br>
		<button type="submit" name="submit-tabela-especialidade">Submeter</button>
		
		
     </div>
	 <div class="w3-container w3-content">
        <form action="medico.php" method="post">
            <br><br>
			<hr>
            <h2>Editar Medico</h2>
		<br>
            <?php $resultM = mysqli_query($_conn,"SELECT * FROM `medico`"); ?>
       <select type="text" name="id_medico">
			<?php while($row1 = mysqli_fetch_array($resultM)):;?>
			<option value= <?php echo $row1[0] ?>> <?php echo $row1[0]?> </option>
			<?php endwhile; ?>
		</select>
        <label for="nome">Nome</label>
        <input type="text" name="nome_medico" ><br>	
        <label for="nome">morada</label>
        <input type="text" name="morada_medico" ><br>	
        <label for="nome">telefone</label>
        <input type="text" name="telefone_medico" ><br>			
		
		
		<?php $resultE = mysqli_query($_conn,"SELECT * FROM `especialidade`"); ?>
		
		<label for="nome">Nome Da Especialidade</label>
		
		<select type="text" name="id_especialidade">
			<?php while($row1 = mysqli_fetch_array($resultE)):;?>
			<option value= <?php echo $row1[0] ?>> <?php echo $row1[1]?> </option>
			<?php endwhile; ?>
		</select>
		<br>
		
		
        <button type="submit" name="submit-tabela-medico">Submeter</button>
			
        
        <br>
        <br>
         
        </form>
     </div>
	 
    </body>
</html>



