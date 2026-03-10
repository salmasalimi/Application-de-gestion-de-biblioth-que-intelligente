<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Login</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('admin_assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    

    <style>

        
        body {
            background-color: #d9d2c5; /* Blue background as in the new image */
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            width: 800px; /* Adjusted width to accommodate image and form */
            height: 500px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            display: flex;
            overflow: hidden;
        }

        .image-container {
            width: 500px;
            height: 100%;
            overflow: hidden;
        }

        .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .login-form {
            width: 500px;
            height: 100%;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-form h1 {
            text-align: center;
            color: #4a3721;
            font-family: 'Libre Baskerville', serif;
            margin-bottom: 20px;
        }

        .login-form input {
            width: 90%;
            margin-bottom: 15px;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 20px;
            outline: none;
        }

        .login-form input:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
        }

        .login-form .custom-control {
            margin-bottom: 15px;
        }

        .login-form .custom-control-label {
            color: #6c757d;
            font-family: 'Nunito', sans-serif;
        }

        .login-form button {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            background-color:rgb(143, 134, 117);
            color: white;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .login-form button:hover {
            background-color: rgb(86, 86, 85);
        }

        .login-form .small {
            display: block;
            text-align: center;
            color: #007bff;
            font-family: 'Nunito', sans-serif;
            margin-top: 10px;
            text-decoration: none;
        }

        .login-form .small:hover {
            color: #0056b3;
        }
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
    </style>
</head>

<body>
    <div class="card">
        <div class="image-container">
            <img src="{{ asset('admin_assets/img/biblioReg.jpg') }}" alt="Login Image">
        </div>
        <div class="login-form">
            <h1>Welcome Back!</h1>
            <form action="{{ route('login.action') }}" method="POST" class="user">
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
                    <input name="email" type="email" class="form-control" id="exampleInputEmail" aria-describedby="emailHelp" placeholder="Enter Email Address...">
                </div>
                <div class="form-group">
                    <input name="password" type="password" class="form-control" id="exampleInputPassword" placeholder="Password">
                </div>
                <div class="form-group">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="customCheck">
                        <label class="custom-control-label ms-2" for="customCheck">Remember Me</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
                <hr>
                <a href="{{ route('register') }}" class="small">Create an Account!</a>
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