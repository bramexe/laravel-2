<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AccessCrudController extends Controller
{
    private function model(string $type): string
    {
        return match ($type) {
            'permissions' => Permission::class,
            'roles' => Role::class,
            default => abort(404),
        };
    }

    private function table(string $type): string
    {
        return $type === 'permissions' ? 'permissions' : 'roles';
    }

    public function index(string $type): View
    {
        $model = $this->model($type);

        return view('beheer.catalog.index', [
            'type' => $type,
            'items' => $model::where('guard_name', 'web')->latest()->paginate(4),
        ]);
    }

    public function create(string $type): View
    {
        $this->model($type);

        return view('beheer.catalog.create', compact('type'));
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $model = $this->model($type);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique($this->table($type), 'name')->where(fn ($query) => $query->where('guard_name', 'web'))],
        ]);

        $model::create(['name' => $data['name'], 'guard_name' => 'web']);

        return redirect()->route('beheer.access.index', $type)->withSuccess('Opgeslagen.');
    }

    public function show(string $type, int $id): View
    {
        $model = $this->model($type);

        return view('beheer.catalog.show', ['type' => $type, 'item' => $model::where('guard_name', 'web')->findOrFail($id)]);
    }

    public function edit(string $type, int $id): View
    {
        $model = $this->model($type);

        return view('beheer.catalog.edit', ['type' => $type, 'item' => $model::where('guard_name', 'web')->findOrFail($id)]);
    }

    public function update(Request $request, string $type, int $id): RedirectResponse
    {
        $model = $this->model($type);
        $item = $model::where('guard_name', 'web')->findOrFail($id);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique($this->table($type), 'name')->where(fn ($query) => $query->where('guard_name', 'web'))->ignore($id)],
        ]);

        $item->update(['name' => $data['name']]);

        return redirect()->route('beheer.access.index', $type)->withSuccess('Bijgewerkt.');
    }

    public function destroy(string $type, int $id): RedirectResponse
    {
        $model = $this->model($type);
        $model::where('guard_name', 'web')->findOrFail($id)->delete();

        return redirect()->route('beheer.access.index', $type)->withSuccess('Verwijderd.');
    }
}
