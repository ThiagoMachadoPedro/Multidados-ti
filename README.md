Multidados TI – Dashboard (Teste PHP)

Pequeno dashboard em PHP com template Metronic, menu dinâmico, contadores e tabela renderizada a partir de dados locais, com troca de cor e carregamento via AJAX.

Stack

PHP 7+/8+ (sem frameworks)

jQuery (AJAX e manipulação de DOM)

Bootstrap + Metronic (UI)

XAMPP (Ambiente local sugerido)

Estrutura de pastas
teste_php_multidadosti/
└─ src/
   ├─ index.php                    # página principal
   ├─ models/
   │  └─ DataRequest.php          # “Model” com dados mockados
   ├─ ajax/
   │  └─ data.php                 # endpoint AJAX (JSON)
   ├─ views/
   │  └─ includes/                # partials
   │     ├─ head.php
   │     ├─ scripts.php
   │     ├─ cabeçalho.php
   │     ├─ menu.php
   │     └─ rodape.php
   └─ assets/                     # CSS, JS, imagens, fontes...
      ├─ css/
      ├─ js/
      └─ img/

Como rodar

Copie o projeto para C:\xampp\htdocs\teste_php_multidadosti.

Inicie Apache no XAMPP.

Acesse:
http://localhost/teste_php_multidadosti/src/index.php

Se usar outra pasta, ajuste a URL nos exemplos.

O que foi implementado (atividades)

ATIVIDADE 2 – Menu dinâmico:
O menu lateral é montado via PHP a partir de um array, com subitens em ordem alfabética, incluindo:
Cadastro → Cliente, Fornecedor, Usuário, Perfil de acesso, Produtos
Relatório → Cliente, Faturamento, Produtos

ATIVIDADE 3 – Contadores dinâmicos:
Os números das três caixas (“Clientes”, “Usuários”, “Fornecedores”) vêm de models/DataRequest.php (métodos dados*('c')), renderizados no server (PHP) ao carregar a página.

ATIVIDADE 4 – Troca de cor da Tabela (JS puro):
Ao clicar em “Visualizar” de cada caixa, a “Tabela Simples” (portlet) herda a cor da caixa clicada apenas com JavaScript (sem recarregar a página).

ATIVIDADE 5 – Tabela via AJAX:
Ao clicar em “Visualizar”, além da cor, a tabela é recarregada via AJAX (jQuery) chamando src/ajax/data.php?tipo=clientes|usuarios|fornecedores que retorna JSON do DataRequest.
A página já inicia carregando Clientes por padrão (chamada AJAX inicial).

Endpoints

GET /src/ajax/data.php?tipo=clientes

GET /src/ajax/data.php?tipo=usuarios

GET /src/ajax/data.php?tipo=fornecedores

Resposta (exemplo):

{
  "tipo": "clientes",
  "dados": [
    { "nome": "Mendel", "cpf": "...", "endereco": "...", "telefone": "...", "email": "..." },
    ...
  ]
}


Teste rápido (curl):

curl "http://localhost/teste_php_multidadosti/src/ajax/data.php?tipo=clientes"

Decisões de arquitetura (curtas e honestas)

MVC-lite: Sem framework; separamos model (fonte de dados), views (HTML/partials) e endpoints ajax para clareza e escalabilidade.

AJAX: Obriga a página a buscar dados assíncronos e atualizar a UI sem reload, como pedido. Também simula o fluxo real entre front e API.

Ordenação PT-BR: Subitens do menu são ordenados alfabeticamente com cuidado para acentuação (Collator / fallback).

Como mudar caminhos

O projeto usa __DIR__ e BASE_PATH para includes. Se mover index.php, mantenha a relação de pastas (ou ajuste os require_once).

Assets são referenciados a partir de src/ (ex.: assets/js/...).

Scripts relevantes (onde estão)

Troca de cor & AJAX da tabela: incluído em views/includes/scripts.php ou em um JS específico do dashboard (conforme estrutura).
A lógica:

Captura clique em .dashboard-stat .more

Descobre a cor do card (.blue, .green, .purple, etc.)

Aplica a cor no #simple-table-portlet

Faz $.ajax('ajax/data.php?tipo=...'), e reconstrói o <tbody> da tabela.

Problemas comuns / Soluções

Erro de include: verifique caminhos com __DIR__ e a estrutura sugerida.

Nada acontece ao clicar: garanta que:

jQuery está carregado antes do teu script.

O seletor #simple-table-portlet existe.

O evento está ligado com $(document).on(...).

JSON “maluco”: confira header('Content-Type: application/json; charset=UTF-8') no ajax/data.php e que o arquivo está em UTF-8 sem BOM.

CORS: não se aplica (mesmo host). Se mover para outro domínio, precisará de headers CORS.