# 🎥 Sistema de Vídeos Tutoriais

## 📋 Visão Geral

Sistema de vídeos tutoriais implementado na página de login, organizado por categorias em um modal elegante com abas.

## 🚀 Como Funciona

### 1. **Estrutura**
- **Modal responsivo** com abas organizadas por categoria
- **Vídeos do YouTube** embedados diretamente
- **Interface intuitiva** com ícones e descrições
- **Configuração centralizada** via arquivo de configuração

### 2. **Categorias Disponíveis (Nova Ordem)**
1. 📝 **Cadastro de Credencial** - Como criar credencial e configuração inicial
2. 👥 **Cadastro de Usuários** - Adicionar usuários e gerenciar permissões
3. 🚚 **Cadastro de Fornecedores** - Cadastrar fornecedores no sistema
4. 👤 **Cadastro de Clientes** - Gestão de clientes
5. 🛒 **Vendas sem NFe** - Realizar vendas simples e cálculo de troco
6. 📄 **Vendas com NFe** - Vendas com emissão de NFe e envio por email
7. 🔧 **Ordem de Serviço** - Criar e gerenciar ordens de serviço
8. 📊 **Relatórios** - Análises de vendas, produtos e financeiro
9. 🔄 **Renovação de Plano** - Renovar e alterar planos

## 📁 Hospedagem dos Vídeos

### **Opção 1: YouTube (Recomendada) ⭐**
- **Não precisa subir vídeos** para o cPanel
- **Use o YouTube** para hospedar os vídeos
- **Apenas substitua os IDs** no arquivo `config/tutorials.php`
- **Vantagens**: Gratuito, sem limite de espaço, CDN global

### **Opção 2: Hospedar no próprio servidor**
- **Pasta**: `public/videos/tutoriais/`
- **Caminho completo**: `/public_html/sistema/public/videos/tutoriais/`
- **Formatos suportados**: MP4, WebM, OGV
- **Tamanho recomendado**: Máximo 50MB por vídeo

## ⚙️ Configuração

### 1. **Substituir IDs dos Vídeos**

Edite o arquivo `config/tutorials.php` e substitua os `VIDEO_ID_X` pelos IDs reais dos seus vídeos do YouTube:

```php
'videos' => [
    [
        'id' => 'dQw4w9WgXcQ', // ← Substitua pelo ID real do YouTube
        'title' => 'Como cadastrar uma credencial',
        'description' => 'Aprenda a criar sua empresa no sistema',
        'duration' => '3:45'
    ],
    // ... mais vídeos
]
```

### 2. **Como Obter o ID do YouTube**

1. Vá para o vídeo no YouTube
2. O ID está na URL: `https://www.youtube.com/watch?v=**dQw4w9WgXcQ**`
3. Copie apenas a parte destacada (ID)

### 3. **Mapeamento dos Vídeos**

| Ordem | Categoria | Vídeo ID | Título |
|-------|-----------|----------|---------|
| 1 | Cadastro | VIDEO_ID_1 | Como cadastrar uma credencial |
| 1 | Cadastro | VIDEO_ID_2 | Configuração inicial |
| 2 | Usuários | VIDEO_ID_3 | Cadastrando usuários |
| 2 | Usuários | VIDEO_ID_4 | Gerenciando permissões |
| 3 | Fornecedores | VIDEO_ID_5 | Cadastrando fornecedores |
| 4 | Clientes | VIDEO_ID_6 | Cadastro de clientes |
| 5 | Vendas sem NFe | VIDEO_ID_7 | Realizando uma venda simples |
| 5 | Vendas sem NFe | VIDEO_ID_8 | Cálculo de troco |
| 6 | Vendas com NFe | VIDEO_ID_9 | Realizando venda com NFe |
| 6 | Vendas com NFe | VIDEO_ID_10 | Emissão de NFe |
| 6 | Vendas com NFe | VIDEO_ID_11 | Enviando NFe por email |
| 7 | Ordem de Serviço | VIDEO_ID_12 | Criando ordem de serviço |
| 7 | Ordem de Serviço | VIDEO_ID_13 | Acompanhamento de serviços |
| 8 | Relatórios | VIDEO_ID_14 | Relatório de vendas |
| 8 | Relatórios | VIDEO_ID_15 | Relatório de produtos |
| 8 | Relatórios | VIDEO_ID_16 | Relatório financeiro |
| 9 | Renovação | VIDEO_ID_17 | Renovando seu plano |
| 9 | Renovação | VIDEO_ID_18 | Alterando plano |

### 4. **Adicionar Novos Vídeos**

Para adicionar um novo vídeo em uma categoria existente:

```php
'vendas_com_nfe' => [
    'title' => 'Vendas com NFe',
    'icon' => 'fas fa-file-invoice-dollar',
    'order' => 6,
    'videos' => [
        // ... vídeos existentes
        [
            'id' => 'SEU_NOVO_VIDEO_ID',
            'title' => 'Título do novo vídeo',
            'description' => 'Descrição do vídeo',
            'duration' => '2:30'
        ]
    ]
]
```

### 5. **Adicionar Nova Categoria**

```php
'novacategoria' => [
    'title' => 'Nova Categoria',
    'icon' => 'fas fa-star', // Ícone do FontAwesome
    'order' => 10, // Ordem na sequência
    'videos' => [
        [
            'id' => 'VIDEO_ID',
            'title' => 'Título do vídeo',
            'description' => 'Descrição',
            'duration' => '1:30'
        ]
    ]
]
```

## 🎨 Personalização

### 1. **Cores do Modal**

Edite em `config/tutorials.php`:

```php
'modal_style' => [
    'background_color' => '#3b82f6', // Cor de fundo do cabeçalho
    'text_color' => '#ffffff'        // Cor do texto
]
```

### 2. **Tamanho do Modal**

```php
'modal_style' => [
    'width' => '90%',           // Largura responsiva
    'max_width' => '800px',     // Largura máxima
    'max_height' => '80vh'      // Altura máxima
]
```

## 📱 Responsividade

- ✅ **Desktop**: Modal grande com 2 colunas de vídeos
- ✅ **Tablet**: Modal médio com 2 colunas
- ✅ **Mobile**: Modal pequeno com 1 coluna
- ✅ **Touch**: Suporte a gestos para fechar modal
- ✅ **Scroll horizontal**: Abas com scroll quando necessário

## 🔧 Funcionalidades

### 1. **JavaScript Functions**

```javascript
// Abrir modal
openTutorialModal()

// Fechar modal
closeTutorialModal()

// Trocar aba
openTab('nome_da_aba')
```

### 2. **Helper Functions**

```php
// Obter todos os tutoriais
TutorialHelper::getAllTutorials()

// Obter tutoriais por categoria
TutorialHelper::getTutorialsByCategory('vendas_com_nfe')

// Gerar URL do YouTube
TutorialHelper::getYouTubeEmbedUrl('video_id')

// Estatísticas
TutorialHelper::getTutorialStats()
```

## 📁 Arquivos Modificados

1. `resources/views/auth/login.blade.php` - Página de login com modal
2. `config/tutorials.php` - Configuração dos vídeos
3. `app/Helpers/TutorialHelper.php` - Helper para gerenciar vídeos

## 🚀 Deploy

### 1. **Upload dos Arquivos**
```bash
# Upload para HostGator
resources/views/auth/login.blade.php
config/tutorials.php
app/Helpers/TutorialHelper.php
```

### 2. **Limpar Cache (se necessário)**
```bash
php artisan config:clear
php artisan view:clear
```

## 🎯 Próximos Passos

1. **Substituir IDs dos vídeos** no arquivo `config/tutorials.php`
2. **Testar no ambiente de desenvolvimento**
3. **Fazer upload para produção**
4. **Verificar responsividade** em diferentes dispositivos

## 💡 Dicas

- **Qualidade dos vídeos**: Use resolução 720p ou superior
- **Duração**: Mantenha vídeos entre 2-5 minutos para melhor engajamento
- **Descrições**: Seja claro e objetivo nas descrições
- **Ícones**: Use ícones do FontAwesome que façam sentido para cada categoria
- **YouTube**: Configure vídeos como "Não listado" se quiser controle de acesso

## 🐛 Solução de Problemas

### **Vídeo não carrega**
- Verifique se o ID do YouTube está correto
- Confirme se o vídeo está público ou não listado
- Teste a URL: `https://www.youtube.com/embed/SEU_ID`

### **Modal não abre**
- Verifique se o JavaScript está carregando
- Confirme se não há erros no console do navegador

### **Layout quebrado**
- Verifique se o Tailwind CSS está carregando
- Confirme se o FontAwesome está funcionando

### **Abas não aparecem todas**
- O modal tem scroll horizontal nas abas
- Em mobile, deslize horizontalmente para ver todas as abas 