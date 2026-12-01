# AWS WebApp Demo

Aplicação web desenvolvida com Laravel 12 e hospedada na Amazon Web Services (AWS).

## Objetivo

Demonstrar a implantação e operação de uma aplicação web utilizando serviços de infraestrutura em nuvem da AWS.

## Arquitetura e tecnologias

- **Amazon EC2:** hospedagem da aplicação.
- **Ubuntu Server:** sistema operacional.
- **Apache:** servidor web.
- **PHP 8.5:** ambiente de execução.
- **Laravel 12:** framework da aplicação.
- **PostgreSQL:** banco de dados relacional.
- **Amazon CloudWatch:** monitoramento da instância.
- **CloudWatch Alarms:** alerta de utilização de CPU superior a 80%.
- **Security Groups:** controle de tráfego de entrada.

## Funcionalidades

- Cadastro de clientes.
- Listagem de clientes.
- Edição e exclusão de registros.
- Dashboard com indicadores.
- Integração com PostgreSQL.

## Infraestrutura AWS

A aplicação está hospedada em uma instância Amazon EC2 na região US East (Ohio) - us-east-2.

O monitoramento é realizado pelo Amazon CloudWatch, com acompanhamento da utilização de CPU e alarme configurado para utilização superior a 80%.

## Execução local

1. Clone o repositório.
2. Instale as dependências com `composer install`.
3. Configure o arquivo `.env`.
4. Configure a conexão com PostgreSQL.
5. Execute `php artisan migrate`.
6. Inicie a aplicação com `php artisan serve`.

## Repositório

https://github.com/aitor8236-dotcom/aws-webapp-demo
