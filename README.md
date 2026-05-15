# Laravel Blog CMS

A full-featured blog and admin CMS built with Laravel, Livewire, and Tailwind CSS. Supports posts, categories, tags, image uploads, comments, RSS feed, and a clean admin panel.

---

## Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 11 |
| Reactive UI | Livewire 3 |
| Styling | Tailwind CSS (CDN) |
| Auth | Laravel Breeze (Blade) |
| Database | MySQL (SQLite supported for dev) |
| Image processing | intervention/image-laravel |
| Slugs | spatie/laravel-sluggable |
| Tags | spatie/laravel-tags |

---

## Features

- **Public blog** — paginated post index, category filters, tag filters, full-text search
- **Single post page** — featured image, read time, related posts, comment section
- **Admin panel** — sidebar layout, post stats, full posts CRUD with soft delete/restore
- **Livewire post editor** — live title-to-slug, live preview, tag input, SEO fields, status toggle
- **Image uploads** — auto-resizes to 1200px full image + 400×250 thumbnail via Intervention
- **Comments** — threaded replies, auto-approve for logged-in users, guest moderation queue
- **RSS feed** — valid XML feed at `/feed`
- **SEO** — per-post meta title and meta description fields

---

## Requirements

- PHP 8.2+
- Composer
- Node.js + npm
- MySQL (or SQLite for local dev)

---

## Installation

**1. Create the project**
```bash
composer create-project laravel/laravel blog-cms
cd blog-cms
```

**2. Install auth scaffolding**
```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
```

**3. Install core packages**
```bash
composer require livewire/livewire
composer require spatie/laravel-sluggable
composer require spatie/laravel-tags
composer require intervention/image-laravel
```

**4. Publish Intervention config**
```bash
php artisan vendor:publish --provider="Intervention\Image\Laravel\ServiceProvider"
```

**5. Configure your environment**

Copy `.env.example` to `.env` and update these values:
```env
APP_NAME="My Blog"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blog_cms
DB_USERNAME=root
DB_PASSWORD=secret

FILESYSTEM_DISK=public
```

**6. Run migrations and link storage**
```bash
php artisan key:generate
php artisan migrate
php artisan storage:link
```

**7. Install frontend dependencies**
```bash
npm install && npm run dev
```

**8. Start the dev server**
```bash
php artisan serve
```

Visit `http://localhost:8000`, register an account, then go to `/admin/posts` to create your first post.

---

## Project Structure

```
blog-cms/
├── app/
│   ├── Http/Controllers/
│   │   ├── PostController.php             # Public blog (index + show)
│   │   ├── Admin/PostController.php       # Admin CRUD + image upload
│   │   ├── Admin/CategoryController.php
│   │   ├── Admin/CommentController.php
│   │   └── RssController.php
│   ├── Livewire/
│   │   ├── Admin/PostEditor.php           # Post editor with live preview
│   │   └── CommentSection.php            # Threaded comment form
│   └── Models/
│       ├── Post.php
│       ├── Category.php
│       ├── Comment.php
│       └── User.php
├── database/migrations/
│   ├── xxxx_create_categories_table.php
│   ├── xxxx_create_posts_table.php
│   └── xxxx_create_comments_table.php
├── resources/views/
│   ├── layouts/
│   │   ├── app.blade.php                 # Public layout (nav + footer)
│   │   ├── admin.blade.php               # Admin layout (sidebar)
│   │   └── guest.blade.php               # Auth pages layout
│   ├── blog/
│   │   ├── index.blade.php               # Post grid with filters
│   │   └── show.blade.php                # Single post page
│   ├── admin/
│   │   ├── posts/index.blade.php
│   │   ├── posts/edit.blade.php
│   │   ├── categories/index.blade.php
│   │   └── comments/index.blade.php
│   ├── livewire/
│   │   ├── admin/post-editor.blade.php
│   │   └── comment-section.blade.php
│   └── rss.blade.php
└── routes/web.php
```

---

## Routes

| Method | URI | Name | Description |
|---|---|---|---|
| GET | `/` | `blog.index` | Blog homepage |
| GET | `/blog/{post:slug}` | `blog.show` | Single post |
| GET | `/feed` | `rss` | RSS XML feed |
| GET | `/admin/posts` | `admin.posts.index` | Admin posts list |
| GET | `/admin/posts/create` | `admin.posts.create` | New post editor |
| POST | `/admin/posts` | `admin.posts.store` | Save new post |
| GET | `/admin/posts/{post}/edit` | `admin.posts.edit` | Edit post |
| PUT | `/admin/posts/{post}` | `admin.posts.update` | Update post |
| DELETE | `/admin/posts/{post}` | `admin.posts.destroy` | Soft delete |
| POST | `/admin/posts/{id}/restore` | `admin.posts.restore` | Restore from trash |
| GET | `/admin/categories` | `admin.categories.index` | Categories list |
| GET | `/admin/comments` | `admin.comments.index` | Comments moderation |
| DELETE | `/admin/comments/{comment}` | `admin.comments.destroy` | Delete comment |

All `/admin/*` routes require authentication.

---

## Database Schema

**categories**
```
id, name, slug, description, color, timestamps
```

**posts**
```
id, user_id, category_id, title, slug, excerpt, body,
featured_image, featured_image_thumb, status (draft|published),
meta_title, meta_description, published_at, timestamps, soft_deletes
```

**comments**
```
id, post_id, user_id (nullable), parent_id (nullable),
author_name, author_email, body, approved, timestamps
```

---

## How It Works

1. The public blog loads published posts filtered by category, tag, or search query and paginates 9 per page.
2. Opening a post checks `isPublished()` and aborts 404 if not live, then loads related posts from the same category.
3. The Livewire comment section mounts on the post page, pre-fills name/email for logged-in users, and auto-approves their comments.
4. The admin post editor fires `updatedTitle()` on every keystroke to auto-populate the meta title field if it's empty.
5. Images uploaded via the admin controller are processed by Intervention — full image scaled to max 1200px width, thumbnail cropped to 400×250.
6. Soft-deleting a post moves it to trash (still visible in the admin table at reduced opacity). Restore brings it back.
7. The RSS controller returns a Blade XML view with the correct `application/rss+xml` Content-Type header.

---

## Deployment

### Railway.app (recommended)

1. Push your project to GitHub.
2. Go to [railway.app](https://railway.app) → New Project → Deploy from GitHub.
3. Add a MySQL service: **+ New → Database → MySQL**.
4. Set these environment variables in the Railway dashboard:

```env
APP_KEY=           # php artisan key:generate --show
APP_URL=           # https://your-app.railway.app
DB_CONNECTION=mysql
DB_HOST=${{MYSQL.MYSQL_HOST}}
DB_PORT=${{MYSQL.MYSQL_PORT}}
DB_DATABASE=${{MYSQL.MYSQL_DATABASE}}
DB_USERNAME=${{MYSQL.MYSQL_USER}}
DB_PASSWORD=${{MYSQL.MYSQL_PASSWORD}}
FILESYSTEM_DISK=public
```

5. Set the start command:
```bash
php artisan migrate --force && php artisan storage:link && php artisan serve --host=0.0.0.0 --port=$PORT
```

### Render.com

- Build command: `composer install --no-dev --optimize-autoloader`
- Start command: `php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=$PORT`
- Add a free PostgreSQL database and set `DB_CONNECTION=pgsql`.
- Note: free tier sleeps after 15 minutes of inactivity.

### Fly.io

```bash
fly launch
fly secrets set APP_KEY=$(php artisan key:generate --show)
fly secrets set APP_URL=https://your-app.fly.dev
fly mysql create
fly deploy
```

For persistent image storage, mount a volume:
```bash
fly volumes create storage_vol --size 1
# Add to fly.toml: [mounts] source='storage_vol' destination='/var/www/html/storage'
```

---

## Quick Start Checklist

- [ ] `composer create-project laravel/laravel blog-cms`
- [ ] Install Breeze: `php artisan breeze:install blade`
- [ ] Install packages: livewire, spatie/laravel-sluggable, spatie/laravel-tags, intervention/image-laravel
- [ ] Publish Intervention config
- [ ] Create the 3 migration files (categories, posts, comments)
- [ ] `php artisan migrate`
- [ ] Add Post, Category, Comment models
- [ ] Add controllers (PostController, Admin/PostController, RssController)
- [ ] Run `php artisan make:livewire Admin/PostEditor` and `php artisan make:livewire CommentSection`
- [ ] Replace generated Livewire PHP files with project code
- [ ] Replace `routes/web.php` with project routes
- [ ] Add all Blade views under `resources/views/`
- [ ] `php artisan storage:link`
- [ ] `npm install && npm run dev`
- [ ] `php artisan serve`
- [ ] Register at `/register`, then visit `/admin/posts`

---

## Fix After Registration

By default Laravel Breeze redirects to a `dashboard` route after register/login. Since this project doesn't use that route, update these two files:

**`app/Http/Controllers/Auth/RegisteredUserController.php` line 49**
```php
// Change from:
return redirect(route('dashboard', absolute: false));
// To:
return redirect(route('blog.index'));
```

**`app/Http/Controllers/Auth/AuthenticatedSessionController.php`**
```php
// Change from:
return redirect()->intended(route('dashboard', absolute: false));
// To:
return redirect()->intended(route('admin.posts.index'));
```

---

## License

MIT
