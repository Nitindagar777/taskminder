<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use App\Models\Task;
use App\Models\Reminder;
use App\Models\TaskNote;
use App\Models\ActivityLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Carbon\Carbon;

class TaskReminderSystemTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        // Create a default user for testing
        $this->user = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'timezone' => 'UTC',
        ]);
    }

    /**
     * Test Category CRUD Operations.
     */
    public function test_category_crud_flow(): void
    {
        // 1. Create a category
        $response = $this->actingAs($this->user)
            ->post(route('categories.store'), [
                'name' => 'Work',
                'color' => '#3b82f6',
                'icon' => 'fa-briefcase',
            ]);

        $response->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', [
            'user_id' => $this->user->id,
            'name' => 'Work',
            'color' => '#3b82f6',
            'icon' => 'fa-briefcase',
        ]);

        $category = Category::where('name', 'Work')->first();

        // 2. Update category
        $response = $this->actingAs($this->user)
            ->put(route('categories.update', $category), [
                'name' => 'Personal Work',
                'color' => '#ef4444',
                'icon' => 'fa-user',
            ]);

        $response->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Personal Work',
            'color' => '#ef4444',
            'icon' => 'fa-user',
        ]);

        // 3. Delete category
        $response = $this->actingAs($this->user)
            ->delete(route('categories.destroy', $category));

        $response->assertRedirect(route('categories.index'));
        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    /**
     * Test Task CRUD & Soft Delete Flow.
     */
    public function test_task_crud_and_soft_delete(): void
    {
        $category = Category::create([
            'user_id' => $this->user->id,
            'name' => 'Work',
            'color' => '#3B82F6',
            'icon' => 'fa-briefcase',
        ]);

        // 1. Create Task
        $response = $this->actingAs($this->user)
            ->post(route('tasks.store'), [
                'title' => 'Write Reports',
                'description' => 'Write Q1 reports',
                'category_id' => $category->id,
                'priority' => 'high',
                'status' => 'pending',
                'due_date' => Carbon::now()->addDays(2)->format('Y-m-d'),
                'due_time' => '14:30',
                'tags' => 'report,q1',
                'color' => '#ef4444',
            ]);

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseHas('tasks', [
            'title' => 'Write Reports',
            'priority' => 'high',
            'status' => 'pending',
            'color' => '#ef4444',
        ]);

        $task = Task::where('title', 'Write Reports')->first();
        $this->assertContains('report', $task->tags);

        // 2. Update Task
        $response = $this->actingAs($this->user)
            ->put(route('tasks.update', $task), [
                'title' => 'Write Detailed Reports',
                'description' => 'Write Q1 reports in detail',
                'category_id' => $category->id,
                'priority' => 'critical',
                'status' => 'in_progress',
                'due_date' => Carbon::now()->addDays(3)->format('Y-m-d'),
                'due_time' => '15:00',
                'tags' => 'report,q1,updated',
                'color' => '#9333ea',
            ]);

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Write Detailed Reports',
            'priority' => 'critical',
            'status' => 'in_progress',
        ]);

        // 3. Soft Delete Task
        $response = $this->actingAs($this->user)
            ->delete(route('tasks.destroy', $task));

        $response->assertRedirect(route('tasks.index'));
        $this->assertSoftDeleted($task);

        // Verify it appears in Trash view
        $response = $this->actingAs($this->user)->get(route('tasks.trash'));
        $response->assertOk();
        $response->assertSee('Write Detailed Reports');

        // 4. Restore Task
        $response = $this->actingAs($this->user)
            ->post(route('tasks.restore', $task->id));

        $response->assertRedirect(route('tasks.trash'));
        $this->assertNull($task->fresh()->deleted_at);

        // 5. Force Delete Task
        // Soft delete it again first
        $task->delete();
        $response = $this->actingAs($this->user)
            ->delete(route('tasks.force-delete', $task->id));

        $response->assertRedirect(route('tasks.trash'));
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    /**
     * Test Duplicate Action.
     */
    public function test_task_duplication(): void
    {
        $task = Task::create([
            'user_id' => $this->user->id,
            'title' => 'Original Task',
            'description' => 'Original description',
            'priority' => 'medium',
            'status' => 'in_progress',
            'due_date' => Carbon::now()->addDay()->format('Y-m-d'),
            'color' => '#3b82f6',
        ]);

        $response = $this->actingAs($this->user)
            ->post(route('tasks.duplicate', $task->id));

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseHas('tasks', [
            'title' => 'Copy of Original Task',
            'status' => 'pending', // Replicated status should reset to pending
            'description' => 'Original description',
        ]);
    }

    /**
     * Test Bulk Actions.
     */
    public function test_task_bulk_actions(): void
    {
        $task1 = Task::create([
            'user_id' => $this->user->id,
            'title' => 'Task One',
            'priority' => 'low',
            'status' => 'pending',
        ]);

        $task2 = Task::create([
            'user_id' => $this->user->id,
            'title' => 'Task Two',
            'priority' => 'low',
            'status' => 'in_progress',
        ]);

        // Bulk complete
        $response = $this->actingAs($this->user)
            ->post(route('tasks.bulk'), [
                'ids' => [$task1->id, $task2->id],
                'bulk_action' => 'complete',
            ]);

        $response->assertRedirect(route('tasks.index'));
        $this->assertEquals('completed', $task1->fresh()->status);
        $this->assertEquals('completed', $task2->fresh()->status);

        // Bulk delete
        $response = $this->actingAs($this->user)
            ->post(route('tasks.bulk'), [
                'ids' => [$task1->id, $task2->id],
                'bulk_action' => 'delete',
            ]);

        $response->assertRedirect(route('tasks.index'));
        $this->assertSoftDeleted($task1);
        $this->assertSoftDeleted($task2);
    }

    /**
     * Test Kanban drag-and-drop reordering endpoint.
     */
    public function test_kanban_reorder_via_ajax(): void
    {
        $task = Task::create([
            'user_id' => $this->user->id,
            'title' => 'Board Task',
            'priority' => 'medium',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->user)
            ->postJson(route('tasks.reorder'), [
                'id' => $task->id,
                'status' => 'in_progress',
            ]);

        $response->assertOk();
        $response->assertJson(['success' => true]);
        $this->assertEquals('in_progress', $task->fresh()->status);
    }

    /**
     * Test Task Public Sharing and expiry.
     */
    public function test_task_public_sharing_and_access(): void
    {
        $task = Task::create([
            'user_id' => $this->user->id,
            'title' => 'Shareable Task',
            'priority' => 'high',
            'status' => 'pending',
        ]);

        // 1. Generate share link
        $response = $this->actingAs($this->user)
            ->postJson(route('tasks.share.generate', $task->id), [
                'expiry' => '1hr',
            ]);

        $response->assertOk();
        $response->assertJsonStructure(['success', 'share_url', 'expires_at']);

        $task->refresh();
        $token = $task->share_token;
        $this->assertNotNull($token);

        // 2. Access shared link anonymously (No actingAs)
        $response = $this->get(route('tasks.share.view', $token));
        $response->assertOk();
        $response->assertSee('Shareable Task');

        // 3. Test expired share link
        $task->update([
            'share_expires_at' => Carbon::now()->subMinutes(5),
        ]);

        $response = $this->get(route('tasks.share.view', $token));
        $response->assertStatus(410); // HTTP 410 Gone / Expired
    }

    /**
     * Test Task Notes creation and deletion via AJAX.
     */
    public function test_task_notes_ajax(): void
    {
        $task = Task::create([
            'user_id' => $this->user->id,
            'title' => 'Task for Notes',
            'priority' => 'medium',
            'status' => 'pending',
        ]);

        // 1. Create a note
        $response = $this->actingAs($this->user)
            ->postJson(route('notes.store'), [
                'task_id' => $task->id,
                'content' => 'This is an important comment.',
            ]);

        $response->assertOk();
        $response->assertJsonStructure(['success', 'note' => ['id', 'content', 'created_at']]);

        $this->assertDatabaseHas('task_notes', [
            'task_id' => $task->id,
            'user_id' => $this->user->id,
            'content' => 'This is an important comment.',
        ]);

        $note = TaskNote::first();

        // 2. Delete a note
        $response = $this->actingAs($this->user)
            ->deleteJson(route('notes.destroy', $note->id));

        $response->assertOk();
        $response->assertJson(['success' => true]);
        $this->assertDatabaseMissing('task_notes', ['id' => $note->id]);
    }

    /**
     * Test CSV Task Import.
     */
    public function test_csv_task_import(): void
    {
        $csvContent = "title,description,priority,status,due_date,due_time,tags\n"
                    . "CSV Task 1,CSV Description 1,critical,in_progress,2026-12-31,10:00,\"csv,import\"\n"
                    . "CSV Task 2,CSV Description 2,low,pending,2026-11-30,12:00,\"csv\"\n";

        Storage::fake('local');
        $file = UploadedFile::fake()->createWithContent('tasks.csv', $csvContent);

        $response = $this->actingAs($this->user)
            ->post(route('tasks.import'), [
                'csv_file' => $file,
            ]);

        $response->assertRedirect(route('tasks.index'));
        $task1 = Task::where('title', 'CSV Task 1')->first();
        $this->assertNotNull($task1);
        $this->assertEquals((string) $this->user->id, (string) $task1->user_id);
        $this->assertEquals('critical', $task1->priority);
        $this->assertEquals('in_progress', $task1->status);
        $this->assertEquals('2026-12-31', $task1->due_date->format('Y-m-d'));
        $this->assertEquals('10:00', $task1->due_time);

        $task2 = Task::where('title', 'CSV Task 2')->first();
        $this->assertNotNull($task2);
        $this->assertEquals((string) $this->user->id, (string) $task2->user_id);
        $this->assertEquals('low', $task2->priority);
        $this->assertEquals('pending', $task2->status);
        $this->assertEquals('2026-11-30', $task2->due_date->format('Y-m-d'));
        $this->assertEquals('12:00', $task2->due_time);
    }

    /**
     * Test PDF Export response headers.
     */
    public function test_pdf_export(): void
    {
        $task = Task::create([
            'user_id' => $this->user->id,
            'title' => 'PDF Report Task',
            'priority' => 'medium',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('tasks.export-pdf', $task->id));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
        $response->assertHeader('Content-Disposition', 'attachment; filename="task-' . $task->id . '-pdf-report-task.pdf"');
    }

    /**
     * Test Reminder polling & status actions.
     */
    public function test_reminder_actions(): void
    {
        $task = Task::create([
            'user_id' => $this->user->id,
            'title' => 'Alert Task',
            'priority' => 'medium',
            'status' => 'pending',
        ]);

        $reminder = Reminder::create([
            'task_id' => $task->id,
            'user_id' => $this->user->id,
            'remind_at' => Carbon::now()->subMinutes(1),
            'channel' => 'both',
            'is_sent' => false,
            'message' => 'Pending Alert!',
        ]);

        // 1. Real-time browser pending reminders polling API
        $response = $this->actingAs($this->user)
            ->get(route('reminders.pending'));

        $response->assertOk();
        $response->assertJsonFragment(['id' => $reminder->id, 'message' => 'Pending Alert!']);

        // 2. Snooze reminder
        $response = $this->actingAs($this->user)
            ->postJson(route('reminders.snooze', $reminder->id), [
                'snooze_time' => '15min',
            ]);

        $response->assertOk();
        $response->assertJson(['success' => true]);
        
        $reminder->refresh();
        $this->assertFalse($reminder->is_sent);
        $this->assertTrue(Carbon::parse($reminder->remind_at)->gt(Carbon::now()->addMinutes(14)));

        // 3. Dismiss reminder
        $response = $this->actingAs($this->user)
            ->postJson(route('reminders.dismiss', $reminder->id));

        $response->assertOk();
        $response->assertJson(['success' => true]);
        
        $reminder->refresh();
        $this->assertTrue($reminder->is_sent);
        $this->assertNotNull($reminder->sent_at);
    }

    /**
     * Test Task Recurrence Generation mechanism.
     */
    public function test_task_recurrence_on_completion(): void
    {
        $task = Task::create([
            'user_id' => $this->user->id,
            'title' => 'Weekly Team Sync',
            'description' => 'Weekly synchronization meeting',
            'priority' => 'medium',
            'status' => 'in_progress',
            'due_date' => '2026-05-21',
            'due_time' => '10:00',
            'is_recurring' => true,
            'recurrence_pattern' => [
                'frequency' => 'weekly',
                'interval' => 1,
            ],
            'color' => '#10B981',
            'tags' => ['meeting', 'sync'],
        ]);

        // Complete the task, which triggers booted observer to generate the next instance
        $this->actingAs($this->user)
            ->put(route('tasks.update', $task), [
                'title' => 'Weekly Team Sync',
                'priority' => 'medium',
                'status' => 'completed',
                'due_date' => '2026-05-21',
                'due_time' => '10:00',
                'is_recurring' => true,
                'recurrence_pattern' => [
                    'frequency' => 'weekly',
                    'interval' => 1,
                ],
                'color' => '#10B981',
                'tags' => 'meeting,sync',
            ]);

        $task->refresh();
        $this->assertEquals('completed', $task->status);
        $this->assertNotNull($task->completed_at);

        // Verify the next task was auto-generated one week later
        $nextTask = Task::where('title', 'Weekly Team Sync')->where('status', 'pending')->first();
        $this->assertNotNull($nextTask);
        $this->assertEquals((string) $this->user->id, (string) $nextTask->user_id);
        $this->assertEquals('2026-05-28', $nextTask->due_date->format('Y-m-d'));
        $this->assertEquals('10:00', $nextTask->due_time);
        $this->assertTrue($nextTask->is_recurring);
    }

    /**
     * Test Dashboard view rendering and queries.
     */
    public function test_dashboard_page_rendering(): void
    {
        // Create some tasks for stats
        Task::create([
            'user_id' => $this->user->id,
            'title' => 'Task Due Today',
            'due_date' => Carbon::today()->format('Y-m-d'),
            'status' => 'pending',
            'priority' => 'high',
        ]);

        Task::create([
            'user_id' => $this->user->id,
            'title' => 'Completed Task',
            'status' => 'completed',
            'completed_at' => Carbon::now(),
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertOk();
    }
}
