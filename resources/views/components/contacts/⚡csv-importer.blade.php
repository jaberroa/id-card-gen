<?php

use App\Models\Contact;
use App\Models\Organization;
use App\Support\CardTemplates;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Layout('layouts.app')]
#[Title('Importar CSV')]
class extends Component
{
    use WithFileUploads;

    public $csv;

    public int $imported = 0;

    public array $errors = [];

    public function import(): void
    {
        $this->reset(['imported', 'errors']);
        $this->validate([
            'csv' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $path = $this->csv->getRealPath();
        if (! $path || ! is_readable($path)) {
            $this->errors[] = 'No se pudo leer el archivo.';

            return;
        }

        $handle = fopen($path, 'r');
        if (! $handle) {
            $this->errors[] = 'No se pudo abrir el CSV.';

            return;
        }

        $header = fgetcsv($handle);
        if (! $header) {
            fclose($handle);
            $this->errors[] = 'CSV vacío.';

            return;
        }

        $map = [];
        foreach ($header as $i => $col) {
            $key = strtolower(trim((string) $col));
            $map[$key] = $i;
        }

        $required = ['first_name', 'last_name'];
        foreach ($required as $r) {
            if (! array_key_exists($r, $map)) {
                fclose($handle);
                $this->errors[] = "Falta la columna obligatoria: {$r}";

                return;
            }
        }

        $rowNum = 1;
        while (($row = fgetcsv($handle)) !== false) {
            $rowNum++;
            if (count(array_filter($row, fn ($v) => $v !== null && $v !== '')) === 0) {
                continue;
            }

            $first = trim((string) ($row[$map['first_name']] ?? ''));
            $last = trim((string) ($row[$map['last_name']] ?? ''));
            if ($first === '' && $last === '') {
                continue;
            }

            $orgId = null;
            if (isset($map['organization'])) {
                $orgName = trim((string) ($row[$map['organization']] ?? ''));
                if ($orgName !== '') {
                    $org = Organization::firstOrCreate(['name' => $orgName], ['name' => $orgName]);
                    $orgId = $org->id;
                }
            }

            $template = CardTemplates::defaultId();
            if (isset($map['card_template'])) {
                $t = trim((string) ($row[$map['card_template']] ?? ''));
                if (in_array($t, CardTemplates::ids(), true)) {
                    $template = $t;
                }
            }

            Contact::create([
                'organization_id' => $orgId,
                'first_name' => $first,
                'last_name' => $last,
                'job_title' => isset($map['job_title']) ? trim((string) ($row[$map['job_title']] ?? '')) ?: null : null,
                'department' => isset($map['department']) ? trim((string) ($row[$map['department']] ?? '')) ?: null : null,
                'employee_id' => isset($map['employee_id']) ? trim((string) ($row[$map['employee_id']] ?? '')) ?: null : null,
                'email' => isset($map['email']) ? trim((string) ($row[$map['email']] ?? '')) ?: null : null,
                'phone' => isset($map['phone']) ? trim((string) ($row[$map['phone']] ?? '')) ?: null : null,
                'card_template' => $template,
            ]);
            $this->imported++;
        }

        fclose($handle);
        $this->reset('csv');
        session()->flash('csv_ok', "Se importaron {$this->imported} filas.");
    }
};
?>

<div class="mx-auto max-w-2xl space-y-6">
    <div>
        <a href="{{ route('contacts.index') }}" wire:navigate class="text-sm text-indigo-400 hover:underline">← Contactos</a>
        <h1 class="mt-2 text-2xl font-bold text-white">Importar CSV</h1>
        <p class="mt-1 text-sm text-zinc-400">Columnas soportadas: <code class="rounded bg-zinc-800 px-1">first_name</code>, <code class="rounded bg-zinc-800 px-1">last_name</code> (obligatorias), <code class="rounded bg-zinc-800 px-1">job_title</code>, <code class="rounded bg-zinc-800 px-1">department</code>, <code class="rounded bg-zinc-800 px-1">employee_id</code>, <code class="rounded bg-zinc-800 px-1">email</code>, <code class="rounded bg-zinc-800 px-1">phone</code>, <code class="rounded bg-zinc-800 px-1">organization</code>, <code class="rounded bg-zinc-800 px-1">card_template</code>.</p>
    </div>

    @if (session('csv_ok'))
        <div class="rounded-xl border border-emerald-500/40 bg-emerald-950/40 px-4 py-3 text-sm text-emerald-100">{{ session('csv_ok') }}</div>
    @endif

    @if(count($errors))
        <ul class="list-inside list-disc rounded-xl border border-red-500/40 bg-red-950/40 px-4 py-3 text-sm text-red-200">
            @foreach($errors as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    @endif

    <form wire:submit="import" class="rounded-2xl border border-zinc-800 bg-zinc-900/50 p-6 space-y-4">
        <div>
            <label class="text-xs font-medium text-zinc-400">Archivo .csv</label>
            <input type="file" wire:model="csv" accept=".csv,.txt,text/csv" class="mt-1 block w-full text-sm text-zinc-400 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-white" />
            <div wire:loading wire:target="csv" class="mt-1 text-xs text-zinc-500">Leyendo…</div>
            @error('csv') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="rounded-lg bg-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-400">Importar</button>
    </form>
</div>
