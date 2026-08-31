

# Livewire TODO

[![contributions welcome](https://img.shields.io/badge/contributions-welcome-brightgreen.svg?style=flat)](https://github.com/flads/livewire-todo/issues)

![Demo](https://raw.githubusercontent.com/flads/livewire-todo/master/public/demo-livewire-todo.gif)

A simple TODO list app built with Laravel Livewire. The main objective of this project is to provide an example application for those who are starting with Laravel Livewire.

  - Create tasks.
  - Edit tasks.
  - Delete tasks.
  - Complete tasks.
  - Restore tasks.

### Tech

Technologies used in this project:

* [Laravel](https://github.com/laravel/laravel) - The Laravel PHP framework.
* [Livewire](https://github.com/livewire/livewire) - Laravel Livewire.
* [Bootstrap](https://github.com/twbs/bootstrap) - Bootstrap.

And of course Livewire TODO itself is open source with a [public repository](https://github.com/flads/livewire-todo) on GitHub.

### Installation

Requirements:

- PHP 8.2+
- Composer 2+
- Node.js 18+

Install the dependencies and devDependencies:

```sh
$ cd livewire-todo
$ composer install
$ npm install
```

Create your .env file and generate the application key:

```sh
$ cp .env.example .env
$ php artisan key:generate
```

Run migrations and start the server:

```sh
$ php artisan migrate
$ php artisan serve
```

### Tests

Run the automated test suite:

```sh
$ ./vendor/bin/phpunit
```

### Frontend (Vite)

Run the Vite dev server alongside `php artisan serve`:

```sh
$ npm run dev
```

Build frontend assets for production:

```sh
$ npm run build
```

### Deploy / Update Order

Recommended command order for servers:

```sh
# 1) Pull latest changes
$ git pull

# 2) PHP dependencies
$ composer install --no-interaction --prefer-dist --optimize-autoloader

# 3) Node dependencies + frontend build
$ npm ci
$ npm run build

# 4) Laravel caches and database
$ php artisan migrate --force
$ php artisan optimize:clear
$ php artisan config:cache
$ php artisan route:cache
$ php artisan view:cache
```

Notes:

- `php artisan optimize:clear` is important after major Livewire upgrades.
- Feature tests use `withoutVite()` in the base test case, so they do not require `public/build/manifest.json`.

### Development

Want to contribute? Great!
Feel free!

License
----

MIT
