<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductVideoTest extends TestCase
{
    use RefreshDatabase;

    public function test_youtube_id_is_read_from_common_link_formats(): void
    {
        foreach ([
            'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'https://m.youtube.com/watch?app=desktop&v=dQw4w9WgXcQ&t=10s',
            'https://youtu.be/dQw4w9WgXcQ?si=abc',
            'https://youtube.com/shorts/dQw4w9WgXcQ',
        ] as $url) {
            $this->assertSame('dQw4w9WgXcQ', (new Product(['youtube_url' => $url]))->youtubeId(), $url);
        }

        foreach ([null, 'https://vimeo.com/123', 'https://evil.com/?u=https://youtu.be/dQw4w9WgXcQ', 'javascript:alert(1)'] as $url) {
            $this->assertNull((new Product(['youtube_url' => $url]))->youtubeId());
        }
    }

    public function test_product_page_embeds_the_video_only_when_set(): void
    {
        $product = Product::create(['title' => 'Camera', 'description' => 'x', 'price' => 1, 'status' => true]);
        $this->get(route('product.show', $product))->assertOk()->assertDontSee('<iframe', false);

        $product->update(['youtube_url' => 'https://youtu.be/dQw4w9WgXcQ']);
        $this->get(route('product.show', $product))->assertSee('youtube.com/embed/dQw4w9WgXcQ');
    }
}
