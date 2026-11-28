<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Originlane will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'lot-offers' => [
                'title' => 'Green Coffee Lot Offers',
                'summary' => 'Scored lots with bag counts, process notes, and price windows.',
                'body' => 'Originlane attaches cupping scores and arrival estimates so roast buyers can plan menus before the container clears.',
                'image' => 'https://images.unsplash.com/photo-1447933601403-0c6688de566e?auto=format&fit=crop&w=1600&q=80',
            ],
            'sample-cupping' => [
                'title' => 'Sample Cupping Tables',
                'summary' => 'Guided cuppings for new arrivals and seasonal replacements.',
                'body' => 'Tables book against sample jar inventory so scores stay tied to the same lot ID.',
                'image' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=1600&q=80',
            ],
            'container-consolidation' => [
                'title' => 'Container Consolidation',
                'summary' => 'Multi-lot consolidations with clear cost splits for partner roasters.',
                'body' => 'We document who owns which bags before the vessel sails.',
                'image' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1600&q=80',
            ],
            'warehouse-release' => [
                'title' => 'Warehouse Release',
                'summary' => 'Pick tickets and releases from bonded or domestic warehouses.',
                'body' => 'Release jobs link invoices so bags do not leave without paperwork.',
                'image' => 'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-import' => [
                'title' => 'Private Import Programs',
                'summary' => 'Dedicated sourcing for large roast groups with volume forecasts.',
                'body' => 'Forecasts, deposits, and arrival risk notes live on one import job.',
                'image' => 'https://images.unsplash.com/photo-1459257868276-5e65389e2722?auto=format&fit=crop&w=1600&q=80',
            ],
            'origin-story-kit' => [
                'title' => 'Origin Story Kits',
                'summary' => 'Photo and narrative packs for cafe menus and bag labels.',
                'body' => 'Kits ship with lot IDs so marketing never invents a farm that was not purchased.',
                'image' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
