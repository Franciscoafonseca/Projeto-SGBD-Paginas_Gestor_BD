<?php
use CommonMark\Node\Item;
require_once('custom/php/common.php');
VoltarAtras();

global $link;
$link = init_page('insert_values');

if ($link == NULL)
{
    echo "Não tem autorização para aceder a esta página";
}
else
{
    if( isset($_REQUEST['estado']) == false )
    {
        echo "<h3>Inserção de valores - criança - procurar<h3>";
        echo '<form>
             <label>Introduza um dos nomes da criança a encontrar e/ou a data de nascimento dela:<label><br><br>
             <label for="nome">Nome da crianca:</label> <input type="text" id="nome" name="nome"><br>
             <label for="datanascimento">Data de nascimento:</label> <input type="text" id="datanascimento" name="datanascimento"><br>
             <button type="submit">Submit</button>
             <input type="hidden" name="estado" value="escolher_crianca">
             </form>';

        if (isset($_REQUEST["nome"]) && isset($_REQUEST["datanascimento"])) {
            $_SESSION['datanascimento'] = $_REQUEST['datanascimento'];
            $_SESSION['nome'] = $_REQUEST['nome'];
            //if ( ( empty($_REQUEST['nome']) ) && ( empty($_REQUEST['datanascimento']) ) )
            //{
            //    $_SESSION["nome_date_err"] = "Introduza um nome ou uma data valida de uma crianca!!!";
            //}
            //if (!preg_match("/\d{4}-\d{2}-\d{2}/", $_REQUEST['datanascimento']))
            //{
            //    $_SESSION["date_err"] = "Introduza um nome ou uma crianca!!!";
            //}
            //else
            //{
            //    $_SESSION['datanascimento'] = $_REQUEST['datanascimento'];
            //    $_SESSION['nome'] = $_REQUEST['nome'];
            //}
        }
    }
    else if ( $_REQUEST['estado']=='escolher_crianca' )
    {
        $nome = $_REQUEST["nome"];
        $data = $_REQUEST["datanascimento"];
        echo '<h3> Inserção de valores - criança - escolher <h3>';
        if( empty($data) && !(empty($nome)) )
        {
            $query1 = "SELECT name , birth_date, id FROM child WHERE name LIKE '$nome'";
            $resultadoquery1 = mysqli_query($link,$query1);
            echo 'Criancas<br>';
            while ($colunasquery = $resultadoquery1->fetch_assoc() )
            {
                echo "<a href='insercao-de-valores?estado=escolher_item&crianca=$colunasquery[id] '>";
                echo "[$colunasquery[name]] ($colunasquery[birth_date])";
                echo "</a><br>";
            }
        }
        if( !(empty($data)) && empty($nome) )
        {
            $query2 = "SELECT name , birth_date, id FROM child WHERE birth_date LIKE '$data'" ;
            $resultadoquery2 = mysqli_query($link,$query2);
            echo 'Criancas<br>';

            while ($colunasquery2 = $resultadoquery2->fetch_assoc() )
            {
                echo "<a href='insercao-de-valores?estado=escolher_item&crianca=$colunasquery2[id] '>";
                echo "[$colunasquery2[name]] ($colunasquery2[birth_date])";
                echo "</a><br>";
            }
        }
        if (!(empty($data)) && !(empty($nome)) )
        {
            $query3 = "SELECT name , birth_date, id FROM child WHERE name LIKE '$nome' AND birth_date LIKE '$data'";
            $resultadoquery3 = mysqli_query($link, $query3);
            echo 'Crianca<br>';
            while ( $colunasquery3 = $resultadoquery3->fetch_assoc() )
            {
                echo "<a href='insercao-de-valores?estado=escolher_item&crianca=$colunasquery3[id]'>";
                echo "[$colunasquery3[name]] ($colunasquery3[birth_date])";
                echo "</a><br>";
            }
        }

        if ((empty($data)) && (empty($nome)))
        {
            $query = "SELECT name , birth_date, id FROM child";
            $resultadoquery = mysqli_query($link, $query);
            echo 'Crianca<br>';
            while ($colunasquery = $resultadoquery->fetch_assoc())
            {
                echo "<a href='insercao-de-valores?estado=escolher_item&crianca=$colunasquery[id]'>";
                echo "[$colunasquery[name]] ($colunasquery[birth_date])";
                echo "</a><br>";
            }

        }
    }

    else if ($_REQUEST['estado'] == 'escolher_item' )
    {
        $child_id = $_REQUEST['crianca'];
        echo "<h3>Inserção de valores - escolher item<h3>";

        $querytypeitem = 'SELECT name , id FROM item_type';
        $resultadoquerytype = mysqli_query($link, $querytypeitem);
        while ($linhasquerytype = $resultadoquerytype->fetch_assoc() )
        {
            echo "$linhasquerytype[name] :<br>";
            $queryitem = "SELECT name, item_type_id , id , state FROM item WHERE state ='active' AND item_type_id ='$linhasquerytype[id]'";
            $resultadoqueryitem = mysqli_query($link, $queryitem);
            while ($linhasqueryitem = $resultadoqueryitem->fetch_assoc())
            {
                echo "<a href='insercao-de-valores?estado=introducao&item=$linhasqueryitem[id]'>";
                echo "[ $linhasqueryitem[name] ]";
                echo "</a><br>";
            }
        }
    }
    //else if ($_REQUEST['estado'] == 'introducao')
    //{

    //}
    else if ($_REQUEST['estado'] == 'validar')
    {

    }
}
?>