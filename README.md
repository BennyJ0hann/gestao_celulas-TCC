# Sistema de Gestão de Células

Sistema web desenvolvido em Laravel 12 com Livewire para gerenciamento de células, membros, reuniões, campanhas e relatórios de presença.

## Requisitos

- PHP >= 8.2
- Composer
- Node.js >= 18.x e NPM
- MySQL >= 5.7 ou SQLite
- Extensões PHP: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML

## Instalação

### 1. Clonar o repositório

```bash
git clone <url-do-repositorio>
cd gestao_celulas
```

### 2. Instalar dependências PHP

```bash
composer install
```

### 3. Instalar dependências Node.js

```bash
npm install
```

### 4. Configurar ambiente

Copie o arquivo de exemplo e configure as variáveis de ambiente:

```bash
cp .env.example .env
php artisan key:generate
```

Edite o arquivo `.env` e configure:

```env
APP_NAME="Gestão de Células"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestao_celulas
DB_USERNAME=root
DB_PASSWORD=sua_senha
```

### 5. Criar banco de dados

Crie o banco de dados MySQL:

```sql
CREATE DATABASE gestao_celulas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Executar migrações

```bash
php artisan migrate
```

### 7. Popular banco de dados (opcional)

```bash
php artisan db:seed
```

### 8. Compilar assets

```bash
npm run build
```

## Execução

### Ambiente de desenvolvimento

```bash
php artisan serve
npm run dev
```

Acesse: `http://localhost:8000`

### Ambiente de produção

Compile os assets:

```bash
npm run build
```

Configure o servidor web (Nginx/Apache) para apontar para o diretório `public/`.

## Estrutura do Projeto

```
app/
├── Livewire/          # Componentes Livewire
├── Models/            # Modelos Eloquent
├── Services/          # Serviços de negócio
└── Http/              # Controllers e Middleware

resources/
├── views/             # Templates Blade
│   ├── livewire/      # Views dos componentes Livewire
│   └── components/    # Componentes reutilizáveis
├── css/               # Estilos CSS
└── js/                # JavaScript

database/
├── migrations/        # Migrações do banco de dados
└── seeders/          # Seeders para popular dados
```

## Funcionalidades

- **Autenticação**: Login, registro e recuperação de senha
- **Células**: Gerenciamento de células e membros
- **Reuniões**: Criação e controle de presença em reuniões
- **Campanhas**: Gerenciamento de campanhas de doação e financeiras
- **Avisos**: Sistema de avisos para células
- **Conteúdos**: Publicação de conteúdos para células
- **Relatórios**: Relatórios de presença e estatísticas
```

## Configuração do Servidor

### Permissões

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

