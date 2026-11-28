# Livraria

Aplicação acadêmica em PHP para gerenciamento de usuários, categorias e livros. O projeto usa arquitetura em camadas, PDO e MariaDB/MySQL.

## Estrutura

- `telas`: páginas e formulários;
- `controladores`: entrada das requisições, sessão e autorização;
- `servicos`: regras de negócio e validações;
- `DAOs`: persistência por SQL/PDO;
- `DTOs`: dados transferidos entre controlador e serviço;
- `modelos`: entidades do domínio;
- `testes`: testes de interface com Selenium;
- `migracoes`: alterações para bancos existentes.

## Entidades

- `usuarios`: autenticação e perfil (`comum` ou `adm`);
- `categorias`: classificação dos livros;
- `livros`: catálogo, preço e estoque.

Cada livro pertence a uma categoria e registra o usuário administrador que realizou o cadastro.

## Instalação

1. Use PHP 8.2 ou superior, MySQL/MariaDB e a extensão PDO MySQL.
2. Importe `livraria.sql` em um banco chamado `livraria`.
3. Para um banco criado pela versão anterior, execute `migracoes/001_adicionar_categorias.sql` em vez de importar o banco novamente.
4. Configure `DB_HOST`, `DB_NAME`, `DB_USER` e `DB_PASSWORD` quando os valores padrão não servirem.
5. Execute `composer install` para instalar as dependências de desenvolvimento.
6. Sirva a pasta pelo Apache ou execute `php -S localhost:8000` na raiz.

No servidor embutido, acesse `http://localhost:8000`.

## Administrador de teste

O cadastro público sempre cria usuários comuns. Para criar a conta administrativa usada pelos testes, execute na raiz:

```bash
php testes/criarAdmin.php
```

Credenciais: `adm@email.com` / `123456`.

## Testes de interface

Os testes em `testes/` usam Selenium Server, Firefox e `php-webdriver`. Os endereços dos testes pressupõem o projeto disponível em `http://localhost/livraria`.

## Segurança aplicada

- hash de senhas com `password_hash`;
- consultas preparadas;
- operações administrativas protegidas por sessão e perfil;
- cadastro público sem escolha de perfil administrativo;
- exclusões por `POST`.
