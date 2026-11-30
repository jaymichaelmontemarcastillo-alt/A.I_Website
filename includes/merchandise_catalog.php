<?php
/**
 * Shared catalog helper for Custom Merchandise items and Ready-Made Gift Bundles.
 * Reuses the exact categories, folder structure, and product images from product.php
 * (Custom Merchandise) and ready-made bundles from the database when available.
 */

if (!function_exists('getCustomMerchandiseCategories')) {
    /**
     * Returns the Custom Merchandise categories matching product.php.
     */
    function getCustomMerchandiseCategories(): array
    {
        return [
            'Wearables' => [
                'folder' => 'wearables',
                'icon' => 'fa-shirt',
                'subtitle' => 'T-shirts • Uniforms • Tote Bags',
            ],
            'Drinkware' => [
                'folder' => 'drinkware',
                'icon' => 'fa-mug-hot',
                'subtitle' => 'Mugs • Tumblers • Bottles',
            ],
            'Giveaways' => [
                'folder' => 'giveaways',
                'icon' => 'fa-icons',
                'subtitle' => 'Keychains • Pins • Small Items',
            ],
            'Essentials' => [
                'folder' => 'print&branding',
                'icon' => 'fa-briefcase',
                'subtitle' => 'Notebooks • Umbrellas • Daily Items',
            ],
        ];
    }
}

if (!function_exists('getCustomMerchandiseNameMap')) {
    /**
     * Maps Custom Merchandise asset filenames to human-readable product names.
     */
    function getCustomMerchandiseNameMap(): array
    {
        return [
            'Wearables' => [
                '12.png' => 'Plain Canvas Tote Bag',
                '13.png' => '2-Toned Tote Bag',
                '15.png' => 'Colored Totebag',
                '47.png' => 'T-Shirt',
                '48.png' => 'Polo Shirt',
                '49.png' => 'Jacket',
                'cap1.png' => 'Baseball Cap',
                'cap2.png' => 'Bucket Hat',
                'cap3.png' => 'Mesh Cap',
            ],
            'Drinkware' => [
                '1.png' => 'White Sublimation Mug',
                '2.png' => 'Frosted Mug',
                '3.png' => 'Enamel Mug',
                '4.png' => 'Magic Mug',
                '5.png' => 'Cork-Based Ceramic Mug',
                '6.png' => 'Ceramic Coffee Mug with Lid',
                '7.png' => 'Inner Colored Mug',
                '16.png' => 'Outdoor Sports Tumbler',
                '17.png' => 'Bamboo Flask',
                '18.png' => 'Travel Tumbler with Handle',
                '19.png' => 'Travel Tumbler',
                '20.png' => 'Egg Mug Tumbler',
                '21.png' => 'Insulated Coffee Mug',
                '22.png' => 'Flask',
                '23.png' => 'Bamboo Mug',
            ],
            'Giveaways' => [
                '1.png' => 'Plastic Pen',
                '2.png' => 'Bamboo Pen',
                '3.png' => 'Multi-Function Stylus Pen',
                '4.png' => 'Wooden Keychain',
                '5.png' => 'Acrylic Keychain',
                '6.png' => 'PU Leather Keychain',
                '7.png' => 'Button Pins',
                '8.png' => 'Wooden Coaster',
                '9.png' => 'Wooden Phone Stand',
                '35 (4).png' => 'Bamboo Flash Drive',
                '45.png' => 'PU Leather Bag Tags',
                '46.png' => 'PU Leather Coin Purse',
            ],
            'Essentials' => [
                '8.png' => 'Hardcover Notebook',
                '10.png' => 'Bamboo Notebook',
                '11.png' => 'Wired Notebook',
                '24.png' => 'Automatic Umbrella',
                '25.png' => 'Golf Umbrella',
                '26.png' => 'Folding Umbrella',
                '36.png' => 'Compression Bag',
                '37.png' => 'Laptop Sleeve',
                '38.png' => 'Travel Cable Organizer',
                '39.png' => 'Powerbank',
                '43.png' => 'Vanity Pouch',
                '45.png' => 'Leather Notebooks',
            ],
        ];
    }
}

if (!function_exists('getCustomMerchandiseCatalog')) {
    /**
     * Scans Custom Merchandise directories and returns normalized product items.
     */
    function getCustomMerchandiseCatalog(string $baseDir = ''): array
    {
        $categories = getCustomMerchandiseCategories();
        $nameMap = getCustomMerchandiseNameMap();
        $rootPath = dirname(__DIR__) . '/assets/Product-Images/';
        $webPrefix = $baseDir . 'assets/Product-Images/';
        $items = [];

        foreach ($categories as $categoryName => $meta) {
            $folder = $meta['folder'];
            $dirPath = $rootPath . $folder;
            if (!is_dir($dirPath)) {
                continue;
            }

            $files = [];
            foreach (scandir($dirPath) as $file) {
                if ($file === '.' || $file === '..' || is_dir($dirPath . '/' . $file)) {
                    continue;
                }
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
                    $files[] = $file;
                }
            }
            natsort($files);
            $files = array_values($files);

            foreach ($files as $file) {
                $displayName = $nameMap[$categoryName][$file]
                    ?? ucwords(str_replace(['_', '-'], ' ', pathinfo($file, PATHINFO_FILENAME)));
                $idSlug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $categoryName . '-' . pathinfo($file, PATHINFO_FILENAME)));

                $items[] = [
                    'id' => trim($idSlug, '-'),
                    'name' => $displayName,
                    'category' => $categoryName,
                    'category_subtitle' => $meta['subtitle'],
                    'image' => $webPrefix . $folder . '/' . rawurlencode($file),
                    'price' => null,
                ];
            }
        }

        return $items;
    }
}

if (!function_exists('getReadyMadeGiftBundles')) {
    /**
     * Fetches Ready-Made Gift Bundles from bundles_merchandise with safe defaults.
     */
    function getReadyMadeGiftBundles(string $baseDir = ''): array
    {
        $rootDir = dirname(__DIR__);
        $bundles = [];

        try {
            $configFile = $rootDir . '/connect/config.php';
            if (file_exists($configFile)) {
                require_once $configFile;
                if (function_exists('getDBConnection')) {
                    $pdo = getDBConnection();
                    $stmt = $pdo->query("SELECT id, name, description, image_path FROM bundles_merchandise WHERE type = 'bundle' ORDER BY sort_order ASC, name ASC");
                    $rows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];

                    foreach ($rows as $row) {
                        $relPath = ltrim(str_replace('\\', '/', (string)($row['image_path'] ?? '')), '/');
                        $hasLocalImage = $relPath !== '' && file_exists($rootDir . '/' . $relPath);
                        $bundles[] = [
                            'id' => 'bundle-' . (int)$row['id'],
                            'name' => $row['name'],
                            'description' => $row['description'] ?: 'Curated ready-made gift set ready for your custom message and packaging.',
                            'image' => $hasLocalImage ? ($baseDir . $relPath) : '',
                            'has_photo' => $hasLocalImage,
                            'category' => 'Ready-Made Gift Set',
                            'price' => null,
                        ];
                    }
                }
            }
        } catch (Throwable $e) {
            error_log('getReadyMadeGiftBundles fallback: ' . $e->getMessage());
        }

        if (empty($bundles)) {
            $defaults = [
                [
                    'id' => 'bundle-premium',
                    'name' => 'Premium Collection Bundle',
                    'description' => 'Our best-selling insulated tumbler, bamboo notebook, cap, and keepsake box set.',
                    'image' => 'uploads/bundles/6a5adaf0f41ea.jpg',
                ],
                [
                    'id' => 'bundle-holiday',
                    'name' => 'Holiday Special Bundle',
                    'description' => 'Curated bamboo drinkware, notebook, and eco-friendly keepsakes for festive gifting.',
                    'image' => 'uploads/bundles/6a5adb0172eeb.jpg',
                ],
                [
                    'id' => 'bundle-diy',
                    'name' => 'Signature Event Gift Box',
                    'description' => 'Ready-to-give boxed presentation with custom branded essentials and shredded filler.',
                    'image' => 'uploads/bundles/6a5adb0a564e2.jpg',
                ],
                [
                    'id' => 'bundle-business',
                    'name' => 'Business Essentials Bundle',
                    'description' => 'Artisanal coffee gift box paired with a ceramic mug and wooden lid presentation.',
                    'image' => 'uploads/bundles/6a5adb2a70a98.jpg',
                ],
            ];

            foreach ($defaults as $item) {
                $hasLocalImage = file_exists($rootDir . '/' . $item['image']);
                $bundles[] = [
                    'id' => $item['id'],
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'image' => $hasLocalImage ? ($baseDir . $item['image']) : '',
                    'has_photo' => $hasLocalImage,
                    'category' => 'Ready-Made Gift Set',
                    'price' => null,
                ];
            }
        }

        return $bundles;
    }
}
