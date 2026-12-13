<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Pengeluaran operasional toko (Issue #36 — CRUD /api/expenses).
 *
 * @property int    $id
 * @property int    $user_id
 * @property int|null $branch_id
 * @property string $description
 * @property string $category
 * @property float  $amount
 * @property string $expense_date
 */
class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'branch_id',
        'description',
        'category',
        'amount',
        'expense_date',
    ];

    protected $casts = [
        'user_id'       => 'integer',
        'branch_id'     => 'integer',
        'amount'        => 'decimal:2',
        'expense_date'  => 'date',
    ];

    /**
     * Kasir/owner yang merekam pengeluaran ini.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Cabang tempat pengeluaran terjadi (opsional).
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}