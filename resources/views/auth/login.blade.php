<!-- resources/views/auth/login.blade.php -->
<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="utf-8">
    <link href="{{ asset('template/dist/images/logo.svg') }}" rel="shortcut icon">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Staff</title>
    <link rel="stylesheet" href="{{ asset('template/dist/css/app.css') }}" />
</head>
<body class="login">
    <div class="container sm:px-10">
        <div class="block xl:grid grid-cols-2 gap-4">
            <!-- Login Info -->
            <div class="hidden xl:flex flex-col min-h-screen">
                <a href="" class="-intro-x flex items-center pt-5">
                    <img alt="Logo" class="w-6" src="{{ asset('template/dist/images/logo.svg') }}">
                    <span class="text-white text-lg ml-3"> Perpustakaan </span>
                </a>
                <div class="my-auto">
                    <img alt="Illustration" class="-intro-x w-1/2 -mt-16" src="{{ asset('template/dist/images/illustration.svg') }}">
                    <div class="-intro-x text-white font-medium text-4xl leading-tight mt-10">
                        Masuk ke akun Staff
                    </div>
                </div>
            </div>
            <!-- Login Form -->
            <div class="h-screen xl:h-auto flex py-5 xl:py-0 my-10 xl:my-0">
                <div class="my-auto mx-auto xl:ml-20 bg-white px-5 sm:px-8 py-8 rounded-md shadow-md w-full sm:w-3/4 lg:w-2/4 xl:w-auto">
                    <h2 class="intro-x font-bold text-2xl xl:text-3xl text-center xl:text-left">
                        Login Staff
                    </h2>
                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="intro-x mt-8">
                            <input name="username" type="text" class="intro-x login__input form-control py-3 px-4 block" placeholder="Username" required>
                            <input name="password" type="password" class="intro-x login__input form-control py-3 px-4 block mt-4" placeholder="Password" required>
                        </div>
                        <div class="intro-x mt-5 xl:mt-8 text-center xl:text-left">
                            <button type="submit" class="btn btn-primary py-3 px-4 w-full xl:w-32 xl:mr-3 align-top">Login</button>
                        </div>
                    </form>
                    @if($errors->any())
                        <div class="mt-4 text-red-500 text-sm">
                            {{ $errors->first() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('template/dist/js/app.js') }}"></script>
</body>
</html>
