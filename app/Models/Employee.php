<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{

    protected $fillable = [
        'first_name', 'last_name', 'email', 'position',
        'salary', 'hire_date', 'phone'
    ];

    protected $casts = [
        'hire_date' => 'date',
        'salary' => 'decimal:2'
    ];
}
