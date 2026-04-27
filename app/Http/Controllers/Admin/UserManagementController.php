<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    /**
     * Daftar user (Kasir & Pembeli) dengan pencarian dan filter role.
     */
    public function index(Request $request): View
    {
        $roleFilter = $request->get('role', '');
        $search = trim((string) $request->get('q', ''));

        $query = User::query()
            ->whereIn('role', ['kasir', 'pembeli']);

        if ($roleFilter === 'kasir') {
            $query->where('role', 'kasir');
        } elseif ($roleFilter === 'pembeli') {
            $query->where('role', 'pembeli');
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%');
            });
        }

        $users = $query
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roleFilter' => $roleFilter,
            'search' => $search,
        ]);
    }

    /**
     * Detail user untuk modal (JSON) — tanpa password.
     */
    public function show(User $user): JsonResponse
    {
        if (! in_array($user->role, ['kasir', 'pembeli'], true)) {
            abort(404);
        }

        $asCustomer = Transaction::query()
            ->where('user_id', $user->id)
            ->latest()
            ->take(8)
            ->get(['id', 'invoice', 'total', 'status', 'created_at']);

        $asCashier = Transaction::query()
            ->where('cashier_id', $user->id)
            ->latest()
            ->take(8)
            ->get(['id', 'invoice', 'total', 'status', 'created_at']);

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'address' => $user->address,
            'role' => $user->role,
            'role_label' => $user->role === 'kasir' ? 'Kasir' : 'Pembeli',
            'created_at' => $user->created_at?->translatedFormat('d F Y, H:i'),
            'created_at_iso' => $user->created_at?->toIso8601String(),
            'avatar_url' => $user->avatar ? asset('storage/'.$user->avatar) : null,
            'transactions_as_customer' => $asCustomer->map(fn ($t) => [
                'invoice' => $t->invoice,
                'total' => (float) $t->total,
                'status' => $t->status,
                'date' => $t->created_at?->translatedFormat('d M Y H:i'),
            ]),
            'transactions_as_cashier' => $asCashier->map(fn ($t) => [
                'invoice' => $t->invoice,
                'total' => (float) $t->total,
                'status' => $t->status,
                'date' => $t->created_at?->translatedFormat('d M Y H:i'),
            ]),
        ]);
    }
}
