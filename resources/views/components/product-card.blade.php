<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta http-equiv="X-UA-Compatible" content="ie=edge">
   <title>Document</title>
</head>

<body class="bg-gradient-to-r h-screen from-blue-500 via-cyan-400 to-white">
   <div style="border:1px solid #ddd;padding:10px;border-radius:5px;text-align:center">
    <img src="{{ asset('images/' . $product['image']) }}" style="height:150px;object-fit:contain"><br><br>
    <h4>{{ $product['title'] }}</h4>
    <p>{{ $product['price'] }}</p>
    <a href="{{ route('products.show', $product['id']) }}">Voir</a>
</div>
</body>

</html>