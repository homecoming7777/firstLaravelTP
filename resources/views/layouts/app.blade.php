<!DOCTYPE html>
<html>
<head>
<title>TP Laravel</title>
</head>
<body>


<header style="padding:10px;border-bottom:1px solid #ccc">
<h2>TP Laravel</h2>
<nav>
<a href="{{ route('home') }}">Accueil</a> |
<a href="{{ route('products.index') }}">Produits</a> |
<a href="{{ route('about') }}">À propos</a> |
<a href="{{ route('contact') }}">Contact</a>
</nav>
</header>


<div style="padding:20px">
@yield('content')
</div>


<footer style="border-top:1px solid #ccc;padding:10px;text-align:center">
© 2026 TP Laravel
</footer>


</body>
</html>