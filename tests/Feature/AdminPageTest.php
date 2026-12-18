<?php

use App\Enums\QcStatus;
use App\Models\QcSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->owner = User::factory()->create(['name' => 'Siti Member']);
    $this->reviewer = User::factory()->create(['role' => 'reviewer']);
});

test('reviewer sees who submitted work', function () {
    QcSubmission::factory()->create([
        'user_id' => $this->owner->id,
        'title' => 'Product video',
        'status' => QcStatus::InQc,
        'attachment_path' => 'attachments/video.mp4',
    ]);

    $this->actingAs($this->reviewer)
        ->get('/admin')
        ->assertOk()
        ->assertSee('Product video')
        ->assertSee('Siti Member')
        ->assertSee('Download file');
});

test('member cannot open the admin page', function () {
    $this->actingAs($this->owner)->get('/admin')->assertForbidden();
});

test('reviewer can approve from the admin page', function () {
    $sub = QcSubmission::factory()->create(['status' => QcStatus::InQc]);

    $this->actingAs($this->reviewer)
        ->from('/admin')
        ->post("/qc-submissions/{$sub->id}/approve")
        ->assertRedirect('/admin');

    expect($sub->refresh()->status)->toBe(QcStatus::Approved);
});

test('reviewer can reject with a reason from the admin page', function () {
    $sub = QcSubmission::factory()->create(['status' => QcStatus::InQc]);

    $this->actingAs($this->reviewer)
        ->from('/admin')
        ->post("/qc-submissions/{$sub->id}/revision", ['feedback' => 'Wrong colors.'])
        ->assertRedirect('/admin');

    expect($sub->refresh()->status)->toBe(QcStatus::NeedsRevision);
    expect($sub->logs()->first()->feedback)->toBe('Wrong colors.');
});

test('reviewer can open the admin detail page', function () {
    $sub = QcSubmission::factory()->create([
        'user_id' => $this->owner->id,
        'status' => QcStatus::InQc,
        'attachment_path' => 'attachments/poster.pdf',
    ]);

    $this->actingAs($this->reviewer)
        ->get("/admin/submissions/{$sub->id}")
        ->assertOk()
        ->assertSee('Siti Member')
        ->assertSee('Download file')
        ->assertSee('Save status');
});

test('member cannot open the admin detail page or change status', function () {
    $sub = QcSubmission::factory()->create(['user_id' => $this->owner->id, 'status' => QcStatus::InQc]);

    $this->actingAs($this->owner)->get("/admin/submissions/{$sub->id}")->assertForbidden();

    $this->actingAs($this->owner)
        ->post("/admin/submissions/{$sub->id}/status", ['status' => 'approved'])
        ->assertForbidden();

    expect($sub->refresh()->status)->toBe(QcStatus::InQc);
});

test('reviewer can pick any status and leave a comment', function () {
    $sub = QcSubmission::factory()->create(['status' => QcStatus::Approved]);

    $this->actingAs($this->reviewer)
        ->from("/admin/submissions/{$sub->id}")
        ->post("/admin/submissions/{$sub->id}/status", [
            'status' => 'in_qc',
            'feedback' => 'Reopened to check the new logo.',
        ])
        ->assertRedirect("/admin/submissions/{$sub->id}");

    $log = $sub->logs()->first();

    expect($sub->refresh()->status)->toBe(QcStatus::InQc);
    expect($log->from_status)->toBe('approved');
    expect($log->feedback)->toBe('Reopened to check the new logo.');
});

test('needs revision without a comment is rejected', function () {
    $sub = QcSubmission::factory()->create(['status' => QcStatus::InQc]);

    $this->actingAs($this->reviewer)
        ->post("/admin/submissions/{$sub->id}/status", ['status' => 'needs_revision'])
        ->assertSessionHasErrors('feedback');

    expect($sub->refresh()->status)->toBe(QcStatus::InQc);
});

test('choosing the same status is rejected', function () {
    $sub = QcSubmission::factory()->create(['status' => QcStatus::InQc]);

    $this->actingAs($this->reviewer)
        ->post("/admin/submissions/{$sub->id}/status", ['status' => 'in_qc'])
        ->assertStatus(422);
});

test('an unknown status is rejected', function () {
    $sub = QcSubmission::factory()->create(['status' => QcStatus::InQc]);

    $this->actingAs($this->reviewer)
        ->post("/admin/submissions/{$sub->id}/status", ['status' => 'deleted'])
        ->assertSessionHasErrors('status');
});
