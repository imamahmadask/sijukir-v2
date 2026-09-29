<?php

namespace App\Http\Controllers;

use App\Support\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrivateDocumentController extends Controller
{
    /**
     * Prefixes restricted strictly to admin and staff ('user') roles.
     *
     * @var list<string>
     */
    private const STAFF_ONLY_PREFIXES = [
        'document_jukir/',
        'dokumen_insidentil/',
        'pajak-parkir/',
        'document_tunai/',
    ];

    /**
     * Prefixes accessible to all authenticated operational roles ('admin', 'user', 'korlap').
     *
     * @var list<string>
     */
    private const OPERATIONAL_PREFIXES = [
        'foto_pengaduan/',
    ];

    /**
     * Serve a protected document or attachment after verifying authentication and role permissions.
     */
    public function show(Request $request, string $path): StreamedResponse
    {
        $normalizedPath = ltrim(str_replace('\\', '/', $path), '/');

        abort_if(
            $normalizedPath === '' || str_contains($normalizedPath, '..'),
            403,
            'Path berkas tidak valid.'
        );

        $userRole = $request->user()?->role;
        $isStaffPrefix = $this->startsWithAny($normalizedPath, self::STAFF_ONLY_PREFIXES);
        $isOperationalPrefix = $this->startsWithAny($normalizedPath, self::OPERATIONAL_PREFIXES);

        abort_unless(
            $isStaffPrefix || $isOperationalPrefix,
            403,
            'Kategori berkas tidak diizinkan.'
        );

        if ($isStaffPrefix) {
            abort_unless(
                in_array($userRole, ['admin', 'user'], true),
                403,
                'Akses dokumen ini terbatas untuk staf berwenang.'
            );
        } else {
            abort_unless(
                in_array($userRole, ['admin', 'user', 'korlap'], true),
                403,
                'Akses tidak diizinkan.'
            );
        }

        $disk = null;
        if (Storage::disk('local')->exists($normalizedPath)) {
            $disk = 'local';
        } elseif (Storage::disk('public')->exists($normalizedPath)) {
            $disk = 'public';
        } else {
            abort(404, 'Berkas tidak ditemukan.');
        }

        AuditLogger::log(
            action: 'view_document',
            auditableType: 'Document',
            auditableId: $normalizedPath,
            description: 'Mengakses berkas rahasia/terbatas: '.$normalizedPath,
            metadata: ['disk' => $disk],
        );

        return Storage::disk($disk)->response($normalizedPath, null, [
            'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Delete a stored file from both private ('local') and legacy ('public') disks if it exists.
     */
    public static function deleteStoredFile(?string $path): void
    {
        $clean = trim((string) $path);

        if ($clean === '' || $clean === '-' || str_contains($clean, '..')) {
            return;
        }

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($clean)) {
                Storage::disk($disk)->delete($clean);
            }
        }
    }

    /**
     * @param  list<string>  $prefixes
     */
    private function startsWithAny(string $path, array $prefixes): bool
    {
        foreach ($prefixes as $prefix) {
            if (str_starts_with($path, $prefix)) {
                return true;
            }
        }

        return false;
    }
}
