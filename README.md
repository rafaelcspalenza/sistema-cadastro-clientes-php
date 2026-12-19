# sistema-cadastro-clientes-php
Sistema de cadastro de clientes desenvolvido em PHP e SQL.
# Sistema de Cadastro de Clientes (PHP & SQL)

Sistema web de cadastro e gerenciamento de clientes desenvolvido com **PHP** e **MySQL/SQL**, focado na prática de integração entre formulários HTML, lógica de backend e banco de dados relacional.

![Prévia do Sistema]

##  Funcionalidades e Estrutura

* **`index.php`**: Interface principal com o formulário de cadastro de clientes.
* **`dadoscliente.php`**: Processamento dos dados enviados e exibição/listagem dos registros.
* **`conexao.php`**: Arquivo responsável pela conexão com o banco de dados.
* **`cadastro_cliente.sql`**: Script SQL para criação da estrutura do banco de dados e tabela de clientes.

## 🛠️ Tecnologias Utilizadas

* PHP
* SQL (MySQL)
* HTML / CSS

##  Como Executar Localmente

1. Certifique-se de ter um ambiente local com Apache, PHP e MySQL instalados (ex.: **XAMPP**).
2. Copie a pasta do projeto para o diretório do servidor local (no XAMPP, geralmente `htdocs/cadastro_cliente/`).
3. Inicie os serviços **Apache** e **MySQL** no painel de controle.
4. Acesse o **phpMyAdmin** (`http://localhost/phpmyadmin`), crie um banco de dados e importe o arquivo `cadastro_cliente.sql`.
5. Confira as credenciais de conexão no arquivo `conexao.php` (host, usuário, senha e nome do banco).
6. Acesse o projeto pelo navegador em: `http://localhost/cadastro_cliente/index.php`

---
Desenvolvido por **Rafael C M Spalenza**
