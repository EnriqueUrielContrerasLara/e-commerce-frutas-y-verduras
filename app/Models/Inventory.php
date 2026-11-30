<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Inventory.
 *
 * Architectural model for the inventory management module.
 *
 * The existing database does not yet contain an inventory/products table,
 * so no table, migration or relationship is defined here. This model is the
 * starting point for the future inventory domain and must only be backed by
 * a real table once the business schema is confirmed.
 */
class Inventory extends Model
{
    //
}
