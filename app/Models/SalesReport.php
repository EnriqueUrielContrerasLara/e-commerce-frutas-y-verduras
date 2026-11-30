<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * SalesReport.
 *
 * Architectural model for the sales reporting module.
 *
 * The existing database does not yet contain a sales table, so no table,
 * migration or relationship is defined here. This model is the starting point
 * for the future sales reporting domain and must only be backed by a real
 * table once the business schema is confirmed.
 */
class SalesReport extends Model
{
    //
}
