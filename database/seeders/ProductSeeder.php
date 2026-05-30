<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // The Basics
            ['sku' => 'S-CU101', 'name' => 'Classic Cooper Tee', 'description' => '100% preshrunk cotton. Seamless double-needle stitching. Taped neck and shoulders. A timeless essential for every Cooper student and alum.', 'price' => 22.00, 'category' => 'The Basics', 'is_featured' => true],
            ['sku' => 'S-CU102', 'name' => 'Cooper Hoodie', 'description' => 'Heavyweight 9oz fleece hoodie. Front pouch pocket. Drawcord hood. Ribbed cuffs and waistband. The ultimate campus layer.', 'price' => 48.00, 'category' => 'The Basics', 'is_featured' => true],
            ['sku' => 'S-CU103', 'name' => 'Cooper Long Sleeve Tee', 'description' => '6oz 100% cotton long sleeve. Double-needle stitching throughout. Ribbed cuffs.', 'price' => 28.00, 'category' => 'The Basics'],
            ['sku' => 'S-CU104', 'name' => 'Cooper Sweatpants', 'description' => 'Heavyweight 9oz fleece joggers. Elastic waistband with drawcord. Ribbed cuffs. Side pockets.', 'price' => 42.00, 'category' => 'The Basics'],

            // Throwback
            ['sku' => 'S-CU201', 'name' => 'Vintage Logo Tee', 'description' => 'Throwback Cooper Union crest from 1959. Garment-dyed for a worn-in feel. Relaxed fit. 100% ring-spun cotton.', 'price' => 30.00, 'category' => 'Throwback'],
            ['sku' => 'S-CU202', 'name' => 'Retro Crewneck', 'description' => 'Classic 1980s Cooper Union athletic department design. Heavyweight 12oz fleece. Oversized fit.', 'price' => 55.00, 'category' => 'Throwback', 'is_featured' => true],
            ['sku' => 'S-CU203', 'name' => 'Archive Tank', 'description' => 'Vintage-inspired tank featuring the 1920s Cooper Union typography. Ribbed neck and armholes. 5.5oz cotton.', 'price' => 24.00, 'category' => 'Throwback'],

            // Athleisure
            ['sku' => 'S-CU301', 'name' => 'Performance Quarter-Zip', 'description' => 'Moisture-wicking fabric. UV 30+ protection. Side zip pocket. Athletic fit with stretch.', 'price' => 52.00, 'category' => 'Athleisure'],
            ['sku' => 'S-CU302', 'name' => 'Cooper Gym Shorts', 'description' => 'Lightweight 4-way stretch woven shorts. Quick-dry fabric. Zip back pocket. Inseam: 7".', 'price' => 34.00, 'category' => 'Athleisure'],
            ['sku' => 'S-CU303', 'name' => 'Cooper Leggings', 'description' => 'High-waist compression leggings. Squat-proof fabric. Side pocket. 4-way stretch.', 'price' => 38.00, 'category' => 'Athleisure'],
            ['sku' => 'S-CU304', 'name' => 'Tech Tee', 'description' => 'Ultra-lightweight performance tee. Mesh back panel for ventilation. Flatlock seams. Anti-odor finish.', 'price' => 36.00, 'category' => 'Athleisure', 'is_featured' => true],

            // Cooper Parent
            ['sku' => 'S-CU128', 'name' => 'Parent Tee', 'description' => '100% preshrunk cotton. Seamless double-needle stitching. Taped neck and shoulders. 3/4" collar. Hemmed sleeve. Gildan Adult Softstyle 4.5 oz crew neck.', 'price' => 25.00, 'category' => 'Cooper Parent'],
            ['sku' => 'S-CU230', 'name' => 'Dad Hat', 'description' => '100% Brushed Cotton Twill Cap offers modern styling and lasting comfort. Low-profile with soft lining and a pre-curved bill with an adjustable self-fabric Velcro back closure for a secure and comfortable fit for most any size.', 'price' => 25.00, 'category' => 'Cooper Parent'],
            ['sku' => 'S-CU229', 'name' => 'Mom Hat', 'description' => '100% Brushed Cotton Twill Cap offers modern styling and lasting comfort. Low-profile with soft lining and a pre-curved bill with an adjustable self-fabric Velcro back closure for a secure and comfortable fit for most any size.', 'price' => 25.00, 'category' => 'Cooper Parent'],
            ['sku' => 'S-CU211', 'name' => '11 oz. Parent Mug', 'description' => '11oz ceramic mug. C handle. Dishwasher safe. Microwaveable.', 'price' => 12.00, 'category' => 'Cooper Parent'],
            ['sku' => 'S-CU212', 'name' => 'Power Bank', 'description' => 'Features a professional amount of power in a slim sleek metal casing design. Has 2 USB ports to charge 2 devices at the same time, a 1 Amp and a 2.1 Amp, great for charging small and medium sized devices. LED emergency flash light and LED indicator lights also highlight this powerbank.', 'price' => 40.00, 'category' => 'Cooper Parent'],
            ['sku' => 'S-CU210', 'name' => 'Parent Window Clings', 'description' => 'Easy to Place, Remove & Reposition. Size: 8 1/2" x 3".', 'price' => 10.00, 'category' => 'Cooper Parent'],
            ['sku' => 'S-CU112', 'name' => 'Silk Tie', 'description' => 'Custom woven silk tie. 3" at widest point.', 'price' => 45.00, 'category' => 'Cooper Parent'],

            // Wearable History
            ['sku' => 'S-CU401', 'name' => 'Foundation Year Tee', 'description' => 'Commemorating Cooper Union\'s founding in 1859. Features original foundation hall architectural engraving. 6oz premium cotton.', 'price' => 28.00, 'category' => 'Wearable History'],
            ['sku' => 'S-CU402', 'name' => 'Great Hall Print Shirt', 'description' => 'Architectural line drawing of the iconic Great Hall. Soft touch water-based ink. 5.5oz cotton-linen blend.', 'price' => 34.00, 'category' => 'Wearable History', 'is_featured' => true],
            ['sku' => 'S-CU403', 'name' => 'Notable Alumni Tee', 'description' => 'Featuring names and contributions of Cooper Union\'s most distinguished alumni. A wearable piece of history.', 'price' => 26.00, 'category' => 'Wearable History'],

            // Cooper Made
            ['sku' => 'S-CU501', 'name' => 'Student-Designed Print Tee', 'description' => 'Limited edition tee designed by current Cooper Union art students. Each semester brings a new design. Made from 100% organic cotton.', 'price' => 32.00, 'category' => 'Cooper Made', 'is_featured' => true],
            ['sku' => 'S-CU502', 'name' => 'Engineering Notebook', 'description' => 'Hardcover notebook designed by Cooper engineering students. 192 pages of graph paper. Acid-free. Lies flat. Built to last a semester.', 'price' => 18.00, 'category' => 'Cooper Made'],
            ['sku' => 'S-CU503', 'name' => 'Ceramics Studio Mug', 'description' => 'Hand-thrown ceramic mug from the Cooper Union ceramics studio. Each piece is unique. Glazed in Cooper maroon. Food safe.', 'price' => 28.00, 'category' => 'Cooper Made'],

            // Typographics
            ['sku' => 'S-CU601', 'name' => 'Typographics Festival Tee', 'description' => 'Annual Typographics type design festival commemorative tee. Features Helvetica-inspired Cooper Union lettering. 5.5oz cotton.', 'price' => 28.00, 'category' => 'Typographics', 'is_featured' => true],
            ['sku' => 'S-CU602', 'name' => 'Letterform Poster', 'description' => '18" x 24" screen-printed poster. Custom letterforms exploring the typographic heritage of Cooper Union. Ships in a tube.', 'price' => 22.00, 'category' => 'Typographics'],
            ['sku' => 'S-CU603', 'name' => 'Type Specimen Tote', 'description' => 'Heavyweight 12oz canvas tote. Features original type specimens designed by Cooper Union typography students. 15" x 14" x 4".', 'price' => 20.00, 'category' => 'Typographics'],

            // Clearance
            ['sku' => 'S-CU701', 'name' => 'Last Season Hoodie', 'description' => 'Previous season hoodie design at clearance pricing. Same quality, limited sizes remaining. 8oz fleece.', 'price' => 38.00, 'category' => 'Clearance'],
            ['sku' => 'S-CU702', 'name' => 'Discontinued Tee', 'description' => 'Retired design being cleared from inventory. Limited stock. 100% cotton.', 'price' => 15.00, 'category' => 'Clearance'],
            ['sku' => 'S-CU703', 'name' => 'Sample Sale Hat', 'description' => 'One-off sample hat from previous production runs. Unique colors and finishing. Adjustable fit.', 'price' => 12.00, 'category' => 'Clearance'],
        ];

        foreach ($products as $product) {
            Product::create([
                ...$product,
                'slug' => Str::slug($product['name']),
                'is_active' => true,
            ]);
        }
    }
}
