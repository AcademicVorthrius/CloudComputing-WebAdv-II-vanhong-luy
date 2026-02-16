<?php

namespace App\Http\Controllers\API\Backend;

use App\Http\Controllers\Controller;
use App\Http\Resources\Backend\CertificateResource;
use App\Models\Certificate;

class CertificateApiController extends Controller
{

    public function index()
    {
    $certificate = Certificate::all();

    return CertificateResource::collection($certificate);
    }

    public function show(Certificate $certificate)
    {
        return new CertificateResource($certificate);
    }

    public function delete(Certificate $certificate)
    {
        $question->delete();

        return response()->json([
            'message' => 'Certificate deleted successfully.'
        ], 200);
    }
}

