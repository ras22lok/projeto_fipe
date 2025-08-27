Este projeto implementa duas APIs integradas para consumo dos dados da **Tabela FIPE**:

- **API-1**  
  Responsável por iniciar a carga inicial, expor endpoints REST e enviar mensagens para a fila (RabbitMQ).
- **API-2**  
  Responsável por consumir as mensagens da fila, buscar os códigos/modelos dos veículos na FIPE e salvar no banco de dados.

---

## ⚙️ Tecnologias
- PHP 8.3+
- Laravel 12
- MySQL 8
- Redis
- RabbitMQ
- Docker & Docker Compose
- PHPUnit / Pest

---

## 🚀 Subindo o ambiente

Clone o repositório:

```bash
git clone https://github.com/ras22lok/projeto_fipe.git
cd api-1
Copie o .env.example para .env e ajuste variáveis se necessário:
cp .env.example .env
Suba os containers:
docker-compose up -d --build
Rode as migrations e seeders:
docker exec -it api1 php artisan migrate --seed
docker exec -it api2 php artisan migrate --seed

🔑 Autenticação
A autenticação é via JWT.
Crie um usuário (seeder já cria um admin@teste.com / senha Abc123456@):
POST /api/v1/login
{
  "email": "admin@teste.com",
  "password": "Abc123456@"
}
Resposta:
{
    "status": 200,
    "message": "Success",
    "data": {
        "token": "168|TgXvNBA4svDIDquVXqt9tG5cR0MEMoDDeExPj2c8cf2082ab"
    }
}

📡 Endpoints
🔹 Carga Inicial
Dispara o processo de buscar marcas na FIPE e enviá-las para a fila.
POST /api/v1/carga-inicial
Authorization: Bearer <token>
Accept: application/json
Resposta:
{
    "status": 200,
    "message": "carga iniciada",
    "data": []
}

🔹 Listar Marcas
GET /api/v1/marcas
Authorization: Bearer <token>
Accept: application/json
Resposta:
{
    "status": 200,
    "message": "Success",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 1,
                "name": "Fiat"
            },
            {
                "id": 2,
                "name": "Chevrolet"
            },
            {
                "id": 3,
                "name": "Volkswagen"
            },
            {
                "id": 4,
                "name": "AM Gen"
            },
            {
                "id": 5,
                "name": "Asia Motors"
            },
            {
                "id": 6,
                "name": "ASTON MARTIN"
            },
            {
                "id": 7,
                "name": "Baby"
            },
            {
                "id": 8,
                "name": "BRM"
            },
            {
                "id": 9,
                "name": "Bugre"
            },
            {
                "id": 10,
                "name": "BYD"
            }
        ],
        "first_page_url": "http://localhost:8000/api/v1/marcas?page=1",
        "from": 1,
        "last_page": 9,
        "last_page_url": "http://localhost:8000/api/v1/marcas?page=9",
        "links": [
            {
                "url": null,
                "label": "&laquo; Anterior",
                "page": null,
                "active": false
            },
            {
                "url": "http://localhost:8000/api/v1/marcas?page=1",
                "label": "1",
                "page": 1,
                "active": true
            },
            {
                "url": "http://localhost:8000/api/v1/marcas?page=2",
                "label": "2",
                "page": 2,
                "active": false
            },
            {
                "url": "http://localhost:8000/api/v1/marcas?page=3",
                "label": "3",
                "page": 3,
                "active": false
            },
            {
                "url": "http://localhost:8000/api/v1/marcas?page=4",
                "label": "4",
                "page": 4,
                "active": false
            },
            {
                "url": "http://localhost:8000/api/v1/marcas?page=5",
                "label": "5",
                "page": 5,
                "active": false
            },
            {
                "url": "http://localhost:8000/api/v1/marcas?page=6",
                "label": "6",
                "page": 6,
                "active": false
            },
            {
                "url": "http://localhost:8000/api/v1/marcas?page=7",
                "label": "7",
                "page": 7,
                "active": false
            },
            {
                "url": "http://localhost:8000/api/v1/marcas?page=8",
                "label": "8",
                "page": 8,
                "active": false
            },
            {
                "url": "http://localhost:8000/api/v1/marcas?page=9",
                "label": "9",
                "page": 9,
                "active": false
            },
            {
                "url": "http://localhost:8000/api/v1/marcas?page=2",
                "label": "Próximo &raquo;",
                "page": 2,
                "active": false
            }
        ],
        "next_page_url": "http://localhost:8000/api/v1/marcas?page=2",
        "path": "http://localhost:8000/api/v1/marcas",
        "per_page": 10,
        "prev_page_url": null,
        "to": 10,
        "total": 83
    }
}

🔹 Listar Veículos por Marca
GET /api/v1/veiculos/{marca_id}
Authorization: Bearer <token>
Accept: application/json
Resposta:
{
    "status": 200,
    "message": "Success",
    "data": [
        {
            "id": 1,
            "cod": "001",
            "model": "Uno",
            "observation": "...."
        }
    ]
}

🔹 Atualizar Veículo
PUT /api/v1/veiculos/{id}
Authorization: Bearer <token>
Accept: application/json
{
  "model": "Gol 1.6",
  "observation": "Atualizado manualmente"
}
Resposta:
{
    "status": 201,
    "message": "Veiculo atualizado com sucesso!",
    "data": {
        "status": 201
    }
}

#Collection
Tem uma collection configurada em api-1/collection
