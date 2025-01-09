<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCostPerHourToBikes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bikes', function (Blueprint $table) {
            $table->float('cost_per_km', 8, 2)->default(0);
            $table->float('cost_per_month', 8, 2)->default(0);
            $table->float('cost_per_hour', 8, 2)->default(2.00);
            $table->float('owner_compensation', 8, 2)->default(0);
        });
        Schema::table('cars', function (Blueprint $table) {
            $table->float('cost_per_hour', 8, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bikes', function (Blueprint $table) {
            $table->dropColumn("cost_per_km");
            $table->dropColumn("cost_per_month");
            $table->dropColumn("cost_per_hour");
            $table->dropColumn("owner_compensation");
        });
        Schema::table('bikes', function (Blueprint $table) {
            $table->dropColumn("cost_per_hour");
        });
    }
}
