<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Http\Resources\Api\ExpenseResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * CRUD Pengeluaran Operasional (Issue #36).
 *
 * Endpoint:
 *   GET    /api/expenses           — daftar pengeluaran (paginasi + filter kategori/tanggal)
 *   POST   /api/expenses           — catat pengeluaran baru (Owner)
 *   GET    /api/expenses/{expense} — detail satu pengeluaran
 *   PUT    /api/expenses/{expense} — ganti penuh (Owner)
 *   DELETE /api/expenses/{expense} — hapus (Owner; ?force=1 bila masih ada referensi)
 *
 * Envelope JSON seragam: { success, message, data } / { success, message, errors }.
 */
class ExpenseController extends Controller
{
    /** GET /api/expenses */
    public function index(Request $request): JsonResponse
    {
        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);

        $query = Expense::query();

        // Filter kategori
        if ($request->filled('category')) {
            $query->where('category', $request->query('category'));
        }

        // Filter tanggal (expense_date)
        if ($request->filled('expense_date')) {
            $query->whereDate('expense_date', $request->query('expense_date'));
        }

        // Filter cabang opsional
        if ($request->filled('branch_id')) {
            $query->where('branch_id', (int) $request->query('branch_id'));
        }

        $query->orderByDesc('expense_date');

        $paginator = $query->paginate($perPage);

        $items = $paginator->getCollection()->map(fn (Expense $expense) => new ExpenseResource($expense));

        return response()->json([
            'success' => true,
            'message' => 'Daftar pengeluaran berhasil diambil.',
            'data' => [
                'expenses' => $items->all(),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ],
            ],
        ], 200);
    }

    /** POST /api/expenses */
    public function store(Request $request): JsonResponse
    {
        // Hanya Owner boleh merekam pengeluaran
        $forbidden = $this->denyNonOwner();
        if ($forbidden !== null) {
            return $forbidden;
        }

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'description' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'expense_date' => ['required', 'date'],
            'branch_id' => ['nullable', 'integer', 'exists:branches,id'],
        ]);

        $user = $request->user();

        $expense = Expense::create(array_merge($validated, [
            'user_id' => $user?->id ?? 1,  // fallback to owner user id
            'branch_id' => $validated['branch_id'] ?? null,
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Pengeluaran berhasil dicatat.',
            'data' => ['expense' => new ExpenseResource($expense->load('user:id,name', 'branch:id,name'))],
        ], 201);
    }

    /** GET /api/expenses/{expense} */
    public function show(Expense $expense): JsonResponse
    {
        return $this->success(
            message: 'Data pengeluaran berhasil diambil.',
            data: ['expense' => new ExpenseResource($expense)],
        );
    }

    /** PUT /api/expenses/{expense} (ganti penuh) / PATCH /api/expenses/{expense} (ubah sebagian) */
    public function update(Request $request, Expense $expense): JsonResponse
    {
        // Hanya Owner boleh mengubah pengeluaran
        $forbidden = $this->denyNonOwner();
        if ($forbidden !== null) {
            return $forbidden;
        }

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'description' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'expense_date' => ['required', 'date'],
            'branch_id' => ['nullable', 'integer', 'exists:branches,id'],
        ]);

        $expense->update($validated);

        return $this->success(
            message: 'Pengeluaran berhasil diperbarui.',
            data: ['expense' => new ExpenseResource($expense)],
        );
    }

    /** DELETE /api/expenses/{expense} */
    public function destroy(Request $request, Expense $expense): JsonResponse
    {
        // Hanya Owner boleh menghapus pengeluaran
        $forbidden = $this->denyNonOwner();
        if ($forbidden !== null) {
            return $forbidden;
        }

        $expense->delete();

        return $this->success(message: 'Pengeluaran berhasil dihapus.');
    }

    /** Owner-only guard. Balas null bila boleh lanjut, selain itu balas 403. */
    private function denyNonOwner(): ?JsonResponse
    {
        $user = request()->user();

        if ($user instanceof \App\Models\User && $user->isOwner()) {
            return null;
        }

        return $this->error(
            message: 'Hanya Owner yang boleh mengelola pengeluaran.',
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