<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Pricing.
 *
 * Architectural model for the price administration module.
 *
 * The existing database does not yet contain a prices table, so no table,
 * migration or relationship is defined here. This model is the starting point
 * for the future pricing domain and must only be backed by a real table once
 * the business schema is confirmed.
 */
class Pricing extends Model
{
    //
}
