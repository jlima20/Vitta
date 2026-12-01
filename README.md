# Vitta

Projeto web de bem-estar desenvolvido com PHP, MySQL, HTML, CSS e JavaScript.

## Funcionalidades

- Cadastro e login de usuários.
- Validação de formato e dígitos verificadores do CPF no navegador.
- Consulta de CEP e preenchimento de logradouro/bairro pela API ViaCEP.
- Cadastro e gerenciamento de objetivos pessoais.
- Área de perfil do usuário.
- Dicas de saúde exibidas na página inicial.
- Preferências de aparência e tamanho de fonte.

> A validação de CPF implementada no JavaScript verifica os dígitos verificadores. Ela não confirma a titularidade do documento junto à Receita Federal ou a um serviço externo.

## Tecnologias

- PHP 8 ou superior
- MySQL/MariaDB
- HTML5, CSS3 e JavaScript
- XAMPP (ambiente local recomendado)
- API pública ViaCEP para consulta de CEP

## Como executar localmente com XAMPP

1. Instale e abra o XAMPP.
2. Inicie os serviços **Apache** e **MySQL**.
3. Copie a pasta `Vitta` para `C:\xampp\htdocs\Vitta`.
4. Abra `http://localhost/phpmyadmin`.
5. Importe o arquivo `database/vitta_demo.sql`. O script cria o banco `vitta_demo` e suas tabelas.
6. Confira a configuração em `php/conexao.php`. Por padrão, ela usa `localhost`, usuário `root`, senha vazia e banco `vitta_demo`, que são os valores comuns de uma instalação local do XAMPP.
7. Acesse `http://localhost/Vitta/`.
8. Crie uma conta de teste pela tela de cadastro e entre com os dados cadastrados.

Se sua instalação local do MySQL usa credenciais diferentes, defina as variáveis de ambiente `DB_HOST`, `DB_USER`, `DB_PASSWORD` e `DB_NAME` antes de iniciar o PHP. Não publique senhas ou arquivos `.env` com credenciais.

## Banco de dados de demonstração

O arquivo `database/vitta_demo.sql` contém a estrutura das tabelas e dicas genéricas para demonstração. Ele não inclui usuários, CPFs, endereços, telefones, e-mails ou senhas reais.

Os dados inseridos durante o uso local ficam no banco MySQL da própria máquina. Não exporte esses registros pessoais para o repositório público.

## Consulta de CEP

O cadastro consulta a API ViaCEP. É necessária conexão com a internet para preencher automaticamente o endereço a partir do CEP.

## Segurança e privacidade

- Não utilize dados pessoais de terceiros para testar o sistema.
- Não publique exportações do banco de desenvolvimento que contenham dados reais.
- Utilize somente dados fictícios ou dados próprios quando fizer testes locais.
- As senhas de usuários são armazenadas com `password_hash()`.
- Este projeto é fornecido para fins educacionais e de portfólio; revise e fortaleça as validações no servidor antes de qualquer uso em produção.

