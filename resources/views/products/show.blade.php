@extends('layouts.app')


@section('content')
<a href="{{ route('products.index') }}">← Retour</a>


<h2>{{ $product['title'] }}</h2>
<img src="{{ asset('images/'.$product['image']) }}" style="height:200px"><br><br>
<p><b>Processeur:</b> {{ $product['price'] }}</p>
<p>{{ $product['description'] }}</p>
@endsection