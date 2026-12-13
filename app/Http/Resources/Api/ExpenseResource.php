<?php

namespace App\Http\Resources\Api;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Bentuk JSON data pengeluaran untuk FE (Issue #36).
 *
 * @mixin Expense
 */
class ExpenseResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'kasir' => $this->whenLoaded('user', fn () => $this->user?->name),
            'branch_id' => $this->branch_id,
            'cabang' => $this->whenLoaded('branch', fn () => $this->branch?->name),
            'description' => $this->description,
            'category' => $this->category,
            'amount' => $this->amount,
            'expense_date' => $this->expense_date?->toDateString(),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}