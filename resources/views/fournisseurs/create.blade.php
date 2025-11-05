@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Créer un fournisseur</h1>
<form method="POST" action="{{ route('fournisseurs.store') }}" class="max-w-xl">
    @include('fournisseurs._form')
</form>
@endsection
