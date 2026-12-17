<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ItemDonationTest extends TestCase
{
    use RefreshDatabase;
    public function test_donation_uses_logged_in_user_and_stays_pending(): void
    {
        Storage::fake('local');
        $donor = User::factory()->create();
        $otherUser = User::factory()->create();

        $response = $this->actingAs($donor)->post('/items', [
            'title' => 'Kettle',
            'description' => 'An electric kettle in good condition.',
            'photo' => UploadedFile::fake()->image('kettle.jpg'),
            'user_id' => $otherUser->id,
            'status' => 'approved',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('items.create'));
        $response->assertSessionHas('success');

        $this->assertDatabaseCount('items', 1);

        $this->assertDatabaseHas('items', [
            'title' => 'Kettle',
            'user_id' => $donor->id,
            'status' => 'pending',
        ]);

        $item = Item::query()->sole();

        Storage::disk('local')->assertExists($item->photo_path);
    }

    public function test_guest_cannot_submit_a_donation(): void
{
    Storage::fake('local');

    $this->get('/items/create')
        ->assertRedirect('/login');

    $this->post('/items', [
        'title' => 'Kettle',
        'description' => 'An electric kettle.',
        'photo' => UploadedFile::fake()->image('kettle.jpg'),
    ])->assertRedirect('/login');

    $this->assertDatabaseCount('items', 0);
    $this->assertCount(0, Storage::disk('local')->allFiles());
}

    public function test_donation_rejects_a_non_image_file(): void
{
    Storage::fake('local');

    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/items', [
        'title' => 'Kettle',
        'description' => 'An electric kettle.',
        'photo' => UploadedFile::fake()->create(
            'document.pdf',
            100,
            'application/pdf'
        ),
    ]);

    $response->assertSessionHasErrors(['photo']);

    $this->assertDatabaseCount('items', 0);
    $this->assertCount(0, Storage::disk('local')->allFiles());
}

    public function test_only_moderators_can_review_a_pending_donation(): void
{
    Storage::fake('local');

    $student = User::factory()->create(['role' => 'student']);
    $moderator = User::factory()->create(['role' => 'moderator']);

    $this->actingAs($student)->post('/items', [
        'title' => 'Kettle',
        'description' => 'An electric kettle.',
        'photo' => UploadedFile::fake()->image('kettle.jpg'),
    ])->assertSessionHasNoErrors();

    $item = Item::query()->sole();

    $reviewUrl = route('moderation.review', ['item' => $item]);
    $photoUrl = route('moderation.photo', ['item' => $item]);

    $this->get(route('moderation.index'))->assertForbidden();
    $this->get($photoUrl)->assertForbidden();

    $this->patch($reviewUrl, [
        'status' => 'approved',
    ])->assertForbidden();

    $this->patch($reviewUrl, [
        'status' => 'rejected',
    ])->assertForbidden();

    $this->assertDatabaseHas('items', [
        'id' => $item->id,
        'status' => 'pending',
    ]);

    $this->actingAs($moderator)
        ->get(route('moderation.index'))
        ->assertOk()
        ->assertSeeText('Kettle');

    $this->get($photoUrl)->assertOk();

    $this->patch($reviewUrl, [
        'status' => 'approved',
    ])->assertOk()->assertJsonPath('status', 'approved');

    $this->assertDatabaseHas('items', [
        'id' => $item->id,
        'status' => 'approved',
    ]);

    $this->patch($reviewUrl, [
        'status' => 'rejected',
    ])->assertStatus(409);

    $this->assertDatabaseHas('items', [
        'id' => $item->id,
        'status' => 'approved',
    ]);
}
}
