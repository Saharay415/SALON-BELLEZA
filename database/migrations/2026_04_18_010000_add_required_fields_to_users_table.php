<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nombre')->nullable()->after('name');
            $table->string('apellido')->nullable()->after('nombre');
            $table->string('telefono', 20)->nullable()->after('password');
            $table->boolean('admin')->default(false)->after('telefono');
            $table->boolean('confirmado')->default(true)->after('admin');
            $table->string('token')->nullable()->after('confirmado');
        });

        DB::table('users')
            ->whereNull('nombre')
            ->update([
                'nombre' => DB::raw('name'),
                'apellido' => '',
                'telefono' => '',
                'confirmado' => true,
            ]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nombre', 'apellido', 'telefono', 'admin', 'confirmado', 'token']);
        });
    }
};
