<?php

namespace Tests\Feature;

use App\Models\FailedOrder;
use App\Models\TrackingEvent;
use App\Services\Meta\MetaTracker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class IncompleteOrderMetaTest extends TestCase
{
    use RefreshDatabase;

    private function draft($p, string $phone): array
    {
        return ['draft_key' => (string) Str::uuid(), 'name' => 'Karim', 'phone' => $phone, 'address' => 'Uttara, Dhaka',
            'product_id' => $p->id, 'package_id' => $this->package($p)->id, 'quantity' => 1];
    }

    private function sweep(): void
    {
        Cache::forget('meta.due_incomplete');
        app(MetaTracker::class)->sendDueIncomplete();
        app()->terminate(); // runs the "after response" sends
    }

    public function test_incomplete_order_waits_and_is_skipped_when_the_visitor_orders(): void
    {
        Http::fake(['graph.facebook.com/*' => Http::response(['events_received' => 1], 200)]);
        $p = $this->seedStore();
        $this->enableMeta();

        // Buyer: left the form for a moment, then ordered.
        $buyer = $this->draft($p, '01812345678');
        $this->postJson('/checkout/incomplete', $buyer)->assertJson(['ok' => true]);
        // Real drop-off.
        $this->postJson('/checkout/incomplete', $this->draft($p, '01912345678'))->assertJson(['ok' => true]);
        $this->assertSame(2, TrackingEvent::where('event_name', 'IncompleteOrder')->where('status', 'pending')->count());
        Http::assertNotSent(fn ($r) => str_contains($r->body(), 'IncompleteOrder'));

        $this->postJson('/checkout', $this->checkoutPayload($p, ['phone' => '01812345678', 'draft_key' => $buyer['draft_key']]))->assertOk();

        // Not yet due: nothing sent.
        $this->sweep();
        Http::assertNotSent(fn ($r) => str_contains($r->body(), 'IncompleteOrder'));

        $this->travel(MetaTracker::INCOMPLETE_DELAY + 1)->minutes();
        $this->sweep();

        $buyerEvent = TrackingEvent::where('event_id', 'incomplete.'.FailedOrder::where('customer_phone', '01812345678')->value('id'))->sole();
        $this->assertSame('skipped', $buyerEvent->status);
        $dropEvent = TrackingEvent::where('event_id', 'incomplete.'.FailedOrder::where('customer_phone', '01912345678')->value('id'))->sole();
        $this->assertSame('sent', $dropEvent->fresh()->status);
        $this->assertSame(1, collect(Http::recorded())->filter(fn ($x) => str_contains($x[0]->body(), 'IncompleteOrder'))->count());
    }
}
