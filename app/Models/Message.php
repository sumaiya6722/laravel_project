<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    // Define the table name (optional if it matches the plural of the model name)
    protected $table = 'messages';
    protected $primaryKey = 'userid';

    // Disable timestamps
    public $timestamps = false;

    // Define the fillable fields for mass assignment
    protected $fillable = ['userid', 'username', 'user_msg', 'admin_msg', 'admin_id'];
}