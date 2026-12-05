<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria as tabelas para filas de tarefas, lotes e tarefas que falharam.
     */
    public function up(): void
    {
        // Guarda tarefas pendentes e os dados necessários para controlar as tentativas e a execução.
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedSmallInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        // Regista o progresso de grupos de tarefas executados em lote.
        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->integer('total_jobs');
            // Número de tarefas que ainda não terminaram.
            $table->integer('pending_jobs');
            $table->integer('failed_jobs');
            $table->longText('failed_job_ids');
            $table->mediumText('options')->nullable();
            $table->integer('cancelled_at')->nullable();
            $table->integer('created_at');
            $table->integer('finished_at')->nullable();
        });

        // Guarda os detalhes e a exceção das tarefas que não foram concluídas.
        Schema::create('failed_jobs', function (Blueprint $table) {
            // Identificador interno do registo de falha.
            $table->id();
            // Identificador único da tarefa, para evitar registar a mesma falha duas vezes.
            $table->string('uuid')->unique();
            $table->string('connection');
            $table->string('queue');
            // Conteúdo serializado da tarefa, necessário para a poder consultar ou repetir.
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();

            $table->index(['connection', 'queue', 'failed_at']);
        });
    }

    /**
     * Remove as tabelas de filas, lotes e tarefas falhadas.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('failed_jobs');
    }
};
