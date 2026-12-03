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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Automotive Business Panel',
                'category' => 'Automotive',
                'blurb' => 'Job card, Plate, Priority, Channel, Amount, Tax',
                'body' => 'Swiftbarn records Automotive Business Panel for Automotive Business Panel in Singapore.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Automotive Business Panel',
                'category' => 'Automotive',
                'blurb' => 'Account, Contact, Priority, Location, External reference, Condition',
                'body' => 'Swiftbarn records Accounts · Automotive Business Panel for Automotive Business Panel in Singapore.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Swiftbarn',
                'category' => 'Automotive',
                'blurb' => 'Currency, Late fee, Approved, Issued, Due, Method',
                'body' => 'Swiftbarn records Money · Swiftbarn for Automotive Business Panel in Singapore.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Singapore',
                'category' => 'Automotive',
                'blurb' => 'Phone, Hired, Active, Skill, Review, Shift',
                'body' => 'Swiftbarn records Crew · Singapore for Automotive Business Panel in Singapore.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Automotive Business Panel',
                'category' => 'Automotive',
                'blurb' => 'Supplier SKU, Last cost, Next delivery, Minimum order, Quality ok, Ships from',
                'body' => 'Swiftbarn records Suppliers · Automotive Business Panel for Automotive Business Panel in Singapore.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Swiftbarn',
                'category' => 'Automotive',
                'blurb' => 'Location, Witness, Minutes, Cost impact, Visible to the team, Time',
                'body' => 'Swiftbarn records Diary · Swiftbarn for Automotive Business Panel in Singapore.',
                'image' => '',
            ],
        ];
    }
}
