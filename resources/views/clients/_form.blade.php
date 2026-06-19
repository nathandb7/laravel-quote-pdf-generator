@csrf
@isset($method) @method($method) @endisset

<div class="form-grid">
    <label>Nombre <input name="name" value="{{ old('name', $client->name) }}" required></label>
    <label>Empresa <input name="company_name" value="{{ old('company_name', $client->company_name) }}"></label>
    <label>Email <input type="email" name="email" value="{{ old('email', $client->email) }}"></label>
    <label>Telefono <input name="phone" value="{{ old('phone', $client->phone) }}"></label>
    <label>Tax ID / RUT <input name="tax_id" value="{{ old('tax_id', $client->tax_id) }}"></label>
    <label>Ciudad <input name="city" value="{{ old('city', $client->city) }}"></label>
    <label class="span-2">Direccion <input name="address" value="{{ old('address', $client->address) }}"></label>
    <label class="span-2">Notas <textarea name="notes">{{ old('notes', $client->notes) }}</textarea></label>
</div>

@if ($errors->any())
    <div class="errors">{{ implode(' ', $errors->all()) }}</div>
@endif

<div class="actions">
    <button class="btn btn-primary">Guardar cliente</button>
    <a class="btn btn-secondary" href="{{ route('clients.index') }}">Cancelar</a>
</div>
