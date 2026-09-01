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
        // 1. Update Clients Table
        Schema::table('clients', function (Blueprint $table) {
            if (!Schema::hasColumn('clients', 'rc_photo_path')) {
                $table->string('rc_photo_path')->nullable();
            }
            if (!Schema::hasColumn('clients', 'second_rc_photo_path')) {
                $table->string('second_rc_photo_path')->nullable();
            }
            if (!Schema::hasColumn('clients', 'client_type')) {
                $table->string('client_type')->default('RETAILER'); // RETAILER, DISTRIBUTOR
            }
            if (!Schema::hasColumn('clients', 'target_wilayas')) {
                $table->json('target_wilayas')->nullable();
            }
            if (!Schema::hasColumn('clients', 'tier')) {
                $table->string('tier')->default('Bronze'); // Bronze, Silver, Gold
            }
            if (!Schema::hasColumn('clients', 'dedicated_driver_id')) {
                $table->unsignedBigInteger('dedicated_driver_id')->nullable();
                $table->foreign('dedicated_driver_id')->references('id')->on('users')->onDelete('set null');
            }
            if (!Schema::hasColumn('clients', 'total_sales')) {
                $table->decimal('total_sales', 15, 2)->default(0.00);
            }
        });

        // 2. Update Users Table
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'assigned_wilayas')) {
                $table->json('assigned_wilayas')->nullable();
            }
            if (!Schema::hasColumn('users', 'assigned_communes')) {
                $table->json('assigned_communes')->nullable();
            }
            if (!Schema::hasColumn('users', 'domain_type')) {
                $table->string('domain_type')->default('DISTRIBUTION'); // DISTRIBUTION, REALIZATION, OTHER
            }
        });

        // 3. Update Products Table
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'pallet_size')) {
                $table->integer('pallet_size')->default(1);
            }
            if (!Schema::hasColumn('products', 'pallet_price_tiers')) {
                $table->json('pallet_price_tiers')->nullable();
            }
        });

        // 4. Update Orders Table
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'scheduled_delivery_date')) {
                $table->date('scheduled_delivery_date')->nullable();
            }
            if (!Schema::hasColumn('orders', 'magasinier_id')) {
                $table->unsignedBigInteger('magasinier_id')->nullable();
                $table->foreign('magasinier_id')->references('id')->on('users')->onDelete('set null');
            }
            if (!Schema::hasColumn('orders', 'loaded_quantity')) {
                $table->integer('loaded_quantity')->default(0);
            }
            if (!Schema::hasColumn('orders', 'loading_status')) {
                $table->string('loading_status')->default('EN_ATTENTE');
            }
        });

        // 5. Magasinier Logs Table
        if (!Schema::hasTable('magasinier_logs')) {
            Schema::create('magasinier_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_id');
                $table->unsignedBigInteger('magasinier_id');
                $table->unsignedBigInteger('driver_id')->nullable();
                $table->integer('ordered_qty');
                $table->integer('loaded_qty');
                $table->boolean('discrepancy_alert')->default(false);
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
                $table->foreign('magasinier_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('driver_id')->references('id')->on('users')->onDelete('set null');
            });
        }

        // 6. Company Settings Table
        if (!Schema::hasTable('company_settings')) {
            Schema::create('company_settings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('supplier_id')->nullable();
                $table->string('subscription_type')->default('Subscription'); // Subscription, OneTime
                $table->decimal('silver_threshold', 15, 2)->default(500000.00);
                $table->decimal('gold_threshold', 15, 2)->default(1500000.00);
                $table->timestamps();

                $table->foreign('supplier_id')->references('id')->on('users')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_settings');
        Schema::dropIfExists('magasinier_logs');
    }
};
