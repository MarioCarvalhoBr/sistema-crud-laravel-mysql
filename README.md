# 🛡️ Sistema de Gestão Segura (Clientes e Produtos)

![PHP Version](https://img.shields.io/badge/PHP-8.3-777BB4?style=flat-square&logo=php)
![Laravel Version](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=flat-square&logo=laravel)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap)
![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=flat-square)

Um sistema de gestão web focado em arquitetura limpa (MVC) e segurança da informação (Secure by Design). Construído passo a passo para gerenciar Clientes e seus respectivos Produtos, garantindo integridade referencial e proteção contra as principais vulnerabilidades da web.

## 🚀 Funcionalidades

* **Autenticação Segura:** Login protegido com hashing Bcrypt e prevenção contra Fixação de Sessão e Enumeração de Usuários.
* **Gestão de Clientes:** CRUD completo (Criar, Ler, Atualizar, Deletar).
* **Gestão de Produtos:** CRUD completo com relacionamento de banco de dados (1:N) vinculando produtos aos clientes.
* **Interface Responsiva:** Layout padronizado com Bootstrap 5.3, incluindo modais de confirmação para ações destrutivas (exclusão).
* **Tradução Nativa:** Paginação e validações adaptadas para o Português (pt-BR).

## 🔒 Destaques de Segurança Implementados

- Defesa contra **SQL Injection** via Eloquent ORM.
- Proteção contra **XSS (Cross-Site Scripting)** via motor de templates Blade.
- Bloqueio de ataques **CSRF** em todos os formulários.
- Prevenção de **Mass Assignment** (Atribuição em Massa) via `$fillable` nos Models.
- **Subresource Integrity (SRI)** no carregamento de dependências de CSS/JS externas.
- Rotas restritas e protegidas pelo **Middleware de Autenticação**.

## 📸 Screenshots

*(Substitua os links abaixo pelas imagens reais do seu sistema da pasta screenshots/)*
cada imagem se chama screenshot-01.png, screenshot-02.png, etc.

| Tela de Login | Listagem de Clientes |
| :---: | :---: |
| ![Tela de Login](screenshots/screenshot-01.png) | ![Listagem de Clientes](screenshots/screenshot-02.png) |
| Formulário de Cadastro de Cliente | Listagem de Produtos de um Cliente |
| ![Formulário de Cadastro de Cliente](screenshots/screenshot-03.png) | ![Listagem de Produtos](screenshots/screenshot-04.png) |
| Formulário de Cadastro de Produto | Modal de Confirmação de Exclusão |
| ![Formulário de Cadastro de Produto](screenshots/screenshot-05.png) | ![Modal de Confirmação](screenshots/screenshot-06.png) |

---

## 🛠️ Tecnologias Necessárias (Pré-requisitos)

Para rodar este projeto localmente, seu ambiente precisará ter:

* **S.O:** Linux (Ubuntu/Debian recomendado)
* **Servidor Web:** Apache (com `mod_rewrite` ativado) ou Nginx
* **PHP:** ^8.3
* **Banco de Dados:** MySQL ^8.0
* **Gerenciador de Pacotes:** Composer

## ⚙️ Como Clonar e Executar o Projeto

Siga o passo a passo abaixo no seu terminal para configurar o ambiente de desenvolvimento:

**1. Clone o repositório**
```bash
git clone https://github.com/MarioCarvalhoBr/sistema-crud-laravel-mysql.git
cd sistema-crud-laravel-mysql

```

**2. Instale as dependências do PHP**

```bash
composer install

```

**3. Configure as variáveis de ambiente**
Faça uma cópia do arquivo de exemplo `.env.example` e renomeie para `.env`.

```bash
cp .env.example .env

```

Abra o arquivo `.env` e configure a conexão com o seu MySQL local:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistema_cadastros
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha

```

**4. Gere a chave de segurança da aplicação**

```bash
php artisan key:generate

```

**5. Crie as tabelas no banco de dados e popule o usuário administrador**

```bash
php artisan migrate --seed

```

*Nota: O comando `--seed` criará automaticamente o usuário administrador padrão.*

**6. Inicie o servidor de desenvolvimento**

```bash
php artisan serve

```

Acesse o sistema pelo navegador em: `http://127.0.0.1:8000`

### 🔑 Credenciais de Acesso Padrão

* **E-mail:** `admin@sistema.com`
* **Senha:** `senha123`

---

## 📄 Licença

Este projeto está sob a licença [MIT](https://github.com/AdaptaBrasil/sistema-crud-laravel-mysql/blob/main/LICENSE). 

Sinta-se livre para usá-lo, modificá-lo e distribuí-lo.

## 📞 Contato

Desenvolvido por **Mário Carvalho**: 
- **Mário de Araújo Carvalho** - *Contribuidor e Develvedor* - [GitHub](https://github.com/MarioCarvalhoBr)


LinkedIn: [[Sua URL do LinkedIn](https://www.linkedin.com/in/mariodearaujocarvalho/)](https://www.linkedin.com/in/mariodearaujocarvalho/)

GitHub: [@MarioCarvalhoBr](https://github.com/MarioCarvalhoBr/)
