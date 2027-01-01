# AGENTS.md

Zach Leigh's personal site, https://zachleigh.com: a home page and a blog. It is a static site built with Jigsaw (Laravel Blade templates), Tailwind CSS v4, and Vite. Keep it simple, and don't add dependencies, JavaScript, or abstractions unless asked.

## Commands

```bash
composer install && npm ci                          # install
vendor/bin/jigsaw serve                             # dev server, http://localhost:8000
npm run dev                                         # Vite, in a second terminal
npm run build && vendor/bin/jigsaw build production # production build
```

Run Vite before Jigsaw when building, because the templates read Vite's manifest. There are no tests or linters: check a change by running the production build and looking at the affected pages.

## Where things are

- `source/index.blade.php`, `source/blog.blade.php`: the two pages
- `source/_layouts/`: `main` (page shell and sidebar) and `post` (blog post)
- `source/_partials/post-list.blade.php`: the post list on both pages
- `source/_assets/css/main.css`: Tailwind entry point and the `.prose-content` styles for post bodies
- `source/_posts/`: published posts, served at `/blog/{filename}`. The folder doesn't exist while nothing is published.
- `drafts/posts/`: unpublished posts, which are not built
- `config.php`, `config.production.php`: site name, description, collections, base URL

## Generated files

`build_production/` and `source/assets/build/` are generated but tracked in git. Never edit them by hand. A production build changes them, so leave those changes out of commits. The deploy rebuilds everything from source.

## Conventions

- Style with Tailwind utility classes in the templates. Add custom CSS only for Markdown content that can't carry classes.
- The theme is a soft dark page with yellow link underlines. Its colors are the `page`, `raised`, `ink`, `muted`, `accent` and `line` tokens in `main.css`.
- The name and menu sit in a left sidebar, which stacks above the content below 768px. There is no footer.
- Pages extend `_layouts.main` and put their content in `@section('body')`.
- Posts are Markdown with the front matter shown in `README.md`. `date` is a Unix timestamp.
- Don't publish a draft (move it to `source/_posts/`) or rewrite Zach's prose unless asked.

## Deployment

Every push to `main` deploys to the live site through `.github/workflows/deploy.yml`. Work on a branch and open a pull request.
