# Plano de desenvolvimento — 15 aulas

| Aula | Tema | Resultado |
|---|---|---|
| 1 | Preparação do ambiente | Laravel instalado |
| 2 | Estrutura do Laravel | Página principal |
| 3 | Tailwind CSS | Loja responsiva |
| 4 | Rotas e Blade | Navegação |
| 5 | Base de dados MySQL | Tabelas, chaves estrangeiras, índices e regras |
| 6 | Eloquent | Catálogo dinâmico |
| 7 | CRUD | Gestão de produtos |
| 8 | Autenticação | Registo e login |
| 9 | Permissões | Administração privada |
| 10 | Carrinho | Adicionar/alterar/remover |
| 11 | Checkout | Formulário |
| 12 | Encomendas | Persistência e histórico |
| 13 | Segurança | Validação, CSRF, autorização e transação |
| 14 | Testes | `php artisan test` |
| 15 | Apresentação | Demonstração no navegador |

## Demonstração sugerida
1. Abrir a homepage, pesquisar um produto e filtrar por câmaras; ordenar por preço.
2. Abrir um produto (ver produtos relacionados), adicionar ao carrinho e ajustar a quantidade.
3. Registar um cliente e concluir uma encomenda fictícia; abrir o histórico de encomendas.
4. Pedir um orçamento de reparação em `/reparacoes`.
5. Entrar com a conta de administrador e abrir o painel `/admin`.
6. Cancelar uma encomenda e mostrar que o stock voltou a subir.
7. No phpMyAdmin, mostrar as tabelas, as chaves estrangeiras e correr consultas de `database/mysql/consultas-uteis.sql`.
8. Mostrar migrations, models, rotas e correr `php artisan test`.

## Limitações
Checkout sem pagamentos reais. Não utilizar como comércio online público sem revisão de segurança, privacidade, HTTPS, impostos e integração de pagamentos.
