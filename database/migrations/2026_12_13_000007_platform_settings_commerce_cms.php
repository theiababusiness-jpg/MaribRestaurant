<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('site_settings')) {
            $strings = [
                'currency_code', 'currency_symbol_ar', 'currency_symbol_en',
                'city_name', 'city_name_en', 'region_name', 'region_name_en', 'country_code',
                'font_family', 'border_radius_preset', 'shadow_preset',
                'dark_background_color', 'dark_surface_color',
                'header_style', 'footer_style',
                'payment_cash_label', 'payment_cash_label_en',
                'payment_moyasar_label', 'payment_moyasar_label_en',
                'payment_myfatoorah_label', 'payment_myfatoorah_label_en',
            ];

            foreach ($strings as $column) {
                if (! Schema::hasColumn('site_settings', $column)) {
                    Schema::table('site_settings', function (Blueprint $table) use ($column) {
                        $table->string($column)->nullable();
                    });
                }
            }

            if (! Schema::hasColumn('site_settings', 'home_sections')) {
                Schema::table('site_settings', function (Blueprint $table) {
                    $table->text('home_sections')->nullable();
                });
            }

            $booleans = [
                'enable_coupons' => false,
                'enable_customer_accounts' => false,
                'payment_cash_enabled' => true,
                'payment_moyasar_enabled' => true,
                'payment_myfatoorah_enabled' => false,
            ];

            foreach ($booleans as $column => $default) {
                if (! Schema::hasColumn('site_settings', $column)) {
                    Schema::table('site_settings', function (Blueprint $table) use ($column, $default) {
                        $table->boolean($column)->default($default);
                    });
                }
            }
        }

        if (! Schema::hasTable('coupons')) {
            Schema::create('coupons', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->string('type')->default('percent');
                $table->decimal('value', 10, 2);
                $table->decimal('min_order_amount', 10, 2)->nullable();
                $table->dateTime('starts_at')->nullable();
                $table->dateTime('ends_at')->nullable();
                $table->unsignedInteger('max_uses')->nullable();
                $table->unsignedInteger('per_customer_limit')->nullable();
                $table->unsignedInteger('used_count')->default(0);
                $table->boolean('is_active')->default(true);
                $table->boolean('first_order_only')->default(false);
                $table->json('applicable_product_ids')->nullable();
                $table->json('applicable_category_ids')->nullable();
                $table->json('applicable_branch_ids')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('coupon_usages')) {
            Schema::create('coupon_usages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('coupon_id')->constrained()->cascadeOnDelete();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('phone')->nullable();
                $table->unsignedBigInteger('order_id')->nullable();
                $table->decimal('discount_amount', 10, 2)->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('pages')) {
            Schema::create('pages', function (Blueprint $table) {
                $table->id();
                $table->string('slug')->unique();
                $table->string('title_ar');
                $table->string('title_en')->nullable();
                $table->text('content_ar')->nullable();
                $table->text('content_en')->nullable();
                $table->string('meta_title_ar')->nullable();
                $table->string('meta_title_en')->nullable();
                $table->string('meta_description_ar')->nullable();
                $table->string('meta_description_en')->nullable();
                $table->boolean('is_published')->default(true);
                $table->boolean('show_in_footer')->default(false);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('addresses')) {
            Schema::create('addresses', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('label')->nullable();
                $table->string('address');
                $table->string('map_address')->nullable();
                $table->decimal('lat', 10, 7)->nullable();
                $table->decimal('lng', 10, 7)->nullable();
                $table->boolean('is_default')->default(false);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('favorites')) {
            Schema::create('favorites', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('product_id')->constrained()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['user_id', 'product_id']);
            });
        }

        if (Schema::hasTable('orders')) {
            foreach (['user_id', 'coupon_id', 'discount_amount'] as $column) {
                if (! Schema::hasColumn('orders', $column)) {
                    Schema::table('orders', function (Blueprint $table) use ($column) {
                        if ($column === 'discount_amount') {
                            $table->decimal($column, 10, 2)->default(0);
                        } elseif ($column === 'coupon_id') {
                            $table->unsignedBigInteger($column)->nullable();
                        } else {
                            $table->unsignedBigInteger($column)->nullable();
                        }
                    });
                }
            }

            if (! Schema::hasColumn('orders', 'coupon_code')) {
                Schema::table('orders', function (Blueprint $table) {
                    $table->string('coupon_code')->nullable();
                });
            }
        }

        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'phone')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('phone')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('favorites');
        Schema::dropIfExists('addresses');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('coupon_usages');
        Schema::dropIfExists('coupons');

        if (Schema::hasTable('orders')) {
            foreach (['user_id', 'coupon_id', 'coupon_code', 'discount_amount'] as $column) {
                if (Schema::hasColumn('orders', $column)) {
                    Schema::table('orders', function (Blueprint $table) use ($column) {
                        $table->dropColumn($column);
                    });
                }
            }
        }

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'phone')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('phone');
            });
        }

        if (Schema::hasTable('site_settings')) {
            $columns = [
                'currency_code', 'currency_symbol_ar', 'currency_symbol_en',
                'city_name', 'city_name_en', 'region_name', 'region_name_en', 'country_code',
                'font_family', 'border_radius_preset', 'shadow_preset',
                'dark_background_color', 'dark_surface_color',
                'header_style', 'footer_style', 'home_sections',
                'enable_coupons', 'enable_customer_accounts',
                'payment_cash_enabled', 'payment_moyasar_enabled', 'payment_myfatoorah_enabled',
                'payment_cash_label', 'payment_cash_label_en',
                'payment_moyasar_label', 'payment_moyasar_label_en',
                'payment_myfatoorah_label', 'payment_myfatoorah_label_en',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('site_settings', $column)) {
                    Schema::table('site_settings', function (Blueprint $table) use ($column) {
                        $table->dropColumn($column);
                    });
                }
            }
        }
    }
};
