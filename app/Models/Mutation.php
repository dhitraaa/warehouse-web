<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Mutation extends Model
{
    protected $fillable = [
        'transaction_id', 'from_location',
        'to_location', 'reason'
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}