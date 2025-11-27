<?php

namespace App\Http\Traits;

use Illuminate\Http\Request;

trait RespondsWithJsonOrRedirect
{
    /**
     * Responde con JSON si el request lo solicita, sino redirect con mensaje flash
     *
     * @param Request $request
     * @param bool $success
     * @param string $message
     * @param int $statusCode
     * @param array $extra
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    protected function jsonOrRedirect(
        Request $request, 
        bool $success, 
        string $message, 
        int $statusCode = 200, 
        array $extra = []
    ) {
        if ($request->wantsJson()) {
            $data = ['ok' => $success, 'msg' => $message] + $extra;
            return response()->json($data, $statusCode);
        }

        $type = $success ? 'success' : 'error';
        return back()->with($type, $message);
    }
}
