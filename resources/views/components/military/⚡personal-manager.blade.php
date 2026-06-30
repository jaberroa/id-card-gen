<?php

use App\Models\Personal;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.app')]
#[Title('Personal militar')]
class extends Component
{
    use WithPagination;

    public string $codigo = '';

    public string $apellido = '';

    public string $nombre = '';

    public string $grado = '';

    public string $unidad = '';

    public string $fecha_ingreso = '';

    public string $estado = 'activo';

    public ?int $editingId = null;

    public function cancelForm(): void
    {
        $this->editingId = null;
        $this->reset(['codigo', 'apellido', 'nombre', 'grado', 'unidad', 'fecha_ingreso', 'estado']);
        $this->estado = 'activo';
        $this->resetValidation();
    }

    public function startCreate(): void
    {
        $this->cancelForm();
        $this->editingId = 0;
    }

    public function startEdit(int $id): void
    {
        $p = Personal::findOrFail($id);
        $this->editingId = $id;
        $this->codigo = $p->codigo;
        $this->apellido = $p->apellido;
        $this->nombre = $p->nombre;
        $this->grado = (string) $p->grado;
        $this->unidad = (string) $p->unidad;
        $this->fecha_ingreso = $p->fecha_ingreso?->format('Y-m-d') ?? '';
        $this->estado = $p->estado;
    }

    public function save(): void
    {
        $rules = [
            'codigo' => ['required', 'string', 'max:64', Rule::unique('personal', 'codigo')->ignore($this->editingId > 0 ? $this->editingId : null)],
            'apellido' => ['required', 'string', 'max:120'],
            'nombre' => ['required', 'string', 'max:120'],
            'grado' => ['nullable', 'string', 'max:120'],
            'unidad' => ['nullable', 'string', 'max:160'],
            'fecha_ingreso' => ['nullable', 'date'],
            'estado' => ['required', 'in:activo,licencia,baja'],
        ];
        $this->validate($rules);

        $data = [
            'codigo' => $this->codigo,
            'apellido' => $this->apellido,
            'nombre' => $this->nombre,
            'grado' => $this->grado ?: null,
            'unidad' => $this->unidad ?: null,
            'fecha_ingreso' => $this->fecha_ingreso ?: null,
            'estado' => $this->estado,
        ];

        if ($this->editingId && $this->editingId > 0) {
            Personal::whereKey($this->editingId)->update($data);
        } else {
            Personal::create($data);
        }

        $this->cancelForm();
        $this->resetPage('per-page');
    }

    public function delete(int $id): void
    {
        Personal::whereKey($id)->delete();
        if ($this->editingId === $id) {
            $this->cancelForm();
        }
        $this->resetPage('per-page');
    }

    public function export(string $format)
    {
        $personals = Personal::query()->latest('id')->get();
        
        if ($format === 'csv') {
            $filename = "personal_militar.csv";
            $headers = ['Content-Type' => 'text/csv'];
            return response()->streamDownload(function() use ($personals) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['Legajo', 'Apellido', 'Nombre', 'Grado', 'Unidad', 'Estado', 'Fecha Ingreso']);
                foreach ($personals as $p) {
                    fputcsv($file, [
                        $p->codigo, $p->apellido, $p->nombre, $p->grado, $p->unidad, $p->estado, 
                        $p->fecha_ingreso ? $p->fecha_ingreso->format('Y-m-d') : ''
                    ]);
                }
                fclose($file);
            }, $filename, $headers);
        }

        if ($format === 'excel') {
            return \Maatwebsite\Excel\Facades\Excel::download(new class($personals) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings {
                private $personals;
                public function __construct($personals) { $this->personals = $personals; }
                public function collection() {
                    return $this->personals->map(fn($p) => [
                        'Legajo' => $p->codigo,
                        'Apellido' => $p->apellido,
                        'Nombre' => $p->nombre,
                        'Grado' => $p->grado,
                        'Unidad' => $p->unidad,
                        'Estado' => $p->estado,
                        'Fecha Ingreso' => $p->fecha_ingreso ? $p->fecha_ingreso->format('Y-m-d') : ''
                    ]);
                }
                public function headings(): array {
                    return ['Legajo', 'Apellido', 'Nombre', 'Grado', 'Unidad', 'Estado', 'Fecha Ingreso'];
                }
            }, 'personal_militar.xlsx');
        }

        if ($format === 'pdf') {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('components.military.pdf-export', ['personals' => $personals]);
            return response()->streamDownload(fn() => print($pdf->output()), "personal_militar.pdf");
        }
    }

    #[Computed]
    public function rows()
    {
        return Personal::query()->latest('id')->paginate(12, ['*'], 'per-page');
    }
};
?>

<div class="mx-auto max-w-5xl space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Personal militar</h1>
            <p class="mt-1 text-sm text-zinc-400">Legajos y datos base vinculados al resto de módulos.</p>
        </div>
        @if($editingId === null)
            <div class="flex flex-wrap items-center gap-3">
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" @click.away="open = false" type="button" class="flex items-center gap-2 rounded-xl border border-zinc-700 bg-zinc-800/80 px-4 py-2.5 text-sm font-semibold text-zinc-300 hover:bg-zinc-700 hover:text-white transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Exportar
                        <svg class="h-4 w-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" x-transition style="display: none;" class="absolute right-0 z-10 mt-2 w-48 rounded-xl border border-zinc-700 bg-zinc-800 py-1 shadow-lg">
                        <button wire:click="export('excel')" @click="open = false" class="flex w-full items-center gap-2 px-4 py-2 text-sm text-zinc-300 hover:bg-zinc-700 hover:text-white">
                            <svg class="h-4 w-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Exportar Excel
                        </button>
                        <button wire:click="export('csv')" @click="open = false" class="flex w-full items-center gap-2 px-4 py-2 text-sm text-zinc-300 hover:bg-zinc-700 hover:text-white">
                            <svg class="h-4 w-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Exportar CSV
                        </button>
                        <button wire:click="export('pdf')" @click="open = false" class="flex w-full items-center gap-2 px-4 py-2 text-sm text-zinc-300 hover:bg-zinc-700 hover:text-white">
                            <svg class="h-4 w-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            Exportar PDF
                        </button>
                    </div>
                </div>
                <button type="button" wire:click="startCreate" class="rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-600">Nuevo legajo</button>
            </div>
        @endif
    </div>

    @if($editingId !== null)
        <form wire:submit="save" class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-6">
            <h2 class="text-lg font-semibold text-emerald-100">{{ $editingId > 0 ? 'Editar' : 'Nuevo' }} personal</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-xs text-zinc-400">Código / legajo</label>
                    <input type="text" wire:model="codigo" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
                    @error('codigo') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-xs text-zinc-400">Estado</label>
                    <select wire:model="estado" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white">
                        <option value="activo">Activo</option>
                        <option value="licencia">En licencia</option>
                        <option value="baja">Baja</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs text-zinc-400">Apellido</label>
                    <input type="text" wire:model="apellido" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
                    @error('apellido') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-xs text-zinc-400">Nombre</label>
                    <input type="text" wire:model="nombre" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
                    @error('nombre') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-xs text-zinc-400">Grado</label>
                    <input type="text" wire:model="grado" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
                </div>
                <div>
                    <label class="text-xs text-zinc-400">Unidad</label>
                    <input type="text" wire:model="unidad" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
                </div>
                <div class="sm:col-span-2">
                    <label class="text-xs text-zinc-400">Fecha de ingreso</label>
                    <input type="date" wire:model="fecha_ingreso" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
                </div>
            </div>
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
                    <th class="px-4 py-3">Legajo</th>
                    <th class="px-4 py-3">Apellido y nombre</th>
                    <th class="hidden px-4 py-3 md:table-cell">Grado</th>
                    <th class="hidden px-4 py-3 lg:table-cell">Unidad</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800 text-zinc-300">
                @forelse($this->rows as $p)
                    <tr wire:key="p-{{ $p->id }}">
                        <td class="px-4 py-3 font-mono text-emerald-200/90">{{ $p->codigo }}</td>
                        <td class="px-4 py-3 font-medium text-white">{{ $p->apellido }}, {{ $p->nombre }}</td>
                        <td class="hidden px-4 py-3 md:table-cell">{{ $p->grado ?? '—' }}</td>
                        <td class="hidden px-4 py-3 lg:table-cell">{{ $p->unidad ?? '—' }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('military.personal.show', $p->id) }}" wire:navigate class="text-indigo-400 hover:underline">Ver</a>
                            <button type="button" wire:click="startEdit({{ $p->id }})" class="ml-3 text-emerald-400 hover:underline">Editar</button>
                            <button type="button" wire:click="delete({{ $p->id }})" wire:confirm="¿Eliminar este legajo y todos los registros vinculados?" class="ml-3 text-red-400 hover:underline">Eliminar</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-zinc-500">Sin personal. Cree el primer legajo.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="border-t border-zinc-800 px-4 py-3">{{ $this->rows->links() }}</div>
    </div>
</div>
