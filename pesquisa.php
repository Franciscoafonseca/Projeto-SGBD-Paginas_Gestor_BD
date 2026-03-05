<?php

require_once("common.php");

$connection = init_page("search");

if(isset($_REQUEST["estado"])) {
	echo "<a href='#' onclick='history.back()'><< Regressar à página anterior</a>";
	echo "<p><hr></p>";

	$estado = $_REQUEST["estado"];
	
	if(isset($_REQUEST["it_id"])) {
		$_SESSION["item_id"] = $_REQUEST["it_id"];
		//echo "<br>item_id:" . $_SESSION["item_id"];
	}

	if(isset($_REQUEST["it_nome"])) {
		$_SESSION["item_nome"] = $_REQUEST["it_nome"];
		//echo "<br>item_nome:" . $_SESSION["item_nome"];
	}

	if ($estado == "escolha") {
		echo '<h3>Pesquisa - formulário</h3>';
		show_form($connection);
	}
}
else
{
	echo "<p><hr></p>";
	echo '<h3>Pesquisa - escolher item</h3>';
	
	$estado = "escolha";
	show_item_list($connection);
}

function show_item_list($connection): void{

	$itemTypeQuery = 'select distinct item_type.id, item_type.name from item_type inner join item on item.item_type_id = item_type.id';

	$listItemTypes = $connection->query($itemTypeQuery);

	echo '<ul>';

	while($itemType = $listItemTypes->fetch_assoc()){
		$itemQuery = "select id, name from item where state = 'active' and item_type_id = " . $itemType['id'];
		$listItems = $connection->query($itemQuery);

		echo'<li>'. $itemType['name'] .'<ul>';
		
		while($item = $listItems->fetch_assoc()){
			echo "<li><a href='". $GLOBALS['current_page'] . "?estado=escolha&it_nome=". $item['name'] . "&it_id=" . $item['id'] . "'>[". $item['name'] ."]</a></li>";
		}
		
		echo'</li></ul>';

	}
	
	echo '</ul>';
}	// Fim show_item_list()

function show_form($connection): void{
	echo "A FAZER";
}
?>