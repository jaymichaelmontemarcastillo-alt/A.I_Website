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
     * Returns the 6 Ready-Made Gift Sets matching assets/images/Ready-Made-Gifts/
     * with display name, unit price (PHP), description, and portrait photo path.
     */
    function getReadyMadeGiftBundles(string $baseDir = ''): array
    {
        $rootDir = dirname(__DIR__);

        $catalog = [
            [
                'id' => 'rm-bamboo-executive',
                'name' => 'Bamboo Mug & Executive Pen Set',
                'price' => 899,
                'description' => 'Bamboo insulated mug, leather cardholder, wooden multi-tool, and boxed bamboo pen.',
                'image' => 'assets/images/Ready-Made-Gifts/img1.jfif',
            ],
            [
                'id' => 'rm-leather-duo',
                'name' => 'Leather Pouch & Cardholder Set',
                'price' => 649,
                'description' => 'Classic brown leather zip pouch and matching snap cardholder in a gift box.',
                'image' => 'assets/images/Ready-Made-Gifts/img2.jfif',
            ],
            [
                'id' => 'rm-wooden-clock',
                'name' => 'Engraved Wooden Desk Clock Box',
                'price' => 599,
                'description' => 'Laser-engraved wooden desk clock nestled in kraft gift box packaging.',
                'image' => 'assets/images/Ready-Made-Gifts/img3.jfif',
            ],
            [
                'id' => 'rm-bamboo-stationery',
                'name' => 'Bamboo Notebook, Pen & Keychain Set',
                'price' => 549,
                'description' => 'Bamboo hardcover notebook, matching pen, and round bamboo keychain in black box.',
                'image' => 'assets/images/Ready-Made-Gifts/img4.jfif',
            ],
            [
                'id' => 'rm-coffee-candle',
                'name' => 'Coffee Press, Cork Mug & Candle Set',
                'price' => 999,
                'description' => 'Glass French press, matte black cork-base mug, and scented amber jar candle.',
                'image' => 'assets/images/Ready-Made-Gifts/img5.jfif',
            ],
            [
                'id' => 'rm-cork-coaster',
                'name' => 'Cork Mug & Bamboo Coaster Set',
                'price' => 499,
                'description' => 'White ceramic cork-base mug paired with an engraved round bamboo coaster.',
                'image' => 'assets/images/Ready-Made-Gifts/img6.jfif',
            ],
        ];

        $bundles = [];
        foreach ($catalog as $item) {
            $hasLocalImage = file_exists($rootDir . '/' . $item['image']);
            $bundles[] = [
                'id' => $item['id'],
                'name' => $item['name'],
                'description' => $item['description'],
                'image' => $hasLocalImage ? ($baseDir . $item['image']) : '',
                'has_photo' => $hasLocalImage,
                'category' => 'Ready-Made Gift Set',
                'price' => (float)$item['price'],
            ];
        }

        return $bundles;
    }
}
