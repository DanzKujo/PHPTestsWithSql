<!DOCTYPE html>
<?php 
include_once './conexaobasedados.php';
/*Cliente*/
if (isset ($_POST['submit-tabela-cliente']))
{
 $id_cliente = $_POST['id_cliente'];
 $nome_cliente = $_POST['nome_cliente'];
 $nome_morada = $_POST['nome_morada'];
 $datadenascimento_cliente = $_POST['datadenascimento_cliente'];
 
             
   $insert = "INSERT INTO `cliente` (`codcliente`, `nome`, `morada`, `datadenascimento`) VALUES ('$id_cliente', '$nome_cliente', '$nome_morada', '$datadenascimento_cliente') ";
           
    $enviarcoisas = mysqli_query($_conn, $insert);  
	
	if(!$insert){
		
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
  <a class="active" href="cliente.php">Cliente</a>
  <a href="consulta.php">Consulta</a>
  <a href="eliminar.php">Eliminar</a>
  <a href="editar.php">Editar</a>
</div>

        <div class="w3-container w3-content">
        <form action="cliente.php" method="post">
            <br><br>
            <h2>Nesta página poderá inserir dados na base de bados</h2>
		<br>
			
        <h3><b>Tabela Cliente</b></h3>
            
        <label for="nome">Nº de ID</label>
        <input type="text" name="id_cliente" ><br>  
		<label for="nome">Nome Cliente</label>
        <input type="text" name="nome_cliente" ><br>		
        <label for="nome">Morada</label>
        <input type="text" name="nome_morada" ><br>
        <label for="nome">Data de Nascimento</label>
        <input type="date" name="datadenascimento_cliente" ><br>
		
        <button type="submit" name="submit-tabela-cliente">Submeter</button>
                
      
        
        
        <br>
        <br>
       
	   
		
		
        </form>
     </div>
    </body>
</html>
