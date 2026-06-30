<?php

use App\Military\MilitaryModuleRegistry;
use App\Models\Personal;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.app')]
class extends Component
{
    use WithPagination;

    public string $slug = '';

    public array $state = [];

    public ?int $editingId = null;

    public function mount(string $slug): void
    {
        MilitaryModuleRegistry::assertSlug($slug);
        $this->slug = $slug;
        $this->state = MilitaryModuleRegistry::blankState($slug);
    }

    #[Computed]
    public function rows()
    {
        return MilitaryModuleRegistry::paginate($this->slug);
    }

    #[Computed]
    public function personalOptions()
    {
        return Personal::query()->orderBy('apellido')->orderBy('nombre')->get();
    }

    public function cancelForm(): void
    {
        $this->editingId = null;
        $this->state = MilitaryModuleRegistry::blankState($this->slug);
        $this->resetValidation();
    }

    public function startCreate(): void
    {
        $this->cancelForm();
        $this->editingId = 0;
    }

    public function startEdit(int $id): void
    {
        $class = MilitaryModuleRegistry::modelClass($this->slug);
        $model = $class::query()->findOrFail($id);
        $this->editingId = $id;
        $this->state = MilitaryModuleRegistry::modelToState($this->slug, $model);
    }

    public function save(): void
    {
        $this->validate(MilitaryModuleRegistry::rules($this->slug));
        $data = MilitaryModuleRegistry::persistable($this->slug, $this->state);
        $class = MilitaryModuleRegistry::modelClass($this->slug);

        if ($this->editingId && $this->editingId > 0) {
            $class::query()->whereKey($this->editingId)->update($data);
        } else {
            $class::query()->create($data);
        }

        $this->cancelForm();
        $this->resetPage(MilitaryModuleRegistry::pageName($this->slug));
    }

    public function delete(int $id): void
    {
        $class = MilitaryModuleRegistry::modelClass($this->slug);
        $class::query()->whereKey($id)->delete();
        if ($this->editingId === $id) {
            $this->cancelForm();
        }
        $this->resetPage(MilitaryModuleRegistry::pageName($this->slug));
    }
};
?>

@php
    $moduleTitle = \App\Military\MilitaryModuleRegistry::title($slug);
    $columns = \App\Military\MilitaryModuleRegistry::listColumns($slug);
@endphp

<div class="mx-auto max-w-5xl space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-emerald-100">{{ $moduleTitle }}</h1>
            <p class="mt-1 text-sm text-zinc-400">Registros vinculados al personal militar.</p>
        </div>
        @if($editingId === null)
            <button type="button" wire:click="startCreate" class="rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-600">Nuevo registro</button>
        @endif
    </div>

    @if($editingId !== null)
        <form wire:submit="save" class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-6">
            <h2 class="text-lg font-semibold text-emerald-100">{{ $editingId > 0 ? 'Editar' : 'Nuevo' }} · {{ $moduleTitle }}</h2>
            @include('military.form-fields', ['slug' => $slug])
            <div class="mt-6 flex gap-2">
                <button type="submit" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-600">Guardar</button>
                <button type="button" wire:click="cancelForm" class="rounded-lg border border-zinc-600 px-4 py-2 text-sm text-zinc-300 hover:bg-zinc-800">Cancelar</button>
            </div>
        </form>
    @endif

    <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/40">
        <table class="min-w-full divide-y divide-zinc-800 text-left text-sm">
            <thead class="bg-zinc-900/80 text-xs uppercase tracking-wide text-emerald-600/90">
                <tr>
                    @foreach($columns as $col)
                        <th class="px-4 py-3">{{ $col['label'] }}</th>
                    @endforeach
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800 text-zinc-300">
                @forelse($this->rows as $row)
                    <tr wire:key="row-{{ $slug }}-{{ $row->id }}">
                        @foreach($columns as $col)
                            @php
                                $val = data_get($row, $col['key']);
                            @endphp
                            <td class="px-4 py-3">
                                @if($val instanceof \Carbon\CarbonInterface)
                                    {{ $val->format('d/m/Y') }}
                                @else
                                    {{ $val ?? '—' }}
                                @endif
                            </td>
                        @endforeach
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <button type="button" wire:click="startEdit({{ $row->id }})" class="text-emerald-400 hover:underline">Editar</button>
                            <button type="button" wire:click="delete({{ $row->id }})" wire:confirm="¿Eliminar este registro?" class="ml-3 text-red-400 hover:underline">Eliminar</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($columns) + 1 }}" class="px-4 py-8 text-center text-zinc-500">Sin registros.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="border-t border-zinc-800 px-4 py-3">{{ $this->rows->links() }}</div>
    </div>
</div>
