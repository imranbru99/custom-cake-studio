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

        return back()->with('success', 'Thanks! Layerhaus will follow up within one business day.');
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
            'wedding-cake' => [
                'title' => 'Wedding Cake Design',
                'summary' => 'Multi-tier wedding cakes with sketch approvals and delivery windows.',
                'body' => 'Layerhaus documents flavor stacks, floral plans, and setup notes so venue day is calm.',
                'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1600&q=80',
            ],
            'birthday-sculpture' => [
                'title' => 'Birthday Sculpture Cake',
                'summary' => 'Custom sculpted birthday cakes with color matches and character details.',
                'body' => 'Sculpture orders include reference photos and structural supports logged on the job.',
                'image' => 'https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?auto=format&fit=crop&w=1600&q=80',
            ],
            'tasting-flight' => [
                'title' => 'Tasting Flight',
                'summary' => 'Scheduled tasting flights with allergen cards and decision notes.',
                'body' => 'Tastings capture preferred fillings so final quotes are not guesswork.',
                'image' => 'https://images.unsplash.com/photo-1535141192574-5d4897c12636?auto=format&fit=crop&w=1600&q=80',
            ],
            'corporate-tier' => [
                'title' => 'Corporate Tier Cake',
                'summary' => 'Logo and brand-color cakes for launches and client events.',
                'body' => 'Corporate jobs track logo files, color targets, and on-site cut timing.',
                'image' => 'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?auto=format&fit=crop&w=1600&q=80',
            ],
            'sheet-cake' => [
                'title' => 'Sheet Cake Order',
                'summary' => 'Large-format sheet cakes for offices and community events.',
                'body' => 'Sheet cakes include serving guides and pickup staging times.',
                'image' => 'https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=1600&q=80',
            ],
            'timed-delivery' => [
                'title' => 'Timed Cake Delivery',
                'summary' => 'Twin Cities delivery with refrigerated transport and setup options.',
                'body' => 'Delivery windows confirm contact, parking, and cake table placement.',
                'image' => 'https://images.unsplash.com/photo-1621303837174-89787a7d4729?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
