<?php

namespace App\Http\Controllers;

use App\Models\{Sale, Company};
use App\Repositories\SaleRepository;
use App\Services\{SaleService, PdfService};
use App\Http\Requests\StoreSaleRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SaleController extends Controller
{
    public function __construct(
        private SaleService $saleService,
        private SaleRepository $repository,
        private PdfService $pdfService
    ) {
        $this->middleware(['auth','verified','role:admin|vet']);
        $this->authorizeResource(Sale::class, 'sale');
    }

    public function index(Request $request)
    {
        $filters = $request->only(['metodo_pago', 'canal', 'desde', 'hasta', 'q']);
        $sales = $this->repository->getFiltered($filters);
        $formData = $this->repository->getFormData();

        return view('sales.index', array_merge(compact('sales'), $formData));
    }

    public function create()
    {
        $data = $this->repository->getFormData();
        return view('sales.create', $data);
    }

    public function store(StoreSaleRequest $request)
    {
        try {
            $sale = $this->saleService->createSale(
                $request->validated(),
                $request->input('items'),
                Auth::id()
            );

            return redirect()
                ->route('sale.show', $sale)
                ->with('message', '¡Venta registrada correctamente!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function show(Sale $sale)
    {
        $sale->load(['items.product', 'user', 'owner']);
        $company = Company::first();
        return view('sales.show', compact('sale','company'));
    }

    public function print(Sale $sale)
    {
        $this->authorize('view', $sale);

        $company  = Company::first();
        $logoPath = $company?->logo && \Storage::disk('public')->exists($company->logo)
            ? asset('storage/'.$company->logo)
            : asset('img/logo-default/logo-default.jpg');

        return view('sales.print', compact('sale','company','logoPath'));
    }

    public function pdf(Sale $sale)
    {
        $this->authorize('view', $sale);
        $sale->load(['user','items','owner']);

        $orientation = request()->query('o', 'portrait');
        if (!in_array($orientation, ['portrait','landscape'])) {
            $orientation = 'portrait';
        }

        $company  = Company::first();
        $logoPath = public_path('img/logo-default/petcare.png');

        return $this->pdfService->download(
            'pdf.sale',
            compact('sale', 'logoPath', 'company', 'orientation'),
            "venta-{$sale->id}.pdf",
            'A4',
            $orientation
        );
    }

    public function cancel(Request $request, Sale $sale)
    {
        $this->authorize('delete', $sale);

        try {
            $this->saleService->cancelSale($sale);
            
            return redirect()
                ->route('sale.show', $sale)
                ->with('message', '¡Venta anulada y stock restaurado correctamente!');

        } catch (\Exception $e) {
            return back()->with('message', $e->getMessage());
        }
    }
    
    public function markAsDelivered(Sale $sale)
    {
        if ($sale->estado !== 'PENDIENTE_ENTREGA') {
            return back()->withErrors(['error' => 'Esta venta ya fue entregada o no está pendiente.']);
        }

        $sale->update(['estado' => 'COMPLETADA']);

        return redirect()->route('sale.show', $sale)
            ->with('message', '¡Venta marcada como entregada exitosamente!');
    }

    public function generateInvoice(Sale $sale)
    {
        $this->authorize('view', $sale);
        $sale->load(['items', 'user', 'owner']);
        
        $company = Company::first();

        return $this->pdfService->download(
            'pdf.invoice',
            compact('sale', 'company'),
            "boleta-{$sale->id}.pdf"
        );
    }
}
