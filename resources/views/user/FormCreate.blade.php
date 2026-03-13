<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <title>Article</title>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h1 class="mb-4 text-center text-success fs-3">Création des Utilisateurs</h1>
        <div class="card">
            <div class="p-4">
                <div class="">

                    <form action=" {{ route('user.CreateUser') }} " method="POST">
                        @csrf

                        <div class="form-group mt-3 mb-3">
                            <input class="form-control" type="text" name="name" placeholder="Nom" required>
                        </div>

                        <div class="form-group mt-3 mb-3">
                            <input class="form-control" type="email" name="email" placeholder="email" required>
                        </div>

                        <div class="form-group mt-3 mb-3">
                            <input type="password" class="form-control" name="password" placeholder="Mot de passe" required>
                        </div>

                        <div class="form-group mt-3 mb-3">
                            <input type="password" class="form-control" name="password_confirmation" placeholder="Mot de passe de confirmation" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <div class="mt-3 mb-3">
                                <input type="submit" class="btn btn-success" name="creer" value="Créer">
                            </div>

                            <div class="mt-3 mb-3">
                                <a href="{{ route('user.FormLogin') }}" class="btn btn-success" name="connexion">Connexion</a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    </div>

    <script src="{{ asset('js/bootstrap.bundle.js') }}"></script>
</body>
</html>