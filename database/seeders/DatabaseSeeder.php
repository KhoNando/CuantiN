<?php

namespace Database\Seeders;

use App\Models\FoodItem;
use App\Models\Outlet;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call(FoodItemSeeder::class);
        $this->call(OutletSeeder::class);
        $this->call(BookingSeeder::class);
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        FoodItem::factory()->create([
            'type' => 'Ala Carte',
            'name' => 'Kung Pao Chicken',
            'description' => 'A spicy stir-fry dish made with chicken, peanuts, vegetables, and chili peppers. The sauce is savory with a hint of sweetness and heat.',
            'image' => 'storage/food_images/menu1.jpg',
        ]);

        FoodItem::factory()->create([
            'type' => 'Ala Carte',
            'name' => 'Sweet and Sour Pork',
            'description' => 'A classic combination of tender beef slices and fresh broccoli florets stir-fried in a savory garlic sauce.',
            'image' => 'storage/food_images/menu2.jpg',
        ]);

        FoodItem::factory()->create([
            'type' => 'Dessert',
            'name' => 'Red Bean Soup',
            'description' => 'A warm, sweet soup made from red adzuki beans, often flavored with a hint of citrus peel. It is a comforting and mildly sweet way to end a meal.',
            'image' => 'storage/food_images/menu3.jpg',
        ]);

        FoodItem::factory()->create([
            'type' => 'Dessert',
            'name' => 'Sesame Balls',
            'description' => 'Crispy on the outside and chewy on the inside, these deep-fried glutinous rice balls are filled with sweet red bean paste and coated in sesame seeds.',
            'image' => 'storage/food_images/menu4.jpg',
        ]);

        FoodItem::factory()->create([
            'type' => 'Drink',
            'name' => 'Chrysanthemum Tea',
            'description' => 'A fragrant herbal tea made from dried chrysanthemum flowers. It has a light, floral flavor and is often enjoyed for its cooling and calming properties.',
            'image' => 'storage/food_images/menu5.jpg',
        ]);

        FoodItem::factory()->create([
            'type' => 'Drink',
            'name' => 'Lychee Soda',
            'description' => 'A refreshing and fizzy drink made with lychee syrup and soda water, often garnished with fresh lychees for an extra burst of flavor.',
            'image' => 'storage/food_images/menu6.jpeg',
        ]);

        FoodItem::factory()->create([
            'type' => 'Dimsum',
            'name' => 'Shumai (Siu Mai)',
            'description' => 'These open-faced dumplings are filled with a savory mixture of pork, shrimp, and mushrooms, then steamed to perfection and topped with a touch of roe or carrot.',
            'image' => 'storage/food_images/menu7.jpg',
        ]);

        FoodItem::factory()->create([
            'type' => 'Dimsum',
            'name' => 'Char Siu Bao',
            'description' => 'Steamed buns filled with sweet and savory barbecue pork. The fluffy exterior contrasts beautifully with the rich and flavorful filling.',
            'image' => 'storage/food_images/menu8.jpg',
        ]);


        Outlet::factory()->create([
            'address' => 'Jl. Asia Afrika, Hotel Mulia Senayan',
            'city' => 'Jakarta',
            'opening_time' => '11:00',
            'closing_time' => '22:00',
        ]);

        Outlet::factory()->create([
            'address' => 'Jl. Asia Afrika, Grand Indonesia',
            'city' => 'Bandung',
            'opening_time' => '10:00',
            'closing_time' => '22:00',
        ]);

        Outlet::factory()->create([
            'address' => 'Jl. Basuki Rahmat, Plaza Tunjungan',
            'city' => 'Surabaya',
            'opening_time' => '10:00',
            'closing_time' => '22:00',
        ]);

        Outlet::factory()->create([
            'address' => 'Jl. Ahmad Yani, Grand Mall Medan',
            'city' => 'Medan',
            'opening_time' => '10:00',
            'closing_time' => '21:00',
        ]);

        Outlet::factory()->create([
            'address' => 'Jl. Malioboro No. 1, Hotel Tugu Yogyakarta',
            'city' => 'Yogyakarta',
            'opening_time' => '11:00',
            'closing_time' => '22:00',
        ]);

        Outlet::factory()->create([
            'address' => 'Jl. Raya Seminyak, The Chedi Club Tanah Gajah',
            'city' => 'Bali',
            'opening_time' => '10:00',
            'closing_time' => '23:00',
        ]);
    }
}
