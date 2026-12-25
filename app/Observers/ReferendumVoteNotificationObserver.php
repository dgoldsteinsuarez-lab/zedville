<?php

namespace App\Observers;

use App\Models\ReferendumVote;
use App\Services\NotificationService;

class ReferendumVoteNotificationObserver
{
    public function __construct(private NotificationService $notifications) {}

    public function created(ReferendumVote $vote): void
    {
        if (! $vote->student_id) {
            return;
        }

        $question = optional($vote->referendum)->title('en') ?? 'the referendum';

        $this->notifications->log(
            (int) $vote->student_id,
            'City Hall',
            'vote_cast',
            'Vote saved',
            "Your vote on \"{$question}\" is saved. It is secret.",
            'clipboard-check',
            'blue',
            $vote
        );
    }
}
