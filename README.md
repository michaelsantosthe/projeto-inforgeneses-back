# Task Manager API - Backend

API RESTful para gerenciamento de tarefas, com autenticação via Laravel Sanctum (Bearer Token), CRUD completo de tarefas e suporte a usuários.

## Tecnologias

- PHP 8.4+
- Laravel 12
- MySQL
- Laravel Sanctum (autenticação API)
- Laravel API Resources
- Docker + Docker Compose

## Estrutura principal

app/
├── Actions/
│   └── Tasks/
│       ├── CreateTaskAction.php
│       ├── DeleteTaskAction.php
│       ├── ListTaskAction.php
│       └── UpdateTaskAction.php
├── Enums/
├── Http/
│   ├── Controllers/
│   │   └── Api/
│   │       └── Controller.php
│   ├── Middleware/
│   └── Requests/
├── Models/
├── Providers/
├── Repositories/
│   ├── Eloquent/
│   │   └── TaskRepository.php
│   └── Interfaces/
│       └── TaskRepositoryInterface.php
└── Http/
└── Resources/
└── TaskResource.php
routes/
└── api.php


## Como rodar o projeto

### Pré-requisitos

- Docker + Docker Compose
- Git

### Passos com Docker

```bash
# 1. Clone o repositório
git clone <url-do-seu-repo>
cd PROJETO-INFOGENESES-BACK

# 2. Copie o ambiente
cp .env.example .env

# 3.Rode o docker e Acesse o container

 Para rodar o projeto o recomendado é rodar os comandos docker abaixo: 

 - docker-compose up -d --build 
 - docker-compose up -d

 OBS: Se tiver com o Mysql, Xampp ou qualquer outro serviço na máquina ativado, vai dar conflito com as imagens docker.

 Utilize o docker ps para ver o ID do container. 
 Rode o seguinte comando para acessar: docker exec -it IDCONTAINER bash 

# 4. Comandos dentro do container
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link

# 5.Acessar aplicação

Depois de rodar o docker, pode acessar http://localhost/

Ao acessar verá uma visualização padrão do Laravel, sinal de que a aplicação está de pé. 

Endpoints Principais

POST,/login,Login → retorna token
POST,/logout,Revoga token atual,
GET,/api/tasks,Lista paginada de tarefas,
GET,/api/tasks/{id},Detalhes de uma tarefa,
POST,/api/tasks,Cria nova tarefa,
PATCH,/api/tasks/{id},Atualiza tarefa,
DELETE,/api/tasks/{id},Exclui tarefa,

# Headers obrigatórios (rotas protegidas):
Authorization: Bearer {token}
Accept: application/json
Content-Type: application/json

# Teste de autenticação: 

curl -X POST http://localhost/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@taskmanager.com","password":"123456"}'

Retorno:

{
  "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
}

