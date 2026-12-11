@props(['name'])

@error($name)

<span class="form-error"
      id="error-{{ $name }}"
      role="alert">

        {{ $message }}

    </span>

@enderror
