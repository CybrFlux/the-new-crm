<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the durable work queue and explainable intelligence ledger.
     */
    public function up(): void
    {
        Schema::create('cybr_rm_research_tasks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('subject_type', 40)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('kind', 100);
            $table->string('dedupe_key', 64)->nullable()->unique();
            $table->text('reason');
            $table->string('status', 30)->default('scheduled');
            $table->integer('priority')->default(0);
            $table->unsignedInteger('budget')->default(4);
            $table->unsignedInteger('spent')->default(0);
            $table->unsignedInteger('attempts')->default(0);
            $table->dateTime('due_at');
            $table->dateTime('leased_until')->nullable();
            $table->string('session_id')->nullable();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('finished_at')->nullable();
            $table->text('outcome')->nullable();
            $table->text('last_error')->nullable();
            $table->unsignedInteger('created_by_id')->nullable();
            $table->timestamps();

            $table->foreign('created_by_id')->references('id')->on('users')->nullOnDelete();
            $table->index(['status', 'due_at', 'leased_until'], 'cybr_rm_tasks_due_idx');
            $table->index(['subject_type', 'subject_id', 'kind'], 'cybr_rm_tasks_subject_idx');
        });

        Schema::create('cybr_rm_facts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('subject_type', 40);
            $table->unsignedBigInteger('subject_id');
            $table->string('field', 100);
            $table->json('value');
            $table->decimal('score', 5, 4);
            $table->string('band', 30)->nullable();
            $table->text('rationale');
            $table->string('method', 100);
            $table->string('source_url', 2048)->nullable();
            $table->string('session_id')->nullable();
            $table->string('status', 30)->default('proposed');
            $table->boolean('auto_apply_eligible')->default(false);
            $table->unsignedBigInteger('research_task_id')->nullable();
            $table->unsignedInteger('decided_by_id')->nullable();
            $table->dateTime('decided_at')->nullable();
            $table->dateTime('observed_at');
            $table->dateTime('superseded_at')->nullable();
            $table->timestamps();

            $table->foreign('research_task_id')->references('id')->on('cybr_rm_research_tasks')->nullOnDelete();
            $table->foreign('decided_by_id')->references('id')->on('users')->nullOnDelete();
            $table->index(['subject_type', 'subject_id', 'field', 'status'], 'cybr_rm_facts_subject_idx');
            $table->index(['status', 'observed_at'], 'cybr_rm_facts_review_idx');
        });

        Schema::create('cybr_rm_evidence', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('fact_id');
            $table->unsignedBigInteger('research_task_id')->nullable();
            $table->string('kind', 100);
            $table->text('detail');
            $table->string('source_url', 2048)->nullable();
            $table->decimal('weight', 5, 4);
            $table->boolean('is_primary')->default(false);
            $table->json('metadata')->nullable();
            $table->dateTime('observed_at');
            $table->timestamps();

            $table->foreign('fact_id')->references('id')->on('cybr_rm_facts')->cascadeOnDelete();
            $table->foreign('research_task_id')->references('id')->on('cybr_rm_research_tasks')->nullOnDelete();
            $table->index(['fact_id', 'kind'], 'cybr_rm_evidence_fact_idx');
        });
    }

    /**
     * Drop the intelligence ledger in dependency order.
     */
    public function down(): void
    {
        Schema::dropIfExists('cybr_rm_evidence');
        Schema::dropIfExists('cybr_rm_facts');
        Schema::dropIfExists('cybr_rm_research_tasks');
    }
};
