<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        // ───────── Danh mục (name/description/meta_title dịch VI + EN) ─────────
        $cat = [];
        foreach ([
            [
                'slug' => 'may-nintendo-switch', 'sort_order' => 1,
                'name' => ['vi' => 'Máy Nintendo Switch', 'en' => 'Nintendo Switch Consoles'],
                'meta_title' => ['vi' => 'Máy Nintendo Switch chính hãng', 'en' => 'Genuine Nintendo Switch Consoles'],
                'description' => [
                    'vi' => 'Máy chơi game Nintendo Switch, Switch OLED, Switch Lite và Switch 2 chính hãng.',
                    'en' => 'Genuine Nintendo Switch, Switch OLED, Switch Lite and Switch 2 consoles.',
                ],
            ],
            [
                'slug' => 'tay-cam-joy-con', 'sort_order' => 2,
                'name' => ['vi' => 'Tay cầm & Joy-Con', 'en' => 'Controllers & Joy-Con'],
                'meta_title' => ['vi' => 'Tay cầm & Joy-Con cho Nintendo Switch', 'en' => 'Controllers & Joy-Con for Nintendo Switch'],
                'description' => [
                    'vi' => 'Tay cầm Pro Controller, Joy-Con và tay cầm bên thứ ba cho Nintendo Switch.',
                    'en' => 'Pro Controller, Joy-Con and third-party controllers for Nintendo Switch.',
                ],
            ],
            [
                'slug' => 'game-nintendo-switch', 'sort_order' => 3,
                'name' => ['vi' => 'Game Nintendo Switch', 'en' => 'Nintendo Switch Games'],
                'meta_title' => ['vi' => 'Game Nintendo Switch bản quyền', 'en' => 'Official Nintendo Switch Games'],
                'description' => [
                    'vi' => 'Băng game Nintendo Switch bản quyền: Zelda, Mario, Smash Bros và nhiều tựa game hot.',
                    'en' => 'Official Nintendo Switch game cartridges: Zelda, Mario, Smash Bros and more hit titles.',
                ],
            ],
            [
                'slug' => 'phu-kien', 'sort_order' => 4,
                'name' => ['vi' => 'Phụ kiện', 'en' => 'Accessories'],
                'meta_title' => ['vi' => 'Phụ kiện Nintendo Switch', 'en' => 'Nintendo Switch Accessories'],
                'description' => [
                    'vi' => 'Thẻ nhớ, túi đựng, dock sạc và phụ kiện cho Nintendo Switch.',
                    'en' => 'Memory cards, carrying cases, charging docks and accessories for Nintendo Switch.',
                ],
            ],
        ] as $c) {
            $cat[$c['slug']] = Category::updateOrCreate(['slug' => $c['slug']], $c);
        }

        // ───────── Thương hiệu (không dịch — danh từ riêng) ─────────
        $brand = [];
        foreach ([
            ['name' => 'Nintendo', 'slug' => 'nintendo'],
            ['name' => '8BitDo', 'slug' => '8bitdo'],
            ['name' => 'PowerA', 'slug' => 'powera'],
            ['name' => 'Hori', 'slug' => 'hori'],
        ] as $b) {
            $brand[$b['slug']] = Brand::updateOrCreate(['slug' => $b['slug']], $b);
        }

        // ───────── Sản phẩm (name + short_description dịch VI/EN) ─────────
        $products = [
            [
                'category' => 'may-nintendo-switch', 'brand' => 'nintendo', 'featured' => true,
                'name' => ['vi' => 'Máy Nintendo Switch OLED Trắng', 'en' => 'Nintendo Switch OLED White'],
                'slug' => 'may-nintendo-switch-oled-trang', 'sku' => 'NSW-OLED-WHITE', 'price' => 8490000, 'stock' => 25,
                'short' => ['vi' => 'Phiên bản OLED màn hình 7 inch rực rỡ, chân đế chỉnh góc rộng.', 'en' => 'OLED model with a vivid 7-inch screen and wide adjustable stand.'],
                'specs' => ['Màn hình' => '7" OLED', 'Bộ nhớ trong' => '64GB', 'Pin' => '4.5 – 9 giờ', 'Bảo hành' => '12 tháng'],
            ],
            [
                'category' => 'may-nintendo-switch', 'brand' => 'nintendo', 'featured' => true,
                'name' => ['vi' => 'Máy Nintendo Switch Lite Xanh', 'en' => 'Nintendo Switch Lite Blue'],
                'slug' => 'may-nintendo-switch-lite-xanh', 'sku' => 'NSW-LITE-BLUE', 'price' => 5290000, 'stock' => 30,
                'short' => ['vi' => 'Nhỏ gọn, chuyên chơi cầm tay, pin bền.', 'en' => 'Compact handheld-only console with long battery life.'],
                'specs' => ['Màn hình' => '5.5" LCD', 'Bộ nhớ trong' => '32GB', 'Trọng lượng' => '275g', 'Bảo hành' => '12 tháng'],
            ],
            [
                'category' => 'may-nintendo-switch', 'brand' => 'nintendo', 'featured' => true,
                'name' => ['vi' => 'Máy Nintendo Switch 2', 'en' => 'Nintendo Switch 2'],
                'slug' => 'may-nintendo-switch-2', 'sku' => 'NSW2-STD', 'price' => 12990000, 'stock' => 12,
                'short' => ['vi' => 'Thế hệ mới mạnh mẽ hơn, màn hình lớn, Joy-Con từ tính.', 'en' => 'More powerful new generation with a larger screen and magnetic Joy-Con.'],
                'specs' => ['Màn hình' => '7.9" LCD', 'Bộ nhớ trong' => '256GB', 'Joy-Con' => 'Gắn từ tính', 'Bảo hành' => '12 tháng'],
            ],
            [
                'category' => 'may-nintendo-switch', 'brand' => 'nintendo', 'condition' => 'used',
                'name' => ['vi' => 'Máy Nintendo Switch (Like New) Neon', 'en' => 'Nintendo Switch (Like New) Neon'],
                'slug' => 'may-nintendo-switch-like-new-neon', 'sku' => 'NSW-USED-NEON', 'price' => 5990000, 'stock' => 5,
                'short' => ['vi' => 'Hàng đã qua sử dụng, tình trạng như mới, đầy đủ phụ kiện.', 'en' => 'Pre-owned unit in like-new condition with full accessories.'],
                'specs' => ['Tình trạng' => 'Like new 99%', 'Bộ nhớ trong' => '32GB', 'Bảo hành' => '3 tháng'],
            ],
            [
                'category' => 'tay-cam-joy-con', 'brand' => 'nintendo', 'featured' => true,
                'name' => ['vi' => 'Tay cầm Nintendo Switch Pro Controller', 'en' => 'Nintendo Switch Pro Controller'],
                'slug' => 'tay-cam-nintendo-switch-pro-controller', 'sku' => 'NSW-PRO-CTRL', 'price' => 1890000, 'sale_price' => 1690000, 'stock' => 40,
                'short' => ['vi' => 'Tay cầm cao cấp, cảm giác bấm tốt, pin 40 giờ.', 'en' => 'Premium controller with great button feel and 40-hour battery.'],
                'specs' => ['Kết nối' => 'Bluetooth / USB-C', 'Pin' => '~40 giờ', 'Rung HD' => 'Có', 'NFC' => 'Có'],
            ],
            [
                'category' => 'tay-cam-joy-con', 'brand' => 'nintendo', 'featured' => true,
                'name' => ['vi' => 'Bộ Joy-Con (L)/(R) Neon Đỏ Xanh', 'en' => 'Joy-Con (L)/(R) Neon Red/Blue Pair'],
                'slug' => 'bo-joy-con-neon-do-xanh', 'sku' => 'NSW-JOYCON-NEON', 'price' => 1990000, 'stock' => 35,
                'short' => ['vi' => 'Cặp Joy-Con trái phải màu neon, rung HD, cảm biến chuyển động.', 'en' => 'Left/right neon Joy-Con pair with HD rumble and motion sensors.'],
                'specs' => ['Số lượng' => '2 tay (L + R)', 'Rung HD' => 'Có', 'Cảm biến' => 'Gyro + Accelerometer'],
            ],
            [
                'category' => 'tay-cam-joy-con', 'brand' => '8bitdo',
                'name' => ['vi' => 'Tay cầm 8BitDo Ultimate Bluetooth', 'en' => '8BitDo Ultimate Bluetooth Controller'],
                'slug' => 'tay-cam-8bitdo-ultimate-bluetooth', 'sku' => '8BD-ULT-BT', 'price' => 1290000, 'stock' => 20,
                'short' => ['vi' => 'Tay cầm không dây có dock sạc, joystick Hall effect chống drift.', 'en' => 'Wireless controller with charging dock and drift-free Hall effect sticks.'],
                'specs' => ['Kết nối' => 'Bluetooth / 2.4G', 'Joystick' => 'Hall Effect', 'Dock sạc' => 'Kèm theo'],
            ],
            [
                'category' => 'tay-cam-joy-con', 'brand' => 'powera',
                'name' => ['vi' => 'Tay cầm PowerA Enhanced Wired', 'en' => 'PowerA Enhanced Wired Controller'],
                'slug' => 'tay-cam-powera-enhanced-wired', 'sku' => 'PWA-WIRED', 'price' => 690000, 'stock' => 50,
                'short' => ['vi' => 'Tay cầm có dây giá tốt, nút gán phía sau tiện lợi.', 'en' => 'Affordable wired controller with handy rear mappable buttons.'],
                'specs' => ['Kết nối' => 'USB-C có dây', 'Nút phụ' => '2 nút sau', 'Dài dây' => '3m'],
            ],
            [
                'category' => 'game-nintendo-switch', 'brand' => 'nintendo', 'featured' => true,
                'name' => ['vi' => 'Game The Legend of Zelda: Tears of the Kingdom', 'en' => 'The Legend of Zelda: Tears of the Kingdom'],
                'slug' => 'game-zelda-tears-of-the-kingdom', 'sku' => 'GAME-ZELDA-TOTK', 'price' => 1390000, 'stock' => 60,
                'short' => ['vi' => 'Tựa game phiêu lưu thế giới mở đỉnh cao trên Nintendo Switch.', 'en' => 'A top-tier open-world adventure on Nintendo Switch.'],
                'specs' => ['Thể loại' => 'Phiêu lưu', 'Ngôn ngữ' => 'Anh / Nhật', 'Dạng' => 'Băng game'],
            ],
            [
                'category' => 'game-nintendo-switch', 'brand' => 'nintendo',
                'name' => ['vi' => 'Game Super Mario Bros. Wonder', 'en' => 'Super Mario Bros. Wonder'],
                'slug' => 'game-super-mario-bros-wonder', 'sku' => 'GAME-MARIO-WONDER', 'price' => 1290000, 'stock' => 55,
                'short' => ['vi' => 'Mario đi cảnh mới mẻ với hiệu ứng Wonder độc đáo.', 'en' => 'Fresh side-scrolling Mario with the unique Wonder effects.'],
                'specs' => ['Thể loại' => 'Platformer', 'Số người chơi' => '1-4', 'Dạng' => 'Băng game'],
            ],
            [
                'category' => 'game-nintendo-switch', 'brand' => 'nintendo',
                'name' => ['vi' => 'Game Mario Kart 8 Deluxe', 'en' => 'Mario Kart 8 Deluxe'],
                'slug' => 'game-mario-kart-8-deluxe', 'sku' => 'GAME-MK8-DX', 'price' => 1190000, 'sale_price' => 990000, 'stock' => 70,
                'short' => ['vi' => 'Đua xe vui nhộn kinh điển, chơi nhiều người cực đã.', 'en' => 'Classic fun kart racing, fantastic in multiplayer.'],
                'specs' => ['Thể loại' => 'Đua xe', 'Số người chơi' => '1-4 (local 8)', 'Dạng' => 'Băng game'],
            ],
            [
                'category' => 'game-nintendo-switch', 'brand' => 'nintendo',
                'name' => ['vi' => 'Game Super Smash Bros. Ultimate', 'en' => 'Super Smash Bros. Ultimate'],
                'slug' => 'game-super-smash-bros-ultimate', 'sku' => 'GAME-SSBU', 'price' => 1290000, 'stock' => 45,
                'short' => ['vi' => 'Game đối kháng quy tụ dàn nhân vật huyền thoại.', 'en' => 'A fighting game bringing together legendary characters.'],
                'specs' => ['Thể loại' => 'Đối kháng', 'Số người chơi' => '1-8', 'Dạng' => 'Băng game'],
            ],
            [
                'category' => 'phu-kien', 'brand' => null,
                'name' => ['vi' => 'Thẻ nhớ microSD 256GB cho Switch', 'en' => 'microSD 256GB Card for Switch'],
                'slug' => 'the-nho-microsd-256gb-switch', 'sku' => 'ACC-SD-256', 'price' => 690000, 'stock' => 80,
                'short' => ['vi' => 'Mở rộng dung lượng lưu game, tốc độ cao.', 'en' => 'Expand your game storage with high-speed capacity.'],
                'specs' => ['Dung lượng' => '256GB', 'Chuẩn' => 'microSDXC UHS-I', 'Tốc độ đọc' => 'tới 100MB/s'],
            ],
            [
                'category' => 'phu-kien', 'brand' => 'hori',
                'name' => ['vi' => 'Túi đựng máy Nintendo Switch', 'en' => 'Nintendo Switch Carrying Case'],
                'slug' => 'tui-dung-may-nintendo-switch', 'sku' => 'ACC-CASE', 'price' => 290000, 'stock' => 100,
                'short' => ['vi' => 'Túi cứng bảo vệ máy, có khe đựng băng game.', 'en' => 'Hard protective case with slots for game cartridges.'],
                'specs' => ['Chất liệu' => 'EVA cứng', 'Khe game' => '8 băng', 'Tương thích' => 'Switch / OLED'],
            ],
            [
                'category' => 'phu-kien', 'brand' => 'hori',
                'name' => ['vi' => 'Dock sạc Joy-Con 4 cổng', 'en' => 'Joy-Con 4-Port Charging Dock'],
                'slug' => 'dock-sac-joy-con-4-cong', 'sku' => 'ACC-JOYCON-DOCK', 'price' => 490000, 'stock' => 0,
                'short' => ['vi' => 'Sạc cùng lúc 4 Joy-Con, có đèn báo trạng thái.', 'en' => 'Charge four Joy-Con at once with status indicator lights.'],
                'specs' => ['Số cổng' => '4 Joy-Con', 'Đèn báo' => 'Có', 'Nguồn' => 'USB-C'],
            ],
        ];

        // Phần boilerplate mô tả chi tiết theo từng ngôn ngữ.
        $boilerplate = [
            'vi' => 'Sản phẩm chính hãng, bảo hành theo chính sách cửa hàng. Liên hệ để được tư vấn chi tiết và nhận ưu đãi tốt nhất.',
            'en' => 'Genuine product with warranty per store policy. Contact us for detailed advice and the best deals.',
        ];

        foreach ($products as $p) {
            $description = [
                'vi' => $p['short']['vi']."\n\n".$boilerplate['vi'],
                'en' => $p['short']['en']."\n\n".$boilerplate['en'],
            ];

            Product::updateOrCreate(
                ['slug' => $p['slug']],
                [
                    'category_id' => $cat[$p['category']]->id,
                    'brand_id' => isset($p['brand']) && $p['brand'] ? $brand[$p['brand']]->id : null,
                    'name' => $p['name'],
                    'sku' => $p['sku'],
                    'short_description' => $p['short'],
                    'description' => $description,
                    'price' => $p['price'],
                    'sale_price' => $p['sale_price'] ?? null,
                    'stock' => $p['stock'],
                    'condition' => $p['condition'] ?? 'new',
                    'image' => 'https://picsum.photos/seed/'.$p['slug'].'/800/800',
                    'images' => [
                        'https://picsum.photos/seed/'.$p['slug'].'-1/800/800',
                        'https://picsum.photos/seed/'.$p['slug'].'-2/800/800',
                    ],
                    'specs' => $p['specs'],
                    'is_active' => true,
                    'is_featured' => $p['featured'] ?? false,
                    // Chỉ phần tiêu đề riêng của trang; layout Next tự thêm "| ShopGameTayCam".
                    'meta_title' => $p['name'],
                    'meta_description' => $p['short'],
                ]
            );
        }
    }
}
