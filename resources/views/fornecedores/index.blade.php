<h1>Fornecedores</h1>

<a href="{{ route('fornecedores.create') }}">Novo</a>

<ul>
@foreach($fornecedores as $f)
    <li>
        {{ $f->nome }} - {{ $f->email }}

        <a href="{{ route('fornecedores.edit', $f->id) }}">Editar</a>

        <form action="{{ route('fornecedores.destroy', $f->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Excluir</button>
        </form>
    </li>
@endforeach
</ul>