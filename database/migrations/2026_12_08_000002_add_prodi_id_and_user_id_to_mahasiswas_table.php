<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            $table->foreignId('prodi_id')->nullable()->after('nama')->constrained('prodis')->nullOnDelete();
        });

        // Safely backfill prodi_id from existing string prodi column without deleting old data
        $mahasiswas = DB::table('mahasiswas')
            ->whereNotNull('prodi')
            ->where('prodi', '!=', '')
            ->whereNull('prodi_id')
            ->get();

        foreach ($mahasiswas as $mhs) {
            $prodiName = trim((string) $mhs->prodi);
            $prodi = DB::table('prodis')
                ->whereRaw('LOWER(nama) = ?', [Str::lower($prodiName)])
                ->first();

            if (! $prodi) {
                $baseKode = Str::upper(Str::substr(preg_replace('/[^A-Za-z0-9]/', '', $prodiName), 0, 6)) ?: 'PRD';
                $kode = $baseKode;
                $counter = 1;
                while (DB::table('prodis')->where('kode', $kode)->exists()) {
                    $kode = $baseKode . $counter;
                    $counter++;
                }

                $prodiId = DB::table('prodis')->insertGetId([
                    'kode' => $kode,
                    'nama' => $prodiName,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $prodiId = $prodi->id;
            }

            DB::table('mahasiswas')
                ->where('id', $mhs->id)
                ->update(['prodi_id' => $prodiId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('prodi_id');
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
