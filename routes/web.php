<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Clients\Index as ClientsIndex;
use App\Livewire\Deceased\Index as DeceasedIndex;
use App\Livewire\Profile\Family as ProfileFamily;
use App\Livewire\Profile\Payments as ProfilePayments;
use App\Livewire\News\Index as NewsIndex;
use App\Models\Contract;
use App\Livewire\Admin\Contracts\Index as AdminContractsIndex;
use App\Livewire\Services\Catalog as ServicesCatalog;
use App\Livewire\Admin\Services\Index as AdminServicesIndex;
use App\Http\Controllers\PdfController;

Route::view('/', 'landing');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// Rutas protegidas
Route::middleware(['auth'])->group(function () {
    Route::get('/clients', ClientsIndex::class)->name('clients');
    Route::get('/deceased', DeceasedIndex::class)->name('deceased');
    Route::get('/profile/family', ProfileFamily::class)->name('profile.family');
    Route::get('/profile/payments', ProfilePayments::class)->name('profile.payments');
    Route::get('/news', NewsIndex::class)->middleware('isAdmin')->name('news');
    // Catálogo de servicios (usuario)
    Route::get('/services', ServicesCatalog::class)->name('services.catalog');

    // API interna para dashboard: contratos por mes (últimos 12 meses)
    Route::get('/api/contracts/monthly', function () {
        $start = now()->startOfMonth()->subMonths(11);
        $data = Contract::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as ym, COUNT(*) as total')
            ->where('created_at', '>=', $start)
            ->groupBy('ym')
            ->orderBy('ym')
            ->pluck('total', 'ym');

        // Asegurar 12 puntos, incluso si hay meses sin contratos
        $labels = [];
        $values = [];
        for ($i = 0; $i < 12; $i++) {
            $month = $start->copy()->addMonths($i)->format('Y-m');
            $labels[] = $month;
            $values[] = (int)($data[$month] ?? 0);
        }
        return response()->json(['labels' => $labels, 'values' => $values]);
    })->name('api.contracts.monthly');
    // Admin
    Route::middleware('isAdmin')->group(function(){
        Route::get('/admin/contracts', AdminContractsIndex::class)->name('admin.contracts');
        Route::get('/admin/services', AdminServicesIndex::class)->name('admin.services');
    });

    // PDFs
    Route::get('/pdf/contracts/{id}', [PdfController::class, 'contract'])
        ->middleware('isAdmin')->name('pdf.contract');
    Route::get('/pdf/deceased/{id}', [PdfController::class, 'deceased'])
        ->name('pdf.deceased');
    Route::get('/pdf/payments/{id}', [PdfController::class, 'payment'])
        ->name('pdf.payment');
});

require __DIR__.'/auth.php';
