<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use TrueReviewer\Reviewer\Models\Media;
use TrueReviewer\Reviewer\Models\Review;


// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

//        User::factory()->create([
//            'name' => 'Test User',
//            'email' => 'test@example.com',
//        ]);

        /** @var Product $product */
        //$product = Product::create(['name' => 'Test Product']);


        $this->seedProducts();
    }

    private function seedProducts()
    {
        $reviewTypes = [
            'overall',
            'price',
            'quality',
            'value',
        ];

        /** @var Product $product */
        $products = Product::factory()->count(1)->create();

        $products->each(function (Product $product) {
            for ($i = 0; $i < 25; $i++) {
                $product->createReview(Review::factory()->setProduct($product)->make(['sub_ratings' => null])->toArray());
            }

            for ($i = 0; $i < 25; $i++) {
                $product->createReview(Review::factory()->setProduct($product)->make()->toArray());
            }

            $product->reviews->each(function (Review $review) {
                $helps = [];
                $totalHelps = random_int(10, 20);
                $reactionType = fake()->randomElement(['like', 'dislike']);

                for ($i = 0; $i <= $totalHelps; $i++) {
                    $helps[] = [
                        'type' => $reactionType,
                        'owner_id' => User::query()->inRandomOrder()->first()->getKey(),
                        'owner_type' => (new User())->getMorphClass(),
                    ];
                }

                if ($reactionType === 'like') {
                    $review->likes()->createMany($helps);
                } else {
                    $review->dislikes()->createMany($helps);
                }

                $review->media()->createMany(
                    Media::factory()->count(3)->make()->toArray(),
                );
            });
        });
    }
}
