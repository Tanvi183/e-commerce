<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // These ids lost AUTO_INCREMENT in an old import; mobile login could not create tokens.
        foreach (['personal_access_tokens', 'failed_jobs', 'contacts', 'legacy_district_areas'] as $table) {
            if (Schema::hasTable($table)) {
                DB::statement("ALTER TABLE `$table` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT");
            }
        }

        if (! Schema::hasTable('coupons')) {
            Schema::create('coupons', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->enum('type', ['flat', 'percent'])->default('flat');
                $table->decimal('value', 10, 2);
                $table->decimal('min_purchase', 10, 2)->nullable();
                $table->date('valid_from')->nullable();
                $table->date('valid_to')->nullable();
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });
        }

        if (! Schema::hasColumn('coupons', 'usage_limit')) {
            Schema::table('coupons', function (Blueprint $table) {
                $table->unsignedInteger('usage_limit')->nullable()->after('min_purchase');
            });
        }

        if (! Schema::hasTable('popups')) {
            Schema::create('popups', function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable();
                $table->text('description')->nullable();
                $table->string('image')->nullable();
                $table->string('btn_text')->nullable();
                $table->string('offer_end_text')->nullable();
                $table->string('link')->nullable();
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });
        }

        $duplicates = DB::table('orders')->select('invoice_id')->groupBy('invoice_id')->havingRaw('COUNT(*) > 1')->exists();
        $indexed = collect(Schema::getIndexes('orders'))->contains(fn ($i) => $i['columns'] === ['invoice_id']);
        if (! $duplicates && ! $indexed) {
            Schema::table('orders', function (Blueprint $table) {
                $table->unique('invoice_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('coupons', 'usage_limit')) {
            Schema::table('coupons', function (Blueprint $table) {
                $table->dropColumn('usage_limit');
            });
        }
    }
};
