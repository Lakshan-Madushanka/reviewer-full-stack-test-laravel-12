<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use TrueReviewer\Reviewer\Models\Concerns\Reviewable;
use TrueReviewer\Reviewer\Models\Contracts\ReviewableContract;

class Product extends Model implements ReviewableContract
{
    use Reviewable;
    use HasFactory;

    protected $fillable = [
      'name',
    ];

    public function subRatingTypes(): array
    {
        return [
            'quality' => ['title' => 'Quality'],
            'value' => ['title' => 'Value for money'],
            'durability' => ['title' => 'Durability'],
        ];
    }
}
