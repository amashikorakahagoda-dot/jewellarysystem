<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'store_name', 'currency', 'date_format', 'email', 'phone', 'logo',
        'gold_24k', 'gold_22k', 'gold_18k', 'wastage', 'making_charge', 'auto_update',
        'theme', 'accent_color'
    ];
}
