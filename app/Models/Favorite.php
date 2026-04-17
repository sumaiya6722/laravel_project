<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'pet_id'];

    // Define the relationship with the User (registers)
    public function user()
    {
        return $this->belongsTo(Register::class);
    }

    // Define the relationship with the Pet (pet_information)
    public function pet()
    {
        return $this->belongsTo(Pet::class, 'pet_id');
    }
}
