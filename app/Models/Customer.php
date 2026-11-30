<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Customer.
 *
 * Architectural model for the customer management module.
 *
 * The existing database does not yet contain a customers table, so no table,
 * migration or relationship is defined here. This model is the starting point
 * for the future customer domain and must only be backed by a real table once
 * the business schema is confirmed.
 */
class Customer extends Model
{
    //
}
