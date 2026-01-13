<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Termékek</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="{{ asset('js/jquery-3.7.1.js') }}"></script>
    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('fontawesome/css/all.css') }}" >

    <link rel="shortcut icon" href="{{ asset('favicon.png') }}" type="image/x-icon">
</head>

<body>
    <header>
            <nav>
                <ul>
                    <li><a href="{{ route('products.index') }}">Járművek</a></li>
                    <li><a href="{{ route('categories.index') }}">Gyártók</a></li>
		    @if(auth()->check())
                        <li>
                            <form class="logout" action="{{ route('logout') }}" method="post">
                                @csrf
                                <button type="submit">Kijelentkezés ({{ auth()->user()->name }})</button>
                            </form>
                            <form class="edit_profile" action="{{ route('user.edit') }}" method="post">
                                @csrf
                                <button type="submit">Profil szerkesztése ({{ auth()->user()->name }})</button>
                            </form>
                        </li>
                    @else
                        <li><a href="{{ route('login') }}">Login</a></li>
                    @endif

                </ul>
            </nav>
         </header>
    <main>
	<!-- ide fogja behúzni a view-kat -->
        @yield('content')
    </main>

    <footer>
        <p>&copy; 2024 Kovács László</p>
    </footer>

</body>

</html>