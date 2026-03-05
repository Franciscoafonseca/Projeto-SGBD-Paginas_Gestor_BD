<?php
// require_once("custom/php/common.php");
// VoltarAtras();
// $connection = init_page("manage_items");
// if(isset($_REQUEST["estado"])){

// }
// elseif($_REQUEST["estado"]=="inserir"){

// }
// else{
//     ItemsTabela($connection,$current_page);
//     echo "<p></p><hr>";
//     echo '<h3>Gestão de itens - Introdução</h3>';
//     echo "<p></p><hr>";
//     FormularioItems($connection);

// }
// function FormularioItems($connection){
//     echo '
//     <form>
//         <label for="nome">Nome:</label><br>
//         <input type="text" id="nome_item" name="nome_item">

//         <label for="item_tipo">Tipo:</label><br>';
        
//             $sqlitemtypename = "SELECT item_type.name from item_type;";
//             $result = mysqli_query($connection, $sqlitemtypename);

//         if(mysqli_num_rows($result) > 0){
//             while($row = mysqli_fetch_assoc($result)){     
//                 echo '<input type="radio" id="item_tipo" name="item_tipo" value="' . $row['name'] . '">' . $row['name'] . '<br>';
//             }
//         }

//         echo '<br><label for="nome_enc">Estado:<br></label>
//         <input type="radio" id="item_estado0" name="item_estado" value="Ativo"> Ativo<br>
//         <input type="radio" id="item_estado1" name="item_estado" value="Inativo"> Inativo<br>

//         <input type="hidden" name="estado" value="inserir"><br>

//         <br><br><input type="submit" value="Submit">
//     </form>';
// }

// function NumeroItemTypes($connection){
//     $sqltype="select count(item_type.name) from item_type;";
//     $result = mysqli_query($connection, $sqltype);
//     if (mysqli_num_rows($result) > 0){
//         $NITEMS = mysqli_fetch_row($result);
//     }
//     return $NITEMS[0];
// }
// function ItemsTabela($connection, $current_page)
// {
//     $numtipositems = NumeroItemTypes($connection);

//     if ($numtipositems > 0) {
//         echo '<table><thead>
//         <tr>
//             <th>Tipo de item</th>
//             <th>ID</th>
//             <th>Nome do item</th>
//             <th>Estado</th>
//             <th>Ação</th>
//         </tr>
//             </thead><tbody>';
//         /*Obter os nomes dos tipos de item*/
//         $sqlnometiposnomes = "SELECT item_type.name FROM item_type;";
//         $resultnometiposnomes = mysqli_query($connection, $sqlnometiposnomes);
//         /*guardar os nomes na tabela*/
//         while ($rownometiposnomes = mysqli_fetch_assoc($resultnometiposnomes)) {
//             /*query para obter items em que o item_type.name é igual*/
//             $sqlItems = "SELECT * FROM item WHERE item_type_id = (SELECT id FROM item_type WHERE name = '$rownometiposnomes[name]');";
//             $resultItems = mysqli_query($connection, $sqlItems);
//             /*numero de items que um item type*/
//             $numItems = mysqli_num_rows($resultItems);

//             echo "<tr>
//                     <td colspan=1 rowspan='$numItems'>$rownometiposnomes[name]</td>";

//                 if ($numItems > 0) {
//                     // Loop para os itens do Tipo de item
//                     while ($rowItem = mysqli_fetch_assoc($resultItems)) {
//                         echo "<td>{$rowItem['id']}</td>
//                             <td>{$rowItem['name']}</td>
//                             <td>{$rowItem['state']}</td>
//                             <td><a href=" . $current_page . '?estado=editar&item=' . $rowItem["id"] . ">[editar]</a>
//                                     <a href=" . $current_page . '?estado=desativar&item=' . $rowItem["id"] . ">[desativar]</a>
//                                     <a href=" . $current_page . '?estado=apagar&item=' . $rowItem["id"] . ">[apagar]</a></td>
//                             </tr>";
//                         }
//                     }
//                     else {
//                         // Quando não existem itens
//                         echo "<td colspan='4'>Não existem itens para este tipo de item</td></tr>";
//                     }
//                 }
        
//                 echo '</tbody></table>';
//     }
// }

?>