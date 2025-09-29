# Spécifications Techniques - TrackMusic Platform

## 1. Structure des modèles Eloquent

### 1.1 User Model

```php
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'phone', 'password', 'role', 'avatar', 'bio'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'phone_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relations
    public function artistProfile() {
        return $this->hasOne(ArtistProfile::class);
    }

    public function purchases() {
        return $this->hasMany(Purchase::class);
    }

    public function transactions() {
        return $this->hasMany(Transaction::class);
    }

    // Scopes & Methods
    public function isAdmin(): bool {
        return $this->role === 'admin';
    }

    public function isArtist(): bool {
        return $this->role === 'artist';
    }

    public function isApprovedArtist(): bool {
        return $this->isArtist() 
            && $this->artistProfile 
            && $this->artistProfile->status === 'approved';
    }

    public function hasPurchased(Work $work): bool {
        return $this->purchases()
            ->where('work_id', $work->id)
            ->exists();
    }
}
```

### 1.2 Work Model

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Work extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'artist_id', 'title', 'slug', 'description', 'type',
        'price', 'preview_url', 'cover_image', 'metadata', 
        'status', 'published_at'
    ];

    protected $casts = [
        'metadata' => 'array',
        'price' => 'decimal:2',
        'published_at' => 'datetime',
    ];

    // Relations
    public function artist() {
        return $this->belongsTo(ArtistProfile::class, 'artist_id');
    }

    public function files() {
        return $this->hasMany(WorkFile::class);
    }

    public function categories() {
        return $this->belongsToMany(Category::class, 'work_categories');
    }

    public function purchases() {
        return $this->hasMany(Purchase::class);
    }

    // Accessors
    public function getMainFileAttribute() {
        return $this->files()->where('file_type', 'main')->first();
    }

    public function getPreviewFileAttribute() {
        return $this->files()->where('file_type', 'preview')->first();
    }

    // Scopes
    public function scopePublished($query) {
        return $query->where('status', 'published')
                     ->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    public function scopeOfType($query, $type) {
        return $query->where('type', $type);
    }
}
```

---

## 2. Services Architecture

### 2.1 PaymentService

```php
<?php

namespace App\Services;

use App\Models\Transaction;
use App\Contracts\PaymentProviderInterface;
use App\Exceptions\PaymentException;

class PaymentService
{
    protected $providers = [];

    public function __construct()
    {
        // Enregistrer les providers disponibles
        $this->registerProviders();
    }

    public function initiate(User $user, array $items, string $provider): Transaction
    {
        // Créer la transaction
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'reference' => $this->generateReference(),
            'amount' => $this->calculateTotal($items),
            'currency' => config('payment.default_currency'),
            'payment_provider' => $provider,
            'status' => 'pending',
        ]);

        // Obtenir le provider
        $paymentProvider = $this->getProvider($provider);

        try {
            // Initier le paiement
            $response = $paymentProvider->initiate($transaction);
            
            // Mettre à jour la transaction avec les données du provider
            $transaction->update([
                'provider_transaction_id' => $response->transactionId,
                'payment_data' => $response->data,
            ]);

            return $transaction;
        } catch (\Exception $e) {
            $transaction->update(['status' => 'failed']);
            throw new PaymentException($e->getMessage());
        }
    }

    public function verify(Transaction $transaction): bool
    {
        $provider = $this->getProvider($transaction->payment_provider);
        $status = $provider->verify($transaction->reference);

        if ($status->isSuccessful()) {
            $transaction->update([
                'status' => 'completed',
                'paid_at' => now(),
            ]);

            // Créer les purchases
            $this->createPurchases($transaction);

            return true;
        }

        return false;
    }

    protected function createPurchases(Transaction $transaction): void
    {
        // Récupérer les items du panier
        $items = session('cart', []);

        foreach ($items as $item) {
            Purchase::create([
                'user_id' => $transaction->user_id,
                'work_id' => $item['work_id'],
                'transaction_id' => $transaction->id,
                'price_paid' => $item['price'],
                'currency' => $transaction->currency,
                'purchased_at' => now(),
            ]);

            // Incrémenter le compteur de ventes
            Work::find($item['work_id'])->increment('purchases_count');
        }

        // Vider le panier
        session()->forget('cart');
    }

    protected function generateReference(): string
    {
        return 'TRX-' . date('Y') . '-' . strtoupper(uniqid());
    }

    protected function registerProviders(): void
    {
        // Enregistrer les providers disponibles
        $this->providers['mtn'] = app(MtnMomoProvider::class);
        $this->providers['orange'] = app(OrangeMoneyProvider::class);
        $this->providers['wave'] = app(WaveProvider::class);
        $this->providers['stripe'] = app(StripeProvider::class);
    }

    protected function getProvider(string $slug): PaymentProviderInterface
    {
        if (!isset($this->providers[$slug])) {
            throw new PaymentException("Provider {$slug} not found");
        }

        return $this->providers[$slug];
    }
}
```

### 2.2 FileService

```php
<?php

namespace App\Services;

use App\Models\Work;
use App\Models\WorkFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileService
{
    public function uploadWork(Work $work, UploadedFile $file): WorkFile
    {
        // Valider le fichier
        $this->validateFile($file, $work->type);

        // Générer le chemin
        $path = $this->generatePath($work, $file);

        // Stocker le fichier
        $storedPath = Storage::disk('private')->putFileAs(
            dirname($path),
            $file,
            basename($path)
        );

        // Créer l'enregistrement
        return WorkFile::create([
            'work_id' => $work->id,
            'file_type' => 'main',
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $storedPath,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'duration' => $this->extractDuration($file, $work->type),
        ]);
    }

    public function generatePreview(WorkFile $file): string
    {
        // Générer un extrait selon le type
        if ($file->work->type === 'music') {
            return $this->generateAudioPreview($file);
        } elseif ($file->work->type === 'video') {
            return $this->generateVideoPreview($file);
        }

        return '';
    }

    public function getSecureDownloadUrl(Purchase $purchase): string
    {
        $workFile = $purchase->work->mainFile;

        // Générer URL signée valide 1 heure
        return Storage::disk('private')->temporaryUrl(
            $workFile->file_path,
            now()->addHour(),
            [
                'ResponseContentDisposition' => 'attachment; filename="' . $workFile->file_name . '"',
                'ResponseContentType' => $workFile->mime_type,
            ]
        );
    }

    protected function validateFile(UploadedFile $file, string $type): void
    {
        $rules = $this->getValidationRules($type);

        // Vérifier la taille
        if ($file->getSize() > $rules['max_size']) {
            throw new \Exception("File too large. Max: {$rules['max_size']} bytes");
        }

        // Vérifier le type MIME
        if (!in_array($file->getMimeType(), $rules['mime_types'])) {
            throw new \Exception("Invalid file type");
        }
    }

    protected function generatePath(Work $work, UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension();
        $filename = uniqid() . '_' . time() . '.' . $extension;

        return "works/{$work->type}s/{$work->id}/{$filename}";
    }

    protected function getValidationRules(string $type): array
    {
        return config("uploads.{$type}", [
            'max_size' => 104857600, // 100MB
            'mime_types' => ['audio/mpeg', 'audio/wav'],
        ]);
    }

    protected function extractDuration(UploadedFile $file, string $type): ?int
    {
        // Implémenter l'extraction de durée avec FFmpeg
        // Retourner la durée en secondes
        return null;
    }
}
```

---

## 3. Contrôleurs principaux

### 3.1 WorkController (Public)

```php
<?php

namespace App\Http\Controllers;

use App\Models\Work;
use Illuminate\Http\Request;

class WorkController extends Controller
{
    public function index(Request $request)
    {
        $works = Work::published()
            ->with(['artist.user', 'categories'])
            ->when($request->type, fn($q, $type) => $q->ofType($type))
            ->when($request->category, fn($q, $cat) => 
                $q->whereHas('categories', fn($q2) => $q2->where('slug', $cat))
            )
            ->when($request->search, fn($q, $search) => 
                $q->where('title', 'like', "%{$search}%")
            )
            ->latest('published_at')
            ->paginate(20);

        return view('catalog.index', compact('works'));
    }

    public function show(string $slug)
    {
        $work = Work::published()
            ->with(['artist.user', 'categories', 'files'])
            ->where('slug', $slug)
            ->firstOrFail();

        $userOwns = auth()->check() && auth()->user()->hasPurchased($work);

        return view('catalog.show', compact('work', 'userOwns'));
    }

    public function preview(string $slug)
    {
        $work = Work::published()
            ->where('slug', $slug)
            ->firstOrFail();

        $previewFile = $work->previewFile;

        if (!$previewFile) {
            abort(404, 'Preview not available');
        }

        return response()->file(
            Storage::disk('private')->path($previewFile->file_path),
            [
                'Content-Type' => $previewFile->mime_type,
                'Accept-Ranges' => 'bytes',
                'Cache-Control' => 'public, max-age=3600',
            ]
        );
    }
}
```

### 3.2 PurchaseController

```php
<?php

namespace App\Http\Controllers;

use App\Models\Work;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService
    ) {}

    public function addToCart(Request $request, Work $work)
    {
        $cart = session('cart', []);

        if (isset($cart[$work->id])) {
            return redirect()->back()->with('error', 'Already in cart');
        }

        $cart[$work->id] = [
            'work_id' => $work->id,
            'title' => $work->title,
            'price' => $work->price,
            'cover' => $work->cover_image,
        ];

        session(['cart' => $cart]);

        return redirect()->back()->with('success', 'Added to cart');
    }

    public function checkout()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('catalog.index')
                ->with('error', 'Cart is empty');
        }

        $total = collect($cart)->sum('price');
        $paymentMethods = PaymentMethod::where('is_active', true)->get();

        return view('checkout.index', compact('cart', 'total', 'paymentMethods'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|exists:payment_methods,slug',
            'phone' => 'required_if:payment_method,mtn,orange,wave|string',
        ]);

        try {
            $transaction = $this->paymentService->initiate(
                auth()->user(),
                session('cart', []),
                $request->payment_method
            );

            return redirect()->route('payment.wait', $transaction);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Payment initiation failed: ' . $e->getMessage());
        }
    }

    public function download(Purchase $purchase)
    {
        // Vérifier que l'utilisateur possède l'achat
        if ($purchase->user_id !== auth()->id()) {
            abort(403);
        }

        // Logger le téléchargement
        Download::create([
            'purchase_id' => $purchase->id,
            'user_id' => auth()->id(),
            'work_id' => $purchase->work_id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'downloaded_at' => now(),
        ]);

        // Incrémenter le compteur
        $purchase->work->increment('downloads_count');

        // Obtenir l'URL sécurisée
        $url = app(FileService::class)->getSecureDownloadUrl($purchase);

        return redirect($url);
    }
}
```

### 3.3 Artist\DashboardController

```php
<?php

namespace App\Http\Controllers\Artist;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $artist = auth()->user()->artistProfile;

        // Statistiques générales
        $stats = [
            'total_works' => $artist->works()->count(),
            'total_sales' => $artist->works()
                ->withCount('purchases')
                ->get()
                ->sum('purchases_count'),
            'total_revenue' => Purchase::whereHas('work', fn($q) => 
                    $q->where('artist_id', $artist->id)
                )
                ->sum('price_paid'),
            'pending_payout' => $artist->calculatePendingPayout(),
        ];

        // Top 5 œuvres
        $topWorks = $artist->works()
            ->withCount('purchases')
            ->orderBy('purchases_count', 'desc')
            ->take(5)
            ->get();

        // Ventes par mois (12 derniers mois)
        $salesByMonth = Purchase::whereHas('work', fn($q) => 
                $q->where('artist_id', $artist->id)
            )
            ->where('purchased_at', '>=', now()->subYear())
            ->select(
                DB::raw('DATE_FORMAT(purchased_at, "%Y-%m") as month'),
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(price_paid) as revenue')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('artist.dashboard', compact('stats', 'topWorks', 'salesByMonth'));
    }
}
```

---

## 4. Migrations détaillées

### 4.1 Users & Artist Profiles

```php
<?php

// database/migrations/xxxx_enhance_users_table.php
Schema::table('users', function (Blueprint $table) {
    $table->string('phone')->nullable()->unique()->after('email');
    $table->timestamp('phone_verified_at')->nullable()->after('email_verified_at');
    $table->enum('role', ['user', 'artist', 'admin'])->default('user')->after('password');
    $table->string('avatar')->nullable();
    $table->text('bio')->nullable();
});

// database/migrations/xxxx_create_artist_profiles_table.php
Schema::create('artist_profiles', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('stage_name');
    $table->text('bio')->nullable();
    $table->string('website')->nullable();
    $table->json('social_links')->nullable();
    $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
    $table->timestamp('approved_at')->nullable();
    $table->foreignId('approved_by')->nullable()->constrained('users');
    $table->text('rejection_reason')->nullable();
    $table->decimal('commission_rate', 5, 2)->default(15.00);
    $table->timestamps();
});
```

### 4.2 Works & Files

```php
<?php

// database/migrations/xxxx_create_works_table.php
Schema::create('works', function (Blueprint $table) {
    $table->id();
    $table->foreignId('artist_id')->constrained('artist_profiles')->onDelete('cascade');
    $table->string('title');
    $table->string('slug')->unique();
    $table->text('description');
    $table->enum('type', ['music', 'video', 'ebook']);
    $table->decimal('price', 10, 2);
    $table->string('preview_url')->nullable();
    $table->string('cover_image')->nullable();
    $table->json('metadata')->nullable();
    $table->enum('status', ['draft', 'published', 'suspended'])->default('draft');
    $table->timestamp('published_at')->nullable();
    $table->unsignedInteger('downloads_count')->default(0);
    $table->unsignedInteger('purchases_count')->default(0);
    $table->timestamps();
    $table->softDeletes();
    
    $table->index(['status', 'published_at']);
    $table->index('type');
});

// database/migrations/xxxx_create_work_files_table.php
Schema::create('work_files', function (Blueprint $table) {
    $table->id();
    $table->foreignId('work_id')->constrained()->onDelete('cascade');
    $table->enum('file_type', ['main', 'preview', 'cover']);
    $table->string('file_name');
    $table->string('file_path');
    $table->unsignedBigInteger('file_size');
    $table->string('mime_type');
    $table->integer('duration')->nullable();
    $table->timestamps();
});
```

### 4.3 Transactions & Purchases

```php
<?php

// database/migrations/xxxx_create_transactions_table.php
Schema::create('transactions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('reference')->unique();
    $table->decimal('amount', 10, 2);
    $table->string('currency', 3)->default('XOF');
    $table->foreignId('payment_method_id')->nullable()->constrained();
    $table->string('payment_provider');
    $table->string('provider_transaction_id')->nullable();
    $table->enum('status', ['pending', 'completed', 'failed', 'refunded'])->default('pending');
    $table->json('payment_data')->nullable();
    $table->timestamp('paid_at')->nullable();
    $table->timestamps();
    
    $table->index(['user_id', 'status']);
    $table->index('reference');
});

// database/migrations/xxxx_create_purchases_table.php
Schema::create('purchases', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('work_id')->constrained()->onDelete('cascade');
    $table->foreignId('transaction_id')->constrained()->onDelete('cascade');
    $table->decimal('price_paid', 10, 2);
    $table->string('currency', 3);
    $table->timestamp('purchased_at');
    $table->timestamps();
    
    $table->unique(['user_id', 'work_id']);
    $table->index('transaction_id');
});
```

---

## 5. Routes structure

```php
<?php

// routes/web.php

// Routes publiques
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalog', [WorkController::class, 'index'])->name('catalog.index');
Route::get('/works/{slug}', [WorkController::class, 'show'])->name('works.show');
Route::get('/works/{slug}/preview', [WorkController::class, 'preview'])->name('works.preview');
Route::get('/artists', [ArtistController::class, 'index'])->name('artists.index');
Route::get('/artists/{slug}', [ArtistController::class, 'show'])->name('artists.show');

// Routes d'authentification
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Routes authentifiées
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Panier et achats
    Route::post('/cart/add/{work}', [PurchaseController::class, 'addToCart'])->name('cart.add');
    Route::get('/checkout', [PurchaseController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/process', [PurchaseController::class, 'process'])->name('checkout.process');
    
    // Bibliothèque utilisateur
    Route::get('/library', [LibraryController::class, 'index'])->name('library');
    Route::get('/purchases/{purchase}/download', [PurchaseController::class, 'download'])->name('purchases.download');
    
    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Routes artiste
Route::middleware(['auth', 'role:artist'])->prefix('artist')->name('artist.')->group(function () {
    Route::get('/dashboard', [Artist\DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('works', Artist\WorkController::class);
    Route::post('/works/{work}/publish', [Artist\WorkController::class, 'publish'])->name('works.publish');
    
    Route::get('/analytics', [Artist\AnalyticsController::class, 'index'])->name('analytics');
    Route::get('/revenues', [Artist\RevenueController::class, 'index'])->name('revenues');
});

// Routes admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/artists', [Admin\ArtistController::class, 'index'])->name('artists.index');
    Route::post('/artists/{artist}/approve', [Admin\ArtistController::class, 'approve'])->name('artists.approve');
    Route::post('/artists/{artist}/reject', [Admin\ArtistController::class, 'reject'])->name('artists.reject');
    
    Route::get('/works', [Admin\WorkController::class, 'index'])->name('works.index');
    Route::post('/works/{work}/suspend', [Admin\WorkController::class, 'suspend'])->name('works.suspend');
    
    Route::get('/transactions', [Admin\TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [Admin\TransactionController::class, 'show'])->name('transactions.show');
    
    Route::resource('payment-methods', Admin\PaymentMethodController::class);
});

// Webhooks (sans CSRF)
Route::post('/webhooks/mtn', [Webhook\MtnController::class, 'handle'])->name('webhooks.mtn');
Route::post('/webhooks/orange', [Webhook\OrangeController::class, 'handle'])->name('webhooks.orange');
Route::post('/webhooks/wave', [Webhook\WaveController::class, 'handle'])->name('webhooks.wave');
Route::post('/webhooks/stripe', [Webhook\StripeController::class, 'handle'])->name('webhooks.stripe');
```

---

## 6. Configuration fichiers

### 6.1 config/uploads.php

```php
<?php

return [
    'music' => [
        'max_size' => 104857600, // 100MB
        'mime_types' => [
            'audio/mpeg',
            'audio/wav',
            'audio/flac',
            'audio/x-flac',
        ],
        'extensions' => ['mp3', 'wav', 'flac'],
        'preview_duration' => 30, // seconds
    ],

    'video' => [
        'max_size' => 524288000, // 500MB
        'mime_types' => [
            'video/mp4',
            'video/quicktime',
            'video/x-msvideo',
        ],
        'extensions' => ['mp4', 'mov', 'avi'],
        'preview_duration' => 60, // seconds
    ],

    'ebook' => [
        'max_size' => 52428800, // 50MB
        'mime_types' => [
            'application/pdf',
            'application/epub+zip',
        ],
        'extensions' => ['pdf', 'epub'],
        'preview_pages' => 5, // first 5 pages
    ],

    'image' => [
        'max_size' => 5242880, // 5MB
        'mime_types' => [
            'image/jpeg',
            'image/png',
            'image/webp',
        ],
        'extensions' => ['jpg', 'jpeg', 'png', 'webp'],
        'dimensions' => [
            'cover' => ['width' => 1200, 'height' => 1200],
            'avatar' => ['width' => 500, 'height' => 500],
        ],
    ],
];
```

### 6.2 config/payment.php

```php
<?php

return [
    'default_currency' => env('PAYMENT_CURRENCY', 'XOF'),
    
    'commission_rate' => env('PLATFORM_COMMISSION', 15), // 15%
    
    'providers' => [
        'mtn' => [
            'enabled' => env('MTN_ENABLED', false),
            'api_key' => env('MTN_API_KEY'),
            'api_secret' => env('MTN_API_SECRET'),
            'environment' => env('MTN_ENV', 'sandbox'),
            'callback_url' => env('APP_URL') . '/webhooks/mtn',
        ],
        
        'orange' => [
            'enabled' => env('ORANGE_ENABLED', false),
            'merchant_key' => env('ORANGE_MERCHANT_KEY'),
            'environment' => env('ORANGE_ENV', 'sandbox'),
            'callback_url' => env('APP_URL') . '/webhooks/orange',
        ],
        
        'wave' => [
            'enabled' => env('WAVE_ENABLED', false),
            'api_key' => env('WAVE_API_KEY'),
            'environment' => env('WAVE_ENV', 'sandbox'),
            'callback_url' => env('APP_URL') . '/webhooks/wave',
        ],
        
        'stripe' => [
            'enabled' => env('STRIPE_ENABLED', false),
            'key' => env('STRIPE_KEY'),
            'secret' => env('STRIPE_SECRET'),
            'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
        ],
    ],
    
    'transaction_timeout' => 15, // minutes
];
```

---

## 7. Jobs & Queues

### 7.1 ProcessPaymentWebhook

```php
<?php

namespace App\Jobs;

use App\Models\Transaction;
use App\Services\PaymentService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class ProcessPaymentWebhook implements ShouldQueue
{
    use InteractsWithQueue, Queueable;

    public $tries = 3;
    public $timeout = 60;

    public function __construct(
        public Transaction $transaction,
        public array $webhookData
    ) {}

    public function handle(PaymentService $paymentService): void
    {
        // Vérifier le paiement
        $verified = $paymentService->verify($this->transaction);

        if ($verified) {
            // Envoyer notification de succès
            $this->transaction->user->notify(
                new PaymentSuccessful($this->transaction)
            );
        }
    }
}
```

### 7.2 GenerateWorkPreview

```php
<?php

namespace App\Jobs;

use App\Models\WorkFile;
use App\Services\FileService;

class GenerateWorkPreview implements ShouldQueue
{
    use InteractsWithQueue, Queueable;

    public function __construct(public WorkFile $file) {}

    public function handle(FileService $fileService): void
    {
        $previewPath = $fileService->generatePreview($this->file);
        
        if ($previewPath) {
            $this->file->work->update([
                'preview_url' => $previewPath
            ]);
        }
    }
}
```

---

## Conclusion

Ce document contient les spécifications techniques détaillées pour implémenter la plateforme TrackMusic. Il couvre :

✅ Structure des modèles Eloquent avec relations
✅ Services principaux (Paiement, Fichiers)
✅ Contrôleurs pour chaque section
✅ Migrations de base de données complètes
✅ Structure des routes organisée
✅ Configuration des uploads et paiements
✅ Jobs pour traitement asynchrone

**Prochaine étape** : Basculer en mode "Code" pour commencer l'implémentation !