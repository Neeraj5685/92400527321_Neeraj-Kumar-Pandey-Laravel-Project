<?php

namespace App\Http\Controllers;

use App\Models\PassApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocumentController extends Controller
{
    /**
     * Resolve document path based on type requested.
     */
    protected function resolveDocumentPath(PassApplication $application, ?string $type): ?string
    {
        $normalizedType = str_replace('-', '_', strtolower($type ?? ''));

        if ($normalizedType === 'id_card') {
            return $application->id_card_path;
        }

        if ($normalizedType === 'identity_proof') {
            return $application->effective_identity_proof_path;
        }

        // Default: return identity proof or id card or legacy document
        return $application->effective_identity_proof_path ?: $application->id_card_path;
    }

    /**
     * Securely serve applicant supporting documents for viewing in browser.
     */
    public function show(Request $request, int $id, ?string $type = null): BinaryFileResponse
    {
        $application = PassApplication::findOrFail($id);

        // Enforce authorization policy: only admin or owner can access
        Gate::authorize('view', $application);

        $filePath = $this->resolveDocumentPath($application, $type);

        if (!$filePath || !Storage::exists($filePath)) {
            abort(404, 'Document file not found.');
        }

        $fullPath = Storage::path($filePath);

        if ($request->query('download') == 1) {
            return response()->download($fullPath);
        }

        return response()->file($fullPath);
    }

    /**
     * Securely download applicant supporting documents.
     */
    public function download(Request $request, int $id, ?string $type = null): BinaryFileResponse
    {
        $application = PassApplication::findOrFail($id);

        Gate::authorize('view', $application);

        $filePath = $this->resolveDocumentPath($application, $type);

        if (!$filePath || !Storage::exists($filePath)) {
            abort(404, 'Document file not found.');
        }

        $fullPath = Storage::path($filePath);
        $filename = basename($fullPath);

        return response()->download($fullPath, $filename);
    }
}
