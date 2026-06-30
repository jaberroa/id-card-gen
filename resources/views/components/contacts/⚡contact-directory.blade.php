<?php

use App\Models\Contact;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.app')]
#[Title('Contactos')]
class extends Component
{
    use WithPagination;

    public string $q = '';

    public function updatedQ(): void
    {
        $this->resetPage('c-page');
    }

    #[Computed]
    public function contacts()
    {
        return Contact::query()
            ->with('organization')
            ->when($this->q !== '', function ($query) {
                $query->where(function ($q) {
                    $s = '%'.$this->q.'%';
                    $q->where('first_name', 'like', $s)
                        ->orWhere('last_name', 'like', $s)
                        ->orWhere('email', 'like', $s)
                        ->orWhere('employee_id', 'like', $s);
                });
            })
            ->latest()
            ->paginate(10, pageName: 'c-page');
    }
};
?>

<div class="mx-auto max-w-6xl space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Contactos</h1>
            <p class="mt-1 text-sm text-zinc-400">Personas vinculadas a credenciales y plantillas.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('contacts.import') }}" wire:navigate class="rounded-xl border border-zinc-600 px-4 py-2 text-sm font-medium text-zinc-200 hover:bg-zinc-800">Importar CSV</a>
            <a href="{{ route('contacts.create') }}" wire:navigate class="rounded-xl bg-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-400">Nuevo contacto</a>
        </div>
    </div>

    <div class="flex max-w-md">
        <input type="search" wire:model.live.debounce.300ms="q" placeholder="Buscar nombre, email, ID…" class="w-full rounded-xl border border-zinc-700 bg-zinc-900 px-4 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500" />
    </div>

    <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/40">
        <table class="min-w-full divide-y divide-zinc-800 text-left text-sm">
            <thead class="bg-zinc-900/80 text-xs uppercase tracking-wide text-zinc-500">
                <tr>
                    <th class="px-4 py-3">Nombre</th>
                    <th class="hidden px-4 py-3 lg:table-cell">Organización</th>
                    <th class="hidden px-4 py-3 md:table-cell">Plantilla</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                @forelse($this->contacts as $c)
                    <tr wire:key="c-{{ $c->id }}" class="text-zinc-300">
                        <td class="px-4 py-3">
                            <span class="font-medium text-white">{{ $c->full_name }}</span>
                            <div class="text-xs text-zinc-500">{{ $c->job_title ?? '—' }}</div>
                        </td>
                        <td class="hidden px-4 py-3 lg:table-cell">{{ $c->organization?->name ?? '—' }}</td>
                        <td class="hidden px-4 py-3 md:table-cell"><span class="rounded-full bg-zinc-800 px-2 py-0.5 text-xs">{{ $c->card_template }}</span></td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('studio.designer', ['contact' => $c->id]) }}" wire:navigate class="text-indigo-400 hover:underline">Estudio</a>
                            <a href="{{ route('contacts.edit', $c) }}" wire:navigate class="ml-3 text-zinc-400 hover:underline">Editar</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center text-zinc-500">Sin contactos. Crea uno o importa CSV.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="border-t border-zinc-800 px-4 py-3">
            {{ $this->contacts->links() }}
        </div>
    </div>
</div>
