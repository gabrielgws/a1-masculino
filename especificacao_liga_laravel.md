# Especificação Profissional — Plataforma de Liga / Ranking de Atividades

## 1. Objetivo do projeto

Construir uma aplicação web segura, moderna e orientada a testes para gerenciamento de uma **liga de atividades**, onde administradores criam atividades com pontuação, atribuem essas atividades a usuários cadastrados e o sistema gera um **ranking público** com a classificação dos participantes.

A aplicação deverá ser implementada com:

- **Laravel 13**
- **Livewire 4**
- **Tailwind CSS 4**
- recursos já disponíveis no ambiente **Laravel Herd**
- abordagem **TDD (Test-Driven Development)** como padrão obrigatório de desenvolvimento

O foco é entregar uma base sólida, segura, evolutiva e profissional, pronta para crescer sem comprometer legibilidade, confiabilidade e manutenibilidade.

---

## 2. Visão de negócio

A plataforma funcionará como uma liga de competição por pontos.

### Exemplo de uso

Um administrador cria uma atividade:

- **Atividade:** Presença no dia 23/03/2026
- **Valor:** 10 pontos

Depois, atribui essa atividade para usuários específicos:

- Gabriel
- Guilherme
- José

A partir disso, o sistema precisa permitir:

1. o administrador criar e editar atividades;
2. o administrador atribuir e remover usuários de cada atividade;
3. o usuário autenticado visualizar as atividades atribuídas a ele;
4. qualquer visitante acessar uma página pública de ranking em formato de tabela;
5. a aplicação calcular a pontuação total por usuário de forma consistente.

---

## 3. Perfis de acesso

A aplicação terá dois perfis principais:

### 3.1. Admin
Responsabilidades:

- criar atividades;
- definir nome, descrição opcional, data de referência e valor em pontos;
- editar atividades;
- excluir atividade, se a regra de negócio permitir;
- atribuir atividade para um ou mais usuários cadastrados;
- remover atribuição de usuários;
- acessar dashboard administrativo;
- visualizar atalhos e métricas relevantes.

### 3.2. Usuário normal
Responsabilidades e permissões:

- fazer login;
- acessar dashboard próprio;
- visualizar apenas atividades atribuídas a ele;
- acompanhar sua pontuação total;
- visualizar sua posição no ranking, se essa informação for exibida no dashboard.

---

## 4. Regras de negócio

## 4.1. Usuários
- Todo usuário deve possuir uma role obrigatória.
- Roles permitidas:
  - `admin`
  - `user`
- Não devem existir usuários sem role definida.

## 4.2. Atividades
Cada atividade deverá possuir, no mínimo:

- identificador único;
- nome;
- slug opcional ou identificador amigável, se necessário;
- descrição opcional;
- tipo da atividade, se o sistema desejar categorizar (`presenca`, `leitura`, `tarefa`, etc.);
- data de referência da atividade;
- valor em pontos;
- status opcional (`ativa`, `arquivada`, `cancelada`), caso se deseje evolução futura;
- timestamps de criação e atualização.

## 4.3. Atribuições
- Uma atividade pode ser atribuída a vários usuários.
- Um usuário pode ter várias atividades atribuídas.
- O relacionamento é muitos-para-muitos.
- O administrador pode adicionar e remover usuários atribuídos a qualquer momento.
- O sistema deve impedir duplicidade da mesma atribuição para o mesmo usuário na mesma atividade.

## 4.4. Ranking
- O ranking público deverá listar os usuários ordenados pela soma dos pontos das atividades atribuídas.
- Em caso de empate, definir regra de desempate.

### Regra de desempate sugerida
1. maior pontuação total;
2. maior quantidade de atividades atribuídas;
3. ordem alfabética do nome.

## 4.5. Dashboard
- O dashboard deve apresentar cards com atalhos rápidos.
- O conteúdo do dashboard deve variar conforme a role do usuário.

### Cards sugeridos para admin
- total de usuários;
- total de atividades;
- total de atribuições;
- top 5 do ranking;
- ação rápida para criar atividade.

### Cards sugeridos para usuário normal
- minha pontuação total;
- quantidade de atividades atribuídas;
- últimas atividades atribuídas;
- minha posição no ranking.

---

## 5. Escopo funcional

## 5.1. Autenticação
A aplicação deverá utilizar autenticação segura nativa do ecossistema Laravel.

### Requisitos
- login;
- logout;
- proteção de rotas autenticadas;
- sessão segura;
- proteção CSRF;
- rate limiting no login;
- validação robusta de credenciais.

## 5.2. Gestão de usuários
### Requisitos mínimos
- listar usuários cadastrados para seleção em atribuições;
- exibir role do usuário;
- permitir filtrar usuários por nome ou e-mail na interface administrativa.

> Observação: cadastro de usuários pode iniciar com fluxo padrão simples. Caso o escopo cresça, é possível adicionar convites, aprovação manual ou administração completa de usuários.

## 5.3. Gestão de atividades (admin)
### Requisitos
- criar atividade;
- editar atividade;
- visualizar lista de atividades;
- atribuir usuários à atividade;
- remover usuários da atividade;
- validar campos obrigatórios;
- impedir valor negativo ou inválido para pontuação.

### Campos sugeridos do formulário
- nome da atividade;
- descrição;
- tipo;
- data da atividade;
- valor em pontos;
- usuários atribuídos.

## 5.4. Minhas atividades (usuário)
### Requisitos
- rota autenticada exclusiva para visualização das atividades atribuídas ao usuário logado;
- exibição em tabela com paginação;
- colunas sugeridas:
  - nome;
  - tipo;
  - data;
  - pontos;
  - criado em.

## 5.5. Ranking público
### Requisitos
- rota pública acessível sem login;
- tabela com ranking dos participantes;
- colunas sugeridas:
  - posição;
  - nome do usuário;
  - total de pontos;
  - quantidade de atividades;
- paginação ou lazy loading, se necessário;
- ordenação padrão por pontuação descrescente.

---

## 6. Escopo não funcional

## 6.1. Segurança
A aplicação deve nascer segura por padrão.

### Diretrizes obrigatórias
- autorização por políticas/gates ou middleware por role;
- validação de entrada em todas as ações;
- proteção contra mass assignment;
- uso de queries seguras com Eloquent/Query Builder;
- prevenção de exposição indevida de dados entre usuários;
- tratamento correto de erros e respostas 403/404/422;
- logs adequados para eventos críticos;
- paginação para evitar carga excessiva;
- rate limit onde fizer sentido;
- configuração correta de sessão, cookies e ambiente.

## 6.2. Manutenibilidade
- código limpo;
- baixo acoplamento;
- regras de negócio centralizadas;
- nomes explícitos;
- componentes pequenos e coesos;
- cobertura de testes relevante;
- documentação clara.

## 6.3. Performance
- eager loading onde necessário;
- evitar N+1 queries;
- índices adequados no banco;
- consultas de ranking otimizadas;
- cache opcional no ranking público se houver necessidade futura.

---

## 7. Arquitetura sugerida

## 7.1. Abordagem geral
Usar Laravel como base principal da aplicação, Livewire para interfaces reativas no painel autenticado e Tailwind CSS para a camada visual.

### Estratégia recomendada
- Blade + Livewire para telas autenticadas;
- rotas web organizadas por contexto;
- policies ou middleware por role;
- services/actions para regras mais importantes;
- Form Requests ou validação estruturada em Livewire;
- models enxutos, sem excesso de lógica acoplada;
- testes de unidade, integração e feature como base do fluxo.

## 7.2. Decisão sobre roles
Como existem apenas duas roles (`admin` e `user`), a abordagem inicial mais simples e sustentável é utilizar:

- coluna `role` na tabela `users`;
- enum PHP para representar roles;
- middleware próprio para proteger áreas administrativas.

Essa estratégia evita dependência desnecessária no início. Caso o projeto evolua para múltiplos papéis e permissões granulares, pode-se migrar para um sistema mais completo de permissões.

---

## 8. Modelagem de domínio

## 8.1. Entidades principais

### User
Campos essenciais:
- id
- name
- email
- password
- role
- created_at
- updated_at

### Activity
Campos essenciais:
- id
- name
- description nullable
- type nullable ou enum
- activity_date
- points
- created_by
- created_at
- updated_at

### activity_user (pivot)
Campos essenciais:
- id opcional ou chave composta
- activity_id
- user_id
- created_at
- updated_at

### Observação
A tabela pivot deve possuir restrição única em:
- `activity_id`
- `user_id`

para impedir atribuição duplicada.

---

## 9. Esquema de banco sugerido

## 9.1. users
- id
- name
- email (unique)
- email_verified_at nullable
- password
- role (`admin` ou `user`)
- remember_token nullable
- created_at
- updated_at

## 9.2. activities
- id
- name
- description nullable
- type nullable
- activity_date date
- points unsigned integer
- created_by foreign key para users
- created_at
- updated_at

## 9.3. activity_user
- id
- activity_id foreign key
- user_id foreign key
- created_at
- updated_at
- unique(activity_id, user_id)

## 9.4. Índices recomendados
- índice em `users.role`
- índice em `activities.activity_date`
- índice em `activities.created_by`
- índice composto na pivot conforme regra de unicidade

---

## 10. Fluxos principais

## 10.1. Fluxo: admin cria atividade
1. admin acessa tela de criação;
2. informa nome, tipo, data e pontuação;
3. salva atividade;
4. sistema valida os dados;
5. sistema persiste atividade;
6. sistema redireciona com mensagem de sucesso.

## 10.2. Fluxo: admin atribui usuários
1. admin acessa detalhe/edição da atividade;
2. seleciona usuários cadastrados;
3. confirma atribuição;
4. sistema evita duplicidades;
5. sistema salva relação na pivot;
6. sistema atualiza visão da atividade.

## 10.3. Fluxo: usuário visualiza suas atividades
1. usuário faz login;
2. acessa rota “Minhas atividades”;
3. sistema busca apenas atividades relacionadas ao usuário autenticado;
4. exibe tabela paginada.

## 10.4. Fluxo: visitante visualiza ranking
1. visitante acessa rota pública;
2. sistema calcula ou consulta ranking consolidado;
3. exibe tabela ordenada por pontuação.

---

## 11. Rotas sugeridas

## 11.1. Públicas
- `GET /` → landing ou redirecionamento
- `GET /ranking` → ranking público

## 11.2. Autenticadas
- `GET /dashboard` → dashboard contextual
- `GET /minhas-atividades` → tela do usuário normal

## 11.3. Administrativas
Grupo protegido por autenticação + role admin:

- `GET /admin/activities` → listagem
- `GET /admin/activities/create` → criação
- `POST /admin/activities` → persistência
- `GET /admin/activities/{activity}/edit` → edição
- `PUT/PATCH /admin/activities/{activity}` → atualização
- `DELETE /admin/activities/{activity}` → exclusão, se permitido
- `POST /admin/activities/{activity}/assign-users` → atribuição de usuários
- `DELETE /admin/activities/{activity}/users/{user}` → remover usuário da atividade

### Observação arquitetural
Como o projeto usará Livewire, várias dessas telas podem ser implementadas como **page components**, mantendo rotas limpas e componentes focados.

---

## 12. Componentes Livewire sugeridos

## 12.1. Admin
- `Admin/Dashboard`
- `Admin/Activities/Index`
- `Admin/Activities/Create`
- `Admin/Activities/Edit`
- `Admin/Activities/Form`
- `Admin/Activities/AssignUsers`

## 12.2. Usuário
- `User/Dashboard`
- `User/MyActivities`

## 12.3. Público
- `Public/RankingPage`

---

## 13. Interface e UX

## 13.1. Diretrizes visuais
- layout limpo;
- responsivo;
- tabelas legíveis;
- cards objetivos no dashboard;
- feedback visual claro para sucesso, erro e validação;
- filtros simples em listagens.

## 13.2. Ranking público
A página pública deve ser simples e objetiva.

### Estrutura sugerida
- título da liga;
- subtítulo curto;
- tabela principal;
- destaque visual para top 3;
- busca por nome opcional;
- paginação, se necessário.

## 13.3. Dashboard admin
Cards de acesso rápido:
- criar atividade;
- listar atividades;
- visualizar ranking;
- gerenciar atribuições.

## 13.4. Dashboard usuário
Cards sugeridos:
- minhas atividades;
- meus pontos;
- minha posição atual;
- últimas atividades recebidas.

---

## 14. Segurança da aplicação

## 14.1. Regras obrigatórias de autorização
- apenas admins podem acessar rotas administrativas;
- usuários normais não podem editar atividades;
- usuário normal só pode ver atividades próprias;
- ranking público não deve expor dados sensíveis como e-mail.

## 14.2. Regras de validação mínimas
### Activity
- `name`: required, string, max 255
- `description`: nullable, string
- `type`: nullable, string, max 100
- `activity_date`: required, date
- `points`: required, integer, min 0

### Assign users
- lista de usuários deve conter IDs válidos existentes;
- sistema deve ignorar ou bloquear duplicados;
- sistema não pode permitir usuário inexistente.

## 14.3. Boas práticas técnicas
- usar `fillable` ou `guarded` corretamente;
- usar policies ou middleware de role;
- retornar 403 para ações sem permissão;
- sanitizar e validar entradas;
- não confiar em dados vindos da UI;
- não expor IDs e estruturas internas além do necessário.

---

## 15. Estratégia TDD obrigatória

## 15.1. Princípio
Nenhuma funcionalidade relevante deve ser implementada sem teste cobrindo o comportamento esperado.

## 15.2. Ordem recomendada
1. escrever teste que falha;
2. implementar o mínimo para passar;
3. refatorar com segurança;
4. repetir.

## 15.3. Camadas de teste

### Testes de Feature
Cobrem fluxos principais:
- login;
- acesso por role;
- criação de atividade;
- edição de atividade;
- atribuição de usuários;
- remoção de atribuição;
- listagem de atividades do usuário;
- exibição do ranking público.

### Testes de Unidade
Cobrem:
- cálculo de pontuação;
- regra de desempate do ranking;
- enum de roles;
- actions/services específicos.

### Testes de Integração
Cobrem:
- relação entre models;
- persistência correta da pivot;
- consultas consolidadas do ranking.

## 15.4. Cenários mínimos de teste

### Autorização
- admin acessa rotas de admin com sucesso;
- usuário comum recebe 403 em rotas administrativas;
- visitante é redirecionado para login em rotas autenticadas.

### Atividades
- admin pode criar atividade válida;
- atividade inválida não é criada;
- admin pode editar nome e pontuação;
- pontos não podem ser negativos.

### Atribuições
- admin pode atribuir atividade a usuários existentes;
- sistema impede atribuição duplicada;
- admin pode remover usuário da atividade.

### Usuário comum
- usuário vê apenas suas próprias atividades;
- usuário não vê atividades de outros usuários.

### Ranking
- ranking público ordena corretamente por pontos;
- empate respeita regra definida;
- ranking não expõe e-mails.

---

## 16. Critérios de aceite

## 16.1. Admin
- consegue criar atividade com nome, data e pontuação;
- consegue editar atividade;
- consegue atribuir múltiplos usuários;
- consegue remover usuários atribuídos.

## 16.2. Usuário comum
- consegue autenticar;
- consegue ver lista de atividades atribuídas;
- consegue visualizar sua pontuação no dashboard.

## 16.3. Público
- consegue acessar ranking sem login;
- consegue ver tabela ordenada por pontuação.

## 16.4. Técnica
- suíte de testes cobrindo os fluxos críticos;
- autorização funcionando corretamente;
- código aderente ao padrão do framework;
- interface responsiva e limpa.

---

## 17. Estrutura de pastas sugerida

```text
app/
  Actions/
    Activities/
      CreateActivity.php
      UpdateActivity.php
      AssignUsersToActivity.php
      RemoveUserFromActivity.php
    Ranking/
      BuildRanking.php
  Enums/
    UserRole.php
  Http/
    Middleware/
      EnsureUserIsAdmin.php
  Livewire/
    Admin/
      Dashboard.php
      Activities/
        Index.php
        Create.php
        Edit.php
        Form.php
        AssignUsers.php
    User/
      Dashboard.php
      MyActivities.php
    Public/
      RankingPage.php
  Models/
    User.php
    Activity.php

database/
  factories/
  migrations/
  seeders/

tests/
  Feature/
    Auth/
    Admin/
      ActivityManagementTest.php
      ActivityAssignmentTest.php
    User/
      MyActivitiesTest.php
    Public/
      RankingPageTest.php
  Unit/
    Actions/
    Enums/
    Models/
```

---

## 18. Estratégia de implementação por fases

## Fase 1 — Fundação
- configurar autenticação;
- criar enum de roles;
- criar middleware/policies;
- criar migrations principais;
- criar factories e seeders básicos;
- escrever testes base de autenticação e autorização.

## Fase 2 — Gestão de atividades
- criar model e migration de atividades;
- criar CRUD de atividades;
- testar criação e edição.

## Fase 3 — Atribuições
- criar pivot `activity_user`;
- implementar atribuição e remoção de usuários;
- cobrir com testes.

## Fase 4 — Área do usuário
- criar rota de minhas atividades;
- montar dashboard do usuário;
- validar isolamento de dados.

## Fase 5 — Ranking público
- implementar consulta agregada;
- criar tabela pública;
- cobrir regra de ordenação e desempate.

## Fase 6 — Refino
- UX;
- paginação;
- filtros;
- melhorias de performance;
- revisão de segurança;
- revisão da cobertura de testes.

---

## 19. Seeds iniciais sugeridos

Criar seed para facilitar desenvolvimento local:

### Usuários
- 1 admin padrão
- 5 usuários comuns de exemplo

### Atividades de exemplo
- presença em data específica
- leitura de livro
- tarefa concluída

Isso permitirá validar rapidamente ranking, dashboard e fluxo de atribuição.

---

## 20. Regras de codificação para o Codex

## 20.1. Diretrizes obrigatórias
- usar TDD em toda feature crítica;
- nunca pular testes de autorização;
- manter componentes Livewire pequenos;
- extrair lógica complexa para Actions/Services;
- evitar regras de negócio pesadas diretamente em controllers/components;
- preferir nomes explícitos;
- usar enums para roles;
- não adicionar dependências desnecessárias sem justificativa.

## 20.2. Padrões de qualidade
- seguir convenções do Laravel;
- usar eager loading quando necessário;
- evitar N+1;
- validar todos os inputs;
- criar factories para testes;
- manter cobertura forte nas regras centrais.

## 20.3. Definition of Done
Uma funcionalidade só pode ser considerada pronta quando:
- possui teste cobrindo comportamento principal;
- possui tratamento de autorização;
- possui validação;
- possui feedback adequado de erro/sucesso;
- está integrada ao fluxo real do sistema.

---

## 21. Riscos e cuidados

## 21.1. Riscos técnicos
- duplicidade de atribuições;
- ranking com consultas ineficientes;
- falta de isolamento de dados entre usuários;
- lógica espalhada entre componentes e views;
- falta de testes em regras de autorização.

## 21.2. Mitigação
- restrição única na pivot;
- query consolidada e bem testada para ranking;
- policies/middleware cobrindo áreas críticas;
- actions para regras centrais;
- TDD obrigatório.

---

## 22. Melhorias futuras sugeridas

- confirmação de conclusão da atividade pelo usuário;
- histórico de alterações;
- anexos/comprovantes por atividade;
- temporada da liga;
- múltiplas ligas;
- ranking por período;
- badges/conquistas;
- exportação CSV/PDF;
- notificações por e-mail;
- auditoria administrativa.

---

## 23. Prompt operacional para o Codex

```md
Você é responsável por implementar uma aplicação Laravel 13 profissional para gerenciamento de uma liga de atividades com ranking público.

Stack obrigatória:
- Laravel 13
- Livewire 4
- Tailwind CSS 4
- recursos já disponíveis no Laravel Herd

Regras obrigatórias:
- usar TDD como abordagem principal;
- priorizar segurança, autorização e validação;
- implementar roles simples com enum (`admin` e `user`);
- admin pode criar, editar e atribuir atividades;
- usuário comum só pode visualizar suas próprias atividades;
- ranking público deve exibir classificação dos usuários por pontuação total;
- impedir atribuições duplicadas;
- organizar lógica complexa em Actions/Services;
- escrever código limpo, legível e aderente às convenções do Laravel.

Modelos esperados:
- User
- Activity
- pivot activity_user

Funcionalidades esperadas:
1. autenticação;
2. dashboard para admin e usuário comum;
3. CRUD de atividades para admin;
4. atribuição e remoção de usuários em atividades;
5. rota autenticada “minhas atividades”;
6. rota pública “ranking”;
7. testes de feature, unidade e integração cobrindo os fluxos principais.

Antes de implementar qualquer feature:
1. escreva os testes;
2. implemente o mínimo para passar;
3. refatore;
4. mantenha segurança e autorização em primeiro lugar.

Também consulte documentação atual das tecnologias durante a implementação e mantenha compatibilidade com Laravel 13, Livewire 4 e Tailwind 4.
```

---

## 24. Nota sobre documentação atual

Durante a implementação, a orientação é consultar documentação atualizada das tecnologias para evitar decisões desatualizadas. Quando houver uso do Context7 no ambiente de execução, ele deve ser utilizado para recuperar a documentação mais recente antes de decisões estruturais, principalmente em:

- autenticação;
- Livewire page components;
- validação;
- middleware/policies;
- configuração do Tailwind CSS 4;
- integração com Vite e stack do Laravel.

Se o ambiente não disponibilizar Context7, utilizar prioritariamente a documentação oficial das ferramentas.

---

## 25. Referências oficiais recomendadas

- Laravel 13 Documentation: https://laravel.com/docs/13.x/documentation
- Laravel 13 Release Notes: https://laravel.com/docs/13.x/releases
- Laravel 13 Installation: https://laravel.com/docs/13.x/installation
- Laravel Eloquent: https://laravel.com/docs/13.x/eloquent
- Laravel Deployment: https://laravel.com/docs/13.x/deployment
- Livewire 4 Quickstart: https://livewire.laravel.com/docs/4.x/quickstart
- Livewire 4 Components: https://livewire.laravel.com/docs/4.x/components
- Livewire 4 Pages: https://livewire.laravel.com/docs/4.x/pages
- Livewire 4 Installation: https://livewire.laravel.com/docs/4.x/installation
- Tailwind CSS v4 Docs: https://tailwindcss.com/docs
- Tailwind CSS v4 Upgrade Guide: https://tailwindcss.com/docs/upgrade-guide
- Tailwind CSS Theme Variables: https://tailwindcss.com/docs/theme
- Laravel Herd Installation: https://herd.laravel.com/docs/macos/getting-started/installation
- Laravel Herd PHP Extensions: https://herd.laravel.com/docs/macos/technology/php-extensions

