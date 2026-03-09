# Ambiente de Desenvolvimento PHP Legado

Este repositório contém um ambiente Docker para executar uma aplicação **legado baseada em PHP 5.6 e MySQL 5.7**.

O objetivo deste ambiente é **permitir desenvolvimento, manutenção ou migração de sistemas antigos**, mantendo isolamento do sistema operacional.

## ⚠️ Aviso de Segurança

Este ambiente utiliza tecnologias **descontinuadas e sem suporte oficial**:

* PHP **5.6** (EOL desde 2018)
* MySQL **5.7** (EOL desde 2023)
* Dependências baseadas em **Debian Stretch (arquivado)**

Por este motivo:

🚨 **NÃO UTILIZE ESTE AMBIENTE EM PRODUÇÃO.**

Este setup foi criado **exclusivamente para desenvolvimento, análise de código legado ou migração de sistemas**.

Riscos conhecidos incluem:

* Vulnerabilidades de segurança não corrigidas
* Bibliotecas sem manutenção
* Falta de patches de segurança
* Possível exposição a exploits conhecidos

## Objetivo do Ambiente

Este ambiente foi criado para:

* Executar sistemas PHP antigos que dependem de **PHP 5.6**
* Permitir manutenção de código legado
* Auxiliar em processos de **modernização ou migração de sistemas**
* Isolar dependências antigas usando **Docker**

## Como executar o ambiente

1. Crie um arquivo ".env" conforme o arquivo ".env.example"
2. Defina o nome de seu App APP_NAME=myApp
3. Defina a porta local a ser usada por seu App APP_PORT=8056
4. Defina a senha de root do banco de dados DB_ROOT_PASSWORD=root
5. Defina a porta local a ser usada pelo banco de dados DB_PORT=3307

### Subir os containers

```
docker compose up -d --build
```

### Acessar a aplicação

```
http://localhost:8056
```

## Banco de dados

O banco MySQL é iniciado automaticamente pelo Docker.

- Usuário padrão: `root`
- Credenciais no arquivo `.env`