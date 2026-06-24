@extends('layouts.app')

@section('title', 'Ajouter un produit')
@section('page-title', 'Ajouter un produit')

@section('content')
    <div class="es-form-card">
        <form action="{{ route('products.store') }}" method="POST">
            @include('products._form')
        </form>
    </div>
@endsection
