<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\TransactionService;
use App\Http\Resources\TransactionResource;
use App\Http\Requests\Api\StoreTransactionRequest;
use App\Repositories\Interfaces\TransactionRepositoryInterface;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    protected $transactionService;
    protected $transactionRepository;

    public function __construct(
        TransactionService $transactionService,
        TransactionRepositoryInterface $transactionRepository
    ) {
        $this->transactionService = $transactionService;
        $this->transactionRepository = $transactionRepository;
    }


    public function store(StoreTransactionRequest $request): JsonResponse
    {
        try {
            $transaction = $this->transactionService->processTransaction(
                $request->validated(),
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil disimpan',
                'data' => $transaction
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }


    public function show($id)
    {

        $transaction = $this->transactionRepository->find($id);

        return new TransactionResource($transaction);
    }

    public function downloadReceipt($id)
    {
        $transaction = $this->transactionRepository->find($id);

        $pdf = Pdf::loadView('pdf.receipt', compact('transaction'));

        return $pdf->download('struk-' . $transaction->id . '.pdf');
    }
}
