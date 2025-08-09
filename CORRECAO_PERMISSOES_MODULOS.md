# Correção do Sistema de Permissões de Módulos

## Problema Identificado

O usuário estava recebendo erro 403 (Forbidden) ao tentar acessar os módulos "vendas" e "cadastro de clientes", mesmo tendo permissões atribuídas para esses módulos.

## Causa Raiz

O problema estava na implementação inconsistente das verificações de permissões nos controllers:

1. **VendaController**: Não tinha middleware de permissões no construtor, apenas verificações individuais em cada método
2. **ClienteController**: Tinha middleware no construtor, mas implementação diferente
3. **Falta de padronização**: Cada controller implementava a verificação de permissões de forma diferente

## Solução Aplicada

### 1. Criação do Middleware de Permissões

**Arquivo:** `app/Http/Middleware/ModulePermissionMiddleware.php`

```php
class ModulePermissionMiddleware
{
    public function handle(Request $request, Closure $next, string $moduleSlug): Response
    {
        $user = auth()->user();
        
        // Se não estiver autenticado, redirecionar para login
        if (!$user) {
            return redirect()->route('login');
        }
        
        // Se for admin, permitir acesso
        if ($user->is_admin) {
            return $next($request);
        }
        
        // Verificar se o usuário tem permissão para o módulo
        if (!$user->modules->contains('slug', $moduleSlug)) {
            abort(403, 'Você não tem permissão para acessar este módulo.');
        }
        
        return $next($request);
    }
}
```

### 2. Registro do Middleware

**Arquivo:** `app/Http/Kernel.php`

```php
protected $routeMiddleware = [
    // ...
    'module.permission' => ModulePermissionMiddleware::class,
];
```

### 3. Atualização dos Controllers

#### VendaController
**Arquivo:** `app/Http/Controllers/VendaController.php`

```php
public function __construct()
{
    $this->middleware('auth');
    $this->middleware('module.permission:vendas')->except(['searchProducts', 'searchClients', 'store', 'gerarOrcamentoPdf', 'gerarComprovantePdf', 'enviarPdfPorEmail']);
}
```

#### ClienteController
**Arquivo:** `app/Http/Controllers/ClienteController.php`

```php
public function __construct()
{
    $this->middleware('auth');
    $this->middleware('module.permission:clientes')->except(['store', 'search']);
}
```

## Como Funciona a Correção

1. **Middleware Centralizado**: Todas as verificações de permissões agora passam pelo mesmo middleware
2. **Padronização**: Todos os controllers usam o mesmo padrão de verificação
3. **Flexibilidade**: O middleware aceita o slug do módulo como parâmetro
4. **Exceções**: Métodos específicos (como APIs) podem ser excluídos do middleware

## Estrutura de Verificação

```php
// Verificação no middleware
$user->is_admin || $user->modules->contains('slug', $moduleSlug)
```

- **Admin**: Sempre tem acesso a todos os módulos
- **Usuário comum**: Precisa ter o módulo específico atribuído

## Módulos Disponíveis

Baseado no `ModuleSeeder.php`:

- `vendas` - Módulo de Vendas
- `clientes` - Módulo de Clientes  
- `fornecedores` - Módulo de Fornecedores
- `relatorios` - Módulo de Relatórios
- `usuarios` - Módulo de Usuários
- `produtos` - Módulo de Produtos
- `ordens` - Módulo de Ordem de Serviço
- `devolucoes` - Módulo de Devoluções
- `renovacao` - Módulo de Renovação

## Como Aplicar em Outros Controllers

Para adicionar verificação de permissões em um novo controller:

```php
public function __construct()
{
    $this->middleware('auth');
    $this->middleware('module.permission:nome_do_modulo')->except(['metodos_excluidos']);
}
```

## Teste de Validação

Criado script `teste-permissoes.php` que verifica:
- ✅ Módulos disponíveis no sistema
- ✅ Permissões atribuídas aos usuários
- ✅ Verificação específica para vendas e clientes
- ✅ Simulação do middleware

## Resultado Esperado

Após a correção:
1. ✅ Usuários com permissão para "vendas" conseguem acessar o módulo
2. ✅ Usuários com permissão para "clientes" conseguem acessar o módulo
3. ✅ Admins têm acesso a todos os módulos
4. ✅ Usuários sem permissão recebem erro 403 apropriado

## Arquivos Modificados

- `app/Http/Middleware/ModulePermissionMiddleware.php` - **NOVO** (Middleware de permissões)
- `app/Http/Kernel.php` - Registro do middleware
- `app/Http/Controllers/VendaController.php` - Implementação do middleware
- `app/Http/Controllers/ClienteController.php` - Implementação do middleware
- `teste-permissoes.php` - **NOVO** (Script de teste)

## Comando para Testar

```bash
php teste-permissoes.php
```

---

**Status:** ✅ CORREÇÃO APLICADA
**Data:** 15/01/2024
**Responsável:** Assistente de IA 