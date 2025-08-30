<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'position',
        'salary',
    ];

    protected $casts = [
        'salary' => 'decimal:2',
    ];

    /**
     * Employee work method
     */
    public function work()
    {
        return "{$this->name} is working as {$this->position}";
    }

    /**
     * Relationship: Employee can work on multiple projects
     */
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'employee_project');
    }
}
