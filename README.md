# NovaLens Store

Loja online escolar de **tecnologia, acessórios, gaming, áudio e reparações**, construída com **Laravel 12**, Blade, Tailwind CSS e **MySQL/MariaDB** (SQLite continua disponível como alternativa).

> Projeto académico: as compras são demonstrativas e não há pagamentos reais.

## O que está implementado
**Loja (cliente)**
- Página inicial responsiva com 32 produtos de exemplo em 8 categorias
- Pesquisa por nome e descrição, filtro por categoria, ordenação (preço, nome, recentes) e filtro "só disponíveis"
- Página de produto com produtos relacionados
- Carrinho de compras (adicionar, alterar quantidade, remover)
- Checkout demonstrativo com validação de stock numa transação da base de dados
- Histórico de encomendas do cliente
- Pedidos de orçamento de reparação (ecrã, bateria, carregamento, diagnóstico)

**Contas e segurança**
- Registo e login com palavra-passe forte, limitação de tentativas e alteração de palavra-passe
- Proteção CSRF, validação de dados e área de administração reservada

**Administração (`/admin`)**
- Painel com vendas, encomendas pendentes, reparações em aberto, stock baixo e produtos mais vendidos
- CRUD de produtos
- Gestão de encomendas com filtro por estado; cancelar uma encomenda devolve o stock
- Gestão de pedidos de reparação com filtro por estado

**Base de dados (MySQL)**
- 6 tabelas da loja: `categories`, `products`, `orders`, `order_items`, `repair_requests` e `users`
- Chaves estrangeiras, índices e regras CHECK (preços ≥ 0, quantidades > 0, estados válidos)
- Scripts SQL em `database/mysql/`: criar a base de dados e consultas úteis

**Qualidade**
- 20 testes automáticos (`php artisan test`)
- GitHub Actions corre os testes em MySQL 8 e em SQLite a cada envio

## Estrutura do projeto
| Pasta | Conteúdo |
|---|---|
| `app/Models` | Modelos Eloquent (Product, Category, Order, OrderItem, RepairRequest, User) |
| `app/Http/Controllers` | Lógica da loja, carrinho, checkout, contas e administração |
| `database/migrations` | Criação das tabelas, índices e regras |
| `database/seeders` | Categorias e produtos de exemplo |
| `database/mysql` | Scripts SQL e configuração do MySQL |
| `resources/views` | Páginas Blade |
| `routes/web.php` | Rotas da aplicação |
| `tests/Feature` | Testes automáticos |

## Instalação no Windows (MySQL)
Requer **PHP 8.2+**, **Composer**, um servidor **MySQL 8 / MariaDB 10.4+** (por exemplo XAMPP, WAMP ou Laragon) e as extensões PHP `pdo_mysql`, `mbstring`, `openssl` e `fileinfo`.

Antes de instalar, liga o MySQL (no XAMPP: botão **Start** em MySQL).

1. Faz o clone do repositório:
   ```powershell
   git clone https://github.com/pzqcqsd7z4-del/novalens-store.git
   cd novalens-store
   ```
2. Executa:
   ```powershell
   powershell -ExecutionPolicy Bypass -File .\INSTALAR-WINDOWS.ps1
   ```
   O script cria uma pasta irmã chamada `novalens-laravel`, cria a base de dados `novalens` (utf8mb4) no MySQL, preenche o `.env` e cria as tabelas com os produtos de exemplo.

   Opções úteis:
   ```powershell
   # MySQL com outro utilizador e palavra-passe (pedida de forma escondida)
   powershell -ExecutionPolicy Bypass -File .\INSTALAR-WINDOWS.ps1 -DbUser novalens -PedirPassword
   # Outro nome de base de dados ou porta
   powershell -ExecutionPolicy Bypass -File .\INSTALAR-WINDOWS.ps1 -DbName loja -DbPort 3307
   # Sem servidor MySQL: usar SQLite
   powershell -ExecutionPolicy Bypass -File .\INSTALAR-WINDOWS.ps1 -BaseDados sqlite
   ```
3. Inicia o servidor:
   ```powershell
   cd ..\novalens-laravel
   php artisan serve
   ```
4. Visita **http://127.0.0.1:8000**.

Para instalar em Linux, consulta `INSTALAR-LINUX.sh` (ex.: `DB_USER=root DB_PASSWORD=segredo ./INSTALAR-LINUX.sh`).

## Ligar uma instalação existente ao MySQL
Se já tens a pasta `novalens-laravel` (por exemplo com SQLite) e queres passar a usar MySQL, na pasta `novalens-laravel`:
```powershell
php database/mysql/configurar-mysql.php --host=127.0.0.1 --port=3306 --database=novalens --user=root --password=
php artisan config:clear
php artisan migrate --seed
```
O script testa a ligação, cria a base de dados se não existir e atualiza o `.env` (guarda uma cópia em `.env.bak`). Os dados do SQLite antigo não são copiados.

Também podes criar a base de dados à mão no phpMyAdmin com `database/mysql/criar-base-dados.sql`. Em `database/mysql/consultas-uteis.sql` há consultas SQL para estudar os dados (vendas por mês, mais vendidos, stock baixo…).

## Tornar uma conta administradora
Regista uma conta e no terminal da pasta `novalens-laravel` executa:
```powershell
php artisan tinker
```
No Tinker:
```php
$user = \App\Models\User::where('email', 'teu@email.pt')->firstOrFail();
$user->is_admin = true;
$user->save();
```
Volta a iniciar sessão e abre `/admin/produtos` ou `/admin/encomendas`.

## Testes
Na pasta `novalens-laravel`:
```powershell
php artisan test
```
O repositório inclui também um workflow em `.github/workflows/laravel-tests.yml`.

## Plano de aulas
Ver [PLANO-15-AULAS.md](PLANO-15-AULAS.md).

## Avisos
**Projeto de demonstração.** Não processa pagamentos reais. Os produtos, preços e imagens são exemplos fictícios. Não publiques ficheiros `.env` ou credenciais e não coloques a loja em produção sem rever segurança, privacidade, configurações HTTPS, sistema de pagamentos e obrigações legais.

**Nota técnica:** este repositório contém o código específico da loja, não o código-base completo do Laravel. O instalador obtém esse código-base através do Composer.

## Corrigir avisos Deprecated no PHP 8.5
Se aparecer `PDO::MYSQL_ATTR_SSL_CA is deprecated`, executa na pasta `novalens-store`:
```powershell
git pull
powershell -ExecutionPolicy Bypass -File .\CORRIGIR-PHP85.ps1
```
O script cria uma cópia de segurança de `novalens-laravel/config/database.php`, substitui a constante por uma expressão compatível com PHP 8.2–8.5 e limpa a cache. Reinicia o servidor Laravel depois da correção.

## Novidades: catálogo completo e reparações
O catálogo inclui **32 produtos de demonstração** em 8 categorias: capas, acessórios, câmaras, áudio, gaming, carregamento, armazenamento e computadores. As imagens são fotografias de exemplo e os preços são fictícios.

A secção `/reparacoes` permite registar pedidos demonstrativos de orçamento para troca de ecrã, bateria, problemas de carregamento e diagnóstico. A área administrativa `/admin/reparacoes` permite ver pedidos e atualizar os estados. Não há reparações ou contactos reais automáticos.

## Segurança das contas
- Registo com password mínima de 10 caracteres, maiúsculas, minúsculas, números e símbolos, incluindo confirmação.
- Passwords guardadas com hashing do Laravel, não em texto simples.
- Limites de pedidos de login e registo e bloqueio temporário após tentativas falhadas.
- Renovação da sessão ao iniciar sessão; invalidação ao sair.
- Proteção CSRF em formulários e controlo de acesso ao painel de administração.
- Alteração de palavra-passe na página `/conta/seguranca`, exigindo a atual.
- É um protótipo: ainda não inclui recuperação de palavra-passe por email, verificação de email ou autenticação multifator.

## Atualizar a instalação existente (Windows)
Na pasta `novalens-store`, executa:
```powershell
git pull
powershell -ExecutionPolicy Bypass -File .\ATUALIZAR-LOJA.ps1
```
Este script copia os ficheiros de aplicação e executa `php artisan migrate --force`, `php artisan db:seed --force` e `php artisan optimize:clear` na pasta `novalens-laravel`. Não apaga o ficheiro `.env` nem os dados existentes (MySQL ou SQLite). Antes de atualizar instalações com dados importantes, faz uma cópia de segurança do `.env` e da base de dados (MySQL: phpMyAdmin → Exportar; SQLite: pasta `database`).
Reinicia `php artisan serve` depois da atualização.

## Novidades: MySQL, painel e encomendas
- **Base de dados MySQL/MariaDB** por omissão, com instaladores que configuram tudo.
- **Índices** para as consultas mais usadas (produtos por categoria, encomendas por cliente e por estado, reparações por estado).
- **Regras na própria base de dados (CHECK)** no MySQL: preços e totais nunca negativos, quantidades maiores que zero e estados válidos. A migration verifica primeiro os dados existentes, não apaga nada e pode voltar a correr se parar a meio.
- **Painel de administração** em `/admin`: vendas, encomendas pendentes, reparações em aberto, stock baixo, produtos mais vendidos e últimas encomendas, calculados com consultas agregadas.
- **Cancelar uma encomenda devolve as unidades ao stock** (uma só vez, mesmo com dois cliques). Encomendas canceladas não podem ser reabertas.
- **Filtros por estado** nas encomendas e reparações do painel.
- **Pesquisa melhorada**: procura também na descrição, ordena por preço/nome/recentes e filtra só produtos disponíveis. Caracteres como `%` e `_` são pesquisados como texto.
- **Produtos relacionados** na página de cada produto.
- **Testes** novos e CI a correr em MySQL 8 e SQLite.

Para atualizar uma loja que já tens em MySQL, faz primeiro uma cópia de segurança (phpMyAdmin → Exportar) e depois corre `ATUALIZAR-LOJA.ps1`.
