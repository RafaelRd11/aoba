# 🧶 Sistema CRUD - Tapetes Indy

Sistema de gerenciamento de catálogo/coleção de tapetes tufting.

## 📁 Estrutura de Arquivos

```
/public_html/
├── admin/
│   ├── admin.php          # Painel de administração (CRUD completo)
│   └── uploads/           # Pasta para imagens (criada automaticamente)
├── includes/
│   ├── db.php             # Conexão PDO segura
│   └── functions.php      # Funções auxiliares
├── colecao.php            # Página pública (cards)
├── database.sql           # Estrutura do banco
└── README_CRUD.md         # Este arquivo
```

## 🚀 Instalação na Hostinger

### 1. Criar Banco de Dados

1. Acesse o painel da Hostinger → Bancos de Dados → MySQL
2. Crie um novo banco de dados (ex: `indy_tapetes`)
3. Anote as credenciais: hostname, usuário, senha e nome do banco

### 2. Configurar Conexão

Edite o arquivo `includes/db.php`:

```php
define('DB_HOST', 'localhost');          // Ou o host fornecido pela Hostinger
define('DB_NAME', 'seu_banco_aqui');     // Nome do banco criado
define('DB_USER', 'seu_usuario_aqui');   // Usuário do banco
define('DB_PASS', 'sua_senha_aqui');     // Senha do banco
```

### 3. Criar Tabela

1. Acesse o phpMyAdmin da Hostinger
2. Selecione o banco de dados criado
3. Vá em "SQL" e cole o conteúdo do arquivo `database.sql`
4. Execute (botão "Go")

### 4. Permissões de Pasta

A pasta `admin/uploads/` precisa de permissão de escrita para o upload de imagens:

```bash
chmod 755 admin/uploads/
# Ou via FTP/gerenciador de arquivos da Hostinger
```

### 5. Acesso

- **Painel Admin**: `seusite.com/admin/admin.php`
- **Coleção Pública**: `seusite.com/colecao.php` (Antigo acervo.php)

## ✨ Funcionalidades

### Painel de Administração
- ✅ **Adicionar** produtos com imagem
- ✅ **Editar** produtos existentes
- ✅ **Excluir** produtos (com confirmação)
- ✅ **Listar** todos os produtos em tabela
- ✅ Upload de imagens seguro (JPG, PNG, WEBP, GIF - máx. 5MB)
- ✅ Validação de dados
- ✅ Preview de imagens

### Página Pública
- ✅ Grid de cards responsivo
- ✅ Imagens com hover effect
- ✅ Botão direto para WhatsApp
- ✅ Formatação de preço
- ✅ Design consistente com o site

## 🔒 Seguranças Implementadas

1. **PDO com Prepared Statements**: Proteção contra SQL Injection
2. **XSS Protection**: Sanitização de saída com `htmlspecialchars()`
3. **Upload Seguro**:
   - Validação de tipo MIME
   - Limite de tamanho (5MB)
   - Geração de nomes únicos
   - Verificação de erros
4. **Confirmação de exclusão**: Evita exclusões acidentais

## 📝 Exemplo de Uso

### Adicionar Produto:
1. Acesse `admin/admin.php`
2. Preencha: Nome, Descrição, Preço (opcional)
3. Selecione imagem (obrigatório)
4. Clique em "Adicionar"

### Editar Produto:
1. Na tabela, clique no ícone de lápis ✏️
2. Altere os dados desejados
3. Para manter imagem: deixe campo de imagem em branco
4. Para trocar imagem: selecione nova imagem
5. Clique em "Atualizar"

### Excluir Produto:
1. Na tabela, clique no ícone de lixeira 🗑️
2. Confirme a exclusão
3. A imagem também será excluída do servidor

## 🎨 Personalização

### Cores (Tailwind CSS)
As cores do sistema seguem a identidade visual:
- Verde marca: `#2F3E34`
- Dourado: `#C6A96B`
- Fundo: `#FAFAF9`

### Campos Adicionais
Para adicionar mais campos (ex: categoria, material):

1. Altere a tabela no `database.sql`
2. Adicione inputs no formulário em `admin.php`
3. Atualize as queries INSERT/UPDATE
4. Exiba na página `colecao.php`

## 🔧 Troubleshooting

### Erro de conexão com banco
- Verifique credenciais no `includes/db.php`
- Confirme se o banco existe no phpMyAdmin
- Hostinger: use `localhost` ou o IP específico fornecido

### Upload de imagem não funciona
- Verifique permissões da pasta `admin/uploads/` (deve ser 755 ou 777)
- Confirme tamanho da imagem (máx. 5MB)
- Verifique tipos permitidos: JPG, PNG, WEBP, GIF

### Produtos não aparecem na coleção
- Verifique se o campo `status` está = 1
- Confirme se a imagem existe no caminho correto

## 📞 Suporte

Para dúvidas ou problemas, consulte os logs de erro do servidor ou entre em contato com o desenvolvedor.

---

**Indy Tapetes** - Tufting Art Exclusiva
