<?php

namespace App\Console\Commands;

use App\Services\SpendingAutomation;
use Illuminate\Console\Command;

/**
 * The automation of the monthly spending (App\Services\SpendingAutomation): on
 * the 1st, each automated class gets the month's Spending activity and donation.
 * Runs every day: a class back from Autopilot gets them then.
 */
class ApplySpendingAutomation extends Command
{
    protected $signature = 'automation:apply';
    protected $description = 'Give the automated classes this month\'s Spending activity and donation';

    public function handle()
    {
        $given = SpendingAutomation::applyDue();
        foreach ($given as $row) {
            $this->line(sprintf('  %s, %s: %s, Spending 4 %s%s', $row->schoolClass->name, $row->month,
                $row->activity->title ?? 'no Spending activity', $row->spending4, $row->npo_id ? ', donation' : ''));
        }
        $this->comment($given->count() . ' class(es) got this month\'s activities.');

        return self::SUCCESS;
    }
}
