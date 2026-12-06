<?php

namespace Database\Seeders;

use App\Models\Analytic;
use App\Models\Category;
use App\Models\Exception as ExceptionRecord;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@novashop.test'],
            [
                'name' => 'Administrador NovaShop',
                'password' => 'password',
                'phone' => '+34 600 000 001',
                'address' => 'Calle Mayor 1',
                'city' => 'Madrid',
                'postal_code' => '28001',
                'is_admin' => true,
            ]
        );

        $customer = User::query()->firstOrCreate(
            ['email' => 'cliente@novashop.test'],
            [
                'name' => 'Carlos García',
                'password' => 'password',
                'phone' => '+34 611 222 333',
                'address' => 'Avenida de la Constitución 42',
                'city' => 'Valencia',
                'postal_code' => '46002',
                'is_admin' => false,
            ]
        );

        $categoriesData = [
            ['name' => 'Electrónica', 'slug' => 'electronica', 'description' => 'Portátiles, monitores y dispositivos de última generación.'],
            ['name' => 'Audio', 'slug' => 'audio', 'description' => 'Auriculares inalámbricos, altavoces y micrófonos de estudio.'],
            ['name' => 'Hogar Inteligente', 'slug' => 'hogar-inteligente', 'description' => 'Iluminación, sensores y domótica conectada.'],
            ['name' => 'Accesorios', 'slug' => 'accesorios', 'description' => 'Teclados mecánicos, ratones ergonómicos y mochilas.'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::query()->firstOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        File::ensureDirectoryExists(public_path('images/products'));

        $productsData = [
            ['category' => 'electronica', 'name' => 'Portátil UltraBook Pro 14', 'sku' => 'NS-LAP-001', 'price' => 1199.00, 'stock' => 15, 'featured' => true, 'color' => '#1e293b', 'description' => 'Portátil ligero de 14 pulgadas con pantalla OLED, 16GB RAM y 1TB SSD NVMe.'],
            ['category' => 'electronica', 'name' => 'Monitor 4K Studio 27"', 'sku' => 'NS-MON-002', 'price' => 449.90, 'stock' => 12, 'featured' => true, 'color' => '#0f172a', 'description' => 'Monitor IPS UHD 4K con USB-C Power Delivery de 90W y calibración de color de fábrica.'],
            ['category' => 'audio', 'name' => 'Auriculares ANC Studio', 'sku' => 'NS-AUD-003', 'price' => 229.00, 'stock' => 30, 'featured' => true, 'color' => '#b45309', 'description' => 'Cancelación activa de ruido híbrida, 40 horas de batería y audio espacial de alta resolución.'],
            ['category' => 'audio', 'name' => 'Altavoz Bluetooth Hi-Fi', 'sku' => 'NS-SPK-004', 'price' => 129.50, 'stock' => 24, 'featured' => false, 'color' => '#334155', 'description' => 'Sonido envolvente de 360 grados resistente al agua IP67 para interior y exterior.'],
            ['category' => 'hogar-inteligente', 'name' => 'Bombilla LED Smart RGBW', 'sku' => 'NS-HOM-005', 'price' => 24.99, 'stock' => 80, 'featured' => false, 'color' => '#d97706', 'description' => 'Iluminación inteligente compatible con Wi-Fi, Matter y asistentes de voz.'],
            ['category' => 'hogar-inteligente', 'name' => 'Cámara Seguridad 2K Wi-Fi', 'sku' => 'NS-CAM-006', 'price' => 69.00, 'stock' => 20, 'featured' => true, 'color' => '#475569', 'description' => 'Visión nocturna en color, detección de movimiento con IA y audio bidireccional.'],
            ['category' => 'accesorios', 'name' => 'Teclado Mecánico TKL', 'sku' => 'NS-KEY-007', 'price' => 115.00, 'stock' => 25, 'featured' => false, 'color' => '#1e1b4b', 'description' => 'Switches táctiles silenciosos, chasis de aluminio y conectividad tri-modo.'],
            ['category' => 'accesorios', 'name' => 'Ratón Ergonómico Wireless', 'sku' => 'NS-MOU-008', 'price' => 79.90, 'stock' => 40, 'featured' => false, 'color' => '#3f3f46', 'description' => 'Sensor óptico de 8000 DPI, rueda magnética y batería recargable por USB-C.'],
        ];

        $products = [];
        foreach ($productsData as $item) {
            $slug = Str::slug($item['name']);
            $svgPath = public_path("images/products/{$slug}.svg");
            if (! File::exists($svgPath)) {
                $safeName = htmlspecialchars($item['name'], ENT_XML1);
                $safeSku = htmlspecialchars($item['sku'], ENT_XML1);
                $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600" viewBox="0 0 800 600">
  <rect width="800" height="600" fill="{$item['color']}"/>
  <circle cx="400" cy="260" r="110" fill="rgba(255,255,255,0.08)"/>
  <text x="400" y="255" font-family="system-ui, sans-serif" font-size="28" font-weight="700" fill="#ffffff" text-anchor="middle">{$safeName}</text>
  <text x="400" y="300" font-family="monospace" font-size="16" fill="#fbbf24" text-anchor="middle">{$safeSku}</text>
</svg>
SVG;
                File::put($svgPath, $svg);
            }

            $products[] = Product::query()->firstOrCreate(
                ['sku' => $item['sku']],
                [
                    'category_id' => $categories[$item['category']]->id,
                    'name' => $item['name'],
                    'slug' => $slug,
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'image_url' => asset("images/products/{$slug}.svg"),
                    'is_active' => true,
                    'featured' => $item['featured'],
                ]
            );
        }

        // Seed sample order & realistic funnel analytics if none exist yet
        if (Order::query()->count() === 0 && count($products) >= 3) {
            $order = Order::create([
                'user_id' => $customer->id,
                'order_number' => 'ORD-'.now()->format('Ymd').'-DEMO01',
                'shipping_status' => Order::STATUS_SHIPPED,
                'total' => (float) $products[0]->price + (float) $products[2]->price,
                'shipping_name' => $customer->name,
                'shipping_email' => $customer->email,
                'shipping_phone' => $customer->phone,
                'shipping_address' => $customer->address,
                'shipping_city' => $customer->city,
                'shipping_postal_code' => $customer->postal_code,
                'shipped_at' => now()->subHours(5),
            ]);

            $order->items()->createMany([
                [
                    'product_id' => $products[0]->id,
                    'product_name' => $products[0]->name,
                    'unit_price' => $products[0]->price,
                    'quantity' => 1,
                    'subtotal' => $products[0]->price,
                ],
                [
                    'product_id' => $products[2]->id,
                    'product_name' => $products[2]->name,
                    'unit_price' => $products[2]->price,
                    'quantity' => 1,
                    'subtotal' => $products[2]->price,
                ],
            ]);

            // Seed funnel events across products so Filament charts are immediately populated
            foreach ($products as $index => $product) {
                $impressions = 12 - $index;
                $views = max(2, 8 - $index);
                $carts = max(1, 5 - $index);
                $checkouts = $index < 4 ? 2 : 0;

                for ($i = 0; $i < $impressions; $i++) {
                    Analytic::create([
                        'key' => Analytic::KEY_PRODUCT_IMPRESSION,
                        'product_id' => $product->id,
                        'value' => $product->price,
                        'metadata' => ['step' => 1, 'source' => 'catalog'],
                    ]);
                }

                for ($i = 0; $i < $views; $i++) {
                    Analytic::create([
                        'key' => Analytic::KEY_PRODUCT_VIEW,
                        'user_id' => $i % 2 === 0 ? $customer->id : null,
                        'product_id' => $product->id,
                        'value' => $product->price,
                        'metadata' => ['step' => 2, 'product_name' => $product->name],
                    ]);
                }

                for ($i = 0; $i < $carts; $i++) {
                    Analytic::create([
                        'key' => Analytic::KEY_CART_ADD,
                        'user_id' => $customer->id,
                        'product_id' => $product->id,
                        'value' => $product->price,
                        'metadata' => ['step' => 3, 'quantity' => 1],
                    ]);
                }

                for ($i = 0; $i < $checkouts; $i++) {
                    Analytic::create([
                        'key' => Analytic::KEY_CHECKOUT_START,
                        'user_id' => $customer->id,
                        'product_id' => $product->id,
                        'value' => $product->price,
                        'metadata' => ['step' => 4, 'quantity' => 1],
                    ]);
                }
            }

            Analytic::create([
                'key' => Analytic::KEY_ORDER_COMPLETED,
                'user_id' => $customer->id,
                'order_id' => $order->id,
                'value' => $order->total,
                'metadata' => ['step' => 5, 'order_number' => $order->order_number],
            ]);

            foreach ($order->items as $item) {
                Analytic::create([
                    'key' => Analytic::KEY_PRODUCT_PURCHASED,
                    'user_id' => $customer->id,
                    'product_id' => $item->product_id,
                    'order_id' => $order->id,
                    'value' => $item->subtotal,
                    'metadata' => ['step' => 5, 'quantity' => $item->quantity],
                ]);
            }

            Analytic::create([
                'key' => Analytic::KEY_USER_REGISTERED,
                'user_id' => $customer->id,
                'metadata' => ['email' => $customer->email],
            ]);
        }

        if (ExceptionRecord::query()->count() === 0) {
            ExceptionRecord::record(
                new RuntimeException('Ejemplo de excepción capturada: intento de compra sin stock suficiente.'),
                ['flow' => 'seeder_demo', 'sku' => 'NS-LAP-001']
            );
        }
    }
}
