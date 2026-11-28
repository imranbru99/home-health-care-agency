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

        return back()->with('success', 'Thanks! Kindroot will follow up within one business day.');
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
            'start-of-care' => [
                'title' => 'Start of Care',
                'summary' => 'Orders review, assessment, and care plan kickoff.',
                'body' => 'Kindroot documents home safety and goals before the episode is fully staffed.',
                'image' => 'https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=1600&q=80',
            ],
            'skilled-nursing' => [
                'title' => 'Skilled Nursing',
                'summary' => 'Wound care, med teaching, and clinical monitoring at home.',
                'body' => 'Visit notes and vitals attach to the episode for the care team.',
                'image' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80',
            ],
            'physical-therapy' => [
                'title' => 'Physical Therapy',
                'summary' => 'Mobility, strength, and fall-risk focused visits.',
                'body' => 'PT goals sync with nursing so the whole team shares progress.',
                'image' => 'https://images.unsplash.com/photo-1579684453423-f84349ef60b0?auto=format&fit=crop&w=1600&q=80',
            ],
            'occupational-therapy' => [
                'title' => 'Occupational Therapy',
                'summary' => 'ADL support and home adaptation coaching.',
                'body' => 'OT recommendations land on the shared care plan.',
                'image' => 'https://images.unsplash.com/photo-1505751172876-fa1943b3ac2c?auto=format&fit=crop&w=1600&q=80',
            ],
            'home-health-aide' => [
                'title' => 'Home Health Aide',
                'summary' => 'Personal care visits under the plan of care.',
                'body' => 'Aide schedules align with skilled visits to avoid gaps.',
                'image' => 'https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1600&q=80',
            ],
            'recertification-visit' => [
                'title' => 'Recertification Visit',
                'summary' => 'Episode continuation assessments and updated orders.',
                'body' => 'Recert timing is tracked so coverage does not lapse unexpectedly.',
                'image' => 'https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
