<a href="{{ route('propiedades.index') }}">← Volver a la Lista</a>
<h1>Registrar Nueva Propiedad</h1>

<form action="{{ route('propiedades.store') }}" method="POST">
    @csrf <div>
        <label>Direccion de la Propiedad:</label><br>
        <input type="text" name="direccion" value="{{ old('direccion') }}"> 
        @error('direccion') <small style="color:red">{{ $message }}</small> @enderror
    </div>

    <br>

    <div>
        <label>Precio del Alquiler:</label><br>
        <input type="text" name="precio_alquiler" value="{{ old('precio_alquiler') }}">
        @error('precio_alquiler') <small style="color:red">{{ $message }}</small> @enderror
    </div>

    <div>
        <label>Habitaciones:</label><br>
        <input type="text" name="habitaciones" value="{{ old('habitaciones') }}">
        @error('habitaciones') <small style="color:red">{{ $message }}</small> @enderror
    </div>

    <br>

    <div>
        <label>Zona:</label><br>
        <select name="zona_id">
            <option value="" selected disabled>Seleccione una Zona</option>
            @foreach($zonas as $zona)
                <option value="{{ $zona->id }}" {{ old('zona_id') == $zona->id ? 'selected' : '' }}>{{ $zona->nombre }}

                </option>
            @endforeach
        </select>
        @error('zona_id') <small style="color:red">{{ $message }}</small> @enderror
    </div>

    <br>

    <button type="submit">Guardar</button>
</form>