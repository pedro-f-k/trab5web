<h1>Detalhes</h1>

<p>Nome: {{ $fornecedor->nome }}</p>
<p>Email: {{ $fornecedor->email }}</p>
<p>Telefone: {{ $fornecedor->telefone }}</p>

<a href="{{ route('fornecedores.index') }}">Voltar</a>