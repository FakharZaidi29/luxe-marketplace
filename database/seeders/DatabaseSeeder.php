<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // --- Super Admin account (full control, including managing other admins) ---
        // email_verified_at is pre-filled so seeded accounts aren't blocked by the OTP gate.
        User::firstOrCreate(
            ['email' => 'superadmin@luxe.com'],
            ['name' => 'Super Admin', 'password' => Hash::make('SuperAdmin@123'), 'role' => 'super_admin', 'email_verified_at' => now()]
        );

        // --- Admin account (standard admin rights) ---
        User::firstOrCreate(
            ['email' => 'admin@luxe.com'],
            ['name' => 'Admin', 'password' => Hash::make('Admin@123'), 'role' => 'admin', 'email_verified_at' => now()]
        );

        // --- Demo seller account ---
        $seller = User::firstOrCreate(
            ['email' => 'demoseller@luxe.com'],
            ['name' => 'Demo Seller', 'password' => Hash::make('Seller@123'), 'role' => 'seller', 'shop_name' => 'Luxe Demo Store', 'email_verified_at' => now()]
        );

        // --- Demo buyer account (used for demo orders / analytics data below) ---
        $buyer = User::firstOrCreate(
            ['email' => 'buyer@luxe.com'],
            ['name' => 'Demo Buyer', 'password' => Hash::make('Buyer@123'), 'role' => 'buyer', 'email_verified_at' => now()]
        );

        // --- Demo coupons ---
        Coupon::firstOrCreate(
            ['code' => 'WELCOME10'],
            ['type' => 'percent', 'value' => 10, 'min_order_total' => 0, 'is_active' => true]
        );
        Coupon::firstOrCreate(
            ['code' => 'SAVE20'],
            ['type' => 'fixed', 'value' => 20, 'min_order_total' => 100, 'is_active' => true]
        );

        // --- Categories ---
        $catalog = [
            'Fashion' => ['Silk Scarf', 'Leather Handbag', 'Cashmere Sweater', 'Denim Jacket', 'Linen Shirt', 'Wool Coat', 'Suede Boots', 'Cotton Dress', 'Velvet Blazer', 'Pearl Necklace', 'Leather Belt', 'Sunglasses'],
            'Electronics' => ['Wireless Headphones', 'Smart Watch', 'Bluetooth Speaker', 'Laptop Stand', 'Mechanical Keyboard', 'Wireless Mouse', 'Power Bank', 'Webcam', 'USB Hub', 'Tablet Stand', 'Earbuds', 'Phone Case'],
            'Home & Living' => ['Ceramic Vase', 'Throw Pillow', 'Scented Candle', 'Wall Mirror', 'Area Rug', 'Table Lamp', 'Wooden Tray', 'Linen Curtains', 'Picture Frame', 'Storage Basket', 'Wall Clock', 'Planter Pot'],
            'Beauty' => ['Face Serum', 'Lip Balm', 'Perfume', 'Hair Oil', 'Moisturizer', 'Makeup Brush Set', 'Nail Polish', 'Face Mask', 'Body Lotion', 'Eyeshadow Palette', 'Sunscreen', 'Hand Cream'],
            'Sports' => ['Yoga Mat', 'Dumbbell Set', 'Running Shoes', 'Water Bottle', 'Resistance Bands', 'Gym Bag', 'Jump Rope', 'Foam Roller', 'Fitness Tracker', 'Tennis Racket', 'Cycling Gloves', 'Sports Cap'],
            'Books' => ['Novel', 'Cookbook', 'Poetry Collection', 'Biography', 'Travel Guide', 'Art Book', 'History Book', 'Self Help Book', 'Children Book', 'Journal Notebook', 'Planner', 'Graphic Novel'],
            'Toys & Kids' => ['Building Blocks', 'Plush Teddy Bear', 'Puzzle Set', 'Toy Car', 'Board Game', 'Kids Backpack', 'Art Supplies Kit', 'Doll House', 'Remote Control Car', 'Kids Puzzle Mat'],
            'Groceries' => ['Organic Honey', 'Olive Oil', 'Green Tea', 'Coffee Beans', 'Dried Fruits', 'Spice Set', 'Pasta', 'Granola', 'Herbal Tea', 'Dark Chocolate'],
            'Pet Supplies' => ['Dog Leash', 'Cat Bed', 'Pet Bowl', 'Dog Toy', 'Cat Scratching Post', 'Pet Carrier', 'Dog Collar', 'Pet Grooming Brush', 'Aquarium Decor', 'Bird Cage'],
        ];
        $adjectives = ['Premium', 'Elegant', 'Classic', 'Modern', 'Luxury', 'Handcrafted', 'Signature', 'Artisan'];

        $categoryModels = [];
        foreach (array_keys($catalog) as $name) {
            $categoryModels[$name] = Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        // Skip product seeding if already populated — but still fall through
        // to the demo-orders seeding below either way.
        if (Product::count() > 0) {
            $this->seedDemoOrders($buyer, $seller);
            return;
        }

        $imageCache = [];
        $findImage = function (string $keyword) use (&$imageCache) {
            if (isset($imageCache[$keyword])) {
                return $imageCache[$keyword];
            }
            try {
                $resp = Http::timeout(5)->get('https://api.openverse.org/v1/images/', [
                    'q' => $keyword, 'page_size' => 1, 'mature' => false,
                ]);
                if ($resp->ok()) {
                    $data = $resp->json();
                    if (!empty($data['results'][0]['url'])) {
                        return $imageCache[$keyword] = $data['results'][0]['url'];
                    }
                }
            } catch (\Throwable $e) {
                // fall through to placeholder
            }
            return $imageCache[$keyword] = null;
        };

        foreach ($catalog as $catName => $items) {
            $category = $categoryModels[$catName];
            foreach ($items as $item) {
                $adj = $adjectives[array_rand($adjectives)];
                $name = "{$adj} {$item}";
                $slug = Str::slug($name) . '-' . Str::random(5);
                $image = $findImage($item) ?: "https://picsum.photos/seed/{$slug}/500/400";

                Product::create([
                    'seller_id' => $seller->id,
                    'category_id' => $category->id,
                    'name' => $name,
                    'slug' => $slug,
                    'description' => "{$adj} {$item} — a carefully selected piece from our {$catName} collection, chosen for quality and everyday elegance.",
                    'price' => rand(999, 14999) / 100,
                    'stock' => rand(5, 60),
                    'image' => $image,
                    'is_active' => true,
                ]);

                if (Product::count() >= 100) {
                    $this->seedDemoOrders($buyer, $seller);
                    return;
                }
            }
        }

        $this->seedDemoOrders($buyer, $seller);
    }

    /**
     * A handful of demo orders spread across the last two weeks, with real
     * order_items tied to actual seeded products — gives the Admin Analytics
     * page (revenue trend, top products, category/seller breakdowns) real
     * numbers to chart out of the box instead of empty graphs.
     */
    private function seedDemoOrders(User $buyer, User $seller): void
    {
        if (Order::count() > 0) {
            return;
        }

        $products = Product::inRandomOrder()->take(20)->get();
        if ($products->isEmpty()) {
            return;
        }

        $statuses = ['pending', 'processing', 'shipped', 'delivered', 'delivered', 'delivered', 'cancelled'];

        for ($i = 0; $i < 18; $i++) {
            $createdAt = now()->subDays(rand(0, 13))->subHours(rand(0, 23));
            $lineItems = $products->random(rand(1, 3));
            $subtotal = 0;

            $order = Order::create([
                'user_id' => $buyer->id,
                'order_number' => 'LUX-DEMO-'.Str::upper(Str::random(8)),
                'name' => $buyer->name,
                'email' => $buyer->email,
                'phone' => '0300-0000000',
                'address' => '123 Demo Street',
                'city' => 'Lahore',
                'payment_method' => 'Cash on Delivery',
                'status' => $statuses[array_rand($statuses)],
                'total' => 0,
                'subtotal' => 0,
                'discount_amount' => 0,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            foreach ($lineItems as $product) {
                $qty = rand(1, 3);
                $subtotal += $product->price * $qty;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'seller_id' => $product->seller_id ?? $seller->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $qty,
                ]);
            }

            $order->update(['subtotal' => $subtotal, 'total' => $subtotal]);
        }
    }
}
