<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Register</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('admin_assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  
    <!--<link href="{{ asset('admin_assets/css/sb-admin-2.min.css') }}" rel="stylesheet">-->

    <style>
        /* Carte de livre */
.book-card {
    background-color: #fffef7;
    border: 1px solid #d4c9a5;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 4px 8px rgba(139, 90, 43, 0.1);
    transition: transform 0.3s ease;
}

.book-card:hover {
    transform: scale(1.02);
}

/* Titre de livre */
.book-title {
    font-family: 'Libre Baskerville', serif;
    color: #4a3721;
    font-size: 1.25rem;
    font-weight: bold;
    margin-bottom: 10px;
}

/* Auteur */
.book-author {
    font-family: 'Nunito', sans-serif;
    color: #6b4226;
    font-size: 1rem;
    margin-bottom: 10px;
}

/* Bouton emprunter */
.book-action-btn {
    background-color: #8b5a2b;
    color: #fffef7;
    padding: 8px 16px;
    border: none;
    border-radius: 20px;
    font-family: 'Nunito', sans-serif;
    cursor: pointer;
    transition: background-color 0.3s;
}

.book-action-btn:hover {
    background-color: #6b4226;
}

/* Section de recherche */
.search-bar {
    width: 100%;
    padding: 10px 15px;
    border-radius: 20px;
    border: 1px solid #d4c9a5;
    background-color: #fffef7;
    font-family: 'Nunito', sans-serif;
    margin-bottom: 20px;
    box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
}
        body {
            background-color: #f4f1e9; /* Blue background as in the login page */
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            width: 900px; /* Adjusted width to accommodate image and form */
            height: 500px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            display: flex;
            overflow: hidden;
        }

        .image-container {
            width: 400px;
            height: 100%;
            overflow: hidden;
        }

        .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .register-form {
            width: 500px;
            height: 100%;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .register-form h1 {
            text-align: center;
            color: #4a3721;
            font-family: 'Libre Baskerville', serif;
            margin-bottom: 20px;
        }

        .register-form input {
            width: 90%;
            margin-bottom: 15px;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 20px;
            outline: none;
        }

        .register-form input:focus {
            width: 80%;
            border-color: rgb(86, 86, 85);
            box-shadow: 0 0 5px rgb(214, 214, 151);
        }

        .register-form .custom-control {
            margin-bottom: 15px;
        }

        .register-form .custom-control-label {
            color: #6c757d;
            font-family: 'Nunito', sans-serif;
        }

        .register-form button {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            background-color: rgb(143, 134, 117);
            color: white;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .register-form button:hover {
            background-color:  rgb(150, 141, 125)
        }

        .register-form .small {
            display: block;
            text-align: center;
            color: rgb(150, 141, 125);
            font-family: 'Nunito', sans-serif;
            margin-top: 10px;
            text-decoration: none;
        }

        .register-form .small:hover {
            color: rgb(150, 141, 125);
        }

        .register-form .invalid-feedback {
            display: block;
            width: 90%;
            margin-top: 0.25rem;
            font-size: 80%;
            color: #721c24;
        }
    </style>
</head>

<body>
    <div class="card">
        <div class="image-container">
            <img src="{{ asset('admin_assets/img/biblio-bg.jpg') }}" alt="Register Image">
        </div>
        <div class="register-form">
            <h1>Create an Account!</h1>
            <form action="{{ route('register.save') }}" method="POST" class="user" enctype="multipart/form-data">

                @csrf
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="form-group">
                    <input name="name" type="text" class="form-control @error('name') is-invalid @enderror" id="exampleFirstName" placeholder="First Name">
                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <input name="email" type="email" class="form-control @error('email') is-invalid @enderror" id="exampleInputEmail" placeholder="Email Address">
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                

<div class="form-group">
    <input name="site" type="text" class="form-control @error('site') is-invalid @enderror" placeholder="Site">
    @error('site')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>
<div class="form-group">
    <input name="niveau" type="text" class="form-control @error('niveau') is-invalid @enderror" placeholder="Niveau">
    @error('niveau')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>
<div class="form-group">
    <input name="photo" type="file" class="form-control @error('photo') is-invalid @enderror" accept="image/*">
    @error('photo')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-sm-6 mb-3 mb-sm-0">
                            <input name="password" type="password" class="form-control @error('password') is-invalid @enderror" id="exampleInputPassword" placeholder="Password">
                            @error('password')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-sm-6">
                            <input name="password_confirmation" type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="exampleRepeatPassword" placeholder="Repeat Password">
                            @error('password_confirmation')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                   
                
                <button type="submit" class="btn btn-primary">Register Account</button>
                <hr>
                <a href="{{ route('login') }}" class="small">Already have an account? Login!</a>
            </form>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('admin_assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('admin_assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('admin_assets/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('admin_assets/js/sb-admin-2.min.js') }}"></script>
</body>
</html>