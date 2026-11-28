<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Task extends Model
{
    // Máximo de caracteres do resultado anterior enviados como contexto (protege a cota da IA).
    public const LIMITE_CONTEXTO = 20000;

    protected $fillable = ['project_id', 'agent_id', 'title', 'description'];

    protected $casts = [
        'completed_at' => 'datetime',
        'handed_off_at' => 'datetime',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function runs()
    {
        return $this->hasMany(TaskRun::class);
    }

    // Etapa anterior: a tarefa que passou o bastão para esta.
    public function originTask()
    {
        return $this->belongsTo(Task::class, 'origin_task_id');
    }

    // Etapa seguinte: a tarefa criada quando esta foi encaminhada.
    public function nextTask()
    {
        return $this->hasOne(Task::class, 'origin_task_id');
    }

    // Agente que recebeu o bastão desta tarefa.
    public function nextAgent()
    {
        return $this->belongsTo(Agent::class, 'next_agent_id');
    }

    public function buildPrompt(): string
    {
        $linhas = [];
        $linhas[] = 'Projeto: ' . $this->project->name;

        if ($this->project->description) {
            $linhas[] = 'Contexto do projeto: ' . $this->project->description;
        }

        if ($this->agent) {
            $linhas[] = 'Agente: ' . $this->agent->name;
            if ($this->agent->role) {
                $linhas[] = "Fun\u{00E7}\u{00E3}o do agente: " . $this->agent->role;
            }
        }

        // Entrega da etapa anterior (passagem de bastão), se houver.
        $origem = $this->originTask;
        if ($origem && $origem->result) {
            $linhas[] = '';
            $linhas[] = 'Entrega da etapa anterior'
                . ($origem->agent ? ' (' . $origem->agent->name . ')' : '')
                . ' - ' . $origem->title . ':';
            $linhas[] = Str::limit($origem->result, self::LIMITE_CONTEXTO, "\n[... texto truncado ...]");
        }

        $linhas[] = '';
        $linhas[] = 'Tarefa: ' . $this->title;

        if ($this->description) {
            $linhas[] = "Descri\u{00E7}\u{00E3}o: " . $this->description;
        }

        $linhas[] = '';
        $linhas[] = "Responda em portugu\u{00EA}s, de forma objetiva e organizada.";

        return implode("\n", $linhas);
    }
}