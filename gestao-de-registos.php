<?php
require_once("custom/php/common.php");
/*Botao para voltar para trás*/
VoltarAtras();
$connection = init_page("manage_records");

/*Se o estado não está def. ou seja quando abre a pagina entra no bloco else e só entra
neste bloco depois de o estado estar defenido e ser validar*/

if (isset($_REQUEST["estado"]))
{
    if ($_REQUEST["estado"] == "validar")
    {
        $estado = $_REQUEST["estado"];
        /*true para quando dá erros*/
        function ErrosCrianca()
        {
            if (empty($_REQUEST["nome_crianca"]))
            {
                $_SESSION["nome_crianca_err"] = "Introduza um nome";
                return true;
            }
            /*caso em que o nome tem apenas letras podendo conter espaços*/
            elseif (!preg_match("/^[a-zA-Z\s]+$/", $_REQUEST["nome_crianca"]))
            {
                $_SESSION["nome_crianca_err"] = "Introduza um nome válido";
                return true;
            } 
            /*valido*/
            else 
            {
                $_SESSION["nome_crianca"] = $_REQUEST["nome_crianca"];
                return false;
            }
        }
        function ErrosCriancaNascimento(){
            if (empty($_REQUEST["crianca_nascimento"]))
            {
                $_SESSION["crianca_nascimento_err"] = "Introduza uma data de nascimento";
                return true;
            }
            /*YYYY-MM-DD*/
            if (!preg_match("/^\d{4}-\d{2}-\d{2}$/", $_REQUEST["crianca_nascimento"]))
            {
                $_SESSION["crianca_nascimento_err"] = "Introduza uma data de nascimento válida";
                return true;
            }
            /*transforma 3 variaveis e divide por - porque a data é como fosse uma string desde
            genero YYYY-MM-DD */
            /*explode origina uma array de substrings [0],[1],[2], sendo associadas  */
            /*intval transforma em int*/
            $temp= explode('-', $_REQUEST["crianca_nascimento"]);
            $ano=intval($temp[0]);
            $mes=intval($temp[1]);
            $dia=intval($temp[2]);
            /*ao transformar para intval remove o 0 por i.e 02*/
            /*fazer o caso de fevereiro*/
            if (!($ano > 1900 && $mes >= 1 && $mes <= 12 && $dia >= 1 && $dia <= 31))
            {
                $_SESSION["crianca_nascimento_err"] = "Introduza uma data de nascimento válida";
                return true;
            }
            $_SESSION["crianca_nascimento"] = $_REQUEST["crianca_nascimento"];
            return false;
        }
        function ErrosEncEducacao()
        {
            if (empty($_REQUEST["nome_enc"])) 
            {
                $_SESSION["nome_enc_err"] = "Introduza um encarregado de educação";
                return true;
            } 
            elseif (!preg_match("/^[a-zA-Z]+$/", $_REQUEST["nome_enc"])) 
            {
                $_SESSION["nome_enc_err"] = "Introduza um encarregado de educação válido";
                return true;
            } 
            else 
            {
                $_SESSION["nome_enc"] = $_REQUEST["nome_enc"];
                return false;
            }
        }

        function ErrosTelfEnc()
        {
            if (isset($_REQUEST["telf_enc"])) 
            {
                if (empty($_REQUEST["telf_enc"])) 
                {
                    $_SESSION["telf_enc_err"] = "Introduza um número de telefone";
                    return true;
                } 
                elseif (!preg_match("/^\d{9}$/", $_REQUEST["telf_enc"]))
                {
                    $_SESSION["telf_enc_err"] = "Introduza um número de telefone válido";
                    return true;

                }
                else
                {
                    $_SESSION["telf_enc"] = $_REQUEST["telf_enc"];
                    return false;
                }

            }
        }
        function ErrosEmail()
        {
            if (empty($_REQUEST["email_enc"]))
            {
                $_SESSION["email_enc"] = NULL;
                return false;
            }
            elseif (!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $_REQUEST["email_enc"])) {
                $_SESSION["email_enc_err"] = "Introduza um email válido";
                return true;
            }
            else
            {
                $_SESSION["email_enc"] = $_REQUEST["email_enc"];
            }
        }
        if (FormularioErros())
        {
            echo "<p></p><hr>";
            echo "<h3>Dados de registo - Validação<h3>";
            echo "<p></p><hr>";
            echo "<p></p>";
            echo "<p>Deseja mesmo inserir os seguintes dados?</p>";
            echo "<p> Nome completo: " . $_SESSION["nome_crianca"] . "</p>";
            echo "<p> Data de nascimento: ". $_SESSION["crianca_nascimento"] . "</p>";
            echo "<p> Nome completo do encarregado de educação: " . $_SESSION["nome_enc"] . "</p>";
            echo "<p> Telefone do encarregado de educação: " . $_SESSION["telf_enc"] . "</p>";
            echo "<p> Endereço de e-mail do tutor: " . $_SESSION["email_enc"] . "</p>";
            echo '<form>

            <input type="hidden" name="nome_crianca" value="' . $_SESSION["nome_crianca"] . '">
            <input type="hidden" name="crianca_nascimento" value="' . $_SESSION["crianca_nascimento"] . '">
            <input type="hidden" name="nome_enc" value="' . $_SESSION["nome_enc"] . '">
            <input type="hidden" name="telf_enc" value="' . $_SESSION["telf_enc"] . '">
            <input type="hidden" name="email_enc" value="' . $_SESSION["email_enc"] . '">
            <input type="hidden" name="estado" value="inserir">
            <input type="submit" value="Submit">
          </form>';
        }
    }
    
    /*Insercao na base de dados*/
    elseif($_REQUEST["estado"] == "inserir")
    {
        $estado = $_REQUEST["estado"];
        echo "<p></p><hr>";
        echo "<h3> Dados de registo - Inserção";
        echo "<p></p><hr>";
        $_SESSION["nome_crianca"]=$_REQUEST["nome_crianca"];
        $_SESSION["crianca_nascimento"]=$_REQUEST["crianca_nascimento"];
        $_SESSION["nome_enc"]=$_REQUEST["nome_enc"];
        $_SESSION["telf_enc"]=$_REQUEST["telf_enc"];
        $_SESSION["email_enc"]=$_REQUEST["email_enc"];
        function MAXID($connection){
            $sqlmaxid="SELECT MAX(child.id) FROM `child`;";
            $sqlmaxidresultado = mysqli_query($connection, $sqlmaxid);
            if (mysqli_num_rows($sqlmaxidresultado) > 0)
            {
                $MAXID_array = mysqli_fetch_row($sqlmaxidresultado);
            }
            return $MAXID_array[0];
        }
        $colunaidnew = (int) MAXID($connection) + 1;
        $sqlinserir = "INSERT INTO `child` (`id`, `name`, `birth_date`, `tutor_name`, `tutor_phone`, `tutor_email`) 
        VALUES ('$colunaidnew', '$_SESSION[nome_crianca]', '$_SESSION[crianca_nascimento]', '$_SESSION[nome_enc]', 
        '$_SESSION[telf_enc]', '$_SESSION[email_enc]')";

        $resultado = mysqli_query($connection, $sqlinserir);
        if($resultado)
        {
            echo "Inseriu os dados com sucesso<p></p>";
            echo "<a href=/sgbd/gestao-de-registos>Inserir dados de outra criança</a>";
        }
        else
        {
            echo "Erro de inserção";
        }

    }


}
/*Caso DEFAULT*/
else
{
    GestaoRegistosTabela($connection);
    echo "<p></p><hr>";
    echo '<h3>Dados de registo - Introdução</h3>';
    echo "<p></p><hr>";
    echo "<h4>Introduza os dados pessoais básicos da criança: <h4>";
    echo "<p></p>";
    Formulario();


}
function FormularioErros()
{
    if (ErrosCrianca())
    {
        echo $_SESSION["nome_crianca_err"];
        echo "<p></p>";
    }
    if (ErrosCriancaNascimento())
    {
        echo $_SESSION["crianca_nascimento_err"];
        echo "<p></p>";
    }
    if (ErrosEncEducacao())
    {
        echo $_SESSION["nome_enc_err"];
        echo "<p></p>";
    }
    if (ErrosTelfEnc())
    {
        echo $_SESSION["telf_enc_err"];
        echo "<p></p>";
    }
    if (ErrosEmail())
    {
        echo $_SESSION["email_enc_err"];
        echo "<p></p>";
    } 
    elseif(
        ErrosCrianca() || ErrosCriancaNascimento() || ErrosEncEducacao() || ErrosTelfEnc()
        || ErrosEmail()
    )
    {
    } else
    {
        return true;
    }

}

function Formulario()
{
    // $name_err=$crianca_nascimento_err=$nome_enc_err=$telf_enc_err=$email_enc_err="";

    echo '
<form>
        <label for="nome_crianca">Nome completo:</label><br>
        <input type="text" id="nome_crianca" name="nome_crianca">

        <label for="crianca_nascimento">Data de nascimento:</label><br>
        <input maxlength="10" input type="text" id="crianca_nascimento" name="crianca_nascimento"
        
        <label for="nome_enc">Nome completo do encarregado de educação:</label><br>
        <input type="text" id="nome_enc" name="nome_enc"
        
        <label for="telf_enc">Telefone do encarregado de educação:</label><br>
        <input maxlength="9"input type="text" id="telf_enc" name="telf_enc"
        
        <label for="email_enc">Endereço de e-mail do tutor:</label><br>
        <input type="text" id="email_enc" name="email_enc">

        <input type="hidden" name="estado" value="validar">

        <input type="submit" value="Submit">
</form>';
}

function GestaoRegistosTabela($connection)
{
    $sql = "SELECT name, birth_date, tutor_name, tutor_phone, tutor_email FROM child ORDER BY `child`.`name` ASC";
    $result = mysqli_query($connection, $sql);
    $sql2 = "SELECT DISTINCT item.id, item.name 
    AS nome, value.date,value.value,subitem.name,value.producer FROM item 
    INNER JOIN subitem ON subitem.item_id = item.id INNER JOIN value ON 
    value.subitem_id = subitem.id WHERE value.child_id = child_id ORDER BY item.name;
            ";
    $resultadoquerya=mysqli_query($connection, $sql2);
    /* $result2 = mysqli_query($link, $sql2); */
    if (mysqli_num_rows($result) > 0)
    {
        echo '<table><thead>
        <tr>
            <th>Nome</th>
            <th>Data de nascimento</th>
            <th>Enc. de educação</th>
            <th>Telefone do Enc.</th>
            <th>e-mail</th>
            <th>registos</th>
        </tr>
            </thead><tbody>';
        /*/thead fecha o header da table e depois inicia tbody o corpo*/
        while ($row = mysqli_fetch_assoc($result))
        {
            echo "<tr>
                    <td>{$row['name']}</td>
                    <td>{$row['birth_date']}</td>
                    <td>{$row['tutor_name']}</td>
                    <td>{$row['tutor_phone']}</td>
                    <td>{$row['tutor_email']}</td>
                    <td>{NULL}</td>
                    </tr>";
            
        }
    
            
       echo '</tbody></table>';
    
       
        /*Fecha a tabela e o o corpo*/

    }
    else
    {
        echo "Não há crianças";
    }
    mysqli_close($connection);
}
?>