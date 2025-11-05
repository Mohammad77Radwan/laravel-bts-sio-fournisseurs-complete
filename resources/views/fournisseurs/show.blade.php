@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">{{ $fournisseur->raison_sociale }}</h1>

<ul class="mb-4">
    <li><strong>SIRET :</strong> {{ $fournisseur->siret }}</li>
    <li><strong>Ville :</strong> {{ $fournisseur->ville }}</li>
    <li><strong>Email :</strong> {{ $fournisseur->email_contact }}</li>
    <li><strong>Actif :</strong> {{ $fournisseur->actif ? 'Oui' : 'Non' }}</li>
</ul>

<a href="{{ route('fournisseurs.edit', $fournisseur) }}" class="bg-blue-600 text-white px-3 py-2 rounded">Modifier</a>
<a href="{{ route('fournisseurs.index') }}" class="ml-2 underline">Retour à la liste</a>
@endsection
