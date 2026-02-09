@extends('layouts.app')


@section('content')
<h1>Bienvenue</h1>
<p>Application catalogue produits</p>
<a href="{{ route('products.index') }}">Voir les produits</a>
@endsection