# EzyWe frontend (React)

React + Vite app served by the WordPress theme `wp-content/themes/ezywe-react`.
WordPress (plugin `ezywe-lms` + Yoast SEO) is the CMS and API.

## Build (after any change in `src/`)

```powershell
$env:Path = "C:\xampp\nodejs;" + $env:Path
cd c:\xampp\htdocs\ezywe\frontend
npm install      # first time only
npm run build    # outputs to wp-content/themes/ezywe-react/dist
```

## Live reload while developing

1. Add to `wp-config.php`: `define( 'EZYWE_VITE_DEV', 'http://localhost:5173' );`
2. Run `npm run dev` and open http://localhost/ezywe/
3. Remove the line from `wp-config.php` and run `npm run build` when finished.

## How it fits together

- Every URL is served by the theme's `index.php`: Yoast prints the SEO tags, a crawlable HTML
  version of the page is rendered, and the page data is embedded as `window.EZYWE`.
- React mounts on `#root`, reuses that data, and fetches other pages from
  `/wp-json/ezywe/v1/route?path=...` (data + Yoast SEO), updating title/meta/schema on navigation.
- Enquiries POST to `/wp-json/ezywe/v1/enquiry` and appear under **Enquiries** in wp-admin.

## Routes

| URL | Source |
| --- | --- |
| `/` | Home page + Site Settings |
| `/courses/` | All courses |
| `/courses/{slug}/` | Course |
| `/course-category/{slug}/` | Course category |
| `/blog/`, `/blog/{slug}/` | Posts |
| `/{page}/` | Pages (`contact-us` and `about-us` have special layouts) |
