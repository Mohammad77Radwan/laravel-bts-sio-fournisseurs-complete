@csrf
<div class="mb-4">
    <label class="block font-semibold">Raison sociale *</label>
    <input type="text" name="raison_sociale" value="{{ old('raison_sociale', $fournisseur->raison_sociale ?? '') }}" class="border p-2 w-full" maxlength="255" required>
    @error('raison_sociale')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
</div>
<div class="mb-4">
    <label class="block font-semibold">Numéro SIRET *</label>
    <input type="text" name="siret" value="{{ old('siret', $fournisseur->siret ?? '') }}" class="border p-2 w-full" maxlength="14" required>
    @error('siret')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
</div>
<div class="mb-4">
    <label class="block font-semibold">Ville *</label>
    <input type="text" name="ville" value="{{ old('ville', $fournisseur->ville ?? '') }}" class="border p-2 w-full" maxlength="100" required>
    @error('ville')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
</div>
<div class="mb-4">
    <label class="block font-semibold">Email contact *</label>
    <input type="email" name="email_contact" value="{{ old('email_contact', $fournisseur->email_contact ?? '') }}" class="border p-2 w-full" required>
    @error('email_contact')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
</div>
<div class="mb-4">
    <label class="inline-flex items-center">
        <input type="checkbox" name="actif" value="1" {{ old('actif', $fournisseur->actif ?? true) ? 'checked' : '' }}>
        <span class="ml-2">Actif</span>
    </label>
</div>
<button class="bg-blue-600 text-white px-4 py-2 rounded">Enregistrer</button>
<a href="{{ route('fournisseurs.index') }}" class="ml-2 underline">Annuler</a>
