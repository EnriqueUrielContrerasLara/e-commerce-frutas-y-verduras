<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Dashboard.
 *
 * Architectural model for the dashboard module.
 *
 * No database table or migration has been created for this model on purpose.
 * The dashboard currently aggregates data owned by other modules (inventory,
 * customers, pricing and sales); it will be connected to real data sources
 * once those domains are implemented.
 */
class Dashboard extends Model
{
    //
}
