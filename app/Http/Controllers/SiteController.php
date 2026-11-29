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

        return back()->with('success', 'Thanks! Cedarvault will follow up within one business day.');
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
            'surgical-consult' => [
                'title' => 'Surgical Consult',
                'summary' => 'Workup with laterality, implant, and clearance notes.',
                'body' => 'Cedarvault stores risk flags and preferred OR windows before the case is booked.',
                'image' => 'https://images.unsplash.com/photo-1516575150278-77136aed6923?auto=format&fit=crop&w=1600&q=80',
            ],
            'cataract-implant-pathway' => [
                'title' => 'Cataract / Implant Pathway',
                'summary' => 'Phaco pathways with IOL lot tracking.',
                'body' => 'Cases attach lens model, power, and day-one instructions to one board.',
                'image' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=1600&q=80',
            ],
            'glaucoma-procedure' => [
                'title' => 'Glaucoma Procedure',
                'summary' => 'Outpatient glaucoma surgery with IOP follow-up windows.',
                'body' => 'Glaucoma jobs publish drop changes and pressure-check timing.',
                'image' => 'https://images.unsplash.com/photo-1532187659160-c854f0a88a8f?auto=format&fit=crop&w=1600&q=80',
            ],
            'cornea-surgery' => [
                'title' => 'Cornea Surgery',
                'summary' => 'Corneal cases with graft or refractive notes as applicable.',
                'body' => 'Cornea files keep laterality, tissue notes, and protection instructions together.',
                'image' => 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=1600&q=80',
            ],
            'oculoplastics-case' => [
                'title' => 'Oculoplastics Case',
                'summary' => 'Lid and orbit outpatient scheduling with photo notes.',
                'body' => 'Oculoplastic jobs store photos, laterality, and suture-removal timing.',
                'image' => 'https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?auto=format&fit=crop&w=1600&q=80',
            ],
            'post-op-pathway' => [
                'title' => 'Post-Op Pathway',
                'summary' => 'Day-one through week-one checks on the same case.',
                'body' => 'Post-op visits flag drop schedules and who to call after hours.',
                'image' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
