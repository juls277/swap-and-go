<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ItemCatalogueTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_only_browse_approved_donations(): void
    {
        Storage::fake('local');

        $donor = User::factory()->create();

        $photoPath = UploadedFile::fake()
            ->image('kettle.jpg')
            ->store('items', 'local');

        $items = [];

        foreach (['approved', 'pending', 'rejected'] as $status) {
            $item = new Item();

            $item->user_id = $donor->id;
            $item->title = $status . ' kettle';
            $item->description = 'An electric kettle.';
            $item->photo_path = $photoPath;
            $item->status = $status;

            $item->save();

            $items[$status] = $item;
        }

        $this->assertGuest();

        $this->get(route('items.index'))
            ->assertOk()
            ->assertSeeText('approved kettle')
            ->assertDontSeeText('pending kettle')
            ->assertDontSeeText('rejected kettle');

        $this->get(route('items.photo', [
            'item' => $items['approved'],
        ]))->assertOk();

        $this->get(route('items.photo', [
            'item' => $items['pending'],
        ]))->assertNotFound();

        $this->get(route('items.photo', [
            'item' => $items['rejected'],
        ]))->assertNotFound();
    }
}