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
                'title' => 'Weekly Clinic Review',
                'category' => 'Healthcare',
                'blurb' => 'Chart, Clinician, Fee, Owner, Tax, External reference',
                'body' => 'Summitandco records Weekly Clinic Review for Weekly Clinic Review in Addis Ababa.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Weekly Clinic Review',
                'category' => 'Healthcare',
                'blurb' => 'Patient, Chart, Visits, Balance, Approved, Sequence',
                'body' => 'Summitandco records Accounts · Weekly Clinic Review for Weekly Clinic Review in Addis Ababa.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Summitandco',
                'category' => 'Healthcare',
                'blurb' => 'Reference, Chase on, Issued, Net, Tax, Paid',
                'body' => 'Summitandco records Money · Summitandco for Weekly Clinic Review in Addis Ababa.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Addis Ababa',
                'category' => 'Healthcare',
                'blurb' => 'Phone, Hours this week, Active, Crew note, Language, Shift',
                'body' => 'Summitandco records Crew · Addis Ababa for Weekly Clinic Review in Addis Ababa.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Weekly Clinic Review',
                'category' => 'Healthcare',
                'blurb' => 'Supplier SKU, Last cost, Supplier contact, Contract until, Quality ok, Tax number',
                'body' => 'Summitandco records Suppliers · Weekly Clinic Review for Weekly Clinic Review in Addis Ababa.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Summitandco',
                'category' => 'Healthcare',
                'blurb' => 'Witness, Minutes, Time, Follow up, What happened, Severity',
                'body' => 'Summitandco records Diary · Summitandco for Weekly Clinic Review in Addis Ababa.',
                'image' => '',
            ],
        ];
    }
}
