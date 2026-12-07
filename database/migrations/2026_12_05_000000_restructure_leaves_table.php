<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Step 1 refactor modul leave.
 *
 * Lama : is_approved (NULL/0 = pending, 1 = approved, 2 = rejected)
 *        leave_type_offer (0 = belum diputuskan, 1 = paid, 2 = unpaid)
 * Baru : status (pending|approved|rejected), is_paid (nullable boolean),
 *        approved_by, approved_at, rejection_reason
 */
class RestructureLeavesTable extends Migration
{
    public function up()
    {
        // 1. Tambah kolom baru
        Schema::table('leaves', function (Blueprint $table) {
            $table->string('status', 20)->default('pending')->after('reason');
            $table->boolean('is_paid')->nullable()->after('status');
            $table->unsignedBigInteger('approved_by')->nullable()->after('is_paid');
            $table->timestamp('approved_at')->nullable()->after('approved_by');
            $table->text('rejection_reason')->nullable()->after('approved_at');

            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
            $table->index('status');
        });

        // 2. Pindahkan data lama ke kolom baru
        DB::table('leaves')->where('is_approved', 1)->update(['status' => 'approved']);
        DB::table('leaves')->where('is_approved', 2)->update(['status' => 'rejected']);
        // is_approved NULL / 0 tetap 'pending' (default)

        // is_paid hanya bermakna untuk cuti yang sudah approved
        DB::table('leaves')->where('status', 'approved')->where('leave_type_offer', 1)->update(['is_paid' => true]);
        DB::table('leaves')->where('status', 'approved')->where('leave_type_offer', 2)->update(['is_paid' => false]);
        // approved + offer 0 => is_paid NULL (perlu ditinjau admin), rejected/pending => NULL

        // 3. Hapus kolom lama
        Schema::table('leaves', function (Blueprint $table) {
            $table->dropColumn(['is_approved', 'leave_type_offer']);
        });
    }

    public function down()
    {
        Schema::table('leaves', function (Blueprint $table) {
            $table->tinyInteger('leave_type_offer')->default(0);
            $table->boolean('is_approved')->nullable();
        });

        DB::table('leaves')->where('status', 'approved')->update(['is_approved' => 1]);
        DB::table('leaves')->where('status', 'rejected')->update(['is_approved' => 2]);
        DB::table('leaves')->where('is_paid', true)->update(['leave_type_offer' => 1]);
        DB::table('leaves')->where('is_paid', false)->update(['leave_type_offer' => 2]);

        Schema::table('leaves', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropIndex(['status']);
            $table->dropColumn(['status', 'is_paid', 'approved_by', 'approved_at', 'rejection_reason']);
        });
    }
}