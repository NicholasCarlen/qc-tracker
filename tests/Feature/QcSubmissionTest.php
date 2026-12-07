<?php

use App\Enums\QcStatus;
use App\Models\QcSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->owner = User::factory()->create();
    $this->reviewer = User::factory()->create(['role' => 'reviewer']);
});

test('member can create a draft submission', function () {
    $this->actingAs($this->owner)->post('/qc-submissions', [
        'title' => 'Homepage banner',
        'division' => 'design',
        'deadline' => '2027-01-15',
    ])->assertRedirect();

    $sub = QcSubmission::first();

    expect($sub->user_id)->toBe($this->owner->id);
    expect($sub->status)->toBe(QcStatus::Draft);
    expect($sub->revision_number)->toBe(1);
});

test('full lifecycle from draft to approved', function () {
    $sub = QcSubmission::factory()->create(['user_id' => $this->owner->id]);

    $this->actingAs($this->owner)->post("/qc-submissions/{$sub->id}/submit");
    $this->actingAs($this->reviewer)->post("/qc-submissions/{$sub->id}/revision", ['feedback' => 'Fix the logo.']);
    $this->actingAs($this->owner)->post("/qc-submissions/{$sub->id}/submit");
    $this->actingAs($this->reviewer)->post("/qc-submissions/{$sub->id}/approve");

    $sub->refresh();

    expect($sub->status)->toBe(QcStatus::Approved);
    expect($sub->revision_number)->toBe(2);
    expect($sub->logs()->count())->toBe(4);
});

test('resubmitting after revision increments the revision number', function () {
    $sub = QcSubmission::factory()->create([
        'user_id' => $this->owner->id,
        'status' => QcStatus::NeedsRevision,
        'revision_number' => 2,
    ]);

    $this->actingAs($this->owner)->post("/qc-submissions/{$sub->id}/submit");

    $sub->refresh();

    expect($sub->status)->toBe(QcStatus::InQc);
    expect($sub->revision_number)->toBe(3);
});

test('requesting a revision with empty feedback is rejected', function () {
    $sub = QcSubmission::factory()->create(['status' => QcStatus::InQc]);

    $this->actingAs($this->reviewer)
        ->post("/qc-submissions/{$sub->id}/revision", ['feedback' => ''])
        ->assertSessionHasErrors('feedback');

    expect($sub->refresh()->status)->toBe(QcStatus::InQc);
});

test('non reviewer gets 403 when reviewing', function () {
    $sub = QcSubmission::factory()->create(['status' => QcStatus::InQc]);

    $this->actingAs($this->owner)
        ->post("/qc-submissions/{$sub->id}/approve")
        ->assertForbidden();

    $this->actingAs($this->owner)
        ->post("/qc-submissions/{$sub->id}/revision", ['feedback' => 'Looks off.'])
        ->assertForbidden();

    expect($sub->refresh()->status)->toBe(QcStatus::InQc);
});

test('only the owner can submit', function () {
    $sub = QcSubmission::factory()->create(['user_id' => $this->owner->id]);
    $other = User::factory()->create();

    $this->actingAs($other)
        ->post("/qc-submissions/{$sub->id}/submit")
        ->assertForbidden();

    expect($sub->refresh()->status)->toBe(QcStatus::Draft);
});

test('invalid transitions are rejected with 422', function () {
    $draft = QcSubmission::factory()->create(['user_id' => $this->owner->id]);
    $approved = QcSubmission::factory()->create([
        'user_id' => $this->owner->id,
        'status' => QcStatus::Approved,
    ]);

    $this->actingAs($this->reviewer)
        ->post("/qc-submissions/{$draft->id}/approve")
        ->assertStatus(422);

    $this->actingAs($this->owner)
        ->post("/qc-submissions/{$approved->id}/submit")
        ->assertStatus(422);

    expect($draft->logs()->count())->toBe(0);
});
