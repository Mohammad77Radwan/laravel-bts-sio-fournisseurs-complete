# Rapport – Sujet 8 : Gestion des Fournisseurs

## 1) Objectif
Implémenter un CRUD Laravel pour gérer les partenaires commerciaux avec les champs et contraintes suivants :
- **Raison sociale** (obligatoire, unique, max 255)
- **Numéro SIRET** (obligatoire, 14 chiffres)
- **Ville** (obligatoire, max 100)
- **Email contact** (obligatoire, email valide)
- **Actif** (oui/non, défaut oui)

Fonctionnalités : **Lister** (pagination 10/page), **Détails**, **Créer**, **Modifier**, **Supprimer**, avec **messages de confirmation**.

## 2) Fichiers clés livrés
- `database/migrations/2025_01_01_000000_create_fournisseurs_table.php`
- `app/Models/Fournisseur.php`
- `app/Http/Controllers/FournisseurController.php`
- `routes/web.php` (route resource)
- `resources/views/fournisseurs/` : `index`, `show`, `create`, `edit`, `_form`
- `resources/views/layouts/app.blade.php` (bannière flash + lien menu)
- `database/seeders/FournisseurSeeder.php` (jeu d'essai)

## 3) Guide d'implémentation détaillé

### 3.1) Structure de la base de données
```php
// database/migrations/2025_01_01_000000_create_fournisseurs_table.php
Schema::create('fournisseurs', function (Blueprint $table) {
    $table->id();
    $table->string('raison_sociale')->unique();
    $table->string('siret', 14);
    $table->string('ville', 100);
    $table->string('email_contact');
    $table->boolean('actif')->default(true);
    $table->timestamps();
});
```

### 3.2) Modèle avec validations
```php
// app/Models/Fournisseur.php
class Fournisseur extends Model
{
    protected $fillable = [
        'raison_sociale',
        'siret',
        'ville',
        'email_contact',
        'actif'
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];
}
```

### 3.3) Configuration des routes
```php
// routes/web.php
Route::resource('fournisseurs', FournisseurController::class);
```

## 4) Problèmes rencontrés et solutions

### 4.1) Problèmes d'installation et de configuration
1. **Problème** : PHP non trouvé dans le PATH
   - **Solution** : Ajout manuel de PHP au PATH système
   - **Comment faire** : 
     ```powershell
     $env:PATH += ";C:\php"
     ```

2. **Problème** : Node.js/npm non reconnu
   - **Solution** : 
     - Vérifier l'installation de Node.js
     - Ajouter Node.js au PATH : 
     ```powershell
     $env:PATH += ";C:\Program Files\nodejs"
     ```

3. **Problème** : Conflits de ports pour le serveur Laravel
   - **Solution** : Spécifier un port différent
     ```bash
     php artisan serve --port=8080
     ```

### 4.2) Problèmes de développement
1. **Validation SIRET**
   - **Problème** : Validation spécifique pour 14 chiffres
   - **Solution** : Règle de validation personnalisée
   ```php
   'siret' => ['required', 'digits:14', 'numeric']
   ```

2. **Unicité de la raison sociale**
   - **Problème** : Validation unique sauf pour l'enregistrement actuel
   - **Solution** : Règle ignore
   ```php
   Rule::unique('fournisseurs')->ignore($fournisseur->id)
   ```

### 4.3) Problèmes d'assets et de frontend
1. **Compilation des assets**
   - **Problème** : Erreurs Vite/npm
   - **Solution** : 
     ```bash
     npm install
     npm run dev
     ```

2. **Flash messages**
   - **Problème** : Messages non affichés
   - **Solution** : Ajout dans layout principal
   ```php
   @if(session('success'))
       <div class="alert alert-success">
           {{ session('success') }}
       </div>
   @endif
   ```

## 5) Guide de démarrage rapide

### 5.1) Installation initiale
```bash
# 1. Cloner le projet
git clone [url_du_repo]

# 2. Installer les dépendances
composer install
npm install

# 3. Configuration
cp .env.example .env
php artisan key:generate

# 4. Base de données
php artisan migrate --seed
```

### 5.2) Démarrage des serveurs
```bash
# Terminal 1 - Serveur Laravel
php artisan serve

# Terminal 2 - Compilation des assets
npm run dev
```

### 5.3) Vérification de l'installation
1. Accéder à `http://127.0.0.1:8000/fournisseurs`
2. Vérifier la présence des données de test
3. Tester CRUD :
   - Création d'un fournisseur
   - Modification
   - Suppression
   - Pagination

## 6) Bonnes pratiques et optimisations

### 6.1) Structure du code
- Utilisation de formulaires partiels (`_form.blade.php`)
- Messages de confirmation dans des fichiers de traduction
- Validation dans des Form Requests séparés

### 6.2) Sécurité
- Validation côté serveur
- Protection CSRF
- Échappement des données

### 6.3) Performance
- Pagination optimisée
- Indexes sur colonnes fréquemment recherchées
- Cache des vues

## 7) Tests et validation

### 7.1) Tests manuels
- Validation des champs obligatoires
- Test des messages d'erreur
- Vérification de l'unicité
- Test de la pagination

### 7.2) Tests automatisés (à implémenter)
```php
public function test_can_create_fournisseur()
{
    $response = $this->post('/fournisseurs', [
        'raison_sociale' => 'Test Corp',
        'siret' => '12345678901234',
        'ville' => 'Paris',
        'email_contact' => 'test@example.com',
        'actif' => true
    ]);

    $response->assertRedirect('/fournisseurs');
    $this->assertDatabaseHas('fournisseurs', ['raison_sociale' => 'Test Corp']);
}
```

## 8) Temps & avis
- Temps total : ~2-3 heures (installation + développement + tests + documentation)
- Points forts : Génération rapide du CRUD de base
- Points d'attention : Validation précise des règles métier

## 9) Prochaines améliorations suggérées
1. Ajout de filtres de recherche
2. Export PDF/Excel
3. API REST
4. Tests unitaires complets
5. Interface d'administration

## 10) Conclusion
Le projet démontre une implémentation complète d'un CRUD Laravel avec gestion des validations et une attention particulière à l'expérience utilisateur. Les problèmes rencontrés ont été documentés et résolus, fournissant une base solide pour de futures améliorations.