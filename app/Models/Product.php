<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'seller_id',
        'category_id',
        'name',
        'description',
        'price',
        'stock',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'active' => 'boolean',
        ];
    }

    // Un producto pertenece a un vendedor.
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    // Un producto pertenece a una categoría.
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Un producto puede tener varias imágenes.
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    // Un producto puede aparecer en varios detalles de venta.
    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }
}
