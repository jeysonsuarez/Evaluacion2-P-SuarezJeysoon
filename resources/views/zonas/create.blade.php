<a href="{{ route('propiedades.index') }}">Volver a la Lista</a>

<h2>Registrar Propiedad</h2>
<form action="{{ route('zonas.store') }}" method="POST">
    @csrf
    <label>Nombre de la Zona</label>
    <input type="text" name="nombre" required>
    
    <button type="submit">Guardar</button>
</form>