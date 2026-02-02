<?php

if (! function_exists('log_activity')) {
    function log_activity($user, $action, $subject = null, array $meta = [])
    {
        $tenantId = $user->tenant_id ?? (app()->bound('currentTenant') ? app('currentTenant')->id : null);

        return \App\Models\ActivityLog::create([
            'tenant_id' => $tenantId,
            'user_id' => $user->id ?? null,
            'action' => $action,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id' => $subject ? $subject->id : null,
            'meta' => $meta,
        ]);
    }
}
