<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('procedimento_tarefas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cadprincipal_id')->comment('FK logica para cadprincipal.id');
            $table->string('boe', 50)->nullable();
            $table->string('tipo', 20)->default('manual')->comment('oitiva (automatica) ou manual');
            $table->string('titulo', 200);
            $table->string('papel', 30)->nullable()->comment('AUTOR, VITIMA, TESTEMUNHA, CONDUTOR, OUTRO');
            $table->unsignedBigInteger('pessoa_id')->nullable();
            $table->string('chave', 80)->nullable()->comment('chave canonica {pessoa_id}_{PAPEL} para oitivas');
            $table->boolean('aguardando_terceiro')->default(false)->comment('laudo, pericia, resposta de banco...');
            $table->date('data_prevista')->nullable();
            $table->boolean('concluida')->default(false);
            $table->boolean('dispensada')->default(false)->comment('nao conta no percentual (ex: oitiva desnecessaria)');
            $table->text('observacao')->nullable();
            $table->timestamp('concluida_em')->nullable();
            $table->timestamp('dispensada_em')->nullable();
            $table->unsignedBigInteger('criado_por')->nullable();
            $table->timestamps();

            $table->index('cadprincipal_id');
            $table->index(['cadprincipal_id', 'concluida']);
            // chave e unica por procedimento; manual fica NULL (MySQL aceita varios NULL em indice unico)
            $table->unique(['cadprincipal_id', 'chave'], 'uniq_proc_tarefa_chave');
        });
    }

    public function down()
    {
        Schema::dropIfExists('procedimento_tarefas');
    }
};
