<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuários</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #198754; /* Verde Bootstrap */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
            padding: 24px;
            animation: fadeInUp 0.5s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        table {
            border-radius: 12px;
            overflow: hidden;
        }

        .table-dark {
            background-color: #145c32 !important; /* Verde mais escuro */
        }

        .btn-vago {
            background-color: #00ffd0ff;
            color: black;
            border-radius: 10px;
            font-weight: bold;
            transition: 1s;
        }

        .btn-vago:hover {
            background-color: #004a43ff;
            color: white;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-edit {
            background-color: #ffbf00ff;
            color: black;
            border-radius: 8px;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-edit:hover {
            background-color: #ac8100ff;
            color: white;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-delete {
            background-color: #ff2a2aff;
            color: black;
            border-radius: 8px;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-delete:hover {
            background-color: #ac0000ff;
            color: white;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center min-vh-100">

    <div class="container">
        <div class="card">
            <h1 class="mb-4 text-center text-success">Lista de Usuários</h1>

            <div class="text-end mb-3">
                <a href="{{ route('users.create') }}" class="btn btn-vago">+ Novo Usuário</a>
            </div>

            @if($users->count())
                <div class="table-responsive">
                    <table class="table table-striped table-hover shadow-sm mb-0">
                        <thead class="table-dark text-white">
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>E-mail</th>
                                <th>Criado em</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-edit btn-sm">Editar</a>
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja deletar este usuário?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-delete btn-sm">Excluir</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-warning text-center mb-0">Nenhum usuário encontrado.</div>
            @endif
        </div>
    </div>

</body>
</html>
