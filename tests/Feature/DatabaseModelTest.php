<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Evaluation;
use App\Models\EvaluationDetail;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Uji pembuatan pengguna dengan berbagai role dan metode helper-nya.
     */
    public function test_user_roles_and_helpers(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.local',
            'password' => 'secret123',
            'role' => User::ROLE_ADMIN,
        ]);

        $dosen = User::create([
            'name' => 'Dosen User',
            'email' => 'dosen@test.local',
            'password' => 'secret123',
            'role' => User::ROLE_DOSEN,
        ]);

        $asisten = User::create([
            'name' => 'Asisten User',
            'email' => 'asisten@test.local',
            'password' => 'secret123',
            'role' => User::ROLE_ASISTEN,
        ]);

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($admin->isDosen());

        $this->assertTrue($dosen->isDosen());
        $this->assertTrue($dosen->isInstructor());
        $this->assertFalse($dosen->isAdmin());

        $this->assertTrue($asisten->isAsisten());
        $this->assertTrue($asisten->isInstructor());
    }

    /**
     * Uji relasi Eloquent antara User, Report, Evaluation, dan EvaluationDetail.
     */
    public function test_full_eloquent_relationships_and_cascading(): void
    {
        $user = User::create([
            'name' => 'Dosen Penguji',
            'email' => 'penguji@test.local',
            'password' => 'secret123',
            'role' => User::ROLE_DOSEN,
        ]);

        $report = Report::create([
            'user_id' => $user->id,
            'original_name' => 'Laporan_Algoritma.pdf',
            'stored_path' => 'reports/laporan_algoritma.pdf',
            'student_name' => 'Budi Pratama',
            'nim' => '12345678',
            'course' => 'Algoritma & Struktur Data',
            'topic' => 'Binary Search Tree',
            'page_count' => 12,
            'status' => Report::STATUS_COMPLETED,
        ]);

        $this->assertTrue($report->isCompleted());
        $this->assertEquals($user->id, $report->user->id);
        $this->assertCount(1, $user->reports);

        $evaluation = Evaluation::create([
            'report_id' => $report->id,
            'total_score' => 17.00,
            'final_score' => 85.00,
            'category' => 'Baik',
            'conclusion' => 'Laporan berkualitas baik.',
            'limitations' => ['Evaluasi berbasis teks'],
            'recommendations' => ['high' => ['Lengkapi caption']],
        ]);

        $detail = EvaluationDetail::create([
            'evaluation_id' => $evaluation->id,
            'criterion_key' => 'kelengkapan',
            'criterion_name' => 'Kelengkapan Komponen',
            'score' => 5,
            'findings' => 'Semua komponen ada.',
            'evidence' => [['page' => 1, 'detail' => 'Lengkap']],
        ]);

        $this->assertEquals($evaluation->id, $report->evaluation->id);
        $this->assertEquals($report->id, $evaluation->report->id);
        $this->assertCount(1, $evaluation->details);
        $this->assertEquals(100.0, $detail->percentage);

        // Uji Cascade Delete
        $reportId = $report->id;
        $evalId = $evaluation->id;
        $detailId = $detail->id;

        $report->delete();

        $this->assertDatabaseMissing('reports', ['id' => $reportId]);
        $this->assertDatabaseMissing('evaluations', ['id' => $evalId]);
        $this->assertDatabaseMissing('evaluation_details', ['id' => $detailId]);
        // User tetap utuh
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    /**
     * Uji pencatatan log aktivitas.
     */
    public function test_activity_log_record(): void
    {
        $user = User::create([
            'name' => 'Log User',
            'email' => 'loguser@test.local',
            'password' => 'secret123',
            'role' => User::ROLE_ADMIN,
        ]);

        $log = ActivityLog::record($user->id, 'TEST_ACTIVITY', 'Uji coba aktivitas');

        $this->assertDatabaseHas('activity_logs', [
            'id' => $log->id,
            'activity' => 'TEST_ACTIVITY',
            'user_id' => $user->id,
        ]);

        $this->assertEquals($user->name, $log->user->name);
    }
}
