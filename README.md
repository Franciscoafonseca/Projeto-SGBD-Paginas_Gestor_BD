# Módulos PHP de Gestão de Dados

## Descrição
Este projeto corresponde apenas a uma parte de um sistema maior. Foram desenvolvidas algumas páginas específicas do projeto original, como gestão de registos, gestão de valores permitidos, inserção de valores e pesquisa. Por isso, este conjunto de ficheiros não representa a aplicação completa, mas sim apenas os módulos pedidos ou implementados nesta fase.

## Ficheiros principais
- common.php - funções auxiliares comuns, ligação à base de dados, permissões e botões de ação
- gestao-de-registos.php - listagem e inserção de registos de crianças
- gestao-de-valores-permitidos.php - consulta e inserção de valores permitidos
- insercao-de-valores.php - procura de crianças e escolha de itens para inserção de valores
- pesquisa.php - escolha de itens para pesquisa
- restantes ficheiros - módulos adicionais do projeto, alguns incompletos ou dependentes do sistema original

## Dependências
Este código foi pensado para funcionar integrado num projeto maior e depende de:
- PHP
- MySQL / MariaDB
- ambiente WordPress ou equivalente
- base de dados sgbd
- tabelas do sistema original, como child, item, item_type, subitem, subitem_allowed_value e value

## Limitação importante
Este projeto não funciona de forma totalmente autónoma, porque só contém algumas páginas do sistema original. Algumas funcionalidades dependem de:
- estrutura do projeto completo
- funções do WordPress
- utilizadores com permissões
- base de dados já criada

## Como executar sem o projeto todo
1. Instalar um ambiente local com Apache, PHP e MySQL (ex: XAMPP)
2. Colocar os ficheiros numa pasta do servidor, por exemplo:
   htdocs/sgbd/
3. Criar a base de dados:
   CREATE DATABASE sgbd;
4. Criar manualmente as tabelas necessárias para os módulos que queres testar
5. Verificar a ligação à base de dados no ficheiro common.php:
   mysqli_connect("localhost", "root", "", "sgbd");
6. Simular funções do WordPress para testes locais:
   function is_user_logged_in() { return true; }
   function current_user_can($capability) { return true; }
   function get_site_url() { return "http://localhost/sgbd"; }
   function get_permalink() { return "http://localhost/sgbd/pagina"; }
7. Iniciar Apache e MySQL
8. Abrir no navegador:
   http://localhost/sgbd/gestao-de-registos.php
   http://localhost/sgbd/gestao-de-valores-permitidos.php
   http://localhost/sgbd/insercao-de-valores.php
   http://localhost/sgbd/pesquisa.php

## O que pode ser testado
- ligação à base de dados
- listagens
- formulários
- validações
- inserções básicas
- navegação entre páginas implementadas

## O que pode não funcionar totalmente
- permissões reais de utilizador
- integração completa com WordPress
- páginas não incluídas neste conjunto
- funcionalidades dependentes do resto do sistema

## Conclusão
Este projeto representa apenas uma parte de um sistema maior. Mesmo sem o projeto completo, é possível testar localmente várias funcionalidades principais, desde que sejam recriadas as dependências mínimas necessárias.
