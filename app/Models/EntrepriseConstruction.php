<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EntrepriseConstruction extends Model
{
    use HasFactory;

    protected $table = 'entreprise_constructions';

    protected $fillable = [
        'name',
        'address',
    ];

    /**
     * Manage a project
     */
    public function manageProject()
    {
        // Logic for managing projects
        return "Managing projects for " . $this->name;
    }

    /**
     * Relationship: One company manages many projects
     */
    public function projects()
    {
        return $this->hasMany(Project::class, 'entreprise_construction_id');
    }
}
