<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\RoasProcessor;
use App\ViewModels\RoasDashboardViewModel;
use App\Http\Requests\UploadCsvRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RoasController extends Controller
{
    /**
     * Inyección del servicio a través del constructor (Promoted Property).
     * Siguiendo el Checklist: Escalabilidad y Service Layer.
     */
    public function __construct(
        protected RoasProcessor $processor
    ) {}

    /**
     * Vista principal: Formulario de subida de CSV.
     */
    public function index(): View
    {
        return view('roas.index');
    }

    /**
     * Procesa la subida del CSV y lo vincula al usuario.
     * Checklist: Blindaje y Seguridad (Fase 0/1).
     */
    public function store(UploadCsvRequest $request)
    {
        sleep(3);
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $file = $request->file('csv_file');

        try {
            $count = $this->processor->process($file, $user);

            return redirect()->route('dashboard')
                ->with('success', "Success: {$count} transactions processed.");
        } catch (\Throwable $e) {
            // 🛡️ CAMBIO CLAVE: Redirigimos a la ruta GET 'roas.index'
            // Esto limpia la URL en el navegador y evita el error 405
            return redirect()->route('roas.index')
                ->withErrors(['csv_file' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Dashboard de Analíticas.
     * Checklist: Multitenancy & UX Speed (ViewModel).
     */
    /**
     * Dashboard de Analíticas.
     * Checklist: Multitenancy, UX Speed (ViewModel) & Pagination.
     */
    public function dashboard(): View
    {
        /** @var User $user */
        $user = auth()->user();

        // 1. Obtenemos TODO para los cálculos de los KPIs
        $allTransactions = $user->transactions()->get();

        // 2. Obtenemos solo 10 para la tabla
        $paginatedTransactions = $user->transactions()->latest()->paginate(10)->fragment('table-start');

        // 3. Pasamos ambos al ViewModel
        $viewModel = new RoasDashboardViewModel($paginatedTransactions, $allTransactions);

        return view('roas.dashboard', compact('viewModel'));
    }
}
