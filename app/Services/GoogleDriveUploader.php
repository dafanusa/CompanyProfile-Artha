<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GoogleDriveUploader
{
    /**
     * Upload a local file to Google Drive via Apps Script Web App webhook
     * or Google Drive REST API v3 OAuth2 refresh token.
     *
     * @return array{id: string, url: string}|null
     */
    public function upload(string $localAbsolutePath, string $targetFilename, string $mimeType, array $meta = []): ?array
    {
        if (! is_file($localAbsolutePath)) {
            return null;
        }

        $webhookUrl = trim((string) config('services.google_drive.webhook_url'));
        if ($webhookUrl !== '') {
            return $this->uploadViaWebhook($webhookUrl, $localAbsolutePath, $targetFilename, $mimeType, $meta);
        }

        $clientId = trim((string) config('services.google_drive.client_id'));
        $clientSecret = trim((string) config('services.google_drive.client_secret'));
        $refreshToken = trim((string) config('services.google_drive.refresh_token'));

        if ($clientId !== '' && $clientSecret !== '' && $refreshToken !== '') {
            return $this->uploadViaOAuthApi(
                $clientId,
                $clientSecret,
                $refreshToken,
                $localAbsolutePath,
                $targetFilename,
                $mimeType
            );
        }

        return null;
    }

    /**
     * @return array{id: string, url: string}|null
     */
    private function uploadViaWebhook(string $webhookUrl, string $localPath, string $filename, string $mimeType, array $meta): ?array
    {
        try {
            $raw = file_get_contents($localPath);
            if ($raw === false) {
                return null;
            }

            $response = Http::timeout(12)->post($webhookUrl, [
                'filename' => $filename,
                'mimeType' => $mimeType,
                'folderId' => config('services.google_drive.folder_id'),
                'applicantName' => $meta['applicant_name'] ?? null,
                'positionTitle' => $meta['position_title'] ?? null,
                'contentBase64' => base64_encode($raw),
            ]);

            if (! $response->successful()) {
                return null;
            }

            $data = $response->json();
            if (! is_array($data) || empty($data['fileId'])) {
                return null;
            }

            return [
                'id' => (string) $data['fileId'],
                'url' => (string) ($data['webViewLink'] ?? "https://drive.google.com/file/d/{$data['fileId']}/view"),
            ];
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }

    /**
     * @return array{id: string, url: string}|null
     */
    private function uploadViaOAuthApi(
        string $clientId,
        string $clientSecret,
        string $refreshToken,
        string $localPath,
        string $filename,
        string $mimeType
    ): ?array {
        try {
            $tokenResponse = Http::timeout(10)->asForm()->post('https://oauth2.googleapis.com/token', [
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'refresh_token' => $refreshToken,
                'grant_type' => 'refresh_token',
            ]);

            $accessToken = $tokenResponse->json('access_token');
            if (! $tokenResponse->successful() || empty($accessToken)) {
                return null;
            }

            $fileBytes = file_get_contents($localPath);
            if ($fileBytes === false) {
                return null;
            }

            $metadata = ['name' => $filename];
            $folderId = trim((string) config('services.google_drive.folder_id'));
            if ($folderId !== '') {
                $metadata['parents'] = [$folderId];
            }

            $boundary = 'abp_drive_' . bin2hex(random_bytes(8));
            $body = "--{$boundary}\r\n"
                . "Content-Type: application/json; charset=UTF-8\r\n\r\n"
                . json_encode($metadata, JSON_UNESCAPED_UNICODE) . "\r\n"
                . "--{$boundary}\r\n"
                . "Content-Type: {$mimeType}\r\n\r\n"
                . $fileBytes . "\r\n"
                . "--{$boundary}--";

            $uploadResponse = Http::timeout(15)
                ->withToken($accessToken)
                ->withBody($body, "multipart/related; boundary={$boundary}")
                ->post('https://www.googleapis.com/upload/drive/v3/files?uploadType=multipart&fields=id,webViewLink');

            if (! $uploadResponse->successful()) {
                return null;
            }

            $fileId = $uploadResponse->json('id');
            if (empty($fileId)) {
                return null;
            }

            return [
                'id' => (string) $fileId,
                'url' => (string) ($uploadResponse->json('webViewLink') ?: "https://drive.google.com/file/d/{$fileId}/view"),
            ];
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }
}
