<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AppSetting;
use App\Models\Complaint;
use App\Models\Project;
use App\Models\Role;
use App\Models\StudentProfile;
use App\Models\StudentRoleEvaluation;
use App\Models\Team;
use App\Models\User;
use Database\Seeders\AppSettingSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UatFindingsRegressionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->seed(AppSettingSeeder::class);
    }

    private function createLockedRegularStudent(string $roleCode, string $nim, ?string $name = null): User
    {
        $role = Role::where('code', $roleCode)->firstOrFail();
        $student = User::factory()->student()->create([
            'status' => 'active',
            'name' => $name ?? fake()->name(),
        ]);

        StudentProfile::create([
            'user_id' => $student->id,
            'nim' => $nim,
            'is_bypass' => false,
            'role_1_id' => $role->id,
        ]);

        StudentRoleEvaluation::create([
            'user_id' => $student->id,
            'score_role_1' => 85.0,
            'recommended_score' => 85.0,
            'recommended_role_id' => $role->id,
            'final_role_id' => $role->id,
            'is_locked' => true,
        ]);

        return $student;
    }

    // #1: Lecturer cannot escalate roles to Master Admin or modify existing Master Admin
    public function test_finding_01_lecturer_cannot_assign_or_modify_master_admin_role(): void
    {
        $lecturer = User::factory()->lecturer()->create();
        $masterAdmin = User::factory()->admin()->create();
        $targetStudent = User::factory()->student()->create();

        Sanctum::actingAs($lecturer);

        $this->patchJson("/api/v1/users/{$targetStudent->id}/role", ['role' => 'admin'])
            ->assertStatus(403);
        $this->assertDatabaseHas('users', [
            'id' => $targetStudent->id,
            'user_role' => UserRole::Student->value,
        ]);

        $this->putJson("/api/v1/stakeholders/{$targetStudent->id}/role", ['role' => 'admin'])
            ->assertStatus(403);
        $this->assertDatabaseHas('users', [
            'id' => $targetStudent->id,
            'user_role' => UserRole::Student->value,
        ]);

        $this->patchJson("/api/v1/users/{$masterAdmin->id}/role", ['role' => 'lecturer'])
            ->assertStatus(403);
        $this->assertDatabaseHas('users', [
            'id' => $masterAdmin->id,
            'user_role' => UserRole::Admin->value,
        ]);

        $this->postJson('/api/v1/users/whitelist', [
            'email' => 'illegal.admin@mail.ugm.ac.id',
            'role' => 'admin',
        ])->assertStatus(403);
        $this->assertDatabaseMissing('users', ['email' => 'illegal.admin@mail.ugm.ac.id']);

        $this->postJson('/api/v1/users/whitelist', [
            'users' => [
                ['email' => 'illegal.bulk.admin@mail.ugm.ac.id', 'role' => 'admin'],
            ],
        ])->assertStatus(403);
        $this->assertDatabaseMissing('users', ['email' => 'illegal.bulk.admin@mail.ugm.ac.id']);

        // Master Admin can assign admin role
        Sanctum::actingAs($masterAdmin);
        $this->patchJson("/api/v1/users/{$targetStudent->id}/role", ['role' => 'admin'])
            ->assertStatus(200)
            ->assertJsonPath('data.user_role', 'admin');
    }

    // #2a: Auto-grouping and reset-grouping are blocked if old regular teams have projects or complaints
    public function test_finding_02_auto_group_and_reset_blocked_when_teams_have_projects_or_complaints(): void
    {
        $lecturer = User::factory()->lecturer()->create();
        $po = User::factory()->practitioner()->create();
        Sanctum::actingAs($lecturer);

        $pm = $this->createLockedRegularStudent('PM', '22/500001/SV/21001');
        $uiux = $this->createLockedRegularStudent('UIUX', '22/500002/SV/21002');
        $fe = $this->createLockedRegularStudent('FE', '22/500003/SV/21003');
        $be = $this->createLockedRegularStudent('BE', '22/500004/SV/21004');

        // Initial auto-grouping succeeds
        $this->postJson('/api/v1/teams/auto-group')->assertStatus(200);
        $team = Team::where('team_type', 'internal')->firstOrFail();

        // Add project to the team
        Project::create([
            'project_name' => 'Proyek Penting UAT',
            'project_owner' => $po->id,
            'project_associate' => 'Mitra UAT',
            'project_team' => $team->id,
        ]);

        // Re-running auto-group and reset-grouping must be blocked (422) without deleting project/team
        $this->postJson('/api/v1/teams/auto-group')
            ->assertStatus(422)
            ->assertJsonPath('data.projects_count', 1);

        $this->postJson('/api/v1/teams/reset-grouping')
            ->assertStatus(422)
            ->assertJsonPath('data.projects_count', 1);

        $this->assertDatabaseHas('teams', ['id' => $team->id]);
        $this->assertDatabaseHas('projects', ['project_team' => $team->id, 'project_name' => 'Proyek Penting UAT']);

        // Remove project and attach complaint instead
        Project::where('project_team', $team->id)->delete();
        $complaint = Complaint::create([
            'reporter_id' => $pm->id,
            'reported_id' => $be->id,
            'team_id' => $team->id,
            'description' => 'Laporan penting anggota tidak responsif',
            'evidence_file_path' => 'complaints/bukti.pdf',
        ]);

        $this->postJson('/api/v1/teams/auto-group')
            ->assertStatus(422)
            ->assertJsonPath('data.complaints_count', 1);

        $this->postJson('/api/v1/teams/reset-grouping')
            ->assertStatus(422)
            ->assertJsonPath('data.complaints_count', 1);

        $this->assertDatabaseHas('complaints', ['id' => $complaint->id, 'team_id' => $team->id]);
    }

    // #2b: Deleting a team preserves complaint records via ON DELETE SET NULL
    public function test_finding_02_deleting_team_preserves_complaints_with_null_team_id(): void
    {
        $lecturer = User::factory()->lecturer()->create();
        Sanctum::actingAs($lecturer);

        $pm = $this->createLockedRegularStudent('PM', '22/500011/SV/21011');
        $be = $this->createLockedRegularStudent('BE', '22/500012/SV/21012');

        $team = Team::create(['team_type' => 'internal', 'is_custom' => true, 'is_locked' => false]);
        $pm->studentProfile->update(['team_id' => $team->id]);
        $be->studentProfile->update(['team_id' => $team->id]);

        $complaint = Complaint::create([
            'reporter_id' => $pm->id,
            'reported_id' => $be->id,
            'team_id' => $team->id,
            'description' => 'Bukti keluhan yang harus tetap tersimpan',
            'evidence_file_path' => 'complaints/bukti2.pdf',
        ]);

        $this->deleteJson("/api/v1/teams/{$team->id}")->assertStatus(200);

        $this->assertDatabaseMissing('teams', ['id' => $team->id]);
        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'team_id' => null,
            'description' => 'Bukti keluhan yang harus tetap tersimpan',
        ]);
    }

    // #3: Release date validated against stored registration date; single date rejected as registration range
    public function test_finding_03_settings_date_validation_uses_stored_dates_and_rejects_single_day_range(): void
    {
        $lecturer = User::factory()->lecturer()->create();
        Sanctum::actingAs($lecturer);

        // Save valid registration window first
        $this->putJson('/api/v1/settings', [
            'registration_timeline' => '18 Desember 2026 - 25 Desember 2026',
            'settings' => [
                'registration_start_date' => '2026-12-18',
                'registration_end_date' => '2026-12-25',
            ],
        ])->assertStatus(200);

        // Separate request with release date earlier than stored registration_start_date -> 422
        $this->putJson('/api/v1/settings', [
            'settings' => [
                'team_release_date' => '15 September 2026',
                'team_release_date_iso' => '2026-09-15',
            ],
        ])->assertStatus(422);

        $this->assertNull(AppSetting::getValue('team_release_date_iso'));

        // Same start and end date (1-day range) -> 422
        $this->putJson('/api/v1/settings', [
            'registration_timeline' => '20 Desember 2026',
            'settings' => [
                'registration_start_date' => '2026-12-20',
                'registration_end_date' => '2026-12-20',
            ],
        ])->assertStatus(422);

        // Valid separate release date (>= registration_start_date) -> 200
        $this->putJson('/api/v1/settings', [
            'settings' => [
                'team_release_date' => '26 Desember 2026',
                'team_release_date_iso' => '2026-12-26',
            ],
        ])
            ->assertStatus(200)
            ->assertJsonPath('data.all_settings.team_release_date_iso', '2026-12-26');
    }

    // #4: Auto-grouping reports unassigned leftover students when role counts are unbalanced
    public function test_finding_04_auto_group_returns_remaining_unassigned_students(): void
    {
        $lecturer = User::factory()->lecturer()->create();
        Sanctum::actingAs($lecturer);

        $this->createLockedRegularStudent('PM', '22/510001/SV/21001', 'PM Satu');
        $this->createLockedRegularStudent('PM', '22/510002/SV/21002', 'PM Dua');
        $this->createLockedRegularStudent('UIUX', '22/510003/SV/21003', 'UIUX Satu');
        $this->createLockedRegularStudent('UIUX', '22/510004/SV/21004', 'UIUX Dua');
        $this->createLockedRegularStudent('FE', '22/510005/SV/21005', 'FE Satu');
        $this->createLockedRegularStudent('FE', '22/510006/SV/21006', 'FE Dua');
        $this->createLockedRegularStudent('BE', '22/510007/SV/21007', 'BE Satu');

        $response = $this->postJson('/api/v1/teams/auto-group');

        $response->assertStatus(200)
            ->assertJsonPath('data.teams_created_count', 1)
            ->assertJsonPath('data.students_grouped_count', 4)
            ->assertJsonPath('data.remaining_students_count', 3)
            ->assertJsonCount(3, 'data.remaining_students')
            ->assertJsonStructure([
                'data' => [
                    'remaining_students' => [
                        '*' => ['user_id', 'name', 'email', 'nim', 'final_role'],
                    ],
                ],
            ]);
    }

    // #8: Exclusive bypass team does not leak member student name as Project Owner
    public function test_finding_08_bypass_team_does_not_show_student_member_as_project_owner(): void
    {
        $lecturer = User::factory()->lecturer()->create();
        $student = User::factory()->student()->create([
            'name' => 'Dev Student Bypass',
            'email' => 'dev.bypass@mail.ugm.ac.id',
        ]);
        StudentProfile::create([
            'user_id' => $student->id,
            'nim' => '22/520001/SV/22001',
            'is_bypass' => false,
        ]);

        Sanctum::actingAs($lecturer);

        $createRes = $this->postJson('/api/v1/teams/exclusive', [
            'team_name' => 'Tim LIDM UAT',
            'project_associate' => 'LIDM - Inovasi Teknologi Digital Pendidikan',
            'members' => [['user_id' => $student->id]],
        ])->assertStatus(201);

        $teamId = $createRes->json('data.id');

        $this->getJson('/api/v1/teams')
            ->assertStatus(200)
            ->assertJsonPath('data.0.id', $teamId)
            ->assertJsonPath('data.0.project.owner_display_name', null)
            ->assertJsonPath('data.0.project.owner', null);

        // Student's own /my-team endpoint also hides placeholder student owner
        Sanctum::actingAs($student);
        $this->getJson('/api/v1/student/my-team')
            ->assertStatus(200)
            ->assertJsonPath('data.team.project.owner_display_name', null)
            ->assertJsonPath('data.team.project.owner', null);

        // When lecturer explicitly inputs a real Project Owner, it is shown
        Sanctum::actingAs($lecturer);
        $this->postJson("/api/v1/teams/{$teamId}/project", [
            'project_name' => 'Tim LIDM UAT',
            'project_owner_name' => 'Ir. Dinar Nugroho Pratomo',
            'project_associate' => 'LIDM - Inovasi Teknologi Digital Pendidikan',
        ])
            ->assertStatus(200)
            ->assertJsonPath('data.owner_display_name', 'Ir. Dinar Nugroho Pratomo');
    }
}
