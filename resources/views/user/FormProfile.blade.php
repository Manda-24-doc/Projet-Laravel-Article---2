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
        @if (session('bioSuccess'))
            <div class="alert alert-success">
                {{ session('bioSuccess') }}
            </div>
        @endif

        @if (session('SuccessUpdateProfile'))
            <div class="alert alert-success">
                {{ session('SuccessUpdateProfile') }}
            </div>
        @endif

        <h1 class="mb-4 text-center text-primary fs-3">Profile des Utilisateurs</h1>
        <div class="card">
            <div class="p-4">
                <div class="">

                    @if (!$profile)

                        <form action="{{ route('user.CreateProfile') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group mt-3 mb-3">
                                <input class="form-control" type="text" name="bio" placeholder="Votre Biographie" required>
                            </div>

                            <div class="form-group mt-3 mb-3">
                                <input type="text" class="form-control" name="phone" placeholder="Téléphone" required>
                            </div>

                            <div class="form-group mt-3">
                                <input type="file" name="photo">
                            </div>

                            <div class="d-flex justify-content-between">
                                <div class="mt-3 mb-3">
                                    <input type="submit" class="btn btn-primary" name="createProfile" value="Créer mon profile">
                                </div>
                                <div class="mt-3 mb-3">
                                    <a href="{{ route('articles.index') }}" class="btn btn-primary" name="creer">Liste des articles</a>
                                </div>
                            </div>
                        </form>
                    @else
                        <form action="{{ route('user.UpdateProfile') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group mt-3 mb-3">
                                <input class="form-control" type="text" name="bio" placeholder="Votre Biographie" value="{{ $profile->bio }}" required>
                            </div>                            

                            <div class="form-group mt-3 mb-3">
                                <input type="text" class="form-control" name="phone" placeholder="Téléphone" value="{{ $profile->phone }}" required>
                            </div>

                            <div class="form-group mt-3 mb-3">
                                <input type="file" name="photo">
                            </div>

                            <div class="d-flex justify-content-between">
                                <div class="mt-3 mb-3">
                                    <input type="submit" class="btn btn-primary" name="MAJ" value="Mettre à jour">
                                </div>
                                <div class="mt-3 mb-3">
                                    <a href="{{ route('articles.index') }}" class="btn btn-primary" name="creer">Liste des articles</a>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <script src="{{ asset('js/bootstrap.bundle.js') }}"></script>
</body>
</html>