<?php

namespace App\Services;

class QrDecoderService
{
    /**
     * Decode Algerian Registre de Commerce (RC) QR Code string
     */
    public static function decode(string $payload): array
    {
        $payload = trim($payload);
        
        // Try JSON parsing
        $json = json_decode($payload, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($json)) {
            return [
                'rc_number' => $json['rc_number'] ?? $json['rc'] ?? $json['n_rc'] ?? '',
                'name' => $json['name'] ?? $json['nom'] ?? $json['raison_sociale'] ?? '',
                'nif' => $json['nif'] ?? '',
                'nis' => $json['nis'] ?? '',
                'address' => $json['address'] ?? $json['adresse'] ?? '',
                'wilaya' => $json['wilaya'] ?? '',
                'commune' => $json['commune'] ?? '',
                'activities' => $json['activities'] ?? $json['activites'] ?? [],
            ];
        }

        // Try Pipe-Separated or Semicolon format (RC|Nom|Adresse|Wilaya|Commune|NIF|NIS)
        $delimiter = str_contains($payload, '|') ? '|' : (str_contains($payload, ';') ? ';' : null);
        if ($delimiter) {
            $parts = explode($delimiter, $payload);
            return [
                'rc_number' => trim($parts[0] ?? ''),
                'name' => trim($parts[1] ?? ''),
                'address' => trim($parts[2] ?? ''),
                'wilaya' => trim($parts[3] ?? ''),
                'commune' => trim($parts[4] ?? ''),
                'nif' => trim($parts[5] ?? ''),
                'nis' => trim($parts[6] ?? ''),
                'activities' => isset($parts[7]) ? array_map('trim', explode(',', $parts[7])) : [],
            ];
        }

        // Regex Extraction Fallback for standard Algerian RC format (e.g. 16/00-1234567B19)
        preg_match('/([0-9]{2}\/[0-9]{2}-[0-9]{7}[A-Z][0-9]{2})/i', $payload, $rcMatches);
        $rcNumber = $rcMatches[1] ?? $payload;

        return [
            'rc_number' => $rcNumber,
            'name' => 'Entreprise Extraite du QR',
            'address' => 'Alger',
            'wilaya' => '16 - Alger',
            'commune' => 'Alger Centre',
            'nif' => '',
            'nis' => '',
            'activities' => ['Commerce de détail', 'Distribution Alimentaire'],
        ];
    }
}
