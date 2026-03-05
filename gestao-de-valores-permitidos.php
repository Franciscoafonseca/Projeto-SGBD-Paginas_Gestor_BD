<?php

require_once("common.php");

$connection = init_page("manage_allowed_values");

echo "<p><hr></p>";

//Caso seja recebido o estado via GET, guarda-o na váriavel $estado, caso contrário a váriavel é inicializada com o valor "consulta" (mostra a tabela)
if(isset($_GET["estado"]))
	$estado = $_GET["estado"];
else
	$estado = "consulta";
	
//Mostra a tabela de Gestão de valores permitidos
if($estado == "consulta") {

	//SQL para selecionar todos os items, cujo "value_type" seja "enum" e ordena por nome do item
	
	$sql = "select distinct i.id, i.name from item as i, subitem as s where i.id = s.item_id and s.value_type = 'enum' order by i.name;";
	$res = mysqli_query($connection, $sql);
	$resCheck = mysqli_num_rows($res);
	
	if($resCheck > 0)
	{
		/*
			Se existem items, mostra uma tabela HTML com 7 colunas (TD):
			item.name, subitem.id, subitem.name, subitem_allowed_value.id, subitem_allowed_value.value, subitem_allowed_value.state
			e uma coluna com ações (editar, desativar e apagar).
		*/
		echo <<<XXX
		<table class="mytable" style="text-align: left; width: 100%;" border="1" cellpadding="2" cellspacing="2">
		    <tr>
		    <th>item</th>
			<th>id</th>
			<th>subitem</th>
			<th>id</th>
			<th>valores permitidos</th>
			<th>estado</th>
			<th>ação</th>
		    </tr>
XXX;
		
		// Ciclo que vai ser executado para cada item...
		while($row = $res->fetch_assoc()){
			
			//Variavel que vai controlar se já foi preenchido o nome do item (fica a 1). Para cada item novo (novo nome), vai inicializar o seu valor a 0
			$col1 = 0;
			
			//SQL para contar quantos "valores" o item atual tem (necessário para o rowspan da coluna "item")
			$sqlCountValues = "select count(i.id) as num from item as i, subitem_allowed_value as sav right join subitem as s
			on sav.subitem_id = s.id where i.id = s.item_id and s.value_type = 'enum' and i.id =" . $row["id"];
			$resCountValues = mysqli_query($connection, $sqlCountValues);
			$countValues = $resCountValues->fetch_assoc();
		
			//SQL para contar quantos subitems o item atual tem (necessário para o rowspan das colunas "id" e "subitem")
			$sqlCountSubitems = "select count(id) as num from subitem where value_type = 'enum' and item_id = " . $row["id"];
			$resCountSubitems = mysqli_query($connection, $sqlCountSubitems);
			$countSubitems = $resCountSubitems->fetch_assoc();
			
			//Debug...
			//echo $row["name"] . " - [ID " . $row["id"] . " ] -> " . $countValues["num"] . " (valores) | ";
			//echo "Subitems -> " . $countSubitems["num"] . "</br>";
			
			$sqlSubItems = "select id, name from subitem where value_type = 'enum' and item_id=".$row["id"] . " order by name";
			$resSubItems = mysqli_query($connection, $sqlSubItems);

			// Ciclo que vai ser executado para cada subitem...
			while($rowSubitems = $resSubItems->fetch_assoc()) {
				
				//Variavel que vai controlar se já foram preenchidos o id e nome do subitem (fica a 1). Para cada subitem novo, vai inicializar o seu valor a 0
				$col2 = 0;
				
				//SQL para contar quantos "valores" existem para o subitem atual.
				$sqlCountSubItemValues = "select count(id) as num from subitem_allowed_value where subitem_id = " . $rowSubitems["id"];				
				$resCountSubItemValues = mysqli_query($connection, $sqlCountSubItemValues);
				$countSubItemValues = $resCountSubItemValues->fetch_assoc();
				
				/*
				 SQL para selecionar o id, value e state da tabela "subitem_allowed_value" para o subitem atual.
				 É utilizado o RIGHT JOIN para que no caso de não existirem valores, retornar um registo com valor NULL
				*/
				$sqlAllowedVal = "select sav.id, sav.value, sav.state from subitem_allowed_value as sav right join subitem as s
				on sav.subitem_id = s.id where s.id=" . $rowSubitems["id"] . " order by sav.id";
				$resAllowedVal = mysqli_query($connection, $sqlAllowedVal);
				$resCheck = mysqli_num_rows($resAllowedVal);
				
				while($rowAllowedVal = $resAllowedVal->fetch_assoc()) {
					echo "<tr>";	// abre a TAG HTML de uma linha da tabela de consulta
					
					//Lógica que permite fazer o rowspan para o item (coluna 1 da tabela HTML)
					if($col1 == 0) {
						/*
						 caso não existam valores ($countValues["num"] == 0) usamos o valor 1 como rowspan
						 caso existam valores ($countValues["num"] > 0) usamos então esse valor
						 
						 NOTA: O aspecto da tabela HTML fica corrompido caso o valor do rowspan seja 0
						*/
						$rowSpan = $countValues["num"] == 0 ? 1 : $countValues["num"];
					
						echo "<td rowspan=" . $rowSpan. ">" . $row["name"] . "</td>";

						$col1 = 1;
					}
					
					//Lógica que permite fazer o rowspan para o id e subitem (colunas 2 e 3 da tabela HTML)
					if($col2 == 0) {
						/*
						 caso não existam valores ($countSubItemValues["num"] == 0) usamos o valor 1 como rowspan
						 caso existam valores ($countSubItemValues["num"] > 0) usamos então esse valor
						 
						 NOTA: O aspecto da tabela HTML fica corrompido caso o valor do rowspan seja 0
						*/
						$rowSpan = $countSubItemValues["num"] == 0 ? 1 : $countSubItemValues["num"];
								
						echo "<td rowspan=" . $rowSpan . ">" . $rowSubitems["id"] . "</td>";
						echo "<td rowspan=" . $rowSpan . "><a href='" .$current_page. "?estado=introducao&subitem_id=" . $rowSubitems["id"] . "'>[" . $rowSubitems["name"] . "]</a></td>";
						
						$col2 = 1;
					}
					
					//Testa se o subitem tem valores ou não e mostra-os ou mostra uma mensagem a informar que não existem...
					if ($rowAllowedVal['id'] == null) {
						echo "<td colspan=4>Não há valores permitidos definidos</td>";
					}
					else
					{
						echo "<td>" . $rowAllowedVal["id"] . "</td>
						<td>" . $rowAllowedVal["value"] . "</td>
						<td>" . $rowAllowedVal["state"] . "</td>";
                        echo "<td>".generate_change_state_button($connection, "subitem_allowed_value", $rowAllowedVal['id']).
                            generate_edit_data_buttons($connection, "subitem_allowed_value", $rowAllowedVal['id'])."</td>";
					}
					
					echo "</tr>";	// fecha a TAG HTML de uma linha da tabela de consulta
					

				}	// Fim do While dos valores permitidos
				
			}	// Fim do While para os subitems
				 
		}	// Fim do While para os items
		
		echo "</table>";	// fecha a TAG HTML da tabela de consulta
	}
	else 
		echo "<h3>Não há itens</h3>";	// Mostra uma mensagem caso não exista nenhum item na BD
}

/*
Mostra formulário para introdução de um novo valor permitido para um determinado subitem.
O valor do subitem é passado por GET e guardado numa váriavel de sessão.
*/	
if($estado == "introducao") {
	
	$_SESSION["subitem_id"] = $_REQUEST["subitem_id"];

	echo "<h3> Gestão de valores permitidos - introdução</h3>";
	
	echo <<<XXX
	<form action="" method="get">
		Valor (obrigatório): <input type="text" name="valor" value=""> <br>
		<input type="hidden" name="estado" value="inserir"> <br>
		<input type="submit" value="Inserir valor permitido">
	</form>
	<br><br>
XXX;
}

/*
Grava na BD o novo valor permitido para o subitem identificado na váriavel de sessão "subitem_id".
Caso a gravação ocorra com sucesso, mostra uma mensagem e um link para mostrar novamente todos os registos.
*/
if($estado == "inserir") {
	echo "<h3> Gestão de valores permitidos - inserção</h3>";

	$sqlquery = "insert into subitem_allowed_value VALUES(0, " . $_SESSION["subitem_id"] . ",'" . $_GET['valor'] . "','active')";
	
	if ($connection->query($sqlquery) === TRUE) {
		echo "Inseriu os dados de novo valor permitido com sucesso.<br>";
		echo "Clique em <a href='".$current_page."'>Continuar</a> para avançar<br>";	
	}
	else 
		echo "Error: " . $sqlquery . "<br>" . $connection->error;
}

?>

