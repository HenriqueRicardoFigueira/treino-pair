# 🎯 Treino Pair Programming - Especialista II PHP (Laravel)

## 📋 Objetivo

Este projeto foi criado como ambiente de treinamento de **pair programming** para avaliação de candidatos 

O sistema contém **problemas reais e intencionais**, pensados para serem resolvidos em sessões de pair programming, avaliando:

- 🧠 **Raciocínio** - Capacidade de identificar problemas e propor soluções
- 💬 **Comunicação** - Clareza ao explicar decisões técnicas
- ✨ **Qualidade de código** - Aplicação de boas práticas e padrões
- 🚀 **Conhecimento de Laravel** - Domínio do framework e suas ferramentas
- 🔧 **Capacidade de refatoração** - Transformar código legado em código limpo

## 🚀 Como rodar

```bash
# Instalar dependências (se necessário)
composer install

# Rodar migrations
php artisan migrate

# Iniciar servidor
php artisan serve
```

O servidor estará disponível em `http://localhost:8000`

## 📦 Restrições técnicas

- ✅ Laravel 10+ (PHP 8.2+)
- ✅ SQLite como banco de dados
- ✅ Não recriar o projeto
- ✅ Não mexer no setup de instalação
- ✅ Manter Laravel funcional

## 🧩 Domínio do sistema

Sistema simples de **Pedidos** com as seguintes entidades:

- **Customer** (Cliente)
- **Order** (Pedido)

### Relacionamentos

- `Customer` hasMany `Orders`
- `Order` belongsTo `Customer`

## 🛠️ Desafios identificados

### 1️⃣ Migrations e Models

**Problema:** Campos genéricos demais nas tabelas (`data`, `info`, `extra`)

**Localização:** 
- `database/migrations/*_create_customers_table.php`
- `database/migrations/*_create_orders_table.php`

**Marcação:** `// TODO: refatorar - campos genéricos demais`

---

### 2️⃣ Controller propositalmente ruim

**Problema:** Validação, regra de negócio e persistência no mesmo método. Métodos longos e difíceis de ler.

**Localização:** `app/Http/Controllers/OrderController.php`

**Marcação:** `// TODO: refatorar`

**Pontos a melhorar:**
- Extrair validação para FormRequest
- Mover regras de negócio para Service ou Model
- Separar persistência em Repository ou Service
- Quebrar métodos longos em métodos menores

---

### 3️⃣ Bug intencional

**Problema:** Permite criação de pedidos com valor negativo. Não lança exception, apenas retorna mensagem.

**Localização:** `app/Http/Controllers/OrderController.php` (métodos `store` e `update`)

**Marcação:** `// TODO: corrigir bug`

**Comportamento atual:**
- Aceita valores negativos na validação
- Retorna apenas mensagem de erro, não lança exception
- Não impede a criação/atualização efetivamente

---

### 4️⃣ Problema de performance (N+1)

**Problema:** Endpoint `/orders` gerando N+1 queries ao buscar clientes.

**Localização:** `app/Http/Controllers/OrderController.php` (método `index`)

**Marcação:** `// TODO: otimizar query`

**Como identificar:**
- Verificar logs de queries no Laravel Debugbar ou Telescope
- Cada pedido faz uma query separada para buscar o cliente

---

### 5️⃣ Regra de negócio frágil

**Problema:** Status do pedido como string permite qualquer valor.

**Localização:** 
- `database/migrations/*_create_orders_table.php`
- `app/Http/Controllers/OrderController.php`

**Marcação:** `// TODO: usar Enum`

**Problemas:**
- Não há validação de valores permitidos
- Permite typos e valores inválidos
- Dificulta manutenção e refatoração

---

### 6️⃣ Testes ausentes

**Problema:** Não há testes automatizados para o sistema.

**Localização:** `tests/`

**Marcação:** `// TODO: adicionar testes`

**O que testar:**
- Criação de pedidos
- Validações
- Relacionamentos
- Regras de negócio
- Bugs conhecidos

---

## 🎓 Recursos úteis

- [Laravel Documentation](https://laravel.com/docs)
- [Laravel Best Practices](https://github.com/alexeymezenin/laravel-best-practices)
- [PHP The Right Way](https://phptherightway.com/)
