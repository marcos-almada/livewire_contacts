# 📇 Livewire Contacts - CRUD Completo (SPA)

O objetivo foi construir um sistema de gestão de contatos totalmente reativo, utilizando **Laravel Livewire** para criar uma experiência de *Single Page Application* (SPA) sem a complexidade de frameworks JavaScript tradicionais.

## 🚀 Funcionalidades do Projeto

O sistema permite a gestão completa de uma lista de contatos com as seguintes características:

- **Full Page Components:** Utilização de componentes Livewire como rotas diretas, eliminando a necessidade de Controllers padrão do Laravel.
- **CRUD Completo:**
  - **Criação:** Formulários em tempo real com validação instantânea.
  - **Leitura:** Listagem de contatos com atualização automática.
  - **Atualização:** Edição de dados reutilizando o mesmo formulário de criação (modal ou inline).
  - **Exclusão:** Remoção de registros com janelas de confirmação.
- **Interatividade UI (Alpine.js):**
  - Integração do **Alpine.js** para controlar a visibilidade de mensagens flash (sucesso/erro) e modais de confirmação sem requisições desnecessárias ao servidor.
- **Recursos Avançados:**
  - **Paginação Reativa:** Navegação entre páginas de registros sem recarregar o navegador.
  - **Pesquisa em Tempo Real:** Filtro de contatos instantâneo enquanto o usuário digita.
  - **Eventos:** Uso de `Livewire Events` para comunicar atualizações entre componentes (ex: atualizar a lista após adicionar um novo contato).

## 🛠️ Tecnologias Utilizadas

- **PHP 8.4**
- **Laravel 11**
- **Laravel Livewire 4.x**
- **Alpine.js** (Para manipulação leve do DOM)
- **Bootstrap** (Estilização)
- **MySQL**
