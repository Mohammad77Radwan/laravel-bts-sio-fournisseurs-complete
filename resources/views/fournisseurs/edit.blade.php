@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Modifier le fournisseur</h1>
<form method="POST" action="{{ route('fournisseurs.update', $fournisseur) }}" class="max-w-xl">
    @csrf
    @method('PUT')
    @include('fournisseurs._form')
</form>
@endsection
