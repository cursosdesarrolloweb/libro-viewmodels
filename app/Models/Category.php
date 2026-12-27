<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    /** @return array<int, string> */
    public static function options(): array
    {
        return self::orderBy('name')->pluck('name', 'id')->all();
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
