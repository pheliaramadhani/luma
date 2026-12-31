<?php

use App\Enums\TopicStatus;
use App\Models\Subject;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TopicManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_dapat_menambah_topik_pada_mata_kuliahnya(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();

        $response = $this->actingAs($user)->post(route('topics.store', $subject), [
            'title' => 'Kompleksitas Waktu',
            'description' => 'Big-O.',
            'status' => 'in_progress',
        ]);

        $response->assertRedirect(route('subjects.show', $subject));
        $response->assertSessionHas('status');

        $topic = Topic::query()->sole();
        $this->assertSame($subject->id, $topic->subject_id);
        $this->assertSame(TopicStatus::InProgress, $topic->status);
    }

    public function test_validasi_topik_berlaku(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();

        $this->actingAs($user)
            ->from(route('subjects.show', $subject))
            ->post(route('topics.store', $subject), [
                'title' => '',
                'status' => 'tidak-ada',
            ])
            ->assertSessionHasErrors(['title', 'status']);

        $this->assertDatabaseCount('topics', 0);
    }

    public function test_judul_topik_unik_per_mata_kuliah(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();
        Topic::factory()->for($subject)->create(['title' => 'Himpunan']);

        $this->actingAs($user)
            ->from(route('subjects.show', $subject))
            ->post(route('topics.store', $subject), [
                'title' => 'Himpunan',
                'status' => 'not_started',
            ])
            ->assertSessionHasErrors('title');

        $this->assertDatabaseCount('topics', 1);
    }

    public function test_pengguna_dapat_mengubah_status_topik(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();
        $topic = Topic::factory()->for($subject)->create();

        $response = $this->actingAs($user)->patch(route('topics.status', $topic), [
            'status' => 'completed',
        ]);

        $response->assertRedirect(route('subjects.show', $subject));
        $this->assertSame(TopicStatus::Completed, $topic->fresh()->status);
    }

    public function test_pengguna_dapat_memperbarui_detail_topik(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();
        $topic = Topic::factory()->for($subject)->create(['title' => 'Judul Lama']);

        $response = $this->actingAs($user)->patch(route('topics.update', $topic), [
            'title' => 'Judul Baru',
            'description' => 'Deskripsi baru.',
            'status' => 'in_progress',
        ]);

        $response->assertRedirect(route('subjects.show', $subject));
        $topic->refresh();
        $this->assertSame('Judul Baru', $topic->title);
        $this->assertSame(TopicStatus::InProgress, $topic->status);
    }

    public function test_pengguna_dapat_menghapus_topik(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();
        $topic = Topic::factory()->for($subject)->create();

        $response = $this->actingAs($user)->delete(route('topics.destroy', $topic));

        $response->assertRedirect(route('subjects.show', $subject));
        $this->assertDatabaseMissing('topics', ['id' => $topic->id]);
    }

    public function test_pengguna_tidak_dapat_mengubah_topik_milik_orang_lain(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $subject = Subject::factory()->for($other)->create();
        $topic = Topic::factory()->for($subject)->create(['title' => 'Milik Lain']);

        $this->actingAs($user)->post(route('topics.store', $subject), [
            'title' => 'Sisipan',
            'status' => 'not_started',
        ])->assertForbidden();

        $this->actingAs($user)->patch(route('topics.update', $topic), [
            'title' => 'Diubah',
            'status' => 'completed',
        ])->assertForbidden();

        $this->actingAs($user)->patch(route('topics.status', $topic), [
            'status' => 'completed',
        ])->assertForbidden();

        $this->actingAs($user)->delete(route('topics.destroy', $topic))->assertForbidden();

        $topic->refresh();
        $this->assertSame('Milik Lain', $topic->title);
        $this->assertSame(TopicStatus::NotStarted, $topic->status);
    }

    public function test_admin_tidak_dapat_mengakses_topik_pengguna(): void
    {
        $admin = User::factory()->admin()->create();
        $subject = Subject::factory()->for(User::factory()->create())->create();
        $topic = Topic::factory()->for($subject)->create();

        $this->actingAs($admin)->patch(route('topics.status', $topic), [
            'status' => 'completed',
        ])->assertRedirect(route('admin.dashboard'));
    }
}
