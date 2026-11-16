<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * What Calendar > «+ Add activity» created was saved as required or optional,
 * but no student could complete it: a required one fined the whole class and
 * cost everyone the Engagement badge (found 2026-11-15; Daniel: "Soluciona lo
 * del calendario, debe estar todo sincronizado"). The calendar now adds only
 * notices (App\Services\CalendarSync); the ones still running become notices
 * too. Those that ended stay as they were, with the badges already given.
 */
return new class extends Migration {
    /** The titles the activity screens give their events (App\Support\CalendarTitle). */
    private const SCREENS = ['Needs, Wants & Savings Match', 'Emergency Fund', 'Spending budget activity', 'Low spending activity',
        'Substitute Goods: My Shopping Basket', 'Monthly plan', 'Monthly Donation'];

    public function up()
    {
        DB::table('calendar_events')
            ->whereNotNull('position')
            ->where('end', '>', now())
            ->whereNotIn('title', self::SCREENS)
            ->where('title', 'not like', 'task-%')
            ->where('title', 'not like', 'library-%')
            ->where('title', 'not like', 'exam-%')
            ->where('title', 'not like', 'easy-%')
            ->update(['position' => null]);
    }

    public function down()
    {
        // which were required and which optional is not kept: nothing to put back
    }
};
