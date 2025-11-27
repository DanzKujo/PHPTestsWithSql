<!DOCTYPE html>
<?php 
include_once './conexaobasedados.php';
/*Medico*/
if (isset ($_POST['submit-tabela-medico']))
{
$id_medico = $_POST['id_medico'];
$cod_especialidade = $_POST['cod_especialidade'];
$nome_medico = $_POST['nome_medico'];
$morada_medico = $_POST['morada_medico'];
$telefone_medico = $_POST['telefone_medico'];

 if (isset ($_POST['submit-tabela-medico'])) {    
             
   $sql = "INSERT INTO `medico` (`codmedico`, `codespecialidade`, `nome`, `morada`, `telefone`) VALUES ('$id_medico', '$cod_especialidade', '$nome_medico', '$morada_medico', '$telefone_medico') ";
           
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
  <a class="active" href="medico.php">Medico</a>
  <a href="cliente.php">Cliente</a>
  <a href="consulta.php">Consulta</a>
  <a href="eliminar.php">Eliminar</a>
  <a href="editar.php">Editar</a>
</div>

        <div class="w3-container w3-content">
        <form action="medico.php" method="post">
            <br><br>
            <h2>Nesta página poderá inserir dados na base de bados</h2>
		<br>
        <h3><b>Tabela Medico</b></h3>
            
        <label for="nome">Nº de ID</label>
        <input type="text" name="id_medico"><br>
        <label for="nome">Nome</label>
        <input type="text" name="nome_medico" ><br>	
        <label for="nome">morada</label>
        <input type="text" name="morada_medico" ><br>	
        <label for="nome">telefone</label>
        <input type="text" name="telefone_medico" ><br>			
		
		
		<?php $resultE = mysqli_query($_conn,"SELECT * FROM `especialidade`"); ?>
		
		<label for="nome">Nome Da Especialidade</label>
		
		<select type="text" name="cod_especialidade">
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
