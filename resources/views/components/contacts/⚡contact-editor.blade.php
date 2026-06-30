<?php

use App\Models\Contact;
use App\Models\Organization;
use App\Support\CardTemplates;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Layout('layouts.app')]
#[Title('Contacto')]
class extends Component
{
    use WithFileUploads;

    public ?int $contactId = null;

    public ?int $organization_id = null;

    public string $first_name = '';

    public string $last_name = '';

    public string $job_title = '';

    public string $department = '';

    public string $employee_id = '';

    public string $email = '';

    public string $phone = '';

    public string $card_template = '';

    public string $notes = '';

    public $photo;

    public function mount(?Contact $contact = null): void
    {
        $this->card_template = CardTemplates::defaultId();
        if ($contact) {
            $this->contactId = $contact->id;
            $this->organization_id = $contact->organization_id;
            $this->first_name = $contact->first_name;
            $this->last_name = $contact->last_name;
            $this->job_title = (string) $contact->job_title;
            $this->department = (string) $contact->department;
            $this->employee_id = (string) $contact->employee_id;
            $this->email = (string) $contact->email;
            $this->phone = (string) $contact->phone;
            $this->card_template = $contact->card_template;
            $this->notes = (string) $contact->notes;
        }
    }

    #[Computed]
    public function organizations()
    {
        return Organization::query()->orderBy('name')->get();
    }

    public function save(): void
    {
        $this->validate([
            'organization_id' => ['nullable', 'exists:organizations,id'],
            'first_name' => ['required', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'job_title' => ['nullable', 'string', 'max:160'],
            'department' => ['nullable', 'string', 'max:160'],
            'employee_id' => ['nullable', 'string', 'max:64'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:64'],
            'card_template' => ['required', 'in:'.implode(',', CardTemplates::ids())],
            'notes' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $data = [
            'organization_id' => $this->organization_id ?: null,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'job_title' => $this->job_title ?: null,
            'department' => $this->department ?: null,
            'employee_id' => $this->employee_id ?: null,
            'email' => $this->email ?: null,
            'phone' => $this->phone ?: null,
            'card_template' => $this->card_template,
            'notes' => $this->notes ?: null,
        ];

        if ($this->photo) {
            $path = $this->photo->store('contact-photos', 'public');
            $data['photo_path'] = $path;
        }

        if ($this->contactId) {
            $contact = Contact::findOrFail($this->contactId);
            if (($this->photo ?? null) && $contact->photo_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($contact->photo_path);
            }
            $contact->update($data);
            session()->flash('status', 'Contacto actualizado.');
        } else {
            Contact::create($data);
            session()->flash('status', 'Contacto creado.');
        }

        $this->redirectRoute('contacts.index', navigate: true);
    }
};
?>

<div class="mx-auto max-w-3xl space-y-6">
    <div>
        <a href="{{ route('contacts.index') }}" wire:navigate class="text-sm text-indigo-400 hover:underline">← Volver al directorio</a>
        <h1 class="mt-2 text-2xl font-bold text-white">{{ $contactId ? 'Editar contacto' : 'Nuevo contacto' }}</h1>
    </div>

    @if (session('status'))
        <div class="rounded-xl border border-emerald-500/40 bg-emerald-950/40 px-4 py-3 text-sm text-emerald-200">{{ session('status') }}</div>
    @endif

    <form wire:submit="save" class="space-y-6 rounded-2xl border border-zinc-800 bg-zinc-900/50 p-6">
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="text-xs font-medium text-zinc-400">Organización</label>
                <select wire:model="organization_id" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white">
                    <option value="">— Sin organización —</option>
                    @foreach($this->organizations as $o)
                        <option value="{{ $o->id }}">{{ $o->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-xs font-medium text-zinc-400">Nombre</label>
                <input type="text" wire:model="first_name" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
                @error('first_name') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-xs font-medium text-zinc-400">Apellidos</label>
                <input type="text" wire:model="last_name" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
                @error('last_name') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-xs font-medium text-zinc-400">Puesto</label>
                <input type="text" wire:model="job_title" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
            </div>
            <div>
                <label class="text-xs font-medium text-zinc-400">Departamento</label>
                <input type="text" wire:model="department" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
            </div>
            <div>
                <label class="text-xs font-medium text-zinc-400">ID empleado</label>
                <input type="text" wire:model="employee_id" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
            </div>
            <div>
                <label class="text-xs font-medium text-zinc-400">Plantilla de tarjeta</label>
                <select wire:model="card_template" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white">
                    @foreach(\App\Support\CardTemplates::definitions() as $tpl)
                        <option value="{{ $tpl['id'] }}">{{ $tpl['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-xs font-medium text-zinc-400">Email</label>
                <input type="email" wire:model="email" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
            </div>
            <div>
                <label class="text-xs font-medium text-zinc-400">Teléfono</label>
                <input type="text" wire:model="phone" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white" />
            </div>
            <div class="sm:col-span-2">
                <label class="text-xs font-medium text-zinc-400">Foto (opcional)</label>
                <input type="file" wire:model="photo" accept="image/*" class="mt-1 block w-full text-sm text-zinc-400 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-white" />
                <div wire:loading wire:target="photo" class="mt-1 text-xs text-zinc-500">Subiendo…</div>
                @error('photo') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-2">
                <label class="text-xs font-medium text-zinc-400">Notas</label>
                <textarea wire:model="notes" rows="3" class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white"></textarea>
            </div>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="rounded-lg bg-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-400">Guardar</button>
            <a href="{{ route('contacts.index') }}" wire:navigate class="rounded-lg border border-zinc-600 px-5 py-2.5 text-sm text-zinc-300 hover:bg-zinc-800">Cancelar</a>
        </div>
    </form>
</div>
