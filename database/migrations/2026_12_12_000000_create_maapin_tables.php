<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('users', fn (Blueprint $t) => $t->string('role')->default('dosen'));
        $make = fn ($name, $cols) => Schema::create($name, function (Blueprint $t) use ($cols) { $t->id(); $cols($t); $t->timestamps(); });
        $make('prodis', function ($t) { $t->string('nama'); $t->string('jenjang'); $t->string('akreditasi')->nullable(); });
        $make('butirs', function ($t) { $t->string('kode'); $t->string('periode'); $t->string('kriteria'); $t->string('uraian'); $t->string('target')->nullable(); });
        $make('dosens', function ($t) { $t->string('nama'); $t->string('nidn')->unique(); $t->string('jabatan')->nullable(); $t->string('pendidikan'); $t->boolean('dtps')->default(false); $t->text('sertifikasi')->nullable(); $t->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete(); });
        $make('stafs', function ($t) { $t->string('nama'); $t->string('jabatan'); $t->string('unit'); });
        $make('mahasiswas', function ($t) { $t->string('nama'); $t->string('nim')->unique(); $t->year('angkatan'); $t->string('status'); $t->decimal('ipk',3,2)->nullable(); });
        $make('dokumens', function ($t) { $t->string('judul'); $t->foreignId('butir_id')->constrained()->cascadeOnDelete(); $t->string('file')->nullable(); $t->string('tautan')->nullable(); $t->boolean('terverifikasi')->default(false); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); });
    }
    public function down(): void {
        foreach (['dokumens','mahasiswas','stafs','dosens','butirs','prodis'] as $n) Schema::dropIfExists($n);
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
