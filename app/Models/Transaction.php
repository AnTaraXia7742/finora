<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    /**
     * Attributes yang boleh diisi.
     */
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'amount',
        'type',
        'transaction_date',
        'note',
        'attachment',
    ];

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transaction_date' => 'date',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Transaksi dimiliki oleh satu User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Transaksi memiliki satu Category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}