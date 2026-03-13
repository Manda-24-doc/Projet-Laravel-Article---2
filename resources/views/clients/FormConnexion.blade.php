<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <title>Connexion</title>
</head>
<body class="bg-light">
    <div class="container mt-5">        
        <h1 class="mb-4 text-center text-primary fs-3">Connexion des Utilisateurs</h1>
        <div class="card">
            <div class="p-4">
                <div class="">
                    <div id="messageConnexion" class="d-flex align-items-center justify-content-center"></div>
                    <form id="formConnexionClient">                        
                        <div class="form-group mt-3 mb-3">
                            <input class="form-control" type="email" name="email" placeholder="email" required>
                            <div class="mt-1 text-danger small" id="erreurEmail"></div>
                        </div>
                        <div class="form-group mt-3 mb-3">
                            <input type="password" class="form-control" name="password" placeholder="Mot de passe" required>
                            <div class="mt-1 text-danger small" id="erreurMotDePasse"></div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <div class="mt-3 mb-3">
                                <input type="submit" class="btn btn-primary" name="connexion" value="Connexion">
                            </div>
                            <div class="mt-3 mb-3">
                                <a href="{{ route('client.FormCreerClient')}}" class="btn btn-primary" name="creer">Créer un compte</a>
                            </div>
                        </div>
                    </form>                    
                </div>
            </div>
        </div>

    </div>

    <script src="{{ asset('js/bootstrap.bundle.js') }}"></script>
    <script src="{{ asset('JavaScript/Client.authentification.js') }}"></script>
</body>
</html>