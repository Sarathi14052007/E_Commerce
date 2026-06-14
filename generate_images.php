<?php
/**
 * One-time script to generate vintage-style product placeholder images.
 * Run: php generate_images.php
 */

$dir = __DIR__ . '/assets/images';
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

$shoes = [
    'oxford-brogue'    => ['#3d2b1f', '#8b6914'],
    'saddle-shoe'      => ['#2c2416', '#f5f0e8'],
    'wingtip-derby'    => ['#4a3728', '#6e4f2a'],
    'monk-strap'       => ['#5c3d2e', '#b8956a'],
    'cap-toe'          => ['#1a1a1a', '#333333'],
    'spectator'        => ['#3d2b1f', '#f5f0e8'],
    'chelsea-boot'     => ['#2c2416', '#4a3728'],
    'penny-loafer'     => ['#6e4f2a', '#8b6914'],
    'brogue-boot'      => ['#3d2b1f', '#5c3d2e'],
    'tassel-loafer'    => ['#4a3728', '#7a6f5e'],
    'wholecut'         => ['#1a1a1a', '#2c2416'],
    'chukka-boot'      => ['#6e5a4a', '#8b7355'],
];

foreach ($shoes as $name => $colors) {
    [$bg, $shoe] = $colors;
    $label = str_replace('-', ' ', ucwords($name));
    $id = preg_replace('/[^a-z0-9]/', '', $name);

    $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600" viewBox="0 0 800 600">
  <rect width="800" height="600" fill="{$bg}"/>
  <defs>
    <linearGradient id="shine{$id}" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#fff" stop-opacity="0.1"/>
      <stop offset="100%" stop-color="#000" stop-opacity="0.15"/>
    </linearGradient>
  </defs>
  <g transform="translate(200, 180) scale(1.2)">
    <path d="M30 120 Q30 80 80 70 L200 55 Q280 50 320 70 L380 90 Q400 100 400 120 L400 140 Q400 160 370 165 L80 165 Q30 165 30 140 Z" fill="{$shoe}" stroke="#000" stroke-opacity="0.2" stroke-width="1"/>
    <path d="M80 70 Q100 60 130 58 L200 55" fill="none" stroke="#000" stroke-opacity="0.15" stroke-width="2"/>
    <ellipse cx="120" cy="130" rx="40" ry="20" fill="url(#shine{$id})"/>
    <rect x="30" y="155" width="370" height="12" rx="4" fill="{$shoe}" stroke="#000" stroke-opacity="0.2"/>
  </g>
  <text x="400" y="480" text-anchor="middle" font-family="Georgia, serif" font-size="22" fill="#b8956a" opacity="0.7" letter-spacing="4">{$label}</text>
  <text x="400" y="520" text-anchor="middle" font-family="Georgia, serif" font-size="14" fill="#b8956a" opacity="0.4" letter-spacing="6">HERITAGE FOOTWEAR</text>
</svg>
SVG;

    file_put_contents("$dir/$name.svg", $svg);
}

echo "Generated " . count($shoes) . " product images.\n";
