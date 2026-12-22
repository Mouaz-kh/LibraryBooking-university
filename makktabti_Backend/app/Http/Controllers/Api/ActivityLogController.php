<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityLogResource;
use App\Models\ActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['status' => false, 'message' => 'غير مصرح لك بعرض سجل النشاطات'], 403);
        }

        $logs = ActivityLog::with('user')->latest()->paginate(20);

        return response()->json([
            'status' => true,
            'data' => ActivityLogResource::collection($logs)->response()->getData(true),
        ]);
    }
}