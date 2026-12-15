<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Pushery\SanctumHardening\Support\MigrationLocks;
use Pushery\SQLens\Attributes\SqlensAllowDestructive;

// Drops the table that held the first characters of each secret of a token in Sanctum's own format.
// No code of the package reads or writes it any more: a key carries an identifier of its own, kept in
// `sanctum_hardening_key_ids`, and a token in Sanctum's own format no longer authenticates. down()
// creates the table again, empty, as 2026_11_03_000000_create_sanctum_hardening_token_prefixes_table
// created it.
return new
#[SqlensAllowDestructive(reason: "no code of the package has read or written the table since 0.8.0, and its rows belong to tokens in Sanctum's own format, which no longer authenticate")]
class extends Migration
{
    public function up(): void
    {
        MigrationLocks::bound();

        Schema::dropIfExists('sanctum_hardening_token_prefixes');
    }

    public function down(): void
    {
        MigrationLocks::bound();

        Schema::create('sanctum_hardening_token_prefixes', function (Blueprint $table): void {
            // A string, so a token model keyed by a UUID or a ULID fits as well as one keyed by a number.
            $table->string('token_id', 64)->primary();
            $table->string('display_prefix', 32);
            // dateTimeTz rather than timestamp(): TIMESTAMP on MySQL ends in 2038, and a column without a
            // zone on PostgreSQL stores a wall-clock reading without the zone it was taken in.
            $table->dateTimeTz('created_at')->nullable();
        });
    }
};
