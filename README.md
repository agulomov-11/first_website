# Finland Travel

My first website, made while learning PHP. It is a small travel site about a trip to Finland,
built with PHP and Bootstrap 5.

## Pages

- **Home** – carousel with photos of Helsinki, Lapland and Lake Saimaa
- **Blog** – travel posts: create, edit and delete posts, add a picture, search
- **About us** – about the trip and facts about Finland
- **Prices** – tour packages
- **Contact** – contact form with validation

## Run it

You need PHP 8 (for example from XAMPP). In this folder run:

```bash
php -S localhost:8000
```

Then open http://localhost:8000 in the browser.

## Project structure

```
assets/style.css       styles
includes/header.php    <head> of every page
includes/navbar.php    menu (same on every page)
includes/footer.php    footer and Bootstrap JS
includes/images.php    links to all photos
database.php           functions for blog posts (saved in data/posts.json)
blog.php, post.php, post-create.php, post-edit.php   blog pages
index.php, about.php, prices.php, contact.php        other pages
```

Photos: [Wikimedia Commons](https://commons.wikimedia.org/).
