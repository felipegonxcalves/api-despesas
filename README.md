# API de Gerenciamento de Despesas Pessoais

API RESTful desenvolvida com Yii2 para gerenciamento de despesas pessoais, implementando autenticação JWT e todas as funcionalidades CRUD para despesas.

## Características

- ✅ Autenticação JWT completa
- ✅ Registro e login de usuários
- ✅ CRUD completo de despesas
- ✅ Filtros por categoria, data e período
- ✅ Paginação automática
- ✅ Validações rigorosas
- ✅ Segurança por usuário (isolamento de dados)
- ✅ Documentação completa da API
- ✅ Suporte a CORS
- ✅ Migrations para banco de dados

## Requisitos

- PHP 7.4 ou superior
- MySQL 5.7 ou superior
- Composer
- Servidor web (Apache/Nginx)

## Instalação

### 1. Clonar e Instalar Dependências

```bash
# Instalar dependências do Composer
composer install

# Ou atualizar dependências
composer update
```

### 2. Configuração do Banco de Dados

Edite o arquivo `config/db.php` com suas credenciais do MySQL:

```php
return [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname=api_despesas',
    'username' => 'seu_usuario',
    'password' => 'sua_senha',
    'charset' => 'utf8',
];
```

### 3. Criar o Banco de Dados

```sql
CREATE DATABASE api_despesas;
```

### 4. Executar as Migrations

```bash
# Aplicar todas as migrations
./yii migrate

# Ou se estiver no Windows
yii.bat migrate
```

### 5. Configurar Chave JWT

Edite o arquivo `config/params.php` e altere a chave JWT para uma chave segura:

```php
'jwt' => [
    'key' => 'sua-chave-secreta-jwt-muito-segura-aqui-substitua-por-algo-unico',
    'algorithm' => 'HS256',
    'expire' => 7 * 24 * 60 * 60, // 7 dias
],
```

### 6. Configurar Servidor Web

#### Apache (.htaccess)

Certifique-se de que o mod_rewrite está habilitado e crie/edite o arquivo `web/.htaccess`:

```apache
RewriteEngine on
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . index.php
```

#### Nginx

Configuração do servidor:

```nginx
server {
    listen 80;
    server_name localhost;
    root /caminho/para/projeto/web;
    
    location / {
        try_files $uri $uri/ /index.php?$args;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

## Instalação com Docker

### 1. Docker Compose

Use o arquivo `docker-compose.yml` incluído no projeto:

```bash
# Construir e iniciar os containers
docker compose up -d

# Instalar dependências
docker compose exec php composer install

# Executar migrations
docker compose exec php ./yii migrate
```

A aplicação estará disponível em `http://localhost:8080`

## Estrutura do Banco de Dados

### Tabela: usuarios
- `id` (int, PK, auto_increment)
- `email` (string, unique, not null)
- `senha_hash` (string, not null)
- `auth_key` (string, not null)
- `access_token` (string, nullable)
- `created_at` (timestamp)
- `updated_at` (timestamp)

### Tabela: categorias
- `id` (int, PK, auto_increment)
- `nome` (string, not null) - valores: 'alimentação', 'transporte', 'lazer'
- `created_at` (timestamp)

### Tabela: despesas
- `id` (int, PK, auto_increment)
- `usuario_id` (int, FK para usuarios.id)
- `categoria_id` (int, FK para categorias.id)
- `descricao` (string, not null)
- `valor` (decimal(10,2), not null)
- `data_despesa` (date, not null)
- `created_at` (timestamp)
- `updated_at` (timestamp)

## Uso da API

### Base URL
```
http://localhost/api
```

### Endpoints Principais

#### Autenticação
- `POST /api/auth/register` - Registrar usuário
- `POST /api/auth/login` - Login
- `POST /api/auth/logout` - Logout

#### Despesas
- `GET /api/despesas` - Listar despesas (com filtros)
- `POST /api/despesas` - Criar despesa
- `GET /api/despesas/{id}` - Visualizar despesa
- `PUT /api/despesas/{id}` - Atualizar despesa
- `DELETE /api/despesas/{id}` - Excluir despesa

#### Categorias
- `GET /api/categorias` - Listar categorias

### Exemplo de Uso

```bash
# 1. Registrar usuário
curl -X POST http://localhost/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{"email":"test@exemplo.com","senha":"123456"}'

# 2. Fazer login
curl -X POST http://localhost/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@exemplo.com","senha":"123456"}'

# 3. Criar uma despesa (usar o token retornado no login)
curl -X POST http://localhost/api/despesas \
  -H "Authorization: Bearer SEU_TOKEN_AQUI" \
  -H "Content-Type: application/json" \
  -d '{"categoria_id":1,"descricao":"Almoço","valor":25.50,"data_despesa":"2024-12-20"}'

# 4. Listar despesas
curl -X GET http://localhost/api/despesas \
  -H "Authorization: Bearer SEU_TOKEN_AQUI"
```

## Funcionalidades Implementadas

### ✅ Requisitos Funcionais

#### Autenticação e Autorização
- [x] Registro de usuários com email e senha
- [x] Login com autenticação JWT
- [x] Acesso restrito (apenas usuários autenticados)
- [x] Isolamento de dados por usuário

#### Gerenciamento de Despesas
- [x] Cadastro de despesas com validação
- [x] Edição de despesas
- [x] Exclusão de despesas
- [x] Listagem com filtros (categoria, período)
- [x] Ordenação por data
- [x] Detalhamento de despesas específicas

### ✅ Requisitos Técnicos

- [x] Framework Yii2 com arquitetura MVC
- [x] Banco de dados MySQL com migrations
- [x] Código limpo e bem estruturado
- [x] Validações nos modelos
- [x] Separação de regras de negócio
- [x] Documentação completa da API

### ✅ Requisitos Extras

- [x] Paginação na listagem
- [x] Docker Compose configurado
- [x] README completo
- [x] Documentação da API em markdown

## Decisões Técnicas

### Autenticação JWT
- Utilizei Firebase JWT para simplicidade e segurança
- Token expira em 7 dias por padrão
- Chave secreta configurável via parâmetros

### Estrutura de Dados
- Separação clara entre usuários, categorias e despesas
- Chaves estrangeiras com CASCADE para integridade
- Índices em campos frequentemente consultados

### Segurança
- Senhas hasheadas com o sistema de segurança do Yii2
- Validação de propriedade de despesas
- Sanitização automática de inputs
- CORS configurado para desenvolvimento

### Performance
- Paginação automática (20 itens por página)
- Queries otimizadas com `with()` para evitar N+1
- Índices estratégicos no banco

### Validações
- Validação rigorosa nos modelos
- Regras de negócio centralizadas
- Mensagens de erro padronizadas

## Testes

### Executar Testes

```bash

# Executar apenas testes unitários
vendor/bin/codecept run unit

```

## Troubleshooting

### Problemas Comuns

1. **Erro de permissão nas pastas**
   ```bash
   chmod 777 runtime/
   chmod 777 web/assets/
   ```

2. **Erro de conexão com banco**
   - Verifique as credenciais em `config/db.php`
   - Certifique-se de que o banco existe

3. **Erro 404 nas rotas**
   - Verifique se o mod_rewrite está habilitado
   - Confira a configuração do `.htaccess`

4. **Token JWT inválido**
   - Verifique se a chave JWT está configurada
   - Certifique-se de enviar o header Authorization correto