# EzyWe — EdTech platform (React + headless WordPress)

- **Frontend:** React 19 + Vite (`/frontend`), built into the theme `wp-content/themes/ezywe-react/dist`.
- **CMS / API:** WordPress + MySQL with the custom plugin `wp-content/plugins/ezywe-lms` (courses, categories, enquiries, Site Settings, REST API) and Yoast SEO (titles, descriptions, schema, XML sitemap).

## Set up on a new server

1. Copy the files to the web root (Apache with `mod_rewrite`).
2. Create a MySQL database, copy `wp-config-sample.php` to `wp-config.php` and fill in the database details, `$table_prefix = 'ew_';` and fresh security keys from https://api.wordpress.org/secret-key/1.1/salt/.
3. Import the database (or run the WordPress installer for a fresh site).
4. In wp-admin: **Settings → Permalinks** → *Custom structure* `/blog/%postname%/` → Save.
5. Activate the theme **EzyWe React** and the plugins **EzyWe LMS** and **Yoast SEO**.

The built frontend is committed, so no Node.js is needed on the server.

## Change the design / React code

See [frontend/README.md](frontend/README.md):

```bash
cd frontend
npm install
npm run build   # writes wp-content/themes/ezywe-react/dist
```

## Managing content (wp-admin)

| What | Where |
| --- | --- |
| Courses (syllabus, projects, FAQs, batches, fee) | Courses → All Courses / Add New Course / *Duplicate as new course* |
| Course categories | Courses → Categories |
| Contact details, home page text, trust content, hero photo | Site Settings |
| SEO title, description, focus keyword | Yoast SEO box on every course, page, post and category |
| Form submissions | Enquiries |
| Sitemap | `/sitemap_index.xml` (automatic) |
