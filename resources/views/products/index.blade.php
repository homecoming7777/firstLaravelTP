@extends('layouts.app')


@section('content')
<h1>Nos Produits</h1>


<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px">
@foreach($products as $product)
<x-product-card :product="$product" />
@endforeach
</div>
@endsection