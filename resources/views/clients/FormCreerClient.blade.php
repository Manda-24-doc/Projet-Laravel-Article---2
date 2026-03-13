<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css')}}">
    <title>Connexion</title>
</head>

<body class="bg-light">
    <div class="container mt-5">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('Error'))
            <div class="alert alert-success">{{ session('Error') }}</div>
        @endif
        
        <h1 class="mb-4 text-center text-primary fs-3">Créer un compte Utilisateurs</h1>
        <div class="card">
            <div class="p-4">
                <div class="">

                    <form action=" {{ route('client.CreerClient') }} " method="POST">
                        @csrf

                        <div class="form-group mt-3 mb-3">
                            <input class="form-control" type="text" name="pseudo" placeholder="pseudo" required>
                        </div>

                        <div class="form-group mt-3 mb-3">
                            <input class="form-control" type="email" name="email" placeholder="email" required>
                        </div>

                        <div class="form-group mt-3 mb-3">
                            <input type="password" class="form-control" name="mot_de_passe" placeholder="Mot de passe" required>
                        </div>

                        <div class="form-group mt-3 mb-3">
                            <input type="password" class="form-control" name="mot_de_passe_confirmation" placeholder="Mot de passe de confirmation" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <div class="mt-3 mb-3">
                                <input type="submit" class="btn btn-primary" name="creer" value="Créer un compte">
                            </div>
                            <div class="mt-3 mb-3">
                                <a href="{{ route('client.Formconnexion') }}" class="btn btn-primary" name="connexion">Connexion</a>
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