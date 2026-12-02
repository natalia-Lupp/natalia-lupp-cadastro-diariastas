## Por que criar um sistema de cadastro de diaristas?

O **Conecta Diaristas** é uma aplicação web desenvolvida com o framework Laravel, com o objetivo de facilitar a organização e o gerenciamento de informações de profissionais que trabalham como diaristas.

A aplicação permite cadastrar, consultar, atualizar e remover profissionais, centralizando informações importantes como nome, e-mail, telefone, cidade, estado, disponibilidade, descrição e foto.

### Por que criar um sistema de cadastro de diaristas?
O Conecta Diaristas busca facilitar a conexão entre pessoas que precisam de serviços de limpeza e profissionais que trabalham como diaristas.

Para que essa conexão aconteça de forma organizada, é necessário manter as informações dos profissionais centralizadas e atualizadas. O sistema permite que esses dados sejam armazenados e consultados de maneira prática, evitando controles manuais e informações desorganizadas.

### Público-alvo
- Pessoas que procuram profissionais para serviços de limpeza;
- Diaristas que desejam disponibilizar suas informações profissionais;
- Administradores responsáveis pelo gerenciamento dos cadastros.

### Objetivos

O sistema de cadastro busca:

- Organizar as informações das diaristas em um único lugar;
- Facilitar o cadastro e a atualização dos dados dos profissionais;
- Permitir a consulta e a remoção de profissionais cadastrados;
- Gerenciar fotos e informações dos cadastros;
- Reduzir a necessidade de processos manuais;
- Servir como base para futuras funcionalidades da plataforma.

  ### Funcionalidades implementadas

- Cadastro de diaristas;
- Listagem de profissionais cadastradas;
- Visualização individual dos dados;
- Edição de cadastros;
- Exclusão de profissionais;
- Validação dos dados enviados pelos formulários;
- Upload e gerenciamento de fotos;
- Geração de dados fictícios por meio de Factories e Seeders.

### Tecnologias utilizadas

- PHP 8.4;
- Laravel 13;
- SQLite;
- Blade;
- Tailwind CSS;
- JavaScript;
- Vite.

### Captura de tela

### Configuração e execução

**Pré-requisitos:**
- PHP 8.4 ou superior;
- Composer;
- Node.js e npm;
- SQLite.

  #### 1. Clonar o repositório
  `git clone https://github.com/natalia-Lupp/natalia-lupp-cadastro-diariastas.git`

  #### 2. Acessar a pasta do projeto
  `cd natalia-lupp-cadastro-diariastas/`

  #### 3. Instalar as dependências PHP
  `composer install`

  #### 4. Configurar o ambiente
Crie o arquivo .env a partir do exemplo:
`cp .env.example .env`

Gere a chave da aplicação:
`php artisan key:generate`

#### 5. Configurar o banco de dados
Configure o SQLite no arquivo .env e garanta que o arquivo do banco de dados exista em database/database.sqlite.

Execute as migrations e os seeders:
`php artisan migrate --seed`

#### 6. Configurar o armazenamento de imagens
`php artisan storage:link`

#### 7. Instalar as dependências do frontend

`npm install

Compile os arquivos do frontend:

`npm run build`

#### 8. Executar a aplicação
`php artisan serve`

Módulos da disciplina utilizados

Os cinco módulos da disciplina aplicados no desenvolvimento do projeto foram:

[Nome do módulo 1] — [Descrição da aplicação do conteúdo no projeto].

[Nome do módulo 2] — [Descrição da aplicação do conteúdo no projeto].

[Nome do módulo 3] — [Descrição da aplicação do conteúdo no projeto].

[Nome do módulo 4] — [Descrição da aplicação do conteúdo no projeto].

[Nome do módulo 5] — [Descrição da aplicação do conteúdo no projeto].


  
### Links para documentação detalhaa
- [📋 Requisitos](https://github.com/natalia-Lupp/natalia-lupp-cadastro-diariastas/wiki/Levantamento-de-Requisitos)
- [⭐ Priorização MoSCoW](https://github.com/natalia-Lupp/natalia-lupp-cadastro-diariastas/wiki/MoSCoW ) 
- [🖥️ Prototipação](https://github.com/natalia-Lupp/natalia-lupp-cadastro-diariastas/wiki/Prototipa%C3%A7%C3%A3o-das-telas)
- [🔄 Diagrama de Sequencia](https://github.com/natalia-Lupp/natalia-lupp-cadastro-diariastas/wiki/Diagrama-de-sequ%C3%AAncia)
- [📋 Kamaban do projeto](https://github.com/users/natalia-Lupp/projects/5)


# natalia-lupp-cadastro-diariastas
Um sistema feito para entender a funcionalidade do Framework laravel
