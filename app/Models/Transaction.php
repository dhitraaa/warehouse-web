<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'item_id', 'user_id', 'type',
        'quantity', 'transaction_date', 'note'
    ];

    // Cast otomatis — mirip [Column] attribute di .NET
    protected $casts = [
        'transaction_date' => 'date',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Kalau type = mutation, ada detail di tabel mutations
    public function mutation()
    {
        return $this->hasOne(Mutation::class);
    }

    public function inventoryHistory()
    {
        return $this->hasOne(InventoryHistory::class);
    }
}