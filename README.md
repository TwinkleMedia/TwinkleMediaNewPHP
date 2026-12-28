# Twinkle Media Hub website (PHP)

`main` is the live site, `white-theme` feeds the demo at twinklenew.tmhdemo.in.

## Styles
The pages use Tailwind classes. The finished CSS is `assets/site.css`. After adding or changing classes in a `.php` file, rebuild it:

    npx tailwindcss@3 -i tailwind.input.css -o assets/site.css --content "./*.php" --minify

## Addresses
`.htaccess` maps clean addresses to files (`/seo-services` -> `seoservice.php`). For a new page, add its rule there and its address to `sitemap.xml`.
