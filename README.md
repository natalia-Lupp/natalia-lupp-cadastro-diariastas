## Por que criar um sistema de cadastro de diaristas?

O **Conecta Diaristas** é uma aplicação web desenvolvida com o framework Laravel, com o objetivo de facilitar a organização e o gerenciamento de informações de profissionais que trabalham como diaristas.

A aplicação permite cadastrar, consultar, atualizar e remover profissionais, centralizando informações importantes como nome, e-mail, telefone, cidade, estado, disponibilidade, descrição e foto.

### Por que criar um sistema de cadastro de diaristas?
O Conecta Diaristas busca facilitar a conexão entre pessoas que precisam de serviços de limpeza e profissionais que trabalham como diaristas.

Para que essa conexão aconteça de forma organizada, é necessário manter as informações dos profissionais centralizadas e atualizadas. O sistema permite que esses dados sejam armazenados e consultados de maneira prática, evitando controles manuais e informações desorganizadas.

---------------------------------------------------------------------------------------------------------------------------------
Este projeto acabou por ter seu escopo reduzido, devido a problemas anteriores com a implemnteção de algumas funcionalidades, sendo quem nesse repositorio foi mantido as funconalidades do CRUD e outros metodos do uso do Laravel, que se mantiveram estaveis ou com coreções funcionais posteriores.

Assim como ouve o uso de ia pra auxiliar na correções de erros em metodos.

P.S: Backend não é meu forte, devido a isso chegou em um ponto que tinha mais problmas no projeto do que projeto. Com isso peguei a partes que estavam realmente funcionais e sem problemas do projeto anterior e remontei parte dele nesse projeto. Por isso ele não atende mais os dados populados para cliente. Ficando em um CRUD de cadastramento de diaristas.

---------------------------------------------------------------------------------------------------------------------------------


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

- Cadastro de diaristas com validação de dados nos formulários;
- Listagem, visualização individual, edição e exclusão de profissionais;
- Gerenciamento de informações como valor da diária, localização (cidade/estado), disponibilidade e serviços;
- Upload e gerenciamento de fotos;
- Autenticação de usuários (login e logout) com proteção de rotas;
- Controle de acesso por perfil (incluindo usuário restrito ao dashboard);
- Geração de dados iniciais e fictícios por meio de Seeders e Factories.

### Tecnologias utilizadas

- PHP 8.4;
- Laravel 13;
- SQLite;
- Blade;
- Tailwind CSS;
- JavaScript;
- Vite.

### Captura de tela

<img width="1366" height="1031" alt="Screenshot 2026-12-02 at 16-25-11 Dashboard - Conecta Diaristas" src="https://github.com/user-attachments/assets/8b763b37-7cc7-40cf-922d-ddaaa88c7d9b" />

<img width="1366" height="1204" alt="Screenshot 2026-12-02 at 16-26-06 Detalhes da diarista - Conecta Diaristas" src="https://github.com/user-attachments/assets/7c41d7a9-0091-4793-95c7-c17436308fe1" />

<img width="1254" height="1254" alt="Logotipo Rosa de Limpeza Residencial" src="https://github.com/user-attachments/assets/7f95240f-fe6d-47b6-b960-535b35036dbc" />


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

### Usuarios Testes
1. Usuario com permição total:
Email: test@exemple.com
Password: 12345678

2. Usuario com permição restrita:
Email: naoPassa@exemplo.com.br
Password: a12345678


---------------------------------------------------------------------------------------------------------------------------------

Módulos da disciplina utilizados

Os cinco módulos da disciplina aplicados no desenvolvimento do projeto foram:

[Estilização com TailwindCSS módulo 6] — [Configuração da extensão do VSCode,Configurações necessárias no Laravel,Estilização de HTML com TailwindCSS ].

[Nome do módulo 7] — [Criando regras de validação,Acessando os os erros de validação,Tratando erro campo a campo,Acessando a "old" request   ].

[Nome do módulo 8] — [Protegendo rotas privadas com middleware].

[Nome do módulo 9] — [Models e o Eloquent ORM, Relacionamento Many to Many ].

[Nome do módulo 10] — [Factories, Seeders].

[Nome do módulo 12] — [Conceitos chave para a gestão de arquivos e Conceitos de Storage, Configuração para a persistência e exclusão de dados no Laravel].


  
### Links para documentação detalhaa
- [📋 Requisitos](https://github.com/natalia-Lupp/natalia-lupp-cadastro-diariastas/wiki/Levantamento-de-Requisitos)
- [⭐ Priorização MoSCoW](https://github.com/natalia-Lupp/natalia-lupp-cadastro-diariastas/wiki/MoSCoW ) 
- [🖥️ Prototipação](https://github.com/natalia-Lupp/natalia-lupp-cadastro-diariastas/wiki/Prototipa%C3%A7%C3%A3o-das-telas)
- [🔄 Diagrama de Sequencia](https://github.com/natalia-Lupp/natalia-lupp-cadastro-diariastas/wiki/Diagrama-de-sequ%C3%AAncia)
- [📋 Kamaban do projeto](https://github.com/users/natalia-Lupp/projects/5)


# natalia-lupp-cadastro-diariastas
Um sistema feito para entender a funcionalidade do Framework laravel
