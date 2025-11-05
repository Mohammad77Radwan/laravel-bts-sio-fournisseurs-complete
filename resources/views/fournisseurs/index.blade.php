@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Fournisseurs</h1>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('fournisseurs.create') }}" class="bg-green-600 text-white px-3 py-2 rounded">Créer un fournisseur</a>

<table class="w-full mt-4 border-collapse">
    <thead>
        <tr class="bg-gray-100">
            <th class="border p-2 text-left">Raison sociale</th>
            <th class="border p-2">SIRET</th>
            <th class="border p-2">Ville</th>
            <th class="border p-2">Email</th>
            <th class="border p-2">Actif</th>
            <th class="border p-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($fournisseurs as $f)
        <tr>
            <td class="border p-2 text-left"><a class="underline" href="{{ route('fournisseurs.show', $f) }}">{{ $f->raison_sociale }}</a></td>
            <td class="border p-2 text-center">{{ $f->siret }}</td>
            <td class="border p-2 text-center">{{ $f->ville }}</td>
            <td class="border p-2 text-center">{{ $f->email_contact }}</td>
            <td class="border p-2 text-center">{{ $f->actif ? 'Oui' : 'Non' }}</td>
            <td class="border p-2 text-center">
                <a href="{{ route('fournisseurs.edit', $f) }}" class="underline">Modifier</a>
                <form action="{{ route('fournisseurs.destroy', $f) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce fournisseur ?')">
                    @csrf @method('DELETE')
                    <button class="text-red-600 underline ml-2">Supprimer</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="border p-4 text-center">Aucun fournisseur.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="mt-4">
    {{ $fournisseurs->links() }}
</div>
@endsection
