<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.users.index', [
            'users' => $this->resolveUsers(),
            'roles' => collect(['admin', 'manager', 'support']),
        ]);
    }

    public function edit($user): View
    {
        return view('admin.users.edit', [
            'user' => $this->resolveUser((int) $user),
            'roles' => collect(['admin', 'manager', 'support']),
        ]);
    }

    public function update(Request $request, $user): RedirectResponse
    {
        return redirect()
            ->route('admin.users.edit', ['user' => $user])
            ->with('status', 'Profil utilisateur mis à jour (simulation).');
    }

    private function resolveUsers(): LengthAwarePaginator
    {
        try {
            return User::query()->paginate(10);
        } catch (\Throwable $e) {
            $collection = $this->sampleUsers();

            return new LengthAwarePaginator(
                $collection,
                $collection->count(),
                10,
                1,
                ['path' => request()->url()]
            );
        }
    }

    private function resolveUser(int $user): Fluent
    {
        try {
            $model = User::query()->findOrFail($user);

            return $this->makeUserViewModel([
                'id' => $model->id,
                'name' => $model->name,
                'email' => $model->email,
                'phone' => $model->phone ?? '+221770000000',
                'role' => $model->role ?? 'admin',
                'status' => $model->status ?? 'active',
                'address' => $model->address ?? 'Plateau, Dakar',
                'last_login_at' => $model->last_login_at ?? now()->subDays(2),
                'mfa_enabled' => $model->mfa_enabled ?? false,
                'permissions' => [
                    'manage_catalog' => method_exists($model, 'can') ? $model->can('manage_catalog') : true,
                    'manage_orders' => method_exists($model, 'can') ? $model->can('manage_orders') : true,
                    'manage_settings' => method_exists($model, 'can') ? $model->can('manage_settings') : true,
                ],
            ]);
        } catch (\Throwable $e) {
            return $this->sampleUser($user);
        }
    }

    private function sampleUsers(): Collection
    {
        return collect(range(1, 6))->map(fn(int $id) => $this->sampleUser($id));
    }

    private function sampleUser(int $id): Fluent
    {
        return $this->makeUserViewModel([
            'id' => $id,
            'name' => "Admin Demo $id",
            'email' => "admin$id@example.com",
            'phone' => '+221770000000',
            'role' => collect(['admin', 'manager', 'support'])->random(),
            'status' => collect(['active', 'invited', 'suspended'])->random(),
            'address' => 'Plateau, Dakar',
            'last_login_at' => now()->subDays($id),
            'mfa_enabled' => $id % 2 === 0,
            'permissions' => [
                'manage_catalog' => true,
                'manage_orders' => $id % 3 !== 0,
                'manage_settings' => $id % 2 === 0,
            ],
        ]);
    }

    private function makeUserViewModel(array $attributes): Fluent
    {
        return new class($attributes) extends Fluent {
            public function can($ability)
            {
                return $this->permissions[$ability] ?? false;
            }
        };
    }
}
