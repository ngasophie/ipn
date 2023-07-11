<?php

namespace Module\Recruitment\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \Module\Recruitment\Models\CandidateLog */
class CandidateLogResource extends JsonResource
{
    public function toArray(Request $request): string
    {
        $data = [
            'datetime'  => $this->created_at->format(config('config.datetime_format')),
            'action'    => $this->action,
            'desc'      => $this->desc,
            'old_value' => $this->old_value,
            'new_value' => $this->new_value,
            ...$this->additional,
        ];

        $user = $this->user ?? $this->additional['user'];

        if (0 != $this->created_by) {
            // User Erp
            $data['user'] = \Str::title($user['fullname']) . " ({$user['username']}) - {$user['station']['name']}";
        } else {
            // candidate user
            $data['user'] = \Str::title($user['fullname']);
        }

        // module/Recruitment/Resources/lang/vi/candidate_logs.php
        $transKey = 'recruitment::candidate_logs.messages.' . $this->action;
        $message  = __($transKey, $data);
        if ($message == $transKey) {
            $message = __('recruitment::candidate_logs.messages.default', $data);
        }

        return $message;
    }
}
