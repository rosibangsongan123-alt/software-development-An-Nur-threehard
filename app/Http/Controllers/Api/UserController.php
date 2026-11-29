<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * CRUD User / Kelola Akun Kasir (Issue #9) —
 * GET/POST/GET one/PUT/PATCH/DELETE /api/users.
 *
 * Aturan main:
 * - Semua endpoint butuh Bearer token (auth:sanctum), dipasang di routes/api.php.
 * - Hanya Owner yang boleh melihat daftar, menambah, mengubah, menghapus akun.
 *   Kasir tidak punya halaman kelola akun, jadi semua aksi dibalas 403.
 * - Owner tidak boleh menurunkan role atau menonaktifkan akun dirinya sendiri,
 *   supaya tidak ada situasi "tidak ada owner yang bisa login".
 * - Password tidak pernah dikembalikan (di-hidden di model + UserResource).
 * - Envelope JSON seragam dengan Auth/Cabang/Produk API:
 *   { success, message, data } / { success, message, errors }.
 */
class UserController extends Controller
{
    /**
     * GET /api/users
     *
     * Query yang dikenali: per_page (1-100, default 15), search (nama/email),
     * role (owner/kasir), branch_id, is_active, with_inactive=1.
     */
    public function index(Request $request): JsonResponse
    {
        $forbidden = $this->denyNonOwner();
        if ($forbidden !== null) {
            return $forbidden;
        }

        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);

        $paginator = User::query()
            ->with('branch')
            ->when($request->filled('search'), function ($query) use ($request): void {
                $keyword = '%'.str_replace(['%', '_'], ['\%', '\_'], (string) $request->query('search')).'%';
                $query->where(fn ($q) => $q->where('name', 'like', $keyword)
                    ->orWhere('email', 'like', $keyword));
            })
            ->when($request->filled('role'), fn ($query) => $query->where('role', (string) $request->query('role')))
            ->when($request->filled('branch_id'), fn ($query) => $query->where('branch_id', (int) $request->query('branch_id')))
            ->when($request->filled('is_active'), fn ($query) => $query->where('is_active', $request->boolean('is_active')))
            ->when(! $request->boolean('with_inactive') && ! $request->filled('is_active'), fn ($query) => $query->where('is_active', true))
            ->orderBy('role')
            ->orderBy('name')
            ->paginate($perPage);

        $items = $paginator->getCollection()->map(fn (User $user) => new UserResource($user));

        return response()->json([
            'success' => true,
            'message' => 'Daftar user berhasil diambil.',
            'data' => [
                'users' => $items->all(),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ],
            ],
        ], 200);
    }

    /**
     * POST /api/users
     */
    public function store(UserRequest $request): JsonResponse
    {
        $forbidden = $this->denyNonOwner();
        if ($forbidden !== null) {
            return $forbidden;
        }

        $data = $request->validated();

        // Salinan teks polos disimpan supaya Owner bisa menyingkap password di
        // halaman Kelola Akun (kolom `password` sendiri berisi hash bcrypt).
        if (isset($data['password'])) {
            $data['password_plain'] = (string) $data['password'];
        }

        $user = User::create($data);

        return $this->success(
            message: 'Akun berhasil dibuat.',
            data: ['user' => new UserResource($user->load('branch'))],
            status: 201,
        );
    }

    /**
     * GET /api/users/{user}
     */
    public function show(User $user): JsonResponse
    {
        $forbidden = $this->denyNonOwner();
        if ($forbidden !== null) {
            return $forbidden;
        }

        return $this->success(
            message: 'Data user berhasil diambil.',
            data: ['user' => new UserResource($user->load('branch'))],
        );
    }

    /**
     * PUT /api/users/{user}  (ganti penuh)
     * PATCH /api/users/{user} (ubah sebagian, mis. status aktif saja)
     */
    public function update(UserRequest $request, User $user): JsonResponse
    {
        $forbidden = $this->denyNonOwner();
        if ($forbidden !== null) {
            return $forbidden;
        }

        $data = $request->validated();

        // Password dikirim = ganti password (hash + salinan polosnya ikut diperbarui).
        // Tidak dikirim = password lama tetap dipakai.
        if (isset($data['password'])) {
            $data['password_plain'] = (string) $data['password'];
        } else {
            unset($data['password']);
        }

        $guard = $this->protectSelf($user, $data);
        if ($guard !== null) {
            return $guard;
        }

        $user->update($data);

        return $this->success(
            message: 'Akun berhasil diperbarui.',
            data: ['user' => new UserResource($user->load('branch'))],
        );
    }

    /**
     * DELETE /api/users/{user}
     */
    public function destroy(Request $request, User $user): JsonResponse
    {
        $forbidden = $this->denyNonOwner();
        if ($forbidden !== null) {
            return $forbidden;
        }

        if ($request->user() instanceof User && $request->user()->is($user)) {
            return $this->error(
                message: 'Tidak bisa menghapus akun sendiri.',
                errors: ['user' => ['Akun yang sedang login tidak dapat dihapus.']],
                status: 409,
            );
        }

        // Token Sanctum user ikut dihapus (foreign key cascade di tabel token).
        $user->delete();

        return $this->success(message: 'Akun berhasil dihapus.');
    }

    /**
     * Jaga agar Owner tidak mengunci dirinya sendiri keluar dari sistem.
     * Balas null bila boleh lanjut, selain itu balas 422.
     *
     * @param  array<string, mixed>  $data
     */
    private function protectSelf(User $user, array $data): ?JsonResponse
    {
        $current = request()->user();

        if (! $current instanceof User || ! $current->is($user)) {
            return null;
        }

        $turunRole = isset($data['role']) && $data['role'] !== User::ROLE_OWNER;
        $nonaktif = isset($data['is_active']) && $data['is_active'] === false;

        if ($turunRole || $nonaktif) {
            return $this->error(
                message: 'Tidak bisa mengubah role atau menonaktifkan akun sendiri.',
                errors: ['role' => ['Gunakan akun Owner lain untuk mengubah akun ini.']],
                status: 422,
            );
        }

        return null;
    }

    /**
     * Owner-only guard. Balas null bila boleh lanjut, selain itu balas 403.
     */
    private function denyNonOwner(): ?JsonResponse
    {
        $user = request()->user();

        if ($user instanceof User && $user->isOwner()) {
            return null;
        }

        return $this->error(
            message: 'Hanya Owner yang boleh mengelola akun.',
            errors: ['role' => ['Akses ditolak.']],
            status: 403,
        );
    }

    private function success(string $message, array $data = [], int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    private function error(string $message, array $errors = [], int $status = 400): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $status);
    }
}
