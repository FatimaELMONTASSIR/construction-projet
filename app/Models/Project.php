<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_name',
        'budget',
        'duration',
        'entreprise_construction_id',
        'client_id',
        'status',
    ];

    protected $casts = [
        'budget' => 'decimal:2',
        'duration' => 'integer',
    ];

    /**
     * Start the project
     */
    public function start()
    {
        $this->update(['status' => 'started']);
        return "Project {$this->project_name} has been started";
    }

    /**
     * Finish the project
     */
    public function finish()
    {
        $this->update(['status' => 'finished']);
        return "Project {$this->project_name} has been finished";
    }

    /**
     * Relationship: Project belongs to one construction company
     */
    public function entrepriseConstruction()
    {
        return $this->belongsTo(EntrepriseConstruction::class);
    }

    /**
     * Relationship: Project is requested by one client
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Relationship: Project involves multiple employees
     */
    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'employee_project');
    }
}
