<?php

namespace ItmoSoft\Health\Http\Controllers;

use Illuminate\Http\JsonResponse;
use ItmoSoft\Health\HealthManager;

class HealthController
{
    public function __invoke(HealthManager $health): JsonResponse
    {
        $result = $health->summary();

        return response()->json($result, $result['status'] === 'critical' ? 503 : 200);
    }

    public function live(): JsonResponse
    {
        return response()->json(['status' => 'alive'], 200);
    }

    public function ready(HealthManager $health): JsonResponse
    {
        $result = $health->summary();

        return response()->json($result, $result['status'] === 'critical' ? 503 : 200);
    }
}
