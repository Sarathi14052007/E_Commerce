<?php
require_once __DIR__ . '/config.php';

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dir = dirname(DB_PATH);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $pdo = new PDO('sqlite:' . DB_PATH);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        initTables($pdo);
    }
    return $pdo;
}

function initTables(PDO $pdo): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS products (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            description TEXT,
            price REAL NOT NULL,
            image TEXT,
            category TEXT,
            era TEXT,
            stock INTEGER DEFAULT 10,
            featured INTEGER DEFAULT 0
        )
    ");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS orders (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            customer_name TEXT NOT NULL,
            email TEXT NOT NULL,
            address TEXT NOT NULL,
            total REAL NOT NULL,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        )
    ");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS order_items (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            order_id INTEGER NOT NULL,
            product_id INTEGER NOT NULL,
            quantity INTEGER NOT NULL,
            price REAL NOT NULL,
            FOREIGN KEY (order_id) REFERENCES orders(id),
            FOREIGN KEY (product_id) REFERENCES products(id)
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL UNIQUE,
            email TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            role TEXT NOT NULL DEFAULT 'customer',
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    if ($userCount == 0) {
        $adminPass = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)")
            ->execute(['admin', 'admin@heritage.com', $adminPass, 'admin']);
    }

    $count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    if ($count == 0) {
        seedProducts($pdo);
    }
}

function seedProducts(PDO $pdo): void {
    $products = [
        ['Oxford Brogue', 'Hand-stitched leather oxford with classic wingtip detailing. A gentleman\'s staple since the roaring twenties.', 189.00, 'https://images.unsplash.com/photo-1614252235316-8c857d38b5f4?w=600&h=450&fit=crop', 'Oxford', '1920s', 12, 1],
        ['Saddle Shoe', 'Two-tone leather saddle shoe with perforated toe cap. Perfect for swing dancing and summer soirées.', 145.00, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&h=450&fit=crop', 'Casual', '1940s', 8, 1],
        ['Wingtip Derby', 'Full-grain calfskin derby with intricate brogue pattern. Crafted for the discerning collector.', 210.00, 'https://images.unsplash.com/photo-1603808033192-082d6919d3e1?w=600&h=450&fit=crop', 'Derby', '1930s', 6, 1],
        ['Monk Strap', 'Double monk strap in burnished cognac leather. Elegant buckle closure with vintage brass hardware.', 175.00, 'https://images.unsplash.com/photo-1608256246200-53e635b5b65f?w=600&h=450&fit=crop', 'Monk', '1950s', 10, 0],
        ['Cap Toe Oxford', 'Polished black cap toe oxford. The quintessential dress shoe for formal occasions.', 165.00, 'https://images.unsplash.com/photo-1533867617858-e7b97e060509?w=600&h=450&fit=crop', 'Oxford', '1920s', 15, 1],
        ['Spectator Shoe', 'Bold brown and white spectator with perforated panels. A true statement piece.', 198.00, 'https://images.unsplash.com/photo-1560343090-f0409e92791a?w=600&h=450&fit=crop', 'Casual', '1930s', 5, 0],
        ['Chelsea Boot', 'Elastic-sided Chelsea boot in aged leather. From the streets of Victorian London.', 220.00, 'https://images.unsplash.com/photo-1638247025967-b4e38f787b76?w=600&h=450&fit=crop', 'Boot', '1960s', 7, 1],
        ['Loafer Penny', 'Classic penny loafer with hand-burnished finish. Slip-on comfort meets vintage charm.', 135.00, 'https://images.unsplash.com/photo-1582897085656-c636d006a246?w=600&h=450&fit=crop', 'Loafer', '1950s', 14, 0],
        ['Brogue Boot', 'Ankle-high brogue boot with Goodyear welt construction. Built to last generations.', 245.00, 'https://images.unsplash.com/photo-1605733160314-4fc7dac4bb16?w=600&h=450&fit=crop', 'Boot', '1940s', 4, 1],
        ['Tassel Loafer', 'Hand-tied leather tassels on supple suede. Ivy League elegance redefined.', 155.00, 'https://images.unsplash.com/photo-1626947346165-4c2288dadc2a?w=600&h=450&fit=crop', 'Loafer', '1960s', 9, 0],
        ['Wholecut Oxford', 'Seamless single-piece leather upper. The pinnacle of shoemaking artistry.', 275.00, 'https://images.unsplash.com/photo-1449505278894-297fdb3edbc1?w=600&h=450&fit=crop', 'Oxford', '1930s', 3, 1],
        ['Chukka Boot', 'Desert chukka boot in rough-out suede. Originally worn by British officers.', 168.00, 'https://images.unsplash.com/photo-1520639888713-7851133b1ed0?w=600&h=450&fit=crop', 'Boot', '1940s', 11, 0],
    ];

    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image, category, era, stock, featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($products as $p) {
        $stmt->execute($p);
    }
}
