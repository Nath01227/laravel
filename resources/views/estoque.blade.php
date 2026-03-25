<!-- <table border="1">
    <tr>
        <th>Id</th>
        <th>Nome</th>
        <th>Preço</th>
        <th>Ações</th>
    </tr>
    @foreach ($produtos as $produto)
    <tr>
        <td>{{ $produto['id'] }}</td>
        <td>{{ $produto['nome'] }}</td>
        <td>{{ $produto['preco'] }}</td>
        <td>
            <button>remover</button>
            <button>editar</button>
        </td>
    </tr>
    @endforeach
</table> -->
<style>
    table {
        width: 100%;
        border-collapse: collapse;
        font-family: Arial, sans-serif;
        background-color: #fff0f6;
        border-radius: 10px;
        overflow: hidden;
    }

    th {
        background-color: #ff69b4;
        color: white;
        padding: 12px;
        text-transform: uppercase;
    }

    td {
        padding: 10px;
        text-align: center;
    }

    tr:nth-child(even) {
        background-color: #ffe4ec;
    }

    tr:hover {
        background-color: #ffb6c1;
        transition: 0.3s;
    }

    table, th, td {
        border: 1px solid #ffc0cb;
    }

    button {
        padding: 6px 10px;
        border: none;
        border-radius: 6px;
        color: white;
        cursor: pointer;
        margin: 2px;
        transition: 0.3s;
    }

    button:first-child {
        background-color: #ff4d6d; /* remover */
    }

    button:first-child:hover {
        background-color: #d6336c;
    }

    button:last-child {
        background-color: #ff85a2; /* editar */
    }

    button:last-child:hover {
        background-color: #e64980;
    }
</style>

<table>
    <tr>
        <th>Id</th>
        <th>Nome</th>
        <th>Preço</th>
        <th>Ações</th>
    </tr>

    @foreach ($produtos as $produto)
    <tr>
        <td>{{ $produto['id'] }}</td>
        <td>{{ $produto['nome'] }}</td>
        <td>R$ {{ $produto['preco'] }}</td>
        <td>
            <button>Remover</button>
            <button>Editar</button>
        </td>
    </tr>
    @endforeach
</table>

