<h1>Editar Fornecedor</h1>

<form action="{{ route('fornecedores.update', $fornecedor->id) }}" method="POST">
    @csrf
    @method('PUT')

    Nome: <input type="text" name="nome" value="{{ $fornecedor->nome }}"><br>
    Email: <input type="email" name="email" value="{{ $fornecedor->email }}"><br>
    Telefone: <input type="text" name="telefone" value="{{ $fornecedor->telefone }}"><br>

    <button type="submit">Atualizar</button>
</form>