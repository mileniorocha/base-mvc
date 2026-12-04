# Base MVC em PHP

Projeto base em **PHP puro** (sem framework) organizado no padrão **MVC**, com **Tailwind CSS**, **MySQL** e tudo rodando em **Docker**.

O objetivo é ter uma estrutura simples de entender, mas organizada e segura, para servir de ponto de partida para novos sistemas.

---

## Sumário

1. [O que já vem pronto](#1-o-que-já-vem-pronto)
2. [Tecnologias](#2-tecnologias)
3. [Instalação](#3-instalação)
4. [Comandos do dia a dia](#4-comandos-do-dia-a-dia)
5. [Estrutura de pastas](#5-estrutura-de-pastas)
6. [Como uma requisição funciona](#6-como-uma-requisição-funciona)
7. [Rotas](#7-rotas)
8. [Camadas do MVC](#8-camadas-do-mvc)
9. [Bibliotecas internas (App/Lib)](#9-bibliotecas-internas-applib)
10. [Funções auxiliares das Views](#10-funções-auxiliares-das-views)
11. [Visual com Tailwind CSS](#11-visual-com-tailwind-css)
12. [Banco de dados](#12-banco-de-dados)
13. [Exemplo completo: cadastro de Marcas](#13-exemplo-completo-cadastro-de-marcas)
14. [Atividade: cadastro de Produtos](#14-atividade-cadastro-de-produtos)
15. [Segurança](#15-segurança)
16. [Variáveis do .env](#16-variáveis-do-env)
17. [Colocando em produção](#17-colocando-em-produção)
18. [Solução de problemas](#18-solução-de-problemas)

---

## 1. O que já vem pronto

| Página    | Endereço  | Acesso       | Descrição                                                     |
|-----------|-----------|--------------|---------------------------------------------------------------|
| Home      | `/`       | Pública      | Página inicial. Mostra opções extras para quem está logado.   |
| Login     | `/login`  | Pública      | Autenticação com e-mail e senha.                               |
| Status    | `/status` | Pública      | Diagnóstico da aplicação, do PHP e do banco de dados.          |
| Marcas    | `/marca`  | Exige login  | Cadastro completo (listar, cadastrar, editar, excluir).        |

Além disso:

- Mensagens de sucesso, erro, aviso e informação após cada ação
- Proteção contra SQL Injection, XSS, CSRF e força bruta no login
- Sessão que expira por inatividade
- Layout responsivo (funciona no celular)
- Páginas de erro 404 e 500

---

## 2. Tecnologias

| Tecnologia     | Versão | Para que serve                         |
|----------------|--------|----------------------------------------|
| PHP            | 8.5    | Linguagem do back-end                  |
| Apache         | 2.4    | Servidor web                           |
| MySQL          | 8.0    | Banco de dados                         |
| Tailwind CSS   | 4.3    | Estilo das páginas                     |
| Composer       | 2      | Autoload das classes (PSR-4)           |
| phpMyAdmin     | -      | Gerenciar o banco pelo navegador       |
| Docker Compose | -      | Sobe todos os serviços com um comando  |

---

## 3. Instalação

### Pré-requisito

Instale o [Docker Desktop](https://www.docker.com/products/docker-desktop/) e **deixe-o aberto**.
Não é preciso instalar PHP, MySQL, Apache, Composer nem Node.js no seu computador.

### Passo a passo

```bash
# 1. Entre na pasta do projeto
cd base-mvc

# 2. Crie o arquivo de configuração a partir do modelo
cp .env.example .env          # Linux / macOS / Git Bash
copy .env.example .env        # Windows (PowerShell ou CMD)

# 3. (Opcional) Para ver os detalhes dos erros na tela enquanto programa,
#    abra o .env e mude para APP_DEBUG=true. Nunca faça isso em produção.

# 4. Suba os containers (a primeira vez demora alguns minutos)
docker compose up -d --build
```

### Acesse

| Serviço     | Endereço                                   |
|-------------|--------------------------------------------|
| Aplicação   | http://localhost:8080                      |
| Status      | http://localhost:8080/status               |
| phpMyAdmin  | http://localhost:8081                      |
| MySQL       | `localhost:3307` (DBeaver, Workbench etc.) |

**Usuário de teste:** `admin@admin.com` / `admin123`

> As credenciais do phpMyAdmin e do MySQL são as do `.env` (`DB_USER` e `DB_PASSWORD`).
> O phpMyAdmin só sobe porque o `.env` tem `COMPOSE_PROFILES=dev`. Em produção, deixe essa variável vazia.

### Containers criados

| Container            | Função                                                      |
|----------------------|-------------------------------------------------------------|
| `base-mvc-app`       | PHP 8.5 + Apache: executa a aplicação                       |
| `base-mvc-db`        | MySQL 8: banco de dados                                     |
| `base-mvc-tailwind`  | Recompila o CSS automaticamente quando uma View é alterada  |
| `base-mvc-phpmyadmin`| Interface web do banco (só em desenvolvimento)             |

---

## 4. Comandos do dia a dia

```bash
docker compose up -d             # liga tudo
docker compose down              # desliga tudo (os dados do banco são mantidos)
docker compose ps                # mostra os containers e se estão rodando
docker compose logs -f app       # acompanha os logs/erros do PHP
docker compose logs -f tailwind  # acompanha a compilação do CSS
docker compose restart app       # reinicia só a aplicação
docker compose exec app bash     # abre um terminal dentro do container PHP
docker compose down -v           # desliga e APAGA o banco (recria do zero na próxima subida)
docker compose up -d --build     # reconstrói as imagens (após mudar Dockerfile ou docker/)
```

Abrir o MySQL pelo terminal:

```bash
docker compose exec db sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"'
```

---

## 5. Estrutura de pastas

```
base-mvc/
├── App/
│   ├── App.php                   # Roteador: transforma a URL em controller + ação
│   ├── Config/
│   │   └── config.php            # Carrega o .env e define as constantes globais
│   ├── Controllers/              # Recebem a requisição e decidem o que fazer
│   │   ├── Controller.php        # Classe base: render, redirect, exigeLogin, exigePost
│   │   ├── HomeController.php
│   │   ├── LoginController.php
│   │   ├── MarcaController.php   # Exemplo de CRUD completo
│   │   └── StatusController.php
│   ├── Lib/                      # Classes de apoio (infraestrutura)
│   │   ├── Auth.php              # Usuário logado
│   │   ├── Conexao.php           # Conexão PDO com o banco
│   │   ├── Csrf.php              # Token de proteção dos formulários
│   │   ├── Env.php               # Leitura do arquivo .env
│   │   ├── Erro.php              # Exibe as páginas de erro
│   │   ├── Mensagem.php          # Mensagens para o usuário (sucesso, erro...)
│   │   ├── Seguranca.php         # Cabeçalhos HTTP de segurança
│   │   ├── Sessao.php            # Inicialização segura da sessão
│   │   └── funcoes.php           # Funções auxiliares das Views: e(), url()...
│   ├── Models/
│   │   ├── DAO/                  # Acesso ao banco: TODO o SQL fica aqui
│   │   ├── Entidades/            # Classes que representam as tabelas
│   │   └── Validacao/            # Regras de validação dos dados
│   ├── Services/                 # Regras de negócio que não pertencem a uma única entidade
│   │   └── LimiteLogin.php       # Bloqueio por excesso de tentativas de login
│   └── Views/                    # HTML das páginas
│       ├── layouts/              # Estrutura da página (padrao = com menu, simples = sem menu)
│       ├── partials/             # Pedaços reutilizados: menu, rodapé, mensagens...
│       ├── error/                # Página de erro (404 / 500)
│       ├── home/ login/ marca/ status/
├── database/
│   └── init.sql                  # Cria as tabelas e os dados iniciais
├── docker/                       # Configurações dos containers
│   ├── apache/seguranca.conf
│   ├── php/seguranca.ini
│   └── tailwind/                 # Imagem e script que compilam o CSS
├── public/                       # ÚNICA pasta acessível pelo navegador
│   ├── index.php                 # Front controller: toda requisição começa aqui
│   ├── .htaccess                 # Redireciona as URLs para o index.php
│   └── assets/
│       ├── css/app.css           # CSS GERADO pelo Tailwind (não edite)
│       ├── js/app.js             # JavaScript da aplicação
│       └── img/
├── resources/
│   └── css/app.css               # CSS de ENTRADA do Tailwind (edite este)
├── .env.example                  # Modelo de configuração (vai para o Git)
├── .env                          # Sua configuração (NÃO vai para o Git)
├── composer.json                 # Autoload PSR-4: namespace App\ = pasta App/
├── docker-compose.yml
└── Dockerfile
```

> **Por que só a pasta `public/` é acessível?** O Apache aponta para `public/`. Assim, ninguém consegue abrir pelo navegador o `.env` (com as senhas), o código PHP ou o `vendor/`.

---

## 6. Como uma requisição funciona

Exemplo: o usuário abre `http://localhost:8080/marca/editar/3`

```
1. public/.htaccess        A URL não é um arquivo real, então manda para o index.php
2. public/index.php        Carrega o autoload, o config.php, os cabeçalhos de segurança e a sessão
3. App/App.php             Lê o caminho da URL: controller = marca, ação = editar, parâmetros = [3]
4. MarcaController         O construtor confere o login; editar('3') busca a marca no banco
5. MarcaDAO (Model)        Executa: SELECT * FROM marca WHERE id = :id
6. render()                Junta o layout + a view marca/formulario.php e envia o HTML
```

Se der erro em qualquer etapa, o `public/index.php` captura a exceção e a classe `Erro` exibe a página 404 ou 500.

---

## 7. Rotas

As rotas são **automáticas**, baseadas no nome do controller e do método:

```
/controller/acao/parametro1/parametro2
```

| URL                    | Controller           | Método chamado        |
|------------------------|----------------------|-----------------------|
| `/`                    | `HomeController`     | `index()`             |
| `/login`               | `LoginController`    | `index()`             |
| `/login/entrar`        | `LoginController`    | `entrar()`            |
| `/marca/editar/3`      | `MarcaController`    | `editar('3')`         |

Regras:

- O nome do controller na URL vira `NomeController` (ex.: `/produto` → `ProdutoController`).
- Sem ação na URL, é chamado o método `index()`.
- Os parâmetros chegam como **texto** (`string`) nos argumentos do método.
- Só métodos **`public`** viram rotas. Métodos `private`/`protected` ficam inacessíveis pela URL; use-os para funções auxiliares.

### Rotas existentes

| Método | URL                       | O que faz                         | Login |
|--------|---------------------------|-----------------------------------|:-----:|
| GET    | `/`                       | Página inicial                    |       |
| GET    | `/login`                  | Formulário de login               |       |
| POST   | `/login/entrar`           | Autentica                         |       |
| POST   | `/login/sair`             | Encerra a sessão                  |   ✔   |
| GET    | `/status`                 | Status do sistema                 |       |
| GET    | `/status/json`            | Status em JSON (para monitoramento) |     |
| GET    | `/marca`                  | Lista as marcas                   |   ✔   |
| GET    | `/marca/cadastro`         | Formulário de nova marca          |   ✔   |
| POST   | `/marca/salvar`           | Grava nova marca                  |   ✔   |
| GET    | `/marca/editar/{id}`      | Formulário de edição              |   ✔   |
| POST   | `/marca/atualizar/{id}`   | Grava a edição                    |   ✔   |
| POST   | `/marca/excluir/{id}`     | Exclui a marca                    |   ✔   |

> **Regra importante:** tudo que **altera dados** (salvar, atualizar, excluir, sair) usa **POST** com token CSRF. Nunca use um link (GET) para excluir algo.

---

## 8. Camadas do MVC

### Controller (`App/Controllers`)

Recebe a requisição, chama o Model e escolhe a View. **Não escreve SQL nem HTML.**

Todo controller herda de `Controller`, que oferece:

| Método                                    | Para que serve                                                         |
|-------------------------------------------|------------------------------------------------------------------------|
| `$this->render('pasta/view', [...])`      | Exibe uma view dentro do layout. O array vira variáveis na view.       |
| `$this->render('pasta/view', [...], 'simples')` | Usa o layout sem menu (como na tela de login).                   |
| `$this->redirect('/caminho')`             | Redireciona para outra página e encerra a execução.                    |
| `$this->exigeLogin()`                     | Manda para o login se ninguém estiver logado.                          |
| `$this->exigePost('/voltar')`             | Garante que veio de um formulário POST com token CSRF válido.          |

Para proteger **todas** as ações de um controller, chame `exigeLogin()` no construtor (veja `MarcaController`). Para proteger só algumas, chame no início de cada método.

### Model (`App/Models`)

Dividido em três partes, cada uma com uma responsabilidade:

| Pasta         | Responsabilidade                                    | Exemplo                 |
|---------------|-----------------------------------------------------|-------------------------|
| `Entidades/`  | Representa uma linha da tabela (atributos + getters/setters) | `Marca.php`    |
| `DAO/`        | Executa o SQL daquela tabela                        | `MarcaDAO.php`          |
| `Validacao/`  | Confere se os dados são válidos antes de salvar     | `MarcaValidador.php`    |

**Entidade:** os nomes dos atributos devem ser **iguais aos nomes das colunas**. Assim o PDO preenche o objeto sozinho com `PDO::FETCH_CLASS`.

**DAO:** herda de `BaseDAO`, que fornece a conexão (`$this->conexao`) e o método `query()`:

```php
// Sempre com parâmetros (:nome), nunca concatenando variáveis no SQL
$stmt = $this->query('SELECT * FROM marca WHERE id = :id', [':id' => $id]);

$stmt->fetchObject(Marca::class);                    // um objeto (ou false)
$stmt->fetchAll(PDO::FETCH_CLASS, Marca::class);     // lista de objetos
$stmt->fetchColumn();                                // um único valor (ex.: COUNT)
$this->conexao->lastInsertId();                      // id do último INSERT
```

**Validador:** recebe a entidade e devolve um array de erros por campo. Array vazio significa dados válidos.

```php
$erros = $this->validador->validar($marca);   // ['nome' => 'Informe o nome da marca.']
```

### View (`App/Views`)

Só exibe dados. **Não acessa o banco.**

- Cada página fica em `App/Views/<controller>/<pagina>.php`.
- O layout (`layouts/padrao.php`) monta a estrutura: `head` → `menu` → `mensagens` → **sua view** → `rodapé`.
- Declare no topo de cada view as variáveis que ela recebe. Isso ajuda o editor e quem lê o código:

```php
<?php
/**
 * @var \App\Models\Entidades\Marca[] $marcas
 */
?>
```

Variáveis disponíveis em **todas** as views (criadas pelo `render()`):

| Variável        | Conteúdo                                                |
|-----------------|---------------------------------------------------------|
| `$usuario`      | Usuário logado (`id`, `nome`, `email`) ou `null`        |
| `$paginaAtual`  | Nome do controller atual (usado para destacar o menu)   |
| `$mensagens`    | Mensagens pendentes (exibidas pelo partial `mensagens`) |
| `$titulo`       | Título da página, se o controller enviou                |

### Services (`App/Services`)

Regras de negócio que envolvem mais de uma coisa ou que não pertencem a uma entidade específica. Exemplo: `LimiteLogin` conta tentativas, lê a configuração do `.env` e decide se o login está bloqueado.

---

## 9. Bibliotecas internas (App/Lib)

### Requisicao: dados enviados pelo usuário

Use no lugar de `$_POST` e `$_GET`:

```php
use App\Lib\Requisicao;

$nome  = Requisicao::post('nome');    // sempre string ('' se não veio)
$busca = Requisicao::get('busca');
```

**Por quê?** Um atacante pode enviar `nome[]=x` e o PHP transforma isso em **array**, o que gera erros ou grava "Array" no banco. `Requisicao` sempre devolve texto.

### Mensagem: avisos para o usuário

Grave a mensagem e redirecione. Ela aparece **uma única vez** na próxima página.

```php
use App\Lib\Mensagem;

Mensagem::sucesso('Marca cadastrada com sucesso.');   // verde, some sozinha
Mensagem::info('Entre para continuar.');              // azul, some sozinha
Mensagem::aviso('Informe seu e-mail.');               // amarela, some sozinha
Mensagem::erro('Não foi possível excluir.');          // vermelha, fica até o usuário fechar

$this->redirect('/marca');
```

> Erros de **campo de formulário** (ex.: "nome obrigatório") não usam `Mensagem`: são exibidos embaixo do próprio campo, como no formulário de marcas.

### Auth: usuário logado

```php
use App\Lib\Auth;

Auth::estaLogado();     // true / false
Auth::usuario();        // ['id' => 1, 'nome' => '...', 'email' => '...'] ou null
Auth::logar($usuario);  // recebe uma entidade Usuario
Auth::deslogar();
```

Nas views, use a variável `$usuario`, que já vem pronta.

### Csrf: proteção dos formulários

Todo formulário POST precisa do campo do token, e toda ação que o recebe precisa conferir:

```php
<!-- Na view -->
<form method="post" action="<?= url('/marca/salvar') ?>">
    <?= campoCsrf() ?>
    ...
</form>
```

```php
// No controller
public function salvar(): void
{
    $this->exigePost('/marca');   // confere o método POST e o token
    ...
}
```

### Outras

| Classe       | Responsabilidade                                                      |
|--------------|-----------------------------------------------------------------------|
| `Env`        | Lê o `.env`. Uso: `Env::get('APP_NAME', 'valor padrão')`              |
| `Requisicao` | Também informa o método (`ehPost()`) e o caminho da URL (`caminho()`) |
| `Conexao`    | Cria uma única conexão PDO (Singleton) com o banco                    |
| `Sessao`     | Inicia a sessão com cookies seguros e controla a inatividade          |
| `Seguranca`  | Envia os cabeçalhos HTTP de segurança e informa o IP do visitante     |
| `Erro`       | Exibe a página de erro e registra erros 500 no log                    |

---

## 10. Funções auxiliares das Views

Definidas em `App/Lib/funcoes.php` e disponíveis em qualquer lugar.

| Função                       | Exemplo                                     | Resultado                                  |
|------------------------------|---------------------------------------------|--------------------------------------------|
| `e($texto)`                  | `<?= e($marca->getNome()) ?>`               | Texto escapado (**sempre** use para exibir dados) |
| `url($caminho)`              | `<?= url('/marca') ?>`                      | `http://localhost:8080/marca`              |
| `asset($caminho)`            | `<?= asset('/assets/js/app.js') ?>`         | URL do arquivo com `?v=` para evitar cache antigo |
| `campoCsrf()`                | `<?= campoCsrf() ?>`                        | `<input type="hidden" name="csrf" ...>`    |
| `dataBr($data)`              | `<?= dataBr($marca->getCriadoEm()) ?>`      | `03/12/2026`                               |
| `dataBr($data, true)`        |                                             | `03/12/2026 14:30`                         |
| `iniciais($nome)`            | `iniciais('Maria Souza')`                   | `MS`                                       |
| `selo($ok, $texto)`          | `<?= selo(true, 'Ativo') ?>`                | Selo verde (ou vermelho se `false`)        |

### JavaScript pronto (`public/assets/js/app.js`)

Use pelos atributos HTML, sem escrever JavaScript:

| Atributo                         | Efeito                                              |
|----------------------------------|-----------------------------------------------------|
| `<form data-confirmar="Mensagem">` | Abre a janela de confirmação antes de enviar o formulário. Opcionais: `data-confirmar-titulo` e `data-confirmar-botao` (texto do botão) |
| `data-mostrar-senha="idDoCampo"` | Botão que mostra/oculta a senha                     |
| `data-menu-toggle="idDoMenu"`    | Abre/fecha o menu no celular                        |

> **Não escreva `<script>` nem `style="..."` dentro do HTML.** A política de segurança (CSP) bloqueia código inline. Coloque o JavaScript em `public/assets/js/app.js` e use classes do Tailwind para estilo.

---

## 11. Visual com Tailwind CSS

### Como funciona

1. Você escreve classes do Tailwind direto no HTML das Views: `class="rounded-lg bg-white p-6"`.
2. O container `base-mvc-tailwind` verifica as Views **a cada segundo**.
3. Quando algo muda, ele gera o arquivo `public/assets/css/app.css` só com as classes usadas.
4. Atualize o navegador (F5).

Não precisa instalar nada nem rodar comando: basta o container estar ligado.
Documentação das classes: https://tailwindcss.com/docs

### Componentes prontos

Definidos em `resources/css/app.css` para padronizar o visual:

| Classe                    | Uso                                     |
|---------------------------|-----------------------------------------|
| `cartao`                  | Caixa branca com borda e sombra          |
| `rotulo`                  | `<label>` de formulário                  |
| `campo`                   | `<input>`, `<select>` e `<textarea>`     |
| `btn btn-primario`        | Botão principal                          |
| `btn btn-secundario`      | Botão secundário (branco)                |
| `btn btn-perigo`          | Botão de ação destrutiva (vermelho)      |
| `selo selo-ok` / `selo-erro` / `selo-neutro` | Etiquetas de status  |

```html
<div class="cartao">
    <label for="nome" class="rotulo">Nome</label>
    <input id="nome" name="nome" class="campo">
    <button class="btn btn-primario mt-4">Salvar</button>
</div>
```

### Trocar a cor principal do sistema

A cor principal se chama **`primaria`** (`bg-primaria-600`, `text-primaria-700`...). Para mudar o sistema inteiro, edite as variáveis `--color-primaria-*` no bloco `@theme` de `resources/css/app.css`. Os valores de cada paleta estão em https://tailwindcss.com/docs/colors.

> Edite **`resources/css/app.css`** (entrada). O arquivo `public/assets/css/app.css` é gerado automaticamente e será sobrescrito.

---

## 12. Banco de dados

### Tabelas

| Tabela             | Conteúdo                                              |
|--------------------|-------------------------------------------------------|
| `usuario`          | Usuários do sistema (senha guardada com hash)         |
| `marca`            | Marcas (exemplo de cadastro)                          |
| `login_tentativa`  | Tentativas de login recentes (proteção contra força bruta) |

### Criação automática

O arquivo `database/init.sql` roda **somente na primeira vez** que o container do MySQL é criado.
Se você alterar o `init.sql` depois, escolha uma opção:

- **Recriar o banco do zero** (apaga todos os dados):
  ```bash
  docker compose down -v
  docker compose up -d
  ```
- **Manter os dados:** rode só o SQL novo pelo phpMyAdmin (aba *SQL*) ou pelo terminal (veja [Comandos do dia a dia](#4-comandos-do-dia-a-dia)). Coloque o mesmo SQL no `init.sql` para os colegas terem a tabela também.

### Criar um novo usuário

As senhas são guardadas com `password_hash()`, então não dá para inserir a senha em texto puro. Gere o hash assim:

```bash
docker compose exec app php -r "echo password_hash('nova_senha', PASSWORD_DEFAULT), PHP_EOL;"
```

E insira o resultado:

```sql
INSERT INTO usuario (nome, email, senha) VALUES ('Maria Souza', 'maria@exemplo.com', 'COLE_O_HASH_AQUI');
```

---

## 13. Exemplo completo: cadastro de Marcas

O cadastro de marcas é o **modelo** para todos os próximos cadastros. Estude os arquivos nesta ordem:

| Ordem | Arquivo                                     | O que observar                                              |
|:-----:|---------------------------------------------|-------------------------------------------------------------|
| 1     | `database/init.sql`                         | A tabela `marca`                                            |
| 2     | `App/Models/Entidades/Marca.php`            | Atributos com o mesmo nome das colunas                      |
| 3     | `App/Models/DAO/MarcaDAO.php`               | `listar`, `buscar`, `existeNome`, `salvar`, `atualizar`, `excluir` |
| 4     | `App/Models/Validacao/MarcaValidador.php`   | Regras: obrigatório, tamanho, nome repetido                 |
| 5     | `App/Controllers/MarcaController.php`       | Login no construtor, uma ação por rota, métodos auxiliares `private` |
| 6     | `App/Views/marca/index.php`                 | Tabela, lista vazia, exclusão por POST com confirmação       |
| 7     | `App/Views/marca/formulario.php`            | **Um único formulário** para cadastrar e editar; erro embaixo do campo |
| 8     | `App/Views/partials/menu.php`               | Link "Marcas" visível só para quem está logado               |

### Fluxo de cadastro

```
GET  /marca/cadastro  -> exibe o formulário vazio
POST /marca/salvar    -> preenche a entidade com os dados do formulário (Requisicao::post)
                      -> valida
                         ├── com erro: mostra o formulário de novo, com os dados digitados e o erro no campo
                         └── sem erro: salva, grava Mensagem::sucesso() e redireciona para /marca
```

A edição segue o mesmo fluxo, com `editar/{id}` e `atualizar/{id}`.

---

## 14. Atividade: cadastro de Produtos

Crie o cadastro de **produtos** seguindo o modelo das marcas. Cada produto **pertence a uma marca**.

### Passo 1: tabela

Rode no phpMyAdmin e adicione também no final do `database/init.sql`:

```sql
CREATE TABLE IF NOT EXISTS produto (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100)  NOT NULL,
    preco      DECIMAL(10,2) NOT NULL,
    marca_id   INT           NOT NULL,
    criado_em  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (marca_id) REFERENCES marca (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Passo 2: arquivos a criar

| Arquivo                                       | Copie a ideia de                  |
|-----------------------------------------------|-----------------------------------|
| `App/Models/Entidades/Produto.php`            | `Marca.php`                       |
| `App/Models/DAO/ProdutoDAO.php`               | `MarcaDAO.php`                    |
| `App/Models/Validacao/ProdutoValidador.php`   | `MarcaValidador.php`              |
| `App/Controllers/ProdutoController.php`       | `MarcaController.php`             |
| `App/Views/produto/index.php`                 | `marca/index.php`                 |
| `App/Views/produto/formulario.php`            | `marca/formulario.php`            |

E adicione o link **Produtos** em `App/Views/partials/menu.php`, dentro do `if ($usuario)`.

### Passo 3: requisitos

- [ ] Só usuários logados acessam
- [ ] Listagem mostra **nome, marca, preço** (formato `R$ 1.234,56`) e ações
- [ ] Formulário com nome, preço e um `<select>` com as marcas cadastradas
- [ ] Validação: nome obrigatório (2 a 100 caracteres), preço maior que zero, marca existente
- [ ] Mensagens de sucesso ao cadastrar, editar e excluir
- [ ] Exclusão por POST com confirmação
- [ ] Ao tentar excluir uma **marca** que tem produtos, aparece a mensagem de erro (já tratada no `MarcaController`)

### Dicas

**Preço na entidade:** a coluna `DECIMAL` é convertida automaticamente para `float`.

```php
private float $preco = 0;
private int $marca_id = 0;
```

**Listar com o nome da marca:** use `JOIN` e um atributo extra na entidade.

```php
// ProdutoDAO
'SELECT p.*, m.nome AS marca_nome
   FROM produto p
   JOIN marca m ON m.id = p.marca_id
  ORDER BY p.nome'

// Produto.php
private ?string $marca_nome = null;   // só leitura: vem do JOIN
```

**Select de marcas no formulário:** o controller envia a lista para a view.

```php
// ProdutoController::exibirFormulario()
'marcas' => (new MarcaDAO())->listar(),
```

```php
<!-- produto/formulario.php -->
<select id="marca_id" name="marca_id" class="campo" required>
    <option value="">Selecione...</option>
    <?php foreach ($marcas as $marca): ?>
        <option value="<?= $marca->getId() ?>" <?= $marca->getId() === $produto->getMarcaId() ? 'selected' : '' ?>>
            <?= e($marca->getNome()) ?>
        </option>
    <?php endforeach; ?>
</select>
```

**Preço digitado com vírgula:** converta antes de guardar na entidade.

```php
$preco = str_replace(['.', ','], ['', '.'], Requisicao::post('preco'));   // "1.234,56" -> "1234.56"
$produto->setPreco(is_numeric($preco) ? (float) $preco : 0);
```

**Exibir o preço em reais:**

```php
R$ <?= number_format($produto->getPreco(), 2, ',', '.') ?>
```

**Validar a marca:** confira se o `marca_id` existe com `(new MarcaDAO())->buscar($id)`.

### Desafios extras

- Campo de busca por nome na listagem (`WHERE nome LIKE :busca`)
- Filtro por marca
- Mostrar na listagem de marcas quantos produtos cada uma tem (`LEFT JOIN` + `COUNT`)
- Paginação (`LIMIT` e `OFFSET`)

---

## 15. Segurança

### O que já está implementado

| Proteção                           | Onde                                                     |
|------------------------------------|----------------------------------------------------------|
| SQL Injection                      | Todo SQL usa parâmetros (`BaseDAO::query`)                |
| XSS                                | Função `e()` nas Views + Content-Security-Policy          |
| CSRF                               | Token em todo formulário POST (`Csrf`, `exigePost`)       |
| Senhas                             | `password_hash` / `password_verify`, com atualização automática do hash |
| Força bruta no login               | Bloqueio temporário após muitas tentativas, seguro até com requisições simultâneas (`LimiteLogin`) |
| Descobrir e-mails cadastrados      | Mesma mensagem e mesmo tempo de resposta para e-mail ou senha errados |
| Sequestro de sessão                | Cookie `HttpOnly` + `SameSite`, ID renovado no login e no logout |
| Sessão esquecida aberta            | Expira após `SESSION_LIFETIME` minutos sem uso e, no máximo, após `SESSION_MAX_HORAS` horas |
| Clickjacking                       | `X-Frame-Options: DENY` e `frame-ancestors 'none'`        |
| Arquivos sensíveis                 | Só `public/` é acessível; arquivos ocultos (`.env`) bloqueados |
| Vazamento de informações           | Versões do PHP/Apache ocultas; `/status` detalhado só para usuário logado; erros detalhados só com `APP_DEBUG=true` (desligado por padrão) |
| Banco exposto na rede              | MySQL e phpMyAdmin acessíveis apenas pelo próprio computador (`127.0.0.1`) |
| Dados malformados                  | `Requisicao` ignora campos enviados como array (`campo[]=`) |
| Troca de rota pela URL             | O roteador usa o caminho real; `?url=...` é ignorado       |
| Arquivos estáticos                 | CSS, JS, imagens e erros do Apache também recebem cabeçalhos de segurança |
| Senhas padrão                      | Docker não sobe sem as senhas no `.env`; em produção (`APP_ENV=producao`) o sistema recusa rodar com as senhas de exemplo ou com `APP_DEBUG=true` |
| Bibliotecas externas               | Nenhum CSS/JS carregado de CDN; imagens Docker com versão fixa e download do Tailwind conferido por checksum |

### Regras para quem for programar

1. **SQL:** sempre `:parametro`. Nunca `"... WHERE id = $id"`.
2. **Exibir dados:** sempre `<?= e($valor) ?>`. Nunca `<?= $valor ?>` com dados do usuário ou do banco.
3. **Formulários POST:** sempre `<?= campoCsrf() ?>` na view e `$this->exigePost()` no controller.
4. **Alterar ou excluir dados:** sempre POST, nunca link GET.
5. **Páginas restritas:** `$this->exigeLogin()`.
6. **Senhas:** sempre `password_hash()`. Nunca guarde senha em texto puro.
7. **Segredos:** só no `.env`. Nunca escreva senhas no código nem envie o `.env` para o Git.
8. **JavaScript e CSS:** em arquivos próprios. Sem `<script>` ou `style=""` inline.
9. **Dados do usuário:** sempre `Requisicao::post()` / `Requisicao::get()`, nunca `$_POST` / `$_GET` direto.

---

## 16. Variáveis do .env

| Variável                 | Padrão                   | Descrição                                                   |
|--------------------------|--------------------------|-------------------------------------------------------------|
| `APP_NAME`               | `Base MVC`               | Nome exibido no menu, no login e no título das páginas      |
| `APP_ENV`                | `local`                  | `local` ou `producao`. Em `producao` o sistema recusa rodar com configuração insegura |
| `APP_DEBUG`              | `false`                  | `true` mostra detalhes dos erros e o usuário de teste no login. Ligue só no seu computador |
| `COMPOSE_PROFILES`       | `dev`                    | `dev` sobe o phpMyAdmin. Deixe vazio em produção            |
| `APP_URL`                | `http://localhost:8080`  | Endereço base usado para montar links e redirecionamentos   |
| `APP_PORT`               | `8080`                   | Porta da aplicação no seu computador                        |
| `SESSION_LIFETIME`       | `30`                     | Minutos de inatividade até a sessão expirar                 |
| `SESSION_MAX_HORAS`      | `8`                      | Duração máxima de uma sessão, mesmo com uso contínuo        |
| `LOGIN_MAX_TENTATIVAS`   | `5`                      | Tentativas erradas (mesmo IP e e-mail) antes de bloquear    |
| `LOGIN_BLOQUEIO_MINUTOS` | `15`                     | Tempo de bloqueio após exceder as tentativas                |
| `DB_DRIVER`              | `mysql`                  | Driver do PDO                                               |
| `DB_HOST`                | `db`                     | Servidor do banco (`db` é o nome do serviço no Docker)      |
| `DB_PORT`                | `3306`                   | Porta do banco **dentro** do Docker                         |
| `DB_NAME`                | `base_mvc`               | Nome do banco                                               |
| `DB_USER`                | `aluno`                  | Usuário do banco                                            |
| `DB_PASSWORD`            | `troque_esta_senha`      | Senha do usuário do banco                                   |
| `DB_ROOT_PASSWORD`       | `troque_esta_senha_root` | Senha do administrador (root) do MySQL                      |
| `DB_EXTERNAL_PORT`       | `3307`                   | Porta para acessar o MySQL **do seu computador**            |
| `PMA_PORT`               | `8081`                   | Porta do phpMyAdmin                                         |

> As variáveis `DB_*` são lidas pelo MySQL **apenas na criação do banco**. Se mudar depois, rode `docker compose down -v` para recriar o banco (isso apaga os dados).

---

## 17. Colocando em produção

Antes de publicar o sistema na internet:

- [ ] `APP_DEBUG=false` e `APP_ENV=producao`
- [ ] `APP_URL` com o domínio real e **HTTPS** (o cookie seguro e o HSTS ativam sozinhos com `https://`)
- [ ] Senhas fortes e únicas em `DB_PASSWORD` e `DB_ROOT_PASSWORD`
- [ ] Trocar a senha do usuário `admin@admin.com` (ou removê-lo)
- [ ] `COMPOSE_PROFILES=` vazio (desliga o phpMyAdmin)
- [ ] Não publicar a porta do MySQL (`DB_EXTERNAL_PORT`)
- [ ] Remover o serviço `tailwind` e usar o `app.css` já gerado
- [ ] Remover o volume `.:/var/www/html` do serviço `app` (o código já é copiado na imagem)
- [ ] Usuário do banco com o mínimo de permissões: a aplicação só precisa de `SELECT, INSERT, UPDATE, DELETE` (crie as tabelas com outro usuário)
- [ ] Atrás de proxy (Nginx, Cloudflare)? Configure o `mod_remoteip` (instruções em `docker/apache/seguranca.conf`), senão o bloqueio de login afeta todos os visitantes
- [ ] Configurar backup do banco

---

## 18. Solução de problemas

**`docker compose` diz que não encontra o Docker / "cannot find the file specified"**
O Docker Desktop não está aberto. Abra-o e espere aparecer "Engine running".

**"defina DB_PASSWORD no .env" (ou outra variável) ao subir os containers**
O arquivo `.env` não existe ou está incompleto. Crie-o a partir do `.env.example` (veja [Instalação](#3-instalação)).

**"Configuração insegura para produção"**
O `.env` está com `APP_ENV=producao`, mas ainda tem `APP_DEBUG=true` ou as senhas de exemplo. Corrija o `.env`, ou use `APP_ENV=local` no seu computador.

**"port is already allocated" (porta em uso)**
Outro programa (XAMPP, outro projeto) já usa a porta. Mude `APP_PORT`, `DB_EXTERNAL_PORT` ou `PMA_PORT` no `.env` e ajuste o `APP_URL` se mudar a porta da aplicação.

**A página fica sem estilo**
Veja se o container do Tailwind está rodando: `docker compose ps` e `docker compose logs tailwind`. Depois force a atualização do navegador com `Ctrl + F5`.

**Coloquei uma classe do Tailwind e ela não funcionou**
Classes só são geradas se estiverem escritas **por inteiro** no arquivo. Não monte nomes de classe por partes (`'bg-' . $cor . '-500'`); escreva a classe completa (`'bg-rose-500'`).

**"Erro de conexão com o banco de dados"**
Abra `/status` para ver o detalhe. Normalmente o MySQL ainda está iniciando (aguarde alguns segundos) ou o `.env` foi alterado depois de o banco ser criado (veja a nota da seção 16).

**Alterei o `init.sql` e nada mudou**
Ele só roda na criação do banco. Veja [Banco de dados](#12-banco-de-dados).

**"Muitas tentativas sem sucesso"**
O login foi bloqueado após várias senhas erradas. Aguarde o tempo configurado ou limpe as tentativas:
```bash
docker compose exec db sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE" -e "DELETE FROM login_tentativa"'
```

**"O formulário expirou. Atualize a página e tente novamente."**
O token CSRF não confere, normalmente porque a sessão expirou ou o formulário ficou muito tempo aberto. Atualize a página e envie de novo.

**Erro 404 em uma página que criei**
Confira: nome da classe `NomeController` igual ao nome do arquivo, namespace `App\Controllers`, método `public`.

**Erro "Class not found" depois de criar uma classe**
Confira se o `namespace` corresponde à pasta (ex.: `App\Models\DAO` para `App/Models/DAO/`) e se o nome do arquivo é igual ao da classe, inclusive maiúsculas e minúsculas.

**Ver o erro real de uma página 500**
Mude para `APP_DEBUG=true` no `.env` (só no seu computador) e o erro aparece na tela. Ele sempre aparece também no log: `docker compose logs -f app`.
