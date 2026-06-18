<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'category_id', 'unit_id', 'code', 'name',
        'description', 'minimum_stock', 'current_stock', 'is_active'
    ];

    // Relasi ke Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke Unit
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    // Relasi ke Transaction
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // Relasi ke InventoryHistory
    public function inventoryHistories()
    {
        return $this->hasMany(InventoryHistory::class);
    }

    // Helper: cek apakah stok rendah
    public function isLowStock(): bool
    {
        return $this->current_stock <= $this->minimum_stock;
    }

    // Helper: cek apakah stok habis
    public function isOutOfStock(): bool
    {
        return $this->current_stock <= 0;
    }
}