<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\WalletTransactionResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    // نفس الحدود الموجودة في تطبيق الموبايل
    public const MAX_DEPOSIT_PER_OPERATION = 50000;

    public const MAX_BALANCE = 150000;

    // الرصيد + آخر الحركات
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'status' => true,
            'data' => [
                'balance' => (float) $user->wallet_balance,
                'transactions' => WalletTransactionResource::collection(
                    $user->walletTransactions()->latest("id")->get()
                ),
            ],
        ]);
    }

    // شحن رصيد
    public function deposit(Request $request): JsonResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:'.self::MAX_DEPOSIT_PER_OPERATION],
        ]);

        return $this->move($request->user(), 'deposit', (float) $data['amount'], 'تم شحن الرصيد بنجاح');
    }

    // سحب رصيد
    public function withdraw(Request $request): JsonResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
        ]);

        return $this->move($request->user(), 'withdraw', (float) $data['amount'], 'تم سحب الرصيد بنجاح');
    }

    private function move(User $user, string $type, float $amount, string $successMessage): JsonResponse
    {
        try {
            $user = DB::transaction(function () use ($user, $type, $amount) {
                $user = User::lockForUpdate()->findOrFail($user->id);

                if ($type === 'deposit' && $user->wallet_balance + $amount > self::MAX_BALANCE) {
                    throw new \Exception('الحد الأقصى لرصيد المحفظة هو '.self::MAX_BALANCE.' ل.س');
                }
                if ($type === 'withdraw' && $amount > $user->wallet_balance) {
                    throw new \Exception('رصيد المحفظة غير كافٍ لطلب السحب');
                }

                $user->wallet_balance += $type === 'deposit' ? $amount : -$amount;
                $user->save();

                $user->walletTransactions()->create([
                    'type' => $type,
                    'amount' => $amount,
                    'note' => $type === 'deposit' ? 'شحن رصيد' : 'سحب رصيد',
                ]);

                return $user;
            });
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json([
            'status' => true,
            'message' => $successMessage,
            'data' => ['balance' => (float) $user->wallet_balance],
        ]);
    }
}
