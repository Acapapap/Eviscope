<?php

namespace App\Services;

use App\Models\AuditLog;

class AuditLogger
{
    public static function record(array $data): AuditLog
    {
        return AuditLog::create([
            'user_id' => $data['user_id'] ?? auth()->id(),

            'action_type' => $data['action_type'],

            'action_desc' => $data['action_desc'],

            'module' => $data['module'] ?? null,

            'previous_value' => self::formatValue(
                $data['previous_value'] ?? null
            ),

            'new_value' => self::formatValue(
                $data['new_value'] ?? null
            ),

            'ip_address' => request()->ip(),

            'action_status' => $data['action_status'] ?? 'Success',

            'investigation_case_id' =>
                $data['investigation_case_id'] ?? null,

            'digital_evidence_id' =>
                $data['digital_evidence_id'] ?? null,

            'created_at' => now(),
        ]);
    }

    private static function formatValue($value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (is_array($value) || is_object($value)) {
            $value = (array) $value;

            // Never store sensitive credentials in audit records.
            $sensitiveFields = [
                'password',
                'password_confirmation',
                'current_password',
                'remember_token',
                'api_token',
            ];

            foreach ($sensitiveFields as $field) {
                unset($value[$field]);
            }

            return json_encode(
                $value,
                JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
            );
        }

        return (string) $value;
    }
}
