<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            'Procesadores' => [
                ['AMD Ryzen 5 5600', 139.99, '6 núcleos / 12 hilos, 3.5GHz base / 4.4GHz boost. Socket AM4.'],
                ['AMD Ryzen 7 5700X3D', 229.99, '8 núcleos / 16 hilos con 3D V-Cache. Socket AM4, ideal para gaming.'],
                ['AMD Ryzen 7 7800X3D', 359.99, '8 núcleos / 16 hilos, 3D V-Cache. Socket AM5, el mejor para gaming.'],
                ['Intel Core i5-13400F', 179.99, '10 núcleos (6P+4E) / 16 hilos. Socket LGA1700, sin gráficos integrados.'],
                ['Intel Core i7-13700K', 329.99, '16 núcleos (8P+8E) / 24 hilos, desbloqueado. Socket LGA1700.'],
                ['Intel Core i9-14900K', 549.99, '24 núcleos (8P+16E) / 32 hilos. Socket LGA1700, tope de gama.'],
            ],
            'Placas Madre' => [
                ['MSI B550 Gaming Plus', 109.99, 'ATX, socket AM4, PCIe 4.0, 2x M.2 NVMe.'],
                ['ASUS TUF Gaming B650-Plus', 189.99, 'ATX, socket AM5, memoria DDR5, PCIe 4.0.'],
                ['Gigabyte B760M DS3H', 99.99, 'mATX, socket LGA1700, memoria DDR4.'],
                ['ASRock Z790 Pro RS', 219.99, 'ATX, socket LGA1700, memoria DDR5, WiFi 6E.'],
                ['MSI MAG X670E Tomahawk', 299.99, 'ATX, socket AM5, PCIe 5.0, memoria DDR5.'],
            ],
            'Tarjetas Gráficas' => [
                ['NVIDIA GeForce RTX 4060', 299.99, '8GB GDDR6, Ray Tracing, DLSS 3.'],
                ['NVIDIA GeForce RTX 4070', 549.99, '12GB GDDR6X, Ray Tracing, DLSS 3.'],
                ['NVIDIA GeForce RTX 4080 Super', 999.99, '16GB GDDR6X, alto rendimiento en 4K.'],
                ['AMD Radeon RX 7600', 269.99, '8GB GDDR6, ideal para 1080p alta gama.'],
                ['AMD Radeon RX 7800 XT', 499.99, '16GB GDDR6, excelente para 1440p.'],
                ['AMD Radeon RX 7900 XTX', 899.99, '24GB GDDR6, tope de gama para 4K.'],
            ],
            'Memoria RAM' => [
                ['Kingston Fury Beast 16GB (2x8GB) DDR4 3200MHz', 42.99, 'Kit dual channel, disipador bajo perfil.'],
                ['Corsair Vengeance LPX 32GB (2x16GB) DDR4 3600MHz', 79.99, 'Kit dual channel, compatible con la mayoría de placas.'],
                ['G.Skill Trident Z5 32GB (2x16GB) DDR5 6000MHz', 119.99, 'Kit dual channel de alto rendimiento con RGB.'],
                ['Corsair Dominator Platinum 64GB (2x32GB) DDR5 6000MHz', 259.99, 'Kit dual channel de alta capacidad para workstations.'],
            ],
            'Almacenamiento' => [
                ['Kingston NV2 500GB NVMe SSD', 34.99, 'PCIe 4.0, hasta 3500MB/s de lectura.'],
                ['Samsung 970 EVO Plus 1TB NVMe SSD', 69.99, 'PCIe 3.0, hasta 3500MB/s de lectura.'],
                ['WD Black SN850X 2TB NVMe SSD', 149.99, 'PCIe 4.0, hasta 7300MB/s de lectura, ideal gaming.'],
                ['Seagate Barracuda 2TB HDD 7200RPM', 54.99, 'Disco mecánico 3.5" para almacenamiento masivo.'],
                ['Crucial MX500 1TB SATA SSD', 59.99, 'SSD SATA III 2.5", hasta 560MB/s de lectura.'],
            ],
            'Fuentes de Poder' => [
                ['EVGA 600W BR 80+ Bronze', 54.99, 'Certificación 80+ Bronze, ideal para equipos de entrada.'],
                ['Corsair RM750e 750W 80+ Gold', 99.99, 'Certificación 80+ Gold, semi modular.'],
                ['ASUS ROG Strix 850W 80+ Gold', 159.99, 'Certificación 80+ Gold, totalmente modular.'],
                ['be quiet! Straight Power 11 1000W 80+ Platinum', 219.99, 'Certificación 80+ Platinum, para equipos de alto consumo.'],
            ],
            'Gabinetes' => [
                ['NZXT H510 Flow', 89.99, 'Mid Tower, panel lateral de vidrio templado, buen flujo de aire.'],
                ['Corsair 4000D Airflow', 104.99, 'Mid Tower, diseñado para máximo flujo de aire.'],
                ['Lian Li O11 Dynamic', 149.99, 'Mid Tower dual chamber, ideal para refrigeración líquida.'],
                ['Cooler Master MasterBox Q300L', 54.99, 'Micro ATX compacto, panel lateral de acrílico.'],
            ],
            'Refrigeración' => [
                ['Cooler Master Hyper 212 Black Edition', 34.99, 'Disipador por aire, socket universal.'],
                ['Noctua NH-D15', 99.99, 'Disipador por aire dual tower, silencioso y de alto rendimiento.'],
                ['Corsair iCUE H100i Elite', 139.99, 'Refrigeración líquida AIO de 240mm con RGB.'],
                ['NZXT Kraken X63', 159.99, 'Refrigeración líquida AIO de 280mm.'],
            ],
        ];

        foreach ($products as $categoryName => $items) {
            $category = Category::where('slug', Str::slug($categoryName))->first();

            foreach ($items as [$name, $price, $description]) {
                $slug = Str::slug($name);

                Product::firstOrCreate(
                    ['slug' => $slug],
                    [
                        'category_id' => $category->id,
                        'name' => $name,
                        'description' => $description,
                        'price' => $price,
                        'stock' => random_int(5, 60),
                        'image' => $this->findImage($slug),
                        'is_active' => true,
                    ]
                );
            }
        }
    }

    private function findImage(string $slug): ?string
    {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $extension) {
            $path = "products/{$slug}.{$extension}";

            if (Storage::disk('public')->exists($path)) {
                return $path;
            }
        }

        return null;
    }
}
