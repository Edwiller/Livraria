# Livraria

Aplicação acadêmica em PHP para gerenciamento e venda de livros. O projeto usa arquitetura em camadas, PDO e MariaDB/MySQL.

## Execução com Docker (recomendado)

Instale o Docker Desktop e, na raiz do projeto, execute:

```bash
docker compose up -d --build
```

O ambiente disponibiliza:

- aplicação: `http://localhost:8000`;
- Adminer: `http://localhost:8080`;
- MariaDB disponível internamente para a aplicação e o Adminer.

O banco é criado e recebe a estrutura de `livraria.sql` automaticamente na primeira inicialização. Quando a aplicação e o Firefox estiverem prontos, o serviço `testes` prepara os usuários locais `Admin` e `Leitor Aurora` (senha `123456`), executa os testes de JWT e de interface e grava a saída de cada etapa em `testes/resultados/`. Cada execução bem-sucedida do teste de cadastro acrescenta um livro de teste ao catálogo. Os logs são substituídos na próxima execução. As portas da aplicação e do Adminer ficam disponíveis na máquina local.

Para acompanhar a execução:

```bash
docker compose logs -f testes
```

O serviço `testes` termina com código zero quando todas as etapas passam. Confira o resultado com `docker compose ps -a testes`.

Para acompanhar os registros dos serviços:

```bash
docker compose logs -f
```

Para encerrar sem apagar o banco:

```bash
docker compose down
```

Para recriar o banco desde o início, removendo todos os dados locais:

```bash
docker compose down -v
docker compose up -d --build
```

No Adminer, use servidor `db`, usuário `livraria`, senha `livraria` e banco `livraria`.

## Frontend e autenticação

Edite os módulos em `frontend/ts/`. Para recompilar, execute na raiz:

```bash
npx --yes --package=typescript@6.0.3 tsc -p tsconfig.json
```

Os módulos compilados em `assets/js/` acompanham o projeto. O Docker e a instalação manual servem esses arquivos diretamente.

No login, o PHP cria um JWT HS256 com validade de 300 segundos, assinado com uma chave aleatória exclusiva daquela sessão. O navegador envia o JWT e o identificador da sessão em cookies HttpOnly. Cada acesso protegido valida a assinatura, o usuário e a expiração antes de executar a operação.

Navegar em páginas protegidas, usar o teclado, clicar, editar campos ou usar a roda do mouse renova o prazo. A consulta de estado feita por `sessao.ts` apenas verifica a validade compartilhada pelas abas. Ao voltar a uma aba, a tela consulta o servidor novamente. O logout destrói a sessão e sua chave.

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
- `pedidos`: compras realizadas pelos leitores;
- `itens_pedido`: livros, quantidades e valores preservados em cada pedido.

Cada livro pertence a uma categoria e registra o usuário administrador que realizou o cadastro. Leitores podem pesquisar o catálogo, montar um carrinho, concluir compras e consultar seu histórico de pedidos. A confirmação da compra registra o pedido e reduz o estoque em uma única transação.

Administradores também podem acessar **Usuários e cargos** no painel para criar novas contas administrativas, promover leitores ou remover privilégios de outros administradores.

## Instalação manual

1. Use PHP 8.2 ou superior, MySQL/MariaDB e a extensão PDO MySQL.
2. Importe `livraria.sql` em um banco chamado `livraria`.
3. Para um banco criado por versões anteriores, execute em ordem as migrações ainda não aplicadas em `migracoes/` (`001`, `002`, `003` e `004`) em vez de importar o banco novamente. A aplicação também cria as tabelas de pedidos automaticamente no primeiro acesso ao fluxo de compras.
4. Configure `DB_HOST`, `DB_NAME`, `DB_USER` e `DB_PASSWORD` quando os valores padrão não servirem.
5. Execute `composer install` para instalar as dependências de desenvolvimento.
6. Sirva a pasta pelo Apache ou execute `php -S localhost:8000` na raiz.

No servidor embutido, acesse `http://localhost:8000`.

## Administrador de teste

O cadastro público sempre cria usuários comuns. Para criar a conta administrativa usada pelos testes, execute na raiz:

```bash
php testes/criarAdmin.php
```

Credenciais: `Admin` / `123456`.

## Testes de interface

Os testes em `testes/` usam Selenium Server, Firefox e `php-webdriver`. Por padrão, eles acessam `http://localhost:8000`. As variáveis `APP_URL` e `SELENIUM_URL` configuram os endereços da aplicação e do Selenium.

## Segurança aplicada

- hash de senhas com `password_hash`;
- consultas preparadas;
- operações administrativas protegidas por sessão e perfil;
- cadastro público sem escolha de perfil administrativo;
- exclusões por `POST`.
