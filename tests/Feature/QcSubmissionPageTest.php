<?php

use App\Enums\QcStatus;
use App\Models\QcSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->owner = User::factory()->create();
    $this->reviewer = User::factory()->create(['role' => 'reviewer']);
});

test('member only sees their own submissions', function () {
    QcSubmission::factory()->create(['user_id' => $this->owner->id, 'title' => 'My banner']);
    QcSubmission::factory()->create(['title' => 'Someone else video']);

    $this->actingAs($this->owner)
        ->get('/qc-submissions')
        ->assertOk()
        ->assertSee('My banner')
        ->assertDontSee('Someone else video');
});

test('reviewer sees submitted work but not drafts', function () {
    QcSubmission::factory()->create(['title' => 'Waiting for QC', 'status' => QcStatus::InQc]);
    QcSubmission::factory()->create(['title' => 'Still a draft']);

    $this->actingAs($this->reviewer)
        ->get('/qc-submissions')
        ->assertOk()
        ->assertSee('Waiting for QC')
        ->assertDontSee('Still a draft');
});

test('create page loads', function () {
    $this->actingAs($this->owner)->get('/qc-submissions/create')->assertOk();
});

test('owner sees the submit button on a draft', function () {
    $sub = QcSubmission::factory()->create(['user_id' => $this->owner->id]);

    $this->actingAs($this->owner)
        ->get("/qc-submissions/{$sub->id}")
        ->assertOk()
        ->assertSee('Submit for QC')
        ->assertDontSee('Approve');
});

test('reviewer sees review buttons on a submission in qc', function () {
    $sub = QcSubmission::factory()->create(['status' => QcStatus::InQc]);

    $this->actingAs($this->reviewer)
        ->get("/qc-submissions/{$sub->id}")
        ->assertOk()
        ->assertSee('Request revision')
        ->assertSee('Approve');
});

test('other members cannot view a submission', function () {
    $sub = QcSubmission::factory()->create(['user_id' => $this->owner->id]);
    $other = User::factory()->create();

    $this->actingAs($other)
        ->get("/qc-submissions/{$sub->id}")
        ->assertForbidden();
});

test('attachment is stored and can be downloaded', function () {
    Storage::fake();

    $this->actingAs($this->owner)->post('/qc-submissions', [
        'title' => 'Poster',
        'division' => 'design',
        'deadline' => '2027-02-01',
        'attachment' => UploadedFile::fake()->create('poster.pdf', 100),
    ]);

    $sub = QcSubmission::first();

    Storage::assertExists($sub->attachment_path);

    $this->actingAs($this->owner)
        ->get("/qc-submissions/{$sub->id}/attachment")
        ->assertOk();
});
