<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model {
    protected $fillable = ['name','price'];
    protected $casts    = ['price' => 'decimal:2'];
    public function reviews()   { return $this->hasMany(Review::class); }
    public function avgRating() { return round($this->reviews()->avg('rating') ?? 0, 1); }
}
