<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class HealthController extends Controller
{
    /**
     * Retorna o status de saúde da API e conectividade com o banco de dados.
     */
    public function __invoke(): JsonResponse
    {
        $timestamp = now()->toIso8601String();

        try {
            DB::connection()->getPdo();

            return ApiResponse::success([
                'status'    => 'ok',
                'service'   => config('app.name'),
                'database'  => 'connected',
                'timestamp' => $timestamp,
            ], 200, 'API is online and healthy.');
        } catch (Throwable) {
            return ApiResponse::error('Service unavailable.', 503, [
                'status'    => 'error',
                'service'   => config('app.name'),
                'database'  => 'disconnected',
                'timestamp' => $timestamp,
            ]);
        }
    }
}

