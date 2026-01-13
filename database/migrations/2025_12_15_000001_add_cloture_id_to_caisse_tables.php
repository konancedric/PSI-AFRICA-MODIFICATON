<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Ajouter cloture_id à caisse_entrees
        Schema::table('caisse_entrees', function (Blueprint $table) {
            $table->foreignId('cloture_id')
                  ->nullable()
                  ->after('created_by_username')
                  ->constrained('caisse_clotures')
                  ->onDelete('set null');

            $table->index('cloture_id');
        });

        // Ajouter cloture_id à caisse_sorties
        Schema::table('caisse_sorties', function (Blueprint $table) {
            $table->foreignId('cloture_id')
                  ->nullable()
                  ->after('created_by_username')
                  ->constrained('caisse_clotures')
                  ->onDelete('set null');

            $table->index('cloture_id');
        });

        // Ajouter cloture_id à caisse_depenses si la table existe
        if (Schema::hasTable('caisse_depenses')) {
            Schema::table('caisse_depenses', function (Blueprint $table) {
                if (!Schema::hasColumn('caisse_depenses', 'cloture_id')) {
                    $table->foreignId('cloture_id')
                          ->nullable()
                          ->after('created_by_username')
                          ->constrained('caisse_clotures')
                          ->onDelete('set null');

                    $table->index('cloture_id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('caisse_entrees', function (Blueprint $table) {
            $table->dropForeign(['cloture_id']);
            $table->dropColumn('cloture_id');
        });

        Schema::table('caisse_sorties', function (Blueprint $table) {
            $table->dropForeign(['cloture_id']);
            $table->dropColumn('cloture_id');
        });

        if (Schema::hasTable('caisse_depenses')) {
            Schema::table('caisse_depenses', function (Blueprint $table) {
                if (Schema::hasColumn('caisse_depenses', 'cloture_id')) {
                    $table->dropForeign(['cloture_id']);
                    $table->dropColumn('cloture_id');
                }
            });
        }
    }
};
