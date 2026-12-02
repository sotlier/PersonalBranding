# Personal Branding Website

A Laravel personal-branding website with database-backed portfolio and blog content. It includes public project and article pages, inline local-only content editing, and the original education, certificates, and experience sections.

## Requirements

- PHP 8.3 or newer
- Composer
- Node.js and npm
- MySQL 8 or compatible

## Local setup

1. Install PHP dependencies:

   ```powershell
   composer install
   ```

2. Create a local environment file and application key:

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

3. Create a MySQL database, then set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`.

4. Create the tables and generate sample data using model factories:

   ```powershell
   php artisan migrate --seed
   php artisan storage:link
   ```

5. Build the frontend assets:

   ```powershell
   npm install
   npm run build
   ```

6. Start the website:

   ```powershell
   php artisan serve
   ```

   Visit `http://127.0.0.1:8000`.

The interface uses Bootstrap 6.0.0-alpha.2 and `vanilla-calendar-pro` for the native Bootstrap datepicker. Bootstrap CSS is loaded from a CDN, while its JavaScript and the datepicker are bundled with Vite. Bootstrap 6 is an alpha release and requires a modern browser.

## Pages and features

- `/projects`: published portfolio cards with search, sorting, and pagination. In local development, add and edit projects directly from this page.
- `/projects/{slug}`: portfolio detail page.
- `/blog`: published articles with search by title, content, or category, sorting, and pagination. In local development, add and edit articles directly from this page.
- `/blog/{slug}`: article detail page and comments. In local development, add, edit, and delete comments on the article page.
- `/education`, `/certificates`, and the home page: personal-branding content, Instagram profile, and Contact Me form.
- In local development, Experience is created with the plus button beside its heading; date ranges are validated and automatically sorted by newest start date. Edit popups contain save and delete actions. Project, article, and comment write actions do not require authentication and are only registered in local/testing environments.

Portfolio technologies use a many-to-many relation. Blogs belong to categories and have many comments. Portfolio and blog cover images accept JPG, JPEG, PNG, or WebP up to 5 MB, are stored on the public disk, and are removed when replaced or when their record is deleted.

The database seeder uses factories to generate 5 technologies, 3 categories, 15 portfolio records (each linked to a technology), 25 blog articles, and a varied number of comments per article. Project and blog cards and detail pages show local SVG placeholder covers until an uploaded image is available.

## Tests

The test suite uses SQLite in memory and does not modify the configured MySQL database:

```powershell
php artisan test
```

## AI assistance

AI tools assisted with planning, implementation, and test coverage. The project owner should review the code, understand the database relationships and request flow, and be prepared to explain the implementation.
