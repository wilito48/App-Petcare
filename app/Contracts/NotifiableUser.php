<?php

namespace App\Contracts;

use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Pagination\LengthAwarePaginator;

interface NotifiableUser
{
    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany|DatabaseNotification
     */
    public function notifications();

    /**
     * @return \Illuminate\Database\Eloquent\Collection|DatabaseNotification[]
     */
    public function unreadNotifications();

    /**
     * @return \Illuminate\Database\Eloquent\Collection|DatabaseNotification[]
     */
    public function readNotifications();
}