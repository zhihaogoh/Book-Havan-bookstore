<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminRegistrationTest extends TestCase
{
    public function test_admin_registration_persists_the_default_role(): void
    {
        $this->assertSame('sqlite', DB::connection()->getDriverName());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());

        // Isolate this regression from the application's MySQL-only SET columns.
        Schema::create('admin', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('email')->unique();
            $table->string('password');
            $table->boolean('status')->default(false);
            $table->string('phone_number')->nullable();
            $table->string('user_role')->default('admin')->nullable();
            $table->timestamps();
        });
        $migration = require database_path('migrations/2026_12_23_000000_rename_user_role_to_admin_role_on_admin_table.php');
        $migration->up();

        $this->postJson('/api/admin', [
            'first_name' => 'Test',
            'last_name' => 'Administrator',
            'email' => 'admin@example.test',
            'password' => 'test-password-123',
            'status' => true,
        ])->assertCreated()->assertJsonPath('admin.admin_role', 'admin');

        $this->assertDatabaseHas('admin', [
            'email' => 'admin@example.test',
            'admin_role' => 'admin',
        ]);
        $admin = Admin::where('email', 'admin@example.test')->firstOrFail();
        $this->assertTrue(Hash::check('test-password-123', $admin->password));

        $migration->down();
        $this->assertDatabaseHas('admin', ['email' => 'admin@example.test', 'user_role' => 'admin']);
    }
}
