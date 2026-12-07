@props(['name', 'label', 'options'])

<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    <select
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->class(['form-select', 'is-invalid' => $errors->has($name)]) }}
    >
        <option value="" disabled @selected(old($name) === null)>Выберите...</option>
        @foreach ($options as $value => $text)
            <option value="{{ $value }}" @selected((string) old($name) === (string) $value)>{{ $text }}</option>
        @endforeach
    </select>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
