<?php

namespace App\Http\Controllers\Api\V1\CashRegister;

use App\Application\CashRegister\UseCases\CloseCashRegisterUseCase;
use App\Application\CashRegister\UseCases\OpenCashRegisterUseCase;
use App\Application\CashRegister\UseCases\RecordManualMovementUseCase;
use App\Domain\Entities\CashRegister\DTOs\CloseSessionData;
use App\Domain\Entities\CashRegister\DTOs\CreateMovementData;
use App\Domain\Entities\CashRegister\DTOs\OpenSessionData;
use App\Domain\Interfaces\CashRegister\CashRegisterRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\CashRegister\CloseSessionRequest;
use App\Http\Requests\CashRegister\OpenSessionRequest;
use App\Http\Requests\CashRegister\RecordMovementRequest;
use App\Http\Requests\CashRegister\StoreCashRegisterRequest;
use App\Models\CashRegister as CashRegisterModel;
use App\Models\CashRegisterSession as CashRegisterSessionModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class CashRegisterController extends Controller
{
    public function __construct(
        private readonly CashRegisterRepositoryInterface $cashRegisterRepository,
        private readonly OpenCashRegisterUseCase $openUseCase,
        private readonly CloseCashRegisterUseCase $closeUseCase,
        private readonly RecordManualMovementUseCase $movementUseCase
    ) {}

    public function index(): JsonResponse
    {
        $companyId = Auth::user()->active_company_id;
        $registers = $this->cashRegisterRepository->listRegistersByCompany($companyId);

        return response()->json([
            'data' => array_map(fn ($r) => $r->toPrimitives(), $registers),
        ]);
    }

    public function store(StoreCashRegisterRequest $request): JsonResponse
    {
        $companyId = Auth::user()->active_company_id;
        $model = CashRegisterModel::create([
            'company_id' => $companyId,
            'name' => $request->validated()['name'],
            'status' => 'active',
        ]);

        return response()->json([
            'message' => 'Cash register created successfully',
            'data' => $model,
        ], 201);
    }

    public function openSession(OpenSessionRequest $request): JsonResponse
    {
        $user = Auth::user();
        $validated = $request->validated();

        $dto = new OpenSessionData(
            cash_register_id: (int) $validated['cash_register_id'],
            notes: $validated['notes'] ?? null
        );

        $session = $this->openUseCase->execute($user->id, $user->active_company_id, $dto);

        return response()->json([
            'message' => 'Cash register session opened successfully',
            'data' => $session->toPrimitives(),
        ], 201);
    }

    public function closeSession(CloseSessionRequest $request): JsonResponse
    {
        $user = Auth::user();
        $validated = $request->validated();

        $dto = new CloseSessionData(
            closing_balance_real: isset($validated['closing_balance_real']) ? (float) $validated['closing_balance_real'] : null,
            notes: $validated['notes'] ?? null
        );

        $this->closeUseCase->execute($user->id, $user->active_company_id, $dto);

        return response()->json([
            'message' => 'Cash register session closed successfully',
        ]);
    }

    public function currentSession(): JsonResponse
    {
        $user = Auth::user();
        $activeSession = $this->cashRegisterRepository->findActiveSessionByUser($user->id, $user->active_company_id);

        if (! $activeSession) {
            return response()->json([
                'active' => false,
                'message' => 'No active cash register session found',
            ]);
        }

        // Obtener el modelo Eloquent para estadísticas
        $sessionModel = CashRegisterSessionModel::with(['cashRegister', 'movements.paymentMethod'])->find($activeSession->id);

        $inflows = (float) $sessionModel->movements()->where('direction', 'in')->sum('amount');
        $outflows = (float) $sessionModel->movements()->where('direction', 'out')->sum('amount');

        $calculatedBalance = $activeSession->opening_balance + $inflows - $outflows;

        $movementsSummary = $sessionModel->movements->map(fn ($m) => [
            'id' => $m->id,
            'amount' => (float) $m->amount,
            'direction' => $m->direction,
            'type' => $m->type,
            'payment_id' => $m->payment_id,
            'payment_method' => $m->paymentMethod ? $m->paymentMethod->name : null,
            'notes' => $m->notes,
            'created_at' => $m->created_at->format('Y-m-d H:i:s'),
        ]);

        return response()->json([
            'active' => true,
            'data' => [
                'session' => $activeSession->toPrimitives(),
                'cash_register_name' => $sessionModel->cashRegister->name,
                'summary' => [
                    'opening_balance' => $activeSession->opening_balance,
                    'total_inflows' => $inflows,
                    'total_outflows' => $outflows,
                    'calculated_balance' => $calculatedBalance,
                ],
                'movements' => $movementsSummary,
            ],
        ]);
    }

    public function recordMovement(RecordMovementRequest $request): JsonResponse
    {
        $user = Auth::user();
        $validated = $request->validated();

        $direction = $validated['type'] === 'deposit' ? 'in' : 'out';

        $dto = new CreateMovementData(
            amount: (float) $validated['amount'],
            direction: $direction,
            type: $validated['type'],
            payment_id: null,
            payment_method_id: $validated['payment_method_id'] ?? null,
            notes: $validated['notes'] ?? null
        );

        $movement = $this->movementUseCase->execute($user->id, $user->active_company_id, $dto);

        return response()->json([
            'message' => 'Movement recorded successfully',
            'data' => $movement->toPrimitives(),
        ], 201);
    }
}
