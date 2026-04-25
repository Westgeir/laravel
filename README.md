# Laravel News

Учебный новостной сайт на Laravel по обновленному `prompt.md`.

## Реализовано

- макет страниц на Blade;
- маршруты для главной, «О нас», «Контакты»;
- вывод данных из JSON-файла на главной странице;
- страница галереи для `full_image`;
- форма `signin` с CSRF, валидацией и JSON-ответом;
- модель `Article`, миграция, фабрика и сидер;
- список статей с пагинацией;
- CRUD для статей с валидацией создания и редактирования.

## Запуск

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

На Windows, если путь к проекту содержит кириллицу, используйте:

```bat
start-server.cmd
```
