<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->string('code_delivery')->unique();
            $table->timestamp('dateTimeDelivery')->useCurrent();
            $table->string('statut');
            $table->string('type');
            $table->string('construction_site');
            $table->integer('N_lines');
            $table->integer('print_count');
            $table->unsignedBigInteger('site_code')->nullable();
            $table->string('external_driver_name')->nullable();
            $table->string('external_customer_name')->nullable();
            $table->string('external_vehicle_registration')->nullable();
            $table->string('customer_code')->nullable();
            $table->string('customer_social_reason')->nullable();

            // Chauffeur
            $table->string('driver_matricule')->nullable();
            $table->string('driver_name')->nullable();

            // Véhicule
            $table->string('vehicle_matricule')->nullable();
            $table->string('vehicle_type')->nullable();
            $table->decimal('vehicle_capacity')->nullable();

            // Produit
            for ($i = 1; $i <= 2; $i++) {
                $table->string("product_{$i}_code")->nullable();
                $table->text("product_{$i}_description")->nullable();
                $table->decimal("product_{$i}_quantity", 8, 2)->nullable();
                $table->string("product_{$i}_unit")->nullable();
            }
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('deliveries', function (Blueprint $table) {
            // Champs client
            $table->dropColumn('customer_code');
            $table->dropColumn('customer_social_reason');

            // Chauffeur
            $table->dropColumn('driver_matricule');
            $table->dropColumn('driver_name');

            // Véhicule
            $table->dropColumn('vehicle_matricule');
            $table->dropColumn('vehicle_type');
            $table->dropColumn('vehicle_capacity');

            // Produit
            for ($i = 1; $i <= 2; $i++) {
                $table->dropColumn("product_{$i}_code");
                $table->dropColumn("product_{$i}_description");
                $table->dropColumn("product_{$i}_quantity");
                $table->dropColumn("product_{$i}_unit");
            }
        });
    }
};
