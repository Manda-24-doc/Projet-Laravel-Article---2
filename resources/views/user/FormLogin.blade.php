<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <title>Article</title>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h1 class="mb-4 text-center text-success fs-3">Connexion des Utilisateurs</h1>
        <div class="card">
            <div class="p-4">
                <div class="">
                    <div id="messageConnexion" class="d-flex align-items-center justify-content-center"></div>
                    <form id="formConnexion" method="POST">
                        <div class="form-group mt-3 mb-3">
                            <input class="form-control" type="email" name="email" placeholder="email" >
                        </div>

                        <div class="form-group mt-3 mb-3">
                            <input type="password" class="form-control" name="password" placeholder="Mot de passe">
                        </div>

                        <div class="d-flex justify-content-between">
                            <div class="mt-3 mb-3">
                                <input type="submit" class="btn btn-success" name="connexion" value="Connexion">
                            </div>
                            <div class="mt-3 mb-3">
                                <a href="{{ route('user.FormCreate')}}" class="btn btn-success" name="creer">Créer</a>
                            </div>
                        </div>

                    </form>
                    <div id="messageConnexion" class="mt-2"></div>
                </div>
            </div>
        </div>

    </div>
    <script src="{{ asset('js/bootstrap.bundle.js') }}"></script>
    <script src="{{ asset('JavaScript/User.authentification.js') }}"></script>
</body>
</html>