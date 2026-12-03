<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0775_record', function (Blueprint $table) {
            $table->id();
            $table->string('job_card');
            $table->string('plate_no');
            $table->string('priority_band');
            $table->string('channel_name');
            $table->decimal('money_amount', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0775_record');
    }
};
