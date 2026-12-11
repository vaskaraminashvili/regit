<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FacebookTest extends TestCase
{
    use RefreshDatabase;

    public function test_feed_is_valid_xml_with_only_sellable_products(): void
    {
        Storage::fake('public');

        $product = fn (array $attributes) => Product::create($attributes + [
            'title' => 'Camera & <Pro>',
            'description' => '<p>Sharp&nbsp;video</p>',
            'price' => 250,
        ]);

        foreach ([$product([]), $product(['title' => 'Hidden', 'status' => false])] as $withImage) {
            $withImage->addMedia(UploadedFile::fake()->image('a.jpg'))->toMediaCollection('products');
        }
        $product(['title' => 'No image']);

        $response = $this->get('/facebook-feed.xml')->assertOk();
        $items = simplexml_load_string($response->getContent())->channel->item;

        $this->assertCount(1, $items);
        $fields = $items[0]->children('http://base.google.com/ns/1.0');
        $this->assertSame('Camera & <Pro>', (string) $fields->title);
        $this->assertSame('250.00 GEL', (string) $fields->price);
    }
}
