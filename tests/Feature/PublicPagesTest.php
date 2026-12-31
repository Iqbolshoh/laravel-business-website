<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\News;
use App\Models\ServiceSection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_every_public_page_renders(): void
    {
        foreach (['/', '/about', '/services', '/news', '/news/1', '/products', '/products/1', '/contact'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_missing_records_return_404(): void
    {
        $this->get('/news/999')->assertNotFound();
        $this->get('/products/999')->assertNotFound();
    }

    public function test_services_page_renders_without_a_service_section(): void
    {
        ServiceSection::query()->delete();

        $this->get('/services')->assertOk();
    }

    public function test_news_excerpt_does_not_cut_html_tags(): void
    {
        News::query()->delete();
        News::create([
            'title' => 'Rich text',
            'description' => '<p><strong>'.str_repeat('word ', 120).'</strong></p>',
            'image' => 'news.jpg',
        ]);

        $this->get('/news')->assertOk()->assertDontSee('<p><strong>word', false);
    }

    public function test_news_article_counts_a_view(): void
    {
        $views = News::find(1)->views;

        $this->get('/news/1')->assertOk();

        $this->assertSame($views + 1, News::find(1)->views);
    }

    public function test_contact_form_saves_a_message(): void
    {
        $this->from('/contact')->post('/send_message', [
            'name' => 'John',
            'email' => 'john@example.com',
            'subject' => 'Hello',
            'message' => 'I would like to talk.',
        ])->assertRedirect('/contact')->assertSessionHas('success');

        $this->assertDatabaseHas('messages', ['sender_email' => 'john@example.com', 'status' => 'unread']);
    }

    public function test_contact_form_validates_input(): void
    {
        $count = Message::count();

        $this->from('/contact')->post('/send_message', ['name' => 'John', 'email' => 'nope'])
            ->assertRedirect('/contact')
            ->assertSessionHasErrors(['email', 'subject', 'message']);

        $this->assertSame($count, Message::count());
    }
}
