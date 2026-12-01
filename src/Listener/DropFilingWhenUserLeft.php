<?php

namespace ErnestDefoe\Pigeonhole\Listener;

use ErnestDefoe\Pigeonhole\Filing;

/**
 * Flarum 2.1 runs leaving a group itself. It removes the member's place in
 * the conversation, and the foreign key takes the filing with it, except in a
 * conversation sent to a user group: there core keeps the place, marked as
 * left, so the filing is removed here. Listened to by class name: the event
 * only exists from 2.1, and on 2.0 Group Messages' leave removes the place.
 */
class DropFilingWhenUserLeft
{
    /** @param mixed $event Flarum\Messages\Dialog\Event\UserLeft */
    public function handle(mixed $event): void
    {
        Filing::query()
            ->where('user_id', $event->user->id)
            ->where('dialog_id', $event->dialog->id)
            ->delete();
    }
}
