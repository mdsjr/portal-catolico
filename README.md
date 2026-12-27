# Portal Católico

Portal web para acender velas online de um jeito simples, em poucos cliques e pelo celular.
É feito para devotos que querem registrar uma intenção, compartilhar sua vela e conhecer mais sobre Nossa Senhora Aparecida, São Carlo Acutis e a fé católica.

## Status

🚧 **Em desenvolvimento.** O projeto está no início: a base em Laravel está criada e as funcionalidades abaixo ainda serão construídas.

## Funcionalidades do MVP

### Pronto

Nenhuma funcionalidade concluída ainda.

### Planejado

- [ ] Acender uma vela simples sem cadastro, que fica acesa por 12 horas
- [ ] Acender uma vela especial com cadastro, que fica acesa por 48 horas
- [ ] Escrever uma intenção, pública ou privada
- [ ] Escolher se o nome aparece na vela pública
- [ ] Ver as velas e intenções públicas de outros devotos
- [ ] Compartilhar o link da vela
- [ ] Contar a história de uma graça alcançada
- [ ] Moderar os textos públicos

## Tecnologias

- **Back-end:** PHP e Laravel 13
- **Front-end:** Blade, Tailwind CSS e Alpine.js
- **Banco de dados:** SQLite
- **Testes:** Pest

## Como rodar localmente

### Pré-requisitos

- [Git](https://git-scm.com/)
- PHP 8.4.1 ou superior
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) 22.12 ou superior, com npm

### Instalação

```bash
git clone https://github.com/mdsjr/portal-catolico.git
cd portal-catolico
composer run setup
```

O script `setup` instala as dependências, cria o arquivo `.env`, gera a chave da aplicação, cria as tabelas do banco e compila o front-end.

Para fazer o mesmo passo a passo:

```bash
composer install
php -r "file_exists('.env') || copy('.env.example', '.env');"
php artisan key:generate
php artisan migrate --force
npm install --ignore-scripts
npm run build
```

### Iniciar o projeto

```bash
composer run dev
```

Depois, abra no navegador o endereço que aparecer no terminal.

### Rodar os testes

```bash
composer run test
```

## Autor

Desenvolvido por **Moacir Domingos**: [GitHub](https://github.com/mdsjr) | [LinkedIn](https://www.linkedin.com/in/moacirdsjr)
