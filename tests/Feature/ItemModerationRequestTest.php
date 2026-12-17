<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ItemModerationRequestTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('reviewDecisions')]
    public function test_moderator_can_submit_a_review_without_a_redirect(string $decision): void
    {
        $moderator = User::factory()->create(['role' => 'moderator']);
        $item = $this->createPendingItem();

        $this->actingAs($moderator)
            ->patchJson(route('moderation.review', $item), [
                'status' => $decision,
            ])
            ->assertOk()
            ->assertJsonPath('status', $decision)
            ->assertJsonPath('message', 'The review decision was saved.')
            ->assertHeaderMissing('Location');

        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'status' => $decision,
        ]);
    }

    public static function reviewDecisions(): array
    {
        return [
            'approve' => ['approved'],
            'reject' => ['rejected'],
        ];
    }

    public function test_guest_cannot_review_a_donation_with_javascript(): void
    {
        $item = $this->createPendingItem();

        $this->patchJson(route('moderation.review', $item), ['status' => 'approved'])
            ->assertUnauthorized()
            ->assertHeaderMissing('Location');

        $this->assertSame('pending', $item->fresh()->status);
    }

    public function test_student_cannot_review_a_donation_with_javascript(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $item = $this->createPendingItem();

        $this->actingAs($student)
            ->patchJson(route('moderation.review', $item), ['status' => 'rejected'])
            ->assertForbidden()
            ->assertHeaderMissing('Location');

        $this->assertSame('pending', $item->fresh()->status);
    }

    public function test_invalid_review_returns_json_validation_errors_without_changing_the_item(): void
    {
        $moderator = User::factory()->create(['role' => 'moderator']);
        $item = $this->createPendingItem();

        $this->actingAs($moderator)
            ->patchJson(route('moderation.review', $item), ['status' => 'collected'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('status')
            ->assertHeaderMissing('Location');

        $this->assertSame('pending', $item->fresh()->status);
    }

    public function test_another_review_cannot_overwrite_the_first_decision(): void
    {
        $firstModerator = User::factory()->create(['role' => 'moderator']);
        $secondModerator = User::factory()->create(['role' => 'moderator']);
        $item = $this->createPendingItem();

        $this->actingAs($firstModerator)
            ->patchJson(route('moderation.review', $item), ['status' => 'approved'])
            ->assertOk();

        $this->actingAs($secondModerator)
            ->patchJson(route('moderation.review', $item), ['status' => 'rejected'])
            ->assertStatus(409)
            ->assertJsonPath('message', 'This item has already been reviewed.')
            ->assertHeaderMissing('Location');

        $this->assertSame('approved', $item->fresh()->status);
    }

    private function createPendingItem(): Item
    {
        $item = new Item();
        $item->user_id = User::factory()->create()->id;
        $item->title = 'Kettle';
        $item->description = 'An electric kettle.';
        $item->photo_path = 'items/test-kettle.jpg';
        $item->status = 'pending';
        $item->save();

        return $item;
    }
}
