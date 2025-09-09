# API de Gerenciamento de Despesas Pessoais

Esta é a documentação da API RESTful para gerenciamento de despesas pessoais desenvolvida com Yii2.

## Base URL
```
http://localhost/api
```

## Autenticação

A API utiliza autenticação via JWT (JSON Web Token). Após o login, inclua o token no header das requisições:

```
Authorization: Bearer {seu_token_jwt}
```

## Endpoints de Autenticação

### Registro de Usuário

**POST** `/auth/register`

Registra um novo usuário no sistema.

**Request Body:**
```json
{
    "email": "usuario@exemplo.com",
    "senha": "minhasenha123"
}
```

**Response (201):**
```json
{
    "success": true,
    "data": {
        "message": "Usuário registrado com sucesso",
        "user": {
            "id": 1,
            "email": "usuario@exemplo.com",
            "created_at": "2024-12-20 10:00:00"
        }
    },
    "message": "Created"
}
```

**Response (422) - Erro de Validação:**
```json
{
    "success": false,
    "data": {
        "message": "Erro na validação dos dados",
        "errors": {
            "email": ["Este e-mail já está sendo usado."],
            "senha": ["Senha deve ter pelo menos 6 caracteres."]
        }
    },
    "message": "Unprocessable Entity"
}
```

### Login

**POST** `/auth/login`

Realiza login do usuário e retorna o token JWT.

**Request Body:**
```json
{
    "email": "usuario@exemplo.com",
    "senha": "minhasenha123"
}
```

**Response (200):**
```json
{
    "success": true,
    "data": {
        "message": "Login realizado com sucesso",
        "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
        "user": {
            "id": 1,
            "email": "usuario@exemplo.com"
        }
    },
    "message": "OK"
}
```

**Response (401) - Credenciais Inválidas:**
```json
{
    "success": false,
    "data": {
        "message": "Credenciais inválidas"
    },
    "message": "Unauthorized"
}
```

### Logout

**POST** `/auth/logout`

Realiza logout do usuário (requer autenticação).

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
    "success": true,
    "data": {
        "message": "Logout realizado com sucesso"
    },
    "message": "OK"
}
```

## Endpoints de Categorias

### Listar Categorias

**GET** `/categorias`

Lista todas as categorias disponíveis (requer autenticação).

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
    "success": true,
    "data": {
        "categorias": [
            {
                "id": 1,
                "nome": "alimentação",
                "created_at": "2024-12-20 10:00:00"
            },
            {
                "id": 2,
                "nome": "transporte",
                "created_at": "2024-12-20 10:00:00"
            },
            {
                "id": 3,
                "nome": "lazer",
                "created_at": "2024-12-20 10:00:00"
            }
        ]
    },
    "message": "OK"
}
```

## Endpoints de Despesas

### Listar Despesas

**GET** `/despesas`

Lista todas as despesas do usuário autenticado com suporte a filtros e paginação.

**Headers:**
```
Authorization: Bearer {token}
```

**Query Parameters:**
- `categoria_id` (int, opcional): Filtrar por categoria
- `descricao` (string, opcional): Filtrar por descrição (busca parcial)
- `data_despesa` (string, opcional): Filtrar por data (formato: YYYY-MM-DD)
- `mes` (int, opcional): Filtrar por mês (1-12)
- `ano` (int, opcional): Filtrar por ano
- `page` (int, opcional): Página para paginação (padrão: 1)
- `per-page` (int, opcional): Itens por página (padrão: 20)

**Exemplo:**
```
GET /despesas?categoria_id=1&mes=12&ano=2024&page=1
```

**Response (200):**
```json
{
    "success": true,
    "data": {
        "despesas": [
            {
                "id": 1,
                "usuario_id": 1,
                "categoria_id": 1,
                "descricao": "Almoço no restaurante",
                "valor": 35.50,
                "data_despesa": "2024-12-20",
                "created_at": "2024-12-20 10:00:00",
                "updated_at": "2024-12-20 10:00:00",
                "categoria_nome": "alimentação"
            }
        ],
        "pagination": {
            "totalCount": 1,
            "pageCount": 1,
            "currentPage": 1,
            "perPage": 20
        }
    },
    "message": "OK"
}
```

### Visualizar Despesa

**GET** `/despesas/{id}`

Visualiza uma despesa específica do usuário.

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "usuario_id": 1,
        "categoria_id": 1,
        "descricao": "Almoço no restaurante",
        "valor": 35.50,
        "data_despesa": "2024-12-20",
        "created_at": "2024-12-20 10:00:00",
        "updated_at": "2024-12-20 10:00:00",
        "categoria_nome": "alimentação"
    },
    "message": "OK"
}
```

**Response (403) - Acesso Negado:**
```json
{
    "success": false,
    "data": {
        "message": "Você não tem permissão para acessar esta despesa."
    },
    "message": "Forbidden"
}
```

**Response (404) - Não Encontrado:**
```json
{
    "success": false,
    "data": {
        "message": "A despesa solicitada não foi encontrada."
    },
    "message": "Not Found"
}
```

### Criar Despesa

**POST** `/despesas`

Cria uma nova despesa para o usuário autenticado.

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
    "categoria_id": 1,
    "descricao": "Almoço no restaurante",
    "valor": 35.50,
    "data_despesa": "2024-12-20"
}
```

**Response (201):**
```json
{
    "success": true,
    "data": {
        "message": "Despesa criada com sucesso",
        "despesa": {
            "id": 1,
            "usuario_id": 1,
            "categoria_id": 1,
            "descricao": "Almoço no restaurante",
            "valor": 35.50,
            "data_despesa": "2024-12-20",
            "created_at": "2024-12-20 10:00:00",
            "updated_at": "2024-12-20 10:00:00"
        }
    },
    "message": "Created"
}
```

**Response (422) - Erro de Validação:**
```json
{
    "success": false,
    "data": {
        "message": "Erro na validação dos dados",
        "errors": {
            "categoria_id": ["Categoria ID é obrigatório."],
            "descricao": ["Descrição é obrigatória."],
            "valor": ["Valor deve ser maior que 0."],
            "data_despesa": ["Data da despesa é obrigatória."]
        }
    },
    "message": "Unprocessable Entity"
}
```

### Atualizar Despesa

**PUT** `/despesas/{id}`

Atualiza uma despesa existente do usuário.

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
    "categoria_id": 2,
    "descricao": "Uber para o trabalho",
    "valor": 15.80,
    "data_despesa": "2024-12-20"
}
```

**Response (200):**
```json
{
    "success": true,
    "data": {
        "message": "Despesa atualizada com sucesso",
        "despesa": {
            "id": 1,
            "usuario_id": 1,
            "categoria_id": 2,
            "descricao": "Uber para o trabalho",
            "valor": 15.80,
            "data_despesa": "2024-12-20",
            "created_at": "2024-12-20 10:00:00",
            "updated_at": "2024-12-20 11:00:00"
        }
    },
    "message": "OK"
}
```

### Excluir Despesa

**DELETE** `/despesas/{id}`

Exclui uma despesa do usuário.

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
    "success": true,
    "data": {
        "message": "Despesa excluída com sucesso"
    },
    "message": "OK"
}
```

## Códigos de Status HTTP

- `200 OK`: Requisição bem-sucedida
- `201 Created`: Recurso criado com sucesso
- `400 Bad Request`: Requisição malformada
- `401 Unauthorized`: Token de autenticação inválido ou ausente
- `403 Forbidden`: Acesso negado ao recurso
- `404 Not Found`: Recurso não encontrado
- `422 Unprocessable Entity`: Erro de validação dos dados
- `500 Internal Server Error`: Erro interno do servidor

## Notas Importantes

1. **Autenticação**: Todos os endpoints, exceto registro e login, requerem autenticação via JWT.

2. **Formato de Data**: Use o formato `YYYY-MM-DD` para datas.

3. **Valores Monetários**: Use números decimais com até 2 casas decimais.

4. **Categorias**: Apenas as categorias predefinidas são aceitas: "alimentação", "transporte", "lazer".

5. **Paginação**: A API retorna até 20 itens por página por padrão.

6. **Filtros**: Os filtros podem ser combinados para busca mais específica.

7. **Segurança**: Usuários só podem acessar suas próprias despesas.

8. **CORS**: A API suporta CORS para desenvolvimento frontend.

## Exemplos de Uso

### Criando um usuário e fazendo login
```bash
# Registro
curl -X POST http://localhost/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{"email":"test@exemplo.com","senha":"123456"}'

# Login
curl -X POST http://localhost/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@exemplo.com","senha":"123456"}'
```

### Criando uma despesa
```bash
curl -X POST http://localhost/api/despesas \
  -H "Authorization: Bearer {seu_token}" \
  -H "Content-Type: application/json" \
  -d '{"categoria_id":1,"descricao":"Café da manhã","valor":12.50,"data_despesa":"2024-12-20"}'
```

### Listando despesas com filtros
```bash
curl -X GET "http://localhost/api/despesas?categoria_id=1&mes=12&ano=2024" \
  -H "Authorization: Bearer {seu_token}"
```
