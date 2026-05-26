<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Property;
use App\Models\Testimonial;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin Rumah Impian',
            'email' => 'admin@rumahimpian.id',
            'password' => Hash::make('password'),
            'is_admin' => true,
            'role' => 'super_admin',
            'phone' => '081234567890',
        ]);

        // Sample user
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password'),
            'phone' => '082345678901',
        ]);

        // Categories
        $categories = [
            ['name' => 'Rumah', 'slug' => 'rumah', 'icon' => 'fa-home', 'color' => '#D4AF37', 'sort_order' => 1],
            ['name' => 'Villa', 'slug' => 'villa', 'icon' => 'fa-umbrella-beach', 'color' => '#10B981', 'sort_order' => 2],
            ['name' => 'Apartemen', 'slug' => 'apartemen', 'icon' => 'fa-building', 'color' => '#3B82F6', 'sort_order' => 3],
            ['name' => 'Ruko', 'slug' => 'ruko', 'icon' => 'fa-store', 'color' => '#8B5CF6', 'sort_order' => 4],
            ['name' => 'Tanah', 'slug' => 'tanah', 'icon' => 'fa-map', 'color' => '#F59E0B', 'sort_order' => 5],
            ['name' => 'Kondotel', 'slug' => 'kondotel', 'icon' => 'fa-hotel', 'color' => '#EF4444', 'sort_order' => 6],
        ];

        foreach ($categories as $cat) {
            Category::create(array_merge($cat, ['is_active' => true]));
        }

        $rumahId = Category::where('slug', 'rumah')->first()->id;
        $villaId = Category::where('slug', 'villa')->first()->id;
        $apartemenId = Category::where('slug', 'apartemen')->first()->id;

        // Properties
        $properties = [
            [
                'category_id' => $rumahId,
                'user_id' => 1,
                'title' => 'Rumah Mewah dengan Kolam Renang di Kemang',
                'slug' => 'rumah-mewah-kolam-renang-kemang',
                'description' => 'Rumah mewah 2 lantai dengan desain modern minimalis, dilengkapi kolam renang pribadi dan taman luas. Lokasi strategis di kawasan elite Kemang Jakarta Selatan, dekat berbagai fasilitas premium.',
                'price' => 8500000000,
                'price_type' => 'sale',
                'address' => 'Jl. Kemang Raya No. 15',
                'city' => 'Jakarta Selatan',
                'province' => 'DKI Jakarta',
                'latitude' => -6.2607,
                'longitude' => 106.8155,
                'bedrooms' => 5,
                'bathrooms' => 4,
                'garage' => 2,
                'land_area' => 600,
                'building_area' => 450,
                'floors' => 2,
                'furnished_status' => 'fully_furnished',
                'property_condition' => 'new',
                'certificate_type' => 'SHM',
                'year_built' => 2022,
                'status' => 'active',
                'featured' => true,
                'nearby_facilities' => ['mall', 'sekolah', 'rumah_sakit', 'restoran'],
                'advantages' => ['Kolam Renang Pribadi', 'Smart Home System', 'CCTV 24 Jam', 'Generator Listrik'],
            ],
            [
                'category_id' => $villaId,
                'user_id' => 1,
                'title' => 'Villa Tropis Mewah View Sawah di Ubud Bali',
                'slug' => 'villa-tropis-mewah-ubud-bali',
                'description' => 'Villa tropis dengan pemandangan sawah yang menakjubkan. Desain arsitektur Bali modern dengan sentuhan alam yang harmonis. Cocok sebagai hunian premium atau investasi properti wisata.',
                'price' => 12000000000,
                'price_type' => 'sale',
                'address' => 'Jl. Raya Ubud No. 88',
                'city' => 'Ubud',
                'province' => 'Bali',
                'latitude' => -8.5069,
                'longitude' => 115.2625,
                'bedrooms' => 4,
                'bathrooms' => 4,
                'garage' => 1,
                'land_area' => 800,
                'building_area' => 350,
                'floors' => 1,
                'furnished_status' => 'fully_furnished',
                'property_condition' => 'new',
                'certificate_type' => 'SHM',
                'year_built' => 2023,
                'status' => 'active',
                'featured' => true,
                'nearby_facilities' => ['pantai', 'restaurant', 'spa', 'pasar'],
                'advantages' => ['View Sawah 360°', 'Private Pool', 'Infinity Pool', 'Dapur Outdoor'],
            ],
            [
                'category_id' => $rumahId,
                'user_id' => 1,
                'title' => 'Rumah Cluster Modern di BSD City Tangerang',
                'slug' => 'rumah-cluster-modern-bsd-city',
                'description' => 'Rumah cluster tipe 120/180 di kawasan BSD City. Lingkungan perumahan yang asri dengan fasilitas lengkap termasuk taman bermain, jogging track, dan keamanan 24 jam.',
                'price' => 2800000000,
                'price_type' => 'sale',
                'address' => 'Cluster Greenville BSD City',
                'city' => 'Tangerang Selatan',
                'province' => 'Banten',
                'bedrooms' => 3,
                'bathrooms' => 2,
                'garage' => 1,
                'land_area' => 180,
                'building_area' => 120,
                'floors' => 2,
                'furnished_status' => 'semi_furnished',
                'property_condition' => 'new',
                'certificate_type' => 'SHM',
                'year_built' => 2023,
                'status' => 'active',
                'featured' => true,
                'nearby_facilities' => ['mall', 'sekolah', 'rumah_sakit'],
                'advantages' => ['Cluster Gated', 'Taman Privat', 'One Gate System'],
            ],
            [
                'category_id' => $apartemenId,
                'user_id' => 1,
                'title' => 'Apartemen Premium Studio di SCBD Jakarta',
                'slug' => 'apartemen-premium-studio-scbd-jakarta',
                'description' => 'Unit studio premium di jantung kawasan bisnis SCBD. Lantai 25 dengan view kota yang memukau. Fasilitas hotel bintang 5 termasuk kolam renang infinity, gym, dan business lounge.',
                'price' => 22000000,
                'price_type' => 'rent',
                'address' => 'Sudirman Central Business District',
                'city' => 'Jakarta Pusat',
                'province' => 'DKI Jakarta',
                'bedrooms' => 1,
                'bathrooms' => 1,
                'garage' => 1,
                'land_area' => 0,
                'building_area' => 45,
                'floors' => 1,
                'furnished_status' => 'fully_furnished',
                'property_condition' => 'good',
                'certificate_type' => 'SHM',
                'year_built' => 2020,
                'status' => 'active',
                'featured' => false,
                'nearby_facilities' => ['mall', 'mrt', 'restoran', 'kantor'],
                'advantages' => ['City View', 'Infinity Pool', 'Concierge 24/7', 'High Speed Internet'],
            ],
            [
                'category_id' => $rumahId,
                'user_id' => 1,
                'title' => 'Rumah Heritage Klasik Kolonial di Menteng',
                'slug' => 'rumah-heritage-klasik-menteng',
                'description' => 'Rumah heritage bergaya kolonial Belanda di kawasan Menteng yang prestisius. Bangunan bersejarah yang telah direnovasi total dengan tetap mempertahankan karakter arsitektur aslinya.',
                'price' => 35000000000,
                'price_type' => 'sale',
                'address' => 'Jl. Imam Bonjol, Menteng',
                'city' => 'Jakarta Pusat',
                'province' => 'DKI Jakarta',
                'bedrooms' => 6,
                'bathrooms' => 5,
                'garage' => 3,
                'land_area' => 1200,
                'building_area' => 800,
                'floors' => 2,
                'furnished_status' => 'fully_furnished',
                'property_condition' => 'good',
                'certificate_type' => 'SHM',
                'year_built' => 1940,
                'status' => 'active',
                'featured' => true,
                'nearby_facilities' => ['taman', 'museum', 'restoran', 'kedutaan'],
                'advantages' => ['Nilai Sejarah Tinggi', 'Lokasi Prestisius', 'Taman Luas 500m²'],
            ],
        ];

        foreach ($properties as $prop) {
            Property::create($prop);
        }

        // Testimonials
        $testimonials = [
            [
                'name' => 'Ir. Hendra Wijaya',
                'position' => 'Direktur',
                'company' => 'PT Maju Bersama',
                'content' => 'Layanan Rumah Impian sangat profesional. Proses pembelian villa di Bali berjalan lancar, tim mereka responsif dan membantu dari awal hingga selesai. Sangat direkomendasikan!',
                'rating' => 5,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Siti Rahmadhani, M.B.A.',
                'position' => 'Chief Marketing Officer',
                'company' => 'StartupTech Indonesia',
                'content' => 'Akhirnya menemukan apartemen impian di SCBD melalui Rumah Impian. Platform yang sangat mudah digunakan, foto properti detail, dan agen yang jujur. Pengalaman terbaik!',
                'rating' => 5,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Ahmad Fauzi',
                'position' => 'Dokter Spesialis',
                'company' => 'RSUP Nasional',
                'content' => 'Rumah cluster di BSD City yang saya beli melalui Rumah Impian sangat sesuai ekspektasi. Proses KPR dibantu penuh, sangat memuaskan.',
                'rating' => 5,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Dewi Kusumaning',
                'position' => 'Pengusaha',
                'company' => '',
                'content' => 'Tim Rumah Impian membantu saya menemukan properti investasi terbaik. Return on investment yang saya dapatkan melebihi ekspektasi. Terima kasih!',
                'rating' => 5,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Bapak Surya Pratama',
                'position' => 'Pensiunan TNI',
                'company' => '',
                'content' => 'Pelayanan yang ramah dan sabar dalam menjelaskan setiap detail properti. Sangat membantu keluarga kami menemukan rumah yang nyaman.',
                'rating' => 4,
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::create($t);
        }
    }
}

