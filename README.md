🧾 Invoices API

Uma API RESTful desenvolvida com Laravel, PHP e MySQL para o gerenciamento de faturas (invoices) e clientes, projetada com foco em organização, boas práticas de arquitetura e consultas flexíveis.

💡 Sobre o Projeto

O objetivo desta aplicação é fornecer uma base sólida e escalável para o controle financeiro de faturas, permitindo cadastrar, consultar, atualizar e remover registros de clientes e suas respectivas cobranças.

O grande diferencial do projeto é a implementação de um sistema dinâmico de filtros (Query Filters) desacoplado, que permite realizar buscas combinadas e refinadas diretamente pelos parâmetros da requisição (como filtragem por status da fatura, intervalos de datas e valores), além de contar com paginação e padronização das respostas em JSON.

✨ Principais Funcionalidades

Gestão de Clientes e Faturas: CRUD completo com relacionamento estruturado entre clientes (Customers) e faturas (Invoices).

Sistema de Filtros Dinâmicos: Arquitetura dedicada para filtrar registros por múltiplos critérios e operadores de comparação de forma limpa e extensível.

Respostas Padronizadas: Uso de API Resources para formatar e estruturar os retornos em JSON, além de paginação nativa.

Autenticação: Proteção das rotas utilizando Laravel Sanctum.

🛠️ Tecnologias Utilizadas

PHP

Laravel

MySQL

Laravel Sanctum