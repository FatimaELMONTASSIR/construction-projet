<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'client_type',
    ];

    /**
     * Request a project
     */
    public function requestProject()
    {
        return "Client {$this->name} has requested a new project";
    }

    /**
     * Relationship: Client can have multiple projects
     */
    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
