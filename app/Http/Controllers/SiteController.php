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

        return back()->with('success', 'Thanks! Panelridge will follow up within one business day.');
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
            'collision-repair' => [
                'title' => 'Collision Repair',
                'summary' => 'Panel replacement and structural repairs with OEM procedure notes.',
                'body' => 'Panelridge photographs damage, orders OEM or quality aftermarket parts, and stages metal → paint → detail.',
                'image' => 'https://images.unsplash.com/photo-1625047509168-a7026f773de7?auto=format&fit=crop&w=1600&q=80',
            ],
            'paint-matching' => [
                'title' => 'Paint Matching & Refinish',
                'summary' => 'Spectrophotometer matching with blend panels when needed.',
                'body' => 'Paint lots and clear coats are logged so touch-ups match months later.',
                'image' => 'https://images.unsplash.com/photo-1606577924006-27d39b132ae2?auto=format&fit=crop&w=1600&q=80',
            ],
            'dent-pdr' => [
                'title' => 'Dent & PDR',
                'summary' => 'Paintless dent repair for hail and parking dings when finish allows.',
                'body' => 'PDR tickets document panel access and before/after lighting photos.',
                'image' => 'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?auto=format&fit=crop&w=1600&q=80',
            ],
            'frame-structural' => [
                'title' => 'Frame & Structural',
                'summary' => 'Pulls and measuring with documented specs.',
                'body' => 'Structural jobs attach measure sheets and hold points before paint.',
                'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1600&q=80',
            ],
            'bumper-plastics' => [
                'title' => 'Bumper & Plastics',
                'summary' => 'Bumper covers, clips, and sensor recalibrations.',
                'body' => 'Plastic repairs inventory clips and ADAS notes when cameras remount.',
                'image' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1600&q=80',
            ],
            'insurance-estimates' => [
                'title' => 'Insurance Estimate Support',
                'summary' => 'Digital estimates with supplement tracking.',
                'body' => 'Estimate packages keep adjuster contacts and approval status on the job.',
                'image' => 'https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
