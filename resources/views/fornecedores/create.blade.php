<h1>Novo Fornecedor</h1>

<form action="{{ route('fornecedores.store') }}" method="POST">
    @csrf

    Nome: <input type="text" name="nome"><br>
    Email: <input type="email" name="email"><br>
    Telefone: <input type="text" name="telefone"><br>

    <button type="submit">Salvar</button>
</form>