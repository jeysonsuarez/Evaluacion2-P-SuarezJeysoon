<nav style="margin-bottom: 20px;">
    <a href="{{ route('zonas.create') }}">
        + Registrar Zona
    </a>
    <a href="{{ route('propiedades.create') }}">
        + Registrar Propiedad 
    </a>
</nav>

<hr>
<h1>Lista de Propiedades</h1>
<hr>

<table>
    <thead>
        <tr>
            <th>Direccion</th>
            <th>Alquiler</th>
            <th>Habitaciones</th>
            <th>Zona</th>
        </tr>
    </thead>
    <tbody>
        @foreach($propiedade as $propiedad)
        <tr>
            <td>{{ $propiedad->direccion }}</td>
            <td>{{ $propiedad->precio_alquiler }}</td>
            <td>{{ $propiedad->habitaciones }}</td>
            <td>{{ $propiedad->zona->nombre }}</td>
        </tr>
        @endforeach
    </tbody>
</table>