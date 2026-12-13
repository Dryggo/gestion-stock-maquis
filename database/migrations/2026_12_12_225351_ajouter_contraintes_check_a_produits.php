<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE produits ADD CONSTRAINT chk_produits_prix CHECK (prix >= 0)');
        DB::statement('ALTER TABLE produits ADD CONSTRAINT chk_produits_stock CHECK (stock >= 0)');
        DB::statement('ALTER TABLE produits ADD CONSTRAINT chk_produits_seuil CHECK (seuil_alerte >= 0)');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE produits DROP CONSTRAINT chk_produits_prix');
        DB::statement('ALTER TABLE produits DROP CONSTRAINT chk_produits_stock');
        DB::statement('ALTER TABLE produits DROP CONSTRAINT chk_produits_seuil');
    }
};
