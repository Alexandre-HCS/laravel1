<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Aula de Laravel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #ff3636ff, #f28910ff, #fdf90dff);
            background-size: 400% 400%;
            animation: MoverGradiente 10s ease infinite;
            font-family: 'Instrument Sans', sans-serif;
        }

        @keyframes MoverGradiente {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        h1, p {
            color: white;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.3);
            animation: fadeInDown 1s ease-out;
        }

        p{
            background: linear-gradient(135deg, #cbfff9ff, #0056b3ff, #010b93ff);
            color: #000000ff;
            background-size: 400% 400%;
        animation: MoverGradiente 10s ease infinite;
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .btn-animated {
        background: white;
        font-weight: bold;
        border: none;
        padding: 12px 25px;
        border-radius: 25px;
        box-shadow: 0px 4px 15px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .btn-animated span {
        background: linear-gradient(135deg, #ff3636ff, #f28910ff, #fdf90dff);
        background-size: 400% 400%;
        animation: MoverGradiente 10s ease infinite;
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }   


        .btn-animated:hover {
            transform: scale(1.08);
            box-shadow: 0px 6px 20px rgba(0,0,0,0.3);
            background: #f8f9fa;
        }
    </style>
</head>
<body class="text-center">
    <div class="d-flex justify-content-center align-items-center vh-100 flex-column">
        <h1 class="display-3 mb-1">Primeiro site com Laravel</h1>
        <p class="display-6 mb-5">Aprendendo a criar aplicações web com um framework para php</p>
        <a href="{{ route('users.create') }}" class="btn btn-animated"><span>Cadastrar</span></a>
    </div>
</body>
</html>
