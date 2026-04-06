<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['id_client', 'date_comm'])]
class Commande extends Model
{
    use HasFactory;

    // Relation: An order belongs to a user (client)
    public function client()
    {
        return $this->belongsTo(User::class, 'id_client');
    }

    // Relation: An order has many voyages through the pivot table 'billets'
    public function voyages()
    {
        return $this->belongsToMany(Voyage::class, 'billets', 'id_commande', 'id_voyage')
                    ->withPivot('qte')
                    ->withTimestamps();
    }
}