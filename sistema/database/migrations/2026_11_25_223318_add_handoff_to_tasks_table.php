<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Etapa anterior da cadeia (quem passou o bastão para esta tarefa).
            $table->foreignId('origin_task_id')->nullable()->constrained('tasks')->nullOnDelete();

            // Para quem esta tarefa foi encaminhada e com qual instrução.
            $table->foreignId('next_agent_id')->nullable()->constrained('agents')->nullOnDelete();
            $table->text('next_instruction')->nullable();

            // Quando foi encaminhada (ou o projeto foi concluído a partir dela).
            $table->timestamp('handed_off_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('origin_task_id');
            $table->dropConstrainedForeignId('next_agent_id');
            $table->dropColumn(['next_instruction', 'handed_off_at']);
        });
    }
};