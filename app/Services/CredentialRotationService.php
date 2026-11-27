<?php

namespace App\Services;

use App\Models\VpnCredential;
use App\Models\CredentialHistory;
use App\Models\SystemLog;

class CredentialRotationService
{
    /**
     * Rotate a shared VPN credential slot
     */
    public function rotateCredential(
        VpnCredential $credential,
        string $newUsername,
        string $newPassword,
        bool $keepOldActive = true,
        int $gracePeriodMinutes = 60,
        ?string $rotatedBy = 'admin'
    ): VpnCredential {
        $oldUsername = $credential->username;
        $oldPassword = $credential->password;

        $expiresAt = $keepOldActive ? now()->addMinutes($gracePeriodMinutes) : null;

        // Create history log
        CredentialHistory::create([
            'credential_id' => $credential->id,
            'old_username' => $oldUsername,
            'old_password' => $oldPassword,
            'new_username' => $newUsername,
            'new_password' => $newPassword,
            'rotated_by' => $rotatedBy,
            'keep_old_active_duration_minutes' => $keepOldActive ? $gracePeriodMinutes : 0,
            'expires_at' => $expiresAt,
        ]);

        $credential->update([
            'username' => $newUsername,
            'password' => $newPassword,
            'old_username' => $keepOldActive ? $oldUsername : null,
            'old_password' => $keepOldActive ? $oldPassword : null,
            'keep_old_active_until' => $expiresAt,
            'version' => $credential->version + 1,
            'last_rotated_at' => now(),
        ]);

        SystemLog::log(
            'admin',
            "Credential for '{$credential->display_label}' rotated. Old login retained until: " . ($expiresAt ? $expiresAt->toDateTimeString() : 'None'),
            'warning',
            [
                'slot' => $credential->slot_name,
                'new_user' => $newUsername,
                'grace_minutes' => $keepOldActive ? $gracePeriodMinutes : 0,
            ]
        );

        return $credential;
    }

    /**
     * Clean up expired transition credentials
     */
    public function pruneExpiredGracePeriods(): int
    {
        $expired = VpnCredential::whereNotNull('keep_old_active_until')
            ->where('keep_old_active_until', '<=', now())
            ->get();

        $count = 0;
        foreach ($expired as $cred) {
            $cred->update([
                'old_username' => null,
                'old_password' => null,
                'keep_old_active_until' => null,
            ]);
            $count++;
        }

        return $count;
    }
}
