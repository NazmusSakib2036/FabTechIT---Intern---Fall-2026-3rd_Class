<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Banner;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Setting;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        StudioAssetGenerator::generateAll();

        Setting::setMany([
            'store_name' => 'AURELIA',
            'store_tagline' => 'Modern Objects & Everyday Craft',
            'contact_email' => 'concierge@aurelia-store.com',
            'contact_phone' => '+1 (212) 555-0194',
            'store_address' => '412 Mercer Street, SoHo, New York, NY 10013',
            'currency_symbol' => '$',
            'shipping_fee' => '12.00',
            'free_shipping_threshold' => '150.00',
            'tax_rate' => '5.00',
            'announcement_text' => 'Complimentary express shipping on orders over $150 · Use code WELCOME10 for 10% off',
            'about_story' => 'Founded in New York, Aurelia curates enduring essentials crafted from responsible materials—bridging architectural minimalism with tactile everyday warmth.',
        ]);

        $admin = User::updateOrCreate(
            ['email' => 'admin@aurelia.test'],
            [
                'name' => 'Julian Vance',
                'password' => Hash::make('Admin@12345'),
                'role' => 'admin',
                'phone' => '+1 (212) 555-0100',
                'is_active' => true,
            ]
        );

        $customersData = [
            ['name' => 'Claire Moreau', 'email' => 'claire@example.com', 'phone' => '+1 (415) 555-0142', 'city' => 'San Francisco', 'state' => 'CA', 'zip' => '94107'],
            ['name' => 'Marcus Sterling', 'email' => 'marcus@example.com', 'phone' => '+1 (312) 555-0188', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60611'],
            ['name' => 'Elena Rostova', 'email' => 'elena@example.com', 'phone' => '+1 (646) 555-0163', 'city' => 'New York', 'state' => 'NY', 'zip' => '10012'],
        ];

        $customers = collect();
        foreach ($customersData as $idx => $c) {
            $user = User::updateOrCreate(
                ['email' => $c['email']],
                [
                    'name' => $c['name'],
                    'password' => Hash::make('Customer@12345'),
                    'role' => 'customer',
                    'phone' => $c['phone'],
                    'is_active' => true,
                    'created_at' => now()->subDays(25 - ($idx * 6)),
                ]
            );

            Address::firstOrCreate(
                ['user_id' => $user->id, 'label' => 'Home'],
                [
                    'full_name' => $c['name'],
                    'phone' => $c['phone'],
                    'address_line_1' => (120 + $idx * 45) . ' Madison Avenue',
                    'address_line_2' => 'Apt ' . ($idx + 4) . 'B',
                    'city' => $c['city'],
                    'state' => $c['state'],
                    'postal_code' => $c['zip'],
                    'country' => 'United States',
                    'is_default' => true,
                ]
            );

            $customers->push($user);
        }

        $categoriesSpec = [
            ['name' => 'Apparel & Tailoring', 'slug' => 'apparel-tailoring', 'image' => 'seed/categories/apparel.svg', 'desc' => 'Structured outerwear, merino knitwear, and breathable organic shirting.', 'sort' => 1],
            ['name' => 'Leather Goods', 'slug' => 'leather-goods', 'image' => 'seed/categories/leather.svg', 'desc' => 'Vegetable-tanned totes, weekender duffels, and everyday carry.', 'sort' => 2],
            ['name' => 'Home & Living', 'slug' => 'home-living', 'image' => 'seed/categories/home.svg', 'desc' => 'Architectural lighting, stoneware ceramics, and tactile textiles.', 'sort' => 3],
            ['name' => 'Audio & Tech', 'slug' => 'audio-tech', 'image' => 'seed/categories/audio.svg', 'desc' => 'Reference acoustic headphones, desk docks, and minimal hardware.', 'sort' => 4],
            ['name' => 'Timepieces', 'slug' => 'timepieces', 'image' => 'seed/categories/timepieces.svg', 'desc' => 'Sapphire-crystal automatic watches with Swiss & Japanese movements.', 'sort' => 5],
            ['name' => 'Fragrance & Care', 'slug' => 'fragrance-care', 'image' => 'seed/categories/fragrance.svg', 'desc' => 'Small-batch botanical eau de parfum and apothecary rituals.', 'sort' => 6],
        ];

        $categories = [];
        foreach ($categoriesSpec as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                [
                    'name' => $cat['name'],
                    'description' => $cat['desc'],
                    'image' => $cat['image'],
                    'is_active' => true,
                    'sort_order' => $cat['sort'],
                ]
            );
        }

        $productsSpec = [
            ['cat' => 'apparel-tailoring', 'name' => 'Atelier Wool Overcoat', 'slug' => 'atelier-wool-overcoat', 'sku' => 'AUR-APP-001', 'price' => 340.00, 'compare' => 420.00, 'stock' => 18, 'featured' => true, 'sales' => 42, 'shape' => 'coat', 'bg' => '#EFEAE2', 'accent' => '#4A3F35', 'short' => 'Double-faced Italian virgin wool overcoat with relaxed raglan shoulders.'],
            ['cat' => 'apparel-tailoring', 'name' => 'Merino Ribbed Crewneck', 'slug' => 'merino-ribbed-crewneck', 'sku' => 'AUR-APP-002', 'price' => 145.00, 'compare' => null, 'stock' => 34, 'featured' => false, 'sales' => 29, 'shape' => 'coat', 'bg' => '#EDE7DE', 'accent' => '#8E4B32', 'short' => 'Extra-fine 19.5-micron Australian merino knit in a medium gauge.'],
            ['cat' => 'apparel-tailoring', 'name' => 'Selvedge Linen Overshirt', 'slug' => 'selvedge-linen-overshirt', 'sku' => 'AUR-APP-003', 'price' => 165.00, 'compare' => 195.00, 'stock' => 24, 'featured' => true, 'sales' => 21, 'shape' => 'coat', 'bg' => '#E9ECE8', 'accent' => '#2F5D50', 'short' => 'Japanese garment-washed Belgian linen with corozo nut buttons.'],
            ['cat' => 'leather-goods', 'name' => 'Mercer Structured Tote', 'slug' => 'mercer-structured-tote', 'sku' => 'AUR-LTH-001', 'price' => 285.00, 'compare' => 330.00, 'stock' => 14, 'featured' => true, 'sales' => 38, 'shape' => 'bag', 'bg' => '#EBE5DC', 'accent' => '#6D442B', 'short' => 'Full-grain Tuscan bridle leather tote fitting a 16-inch laptop.'],
            ['cat' => 'leather-goods', 'name' => 'Saddle Crossbody Satchel', 'slug' => 'saddle-crossbody-satchel', 'sku' => 'AUR-LTH-002', 'price' => 215.00, 'compare' => null, 'stock' => 20, 'featured' => false, 'sales' => 19, 'shape' => 'bag', 'bg' => '#EFE9E1', 'accent' => '#8C5230', 'short' => 'Hand-burnished edges, solid brass clasp, and suede-lined interior.'],
            ['cat' => 'home-living', 'name' => 'Solstice Brass Table Lamp', 'slug' => 'solstice-brass-table-lamp', 'sku' => 'AUR-HOM-001', 'price' => 260.00, 'compare' => 310.00, 'stock' => 12, 'featured' => true, 'sales' => 33, 'shape' => 'lamp', 'bg' => '#E9ECE8', 'accent' => '#2F5D50', 'short' => 'Spun aluminum shade with warm dimmable 2700K LED diffusion.'],
            ['cat' => 'home-living', 'name' => 'Kyoto Stoneware Carafe Set', 'slug' => 'kyoto-stoneware-carafe-set', 'sku' => 'AUR-HOM-002', 'price' => 92.00, 'compare' => null, 'stock' => 40, 'featured' => false, 'sales' => 26, 'shape' => 'lamp', 'bg' => '#ECEAE4', 'accent' => '#6C645A', 'short' => 'Wheel-thrown matte ceramic pitcher paired with two tumblers.'],
            ['cat' => 'audio-tech', 'name' => 'Sonos-Grade Studio ANC Headphones', 'slug' => 'studio-anc-headphones', 'sku' => 'AUR-AUD-001', 'price' => 390.00, 'compare' => 450.00, 'stock' => 16, 'featured' => true, 'sales' => 47, 'shape' => 'headphones', 'bg' => '#E8EAEE', 'accent' => '#2A3342', 'short' => '40mm beryllium drivers, hybrid active noise cancellation, 45h battery.'],
            ['cat' => 'audio-tech', 'name' => 'Monolith Wireless Desk Speaker', 'slug' => 'monolith-wireless-desk-speaker', 'sku' => 'AUR-AUD-002', 'price' => 240.00, 'compare' => null, 'stock' => 15, 'featured' => false, 'sales' => 17, 'shape' => 'headphones', 'bg' => '#EAECEF', 'accent' => '#4A5568', 'short' => 'Anodized aluminum chassis with lossless USB-C and Bluetooth 5.3.'],
            ['cat' => 'timepieces', 'name' => 'Chrono 38 Automatic Watch', 'slug' => 'chrono-38-automatic-watch', 'sku' => 'AUR-TIM-001', 'price' => 480.00, 'compare' => 560.00, 'stock' => 9, 'featured' => true, 'sales' => 31, 'shape' => 'watch', 'bg' => '#ECE9E4', 'accent' => '#8C6D3F', 'short' => '38mm brushed 316L steel case, domed sapphire glass, 42h power reserve.'],
            ['cat' => 'timepieces', 'name' => 'Noir Minimalist Field Watch', 'slug' => 'noir-minimalist-field-watch', 'sku' => 'AUR-TIM-002', 'price' => 295.00, 'compare' => null, 'stock' => 22, 'featured' => false, 'sales' => 14, 'shape' => 'watch', 'bg' => '#E8E6E1', 'accent' => '#232220', 'short' => 'Matte obsidian dial with Super-LumiNova indices and quick-release strap.'],
            ['cat' => 'fragrance-care', 'name' => 'Cedar & Fig Eau de Parfum', 'slug' => 'cedar-fig-eau-de-parfum', 'sku' => 'AUR-FRG-001', 'price' => 135.00, 'compare' => 160.00, 'stock' => 30, 'featured' => true, 'sales' => 52, 'shape' => 'bottle', 'bg' => '#F1EAE6', 'accent' => '#9A4829', 'short' => 'Notes of Calabrian bergamot, crushed fig leaf, smoked cedar, and vetiver.'],
            ['cat' => 'fragrance-care', 'name' => 'Hinoki Botanical Hand Balm', 'slug' => 'hinoki-botanical-hand-balm', 'sku' => 'AUR-FRG-002', 'price' => 48.00, 'compare' => null, 'stock' => 55, 'featured' => false, 'sales' => 36, 'shape' => 'bottle', 'bg' => '#EDF0EC', 'accent' => '#3B5E4D', 'short' => 'Restorative shea butter and Japanese cypress oil in recyclable aluminum.'],
            ['cat' => 'leather-goods', 'name' => 'Atelier Cardholder & Folio', 'slug' => 'atelier-cardholder-folio', 'sku' => 'AUR-LTH-003', 'price' => 88.00, 'compare' => 110.00, 'stock' => 45, 'featured' => true, 'sales' => 28, 'shape' => 'bag', 'bg' => '#EFECE6', 'accent' => '#5C4033', 'short' => 'Slim six-slot calfskin wallet with RFID lining and contrast stitching.'],
        ];

        $products = [];
        foreach ($productsSpec as $p) {
            $product = Product::updateOrCreate(
                ['slug' => $p['slug']],
                [
                    'category_id' => $categories[$p['cat']]->id,
                    'name' => $p['name'],
                    'sku' => $p['sku'],
                    'short_description' => $p['short'],
                    'description' => $p['short'] . "\n\nDesigned with obsessive attention to proportion, tactile finish, and longevity. Every piece is inspected in our studio prior to dispatch and arrives in plastic-free archival packaging.",
                    'price' => $p['price'],
                    'compare_price' => $p['compare'],
                    'stock' => $p['stock'],
                    'is_featured' => $p['featured'],
                    'is_active' => true,
                    'sales_count' => $p['sales'],
                ]
            );

            if ($product->images()->count() === 0) {
                $paths = StudioAssetGenerator::generateProductImages($p['slug'], $p['shape'], $p['bg'], $p['accent'], $p['name']);
                foreach ($paths as $index => $path) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $path,
                        'alt_text' => $p['name'],
                        'is_primary' => $index === 0,
                        'sort_order' => $index,
                    ]);
                }
            }

            $products[] = $product;
        }

        // Seed Wishlist for Claire
        $claire = $customers->first();
        if ($claire) {
            $wishlist = Wishlist::firstOrCreate(['user_id' => $claire->id]);
            foreach (collect($products)->take(3) as $wp) {
                $wishlist->items()->firstOrCreate(['product_id' => $wp->id]);
            }
        }

        // Banners
        $banners = [
            [
                'title' => 'Objects Designed to Outlast Seasons',
                'subtitle' => 'Discover our Autumn/Winter collection of double-faced tailoring, Tuscan leather, and architectural lighting.',
                'badge_text' => 'NEW SEASON · 2026',
                'button_text' => 'Explore Collection',
                'button_link' => '/shop',
                'image' => 'seed/banners/banner-1.svg',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Vegetable-Tanned Heritage Saddlery',
                'subtitle' => 'Hand-finished bags and everyday folios crafted from full-grain Italian hides.',
                'badge_text' => 'LEATHER ATELIER',
                'button_text' => 'Shop Leather Goods',
                'button_link' => '/category/leather-goods',
                'image' => 'seed/banners/banner-2.svg',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Reference Acoustics for Focused Spaces',
                'subtitle' => 'Precision-tuned wireless headphones and minimalist aluminum speakers.',
                'badge_text' => 'AUDIO & TECH',
                'button_text' => 'Shop Audio',
                'button_link' => '/category/audio-tech',
                'image' => 'seed/banners/banner-3.svg',
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        if (Banner::count() === 0) {
            foreach ($banners as $b) {
                Banner::create($b);
            }
        }

        // Coupons
        $coupons = [
            ['code' => 'WELCOME10', 'description' => '10% off any order', 'type' => 'percentage', 'value' => 10, 'min_order_amount' => 0, 'max_uses' => 500],
            ['code' => 'AURELIA25', 'description' => '$25 off orders $150+', 'type' => 'fixed', 'value' => 25, 'min_order_amount' => 150, 'max_uses' => 200],
            ['code' => 'VIP15', 'description' => '15% off orders $250+', 'type' => 'percentage', 'value' => 15, 'min_order_amount' => 250, 'max_uses' => 100],
        ];
        foreach ($coupons as $cp) {
            Coupon::updateOrCreate(['code' => $cp['code']], array_merge($cp, [
                'is_active' => true,
                'expires_at' => now()->addMonths(6),
            ]));
        }

        // Historical Orders for realistic Dashboard analytics
        if (Order::count() === 0 && count($products) >= 6) {
            $orderSeeds = [
                ['user' => $customers[0], 'daysAgo' => 1, 'status' => 'pending', 'pay' => 'pending', 'items' => [[0, 1], [11, 1]]],
                ['user' => $customers[1], 'daysAgo' => 3, 'status' => 'processing', 'pay' => 'paid', 'items' => [[7, 1], [13, 1]]],
                ['user' => $customers[2], 'daysAgo' => 5, 'status' => 'shipped', 'pay' => 'paid', 'items' => [[3, 1], [5, 1]]],
                ['user' => $customers[0], 'daysAgo' => 9, 'status' => 'delivered', 'pay' => 'paid', 'items' => [[9, 1]]],
                ['user' => $customers[1], 'daysAgo' => 14, 'status' => 'delivered', 'pay' => 'paid', 'items' => [[1, 2], [6, 1]]],
                ['user' => $customers[2], 'daysAgo' => 21, 'status' => 'delivered', 'pay' => 'paid', 'items' => [[2, 1], [12, 2]]],
            ];

            foreach ($orderSeeds as $idx => $seed) {
                $user = $seed['user'];
                $addr = $user->defaultAddress();
                $createdAt = now()->subDays($seed['daysAgo']);
                $subtotal = 0;

                foreach ($seed['items'] as [$pIdx, $qty]) {
                    $subtotal += (float) $products[$pIdx]->price * $qty;
                }
                $shipping = $subtotal >= 150 ? 0 : 12;
                $tax = round($subtotal * 0.05, 2);
                $total = round($subtotal + $shipping + $tax, 2);

                $order = Order::create([
                    'order_number' => 'AUR-' . $createdAt->format('Ymd') . '-' . str_pad((string) ($idx + 101), 4, '0', STR_PAD_LEFT),
                    'user_id' => $user->id,
                    'status' => $seed['status'],
                    'payment_status' => $seed['pay'],
                    'payment_method' => $idx % 2 === 0 ? 'card' : 'cod',
                    'subtotal' => $subtotal,
                    'discount_amount' => 0,
                    'shipping_amount' => $shipping,
                    'tax_amount' => $tax,
                    'total' => $total,
                    'shipping_name' => $user->name,
                    'shipping_email' => $user->email,
                    'shipping_phone' => $user->phone ?? '+1 555 0100',
                    'shipping_address_line_1' => $addr?->address_line_1 ?? '120 Madison Avenue',
                    'shipping_address_line_2' => $addr?->address_line_2,
                    'shipping_city' => $addr?->city ?? 'New York',
                    'shipping_state' => $addr?->state ?? 'NY',
                    'shipping_postal_code' => $addr?->postal_code ?? '10012',
                    'shipping_country' => 'United States',
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                foreach ($seed['items'] as [$pIdx, $qty]) {
                    $prod = $products[$pIdx];
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $prod->id,
                        'product_name' => $prod->name,
                        'product_sku' => $prod->sku,
                        'product_image' => $prod->primaryImage?->image_path,
                        'unit_price' => $prod->price,
                        'quantity' => $qty,
                        'total_price' => round((float) $prod->price * $qty, 2),
                    ]);
                }

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'status' => 'pending',
                    'note' => 'Order placed by customer.',
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                if ($seed['status'] !== 'pending') {
                    OrderStatusHistory::create([
                        'order_id' => $order->id,
                        'status' => $seed['status'],
                        'note' => 'Order status updated to ' . ucfirst($seed['status']) . '.',
                        'changed_by' => $admin->id,
                        'created_at' => $createdAt->copy()->addHours(6),
                        'updated_at' => $createdAt->copy()->addHours(6),
                    ]);
                }
            }
        }

        // Contact messages
        if (ContactMessage::count() === 0) {
            ContactMessage::create([
                'user_id' => $customers[0]?->id,
                'name' => 'Claire Moreau',
                'email' => 'claire@example.com',
                'phone' => '+1 (415) 555-0142',
                'subject' => 'Sizing question on Atelier Wool Overcoat',
                'message' => 'Hello, does the Atelier Wool Overcoat run true to size if layered over heavy knitwear?',
                'status' => 'unread',
            ]);
            ContactMessage::create([
                'name' => 'Daniel Park',
                'email' => 'daniel.park@example.com',
                'subject' => 'Corporate gifting inquiry',
                'message' => 'We are looking to order 25 Mercer Structured Totes with blind-debossed monograms for our studio team.',
                'status' => 'read',
            ]);
        }
    }
}
