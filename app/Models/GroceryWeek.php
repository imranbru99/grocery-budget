<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroceryWeek extends Model
{
    protected $table = 'grocery_weeks';

    protected $fillable = ['week_of', 'cap', 'shop_total', 'store', 'over'];

    protected $casts = ['week_of' => 'date', 'cap' => 'decimal:2', 'shop_total' => 'decimal:2', 'over' => 'boolean'];
}
