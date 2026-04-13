<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    // Dit vertelt Laravel dat we deze velden veilig mogen opslaan via het formulier
    protected $fillable = [
        'name',
        'email',
        'ticket_path',
    ];
}