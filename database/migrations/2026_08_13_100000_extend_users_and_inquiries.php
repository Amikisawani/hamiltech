<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 32)->default('editor')->after('password');
            $table->timestamp('last_login_at')->nullable()->after('remember_token');
            $table->string('last_login_ip', 45)->nullable()->after('last_login_at');
            $table->timestamp('password_changed_at')->nullable()->after('last_login_ip');
        });

        Schema::table('commandes', function (Blueprint $table) {
            $table->string('entreprise')->nullable()->after('telephone');
            $table->string('budget')->nullable()->after('service');
            $table->string('project_type')->nullable()->after('budget');
            $table->string('status', 32)->default('new')->after('message');
            $table->string('ip_address', 45)->nullable()->after('status');
            $table->text('user_agent')->nullable()->after('ip_address');
            $table->timestamp('read_at')->nullable()->after('user_agent');
        });

        Schema::table('message_contacts', function (Blueprint $table) {
            $table->string('telephone')->nullable()->after('email');
            $table->string('entreprise')->nullable()->after('telephone');
            $table->string('status', 32)->default('new')->after('message');
            $table->string('ip_address', 45)->nullable()->after('status');
            $table->text('user_agent')->nullable()->after('ip_address');
            $table->timestamp('read_at')->nullable()->after('user_agent');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'last_login_at', 'last_login_ip', 'password_changed_at']);
        });

        Schema::table('commandes', function (Blueprint $table) {
            $table->dropColumn([
                'entreprise', 'budget', 'project_type', 'status',
                'ip_address', 'user_agent', 'read_at',
            ]);
        });

        Schema::table('message_contacts', function (Blueprint $table) {
            $table->dropColumn([
                'telephone', 'entreprise', 'status',
                'ip_address', 'user_agent', 'read_at',
            ]);
        });
    }
};
