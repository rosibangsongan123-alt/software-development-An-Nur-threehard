<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Bentuk JSON data user yang disepakati dengan FE (Issue #5/#6).
 *
 * @mixin User
 */
class UserResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'is_active' => $this->is_active,
            'branch_id' => $this->branch_id,
            'branch' => new BranchResource($this->whenLoaded('branch')),
            // Salinan polos untuk Owner menyingkap password di tabel Kelola Akun.
            // NULL pada akun lama yang dibuat sebelum kolom ini ada.
            'password_plain' => $this->password_plain,
            'redirect_to' => $this->redirectPath(),
        ];
    }
}
