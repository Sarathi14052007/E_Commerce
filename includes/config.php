<?php
define('SITE_NAME', 'Heritage Footwear');
define('SITE_TAGLINE', 'Timeless Steps Since 1924');
define('DB_PATH', __DIR__ . '/../data/shoes.db');
define('CURRENCY', '$');

function productImage(string $img): string {
    if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
        return $img;
    }
    return 'assets/images/' . $img;
}
