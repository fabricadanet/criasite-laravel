# 🏗️ Criasite

**Criasite** é uma plataforma desenvolvida em **Laravel 12 + Livewire 3 + FilamentPHP 4** que permite a criação rápida e visual de sites profissionais para pequenas e médias empresas (PMEs).

O objetivo é simples:
> 🧠 O usuário não precisa saber programar — ele apenas escolhe um template, personaliza com seu conteúdo e publica com 1 clique.

---

## 🚀 Funcionalidades Principais

✅ Registro e login de usuários  
✅ Galeria de templates prontos  
✅ Editor visual (GrapesJS integrado)  
✅ Criação e gerenciamento de sites  
✅ Publicação automática e download do projeto  
✅ Painel administrativo (Filament) para gestão de templates e usuários  

---

## 🧱 Stack Técnica

| Tecnologia | Versão | Função |
|-------------|---------|---------|
| **Laravel** | 12.x | Framework principal |
| **Livewire** | 3.x | Componentes reativos na área do usuário |
| **FilamentPHP** | 4.x | Painel administrativo |
| **GrapesJS** | 0.21+ | Editor visual de sites |
| **MySQL / PostgreSQL** | — | Banco de dados |
| **TailwindCSS** | 3.x | Estilização do front |
| **PHP** | 8.3+ | Requisito mínimo |

---

## 🧩 Estrutura de Módulos

### 👤 Área do Usuário (Blade + Livewire)
- `/dashboard` → lista de sites criados  
- `/templates` → galeria de templates  
- `/editor/{project}` → editor GrapesJS  

### 🔐 Área Administrativa (Filament)
- `/admin`  
  - Gerenciamento de templates  
  - Gerenciamento de usuários  
  - Gerenciamento de sites criados  

---

## 🧠 Modelagem de Dados

**Entidades principais:**

| Tabela | Descrição |
|--------|------------|
| `users` | Clientes PME registrados |
| `templates` | Modelos base criados pelo admin |
| `site_projects` | Sites personalizados por cada usuário |

**Relacionamentos:**
- `User` → `hasMany(SiteProject)`
- `Template` → `hasMany(SiteProject)`
- `SiteProject` → `belongsTo(User)` e `belongsTo(Template)`

---

## ⚙️ Instalação e Setup Local

### 1️⃣ Clonar o repositório

```bash
git clone git@github.com:seudominio/criasite-laravel.git
cd criasite-laravel
