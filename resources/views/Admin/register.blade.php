<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>D & R Web Solution - Admin Register</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=3">
    <link rel="shortcut icon" href="{{ asset('AdminCss/img/core-img/favicon.ico') }}?v=3">
    <link rel="stylesheet" href="{{ asset('Admin/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/style.css') }}">
</head>

<body class="login-area">

    <!-- Preloader -->
    <div id="preloader">
        <div class="scene">
            <div class="cube-wrapper">
                <div class="cube">
                    <div class="cube-faces">
                        <div class="cube-face shadow"></div>
                        <div class="cube-face bottom"></div>
                        <div class="cube-face top"></div>
                        <div class="cube-face left"></div>
                        <div class="cube-face right"></div>
                        <div class="cube-face back"></div>
                        <div class="cube-face front"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Preloader -->

    <!-- Page Wrapper Area Start -->
    <div class="main-content- h-100vh">
        <div class="container h-100">
            <div class="row h-100 align-items-center justify-content-center">
                <div class="col-sm-10 col-md-7 col-lg-5">
                    <!-- Middle Box -->
                    <div class="middle-box">
                        <div class="card">
                            <div class="card-body p-4">
                                <div class="log-header-area mb-5">
                                    <h4>Create Admin Account</h4>
                                    <p class="mb-0">Register below to get started.</p>
                                </div>

                                <!-- Show Session Success -->
                                @if (session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                <!-- Show Validation Errors -->
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <!-- Register Form -->
                                <form method="POST" action="{{ route('admin.register.submit') }}">
                                    @csrf
                                    <div class="form-group mb-3">
                                        <label class="text-muted" for="username">Username</label>
                                        <input class="form-control" type="text" id="username" name="username" placeholder="Enter your username" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="text-muted" for="email">Email Address</label>
                                        <input class="form-control" type="email" id="email" name="email" placeholder="Enter your email" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="text-muted" for="password">Password</label>
                                        <input class="form-control" type="password" id="password" name="password" placeholder="Create a password" required>
                                    </div>

                                    <div class="form-group mb-4">
                                        <label class="text-muted" for="password_confirmation">Confirm Password</label>
                                        <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <button class="btn btn-success btn-lg w-100" type="submit">Register</button>
                                    </div>
                                </form>
                                <!-- End Register Form -->

                                <div class="text-center mt-3">
                                    <a href="{{ route('admin.login') }}">Already have an account? Login</a>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- End Middle Box -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Wrapper Area End -->

    <script src="{{ asset('Admin/js/jquery.min.js') }}"></script>
    <script src="{{ asset('Admin/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('Admin/js/default-assets/setting.js') }}"></script>
    <script src="{{ asset('Admin/js/default-assets/scrool-bar.js') }}"></script>
    <script src="{{ asset('Admin/js/todo-list.js') }}"></script>
    <script src="{{ asset('Admin/js/default-assets/active.js') }}"></script>

</body>
</html>
