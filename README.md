# Sistema de Cadastro de Usuários em PHP

Este é um projeto simples de cadastro de usuários desenvolvido para fins de aprendizado em PHP e MySQL. O sistema valida se o e-mail já existe e utiliza criptografia para armazenar senhas de forma segura.

## 🚀 Tecnologias

- PHP 8.x
- MySQL (Banco de Dados)
- CSS
- JavaScript (Alertas de feedback)

## 🛠️ Funcionalidades

- [x] Cadastro de nome, e-mail e senha.
- [x] Criptografia de senha com `password_hash`.
- [x] Verificação de e-mails duplicados.
- [x] Alertas visuais de erro ou sucesso via Sessão (Session).
- [x] Visualização de Registros: Uma página dedicada que lista todos os usuários em uma tabela.

## 📋 Como configurar

1. Clone este repositório.

2. Certifique-se de ter o **XAMPP** ou **WAMP** instalado.

3. Coloque os arquivos na pasta `htdocs`.

4. Crie um banco de dados chamado `cadastro`.

5. Crie uma tabela chamada `register` com as seguintes colunas:

   - `id` (INT, Primary Key, Auto Increment)
   - `nome` (VARCHAR 100)
   - `email` (VARCHAR 100)
   - `senha` (VARCHAR 255)

6. Configure o arquivo `conn.php` com suas credenciais locais.

## 📫 Contatos

- GitHub: [https://github.com/Guilhermefneri](https://github.com/Guilhermefneri)
- LinkedIn: [https://www.linkedin.com/in/guilhermefneri/](https://www.linkedin.com/in/guilhermefneri/)
- Email: [guilhermefsneri@gmail.com](mailto:guilhermefsneri@gmail.com)
