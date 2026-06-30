<?php

use App\Models\Organization;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.app')]
#[Title('Organizaciones')]
class extends Component
{
    use WithPagination;

    #[Computed]
    public function organizations()
    {
        return Organization::query()->latest()->paginate(8, pageName: 'org-page');
    }

    public string $name = '';

    public string $tagline = '';

    public string $website = '';

    public string $phone = '';

    public string $address_line = '';

    public ?int $editingId = null;

    public function cancelForm(): void
    {
        $this->editingId = null;
        $this->reset(['name', 'tagline', 'website', 'phone', 'address_line']);
        $this->resetValidation();
    }

    public function startCreate(): void
    {
        $this->cancelForm();
        $this->editingId = 0;
    }

    public function startEdit(int $id): void
    {
        $org = Organization::findOrFail($id);
        $this->editingId = $id;
        $this->name = $org->name;
        $this->tagline = (string) $org->tagline;
        $this->website = (string) $org->website;
        $this->phone = (string) $org->phone;
        $this->address_line = (string) $org->address_line;
    }

    public function save(): void
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:64'],
            'address_line' => ['nullable', 'string', 'max:255'],
        ];
        $this->validate($rules);

        if ($this->editingId && $this->editingId > 0) {
            Organization::whereKey($this->editingId)->update([
                'name' => $this->name,
                'tagline' => $this->tagline ?: null,
                'website' => $this->website ?: null,
                'phone' => $this->phone ?: null,
                'address_line' => $this->address_line ?: null,
            ]);
        } else {
            Organization::create([
                'name' => $this->name,
                'tagline' => $this->tagline ?: null,
                'website' => $this->website ?: null,
                'phone' => $this->phone ?: null,
                'address_line' => $this->address_line ?: null,
            ]);
        }

        $this->cancelForm();
        $this->resetPage('org-page');
    }

    public function delete(int $id): void
    {
        Organization::whereKey($id)->delete();
        if ($this->editingId === $id) {
            $this->cancelForm();
        }
        $this->resetPage('org-page');
    }
};
?>

<div class="mx-auto max-w-5xl space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Organizaciones</h1>
            <p class="mt-1 text-sm text-zinc-400">Empresas o sedes asociadas a las credenciales.</p>
        </div>
        @if($editingId === null)
            <button type="button" wire:click="startCreate" class="inline-flex justify-center rounded-xl bg-indigo-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-400">Nueva organización</button>
        @endif
    </div>

    @if($editingId !== null)
        <form wire:submit="save" class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-6 shadow-xl">
            <h2 class="text-lg font-semibold text-white">{{ $editingId > 0 ? 'Editar' : 'Nueva' }} organización</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-zinc-400">Nombre</label>
                    <input type="text" wire:model="name" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white placeholder-zinc-600 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500" />
                    @error('name') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-400">Eslogan</label>
                    <input type="text" wire:model="tagline" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-400">Sitio web</label>
                    <input type="text" wire:model="website" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-400">Teléfono</label>
                    <input type="text" wire:model="phone" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-400">Dirección</label>
                    <input type="text" wire:model="address_line" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
                </div>
            </div>
            <div class="mt-6 flex gap-2">
                <button type="submit" class="rounded-lg bg-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-400">Guardar</button>
                <button type="button" wire:click="cancelForm" class="rounded-lg border border-zinc-600 px-4 py-2 text-sm text-zinc-300 hover:bg-zinc-800">Cancelar</button>
            </div>
        </form>
    @endif

    <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/40">
        <table class="min-w-full divide-y divide-zinc-800 text-left text-sm">
            <thead class="bg-zinc-900/80 text-xs uppercase tracking-wide text-zinc-500">
                <tr>
                    <th class="px-4 py-3">Nombre</th>
                    <th class="hidden px-4 py-3 md:table-cell">Teléfono</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800 text-zinc-300">
                @forelse($this->organizations as $org)
                    <tr wire:key="org-{{ $org->id }}">
                        <td class="px-4 py-3 font-medium text-white">{{ $org->name }}</td>
                        <td class="hidden px-4 py-3 md:table-cell">{{ $org->phone ?? '—' }}</td>
                        <td class="px-4 py-3 text-right">
                            <button type="button" wire:click="startEdit({{ $org->id }})" class="text-indigo-400 hover:underline">Editar</button>
                            <button type="button" wire:click="delete({{ $org->id }})" wire:confirm="¿Eliminar esta organización?" class="ml-3 text-red-400 hover:underline">Eliminar</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-zinc-500">No hay organizaciones. Crea la primera.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="border-t border-zinc-800 px-4 py-3">
            {{ $this->organizations->links() }}
        </div>
    </div>
</div>
