<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Card;

class CardController extends Controller
{
   public function dashboard()
{
    $totalCards = Card::count();
    $totalCompanies = Card::whereNotNull('company_name')->count();
    $totalEmails = Card::whereNotNull('email')->count();
    $totalContacts = Card::whereNotNull('contact1')->count();

    return view('dashboard', compact(
        'totalCards',
        'totalCompanies',
        'totalEmails',
        'totalContacts'
    ));
}
    public function index()
    {
        return view('upload');
    }

    public function list(Request $request)
{
    $query = Card::query();

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('company_name', 'like', "%{$search}%")
              ->orWhere('person_name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('contact1', 'like', "%{$search}%")
              ->orWhere('website', 'like', "%{$search}%");
        });
    }

    if ($request->filled('category')) {
        $query->where('category', 'like', "%{$request->category}%");
    }

    $cards = $query->latest()->get();

    return view('cards', compact('cards'));
}

    public function upload(Request $request)
    {
        $request->validate([
            'card_image' => 'required|image|mimes:jpg,jpeg,png|max:5120'
        ]);

        $image = $request->file('card_image');
        $path = $image->store('cards', 'public');
        $imagePath = public_path('storage/' . $path);

        $imageData = base64_encode(file_get_contents($imagePath));
        $mimeType = $image->getMimeType();

        $apiKey = env('GEMINI_API_KEY');

        $response = Http::post(
            "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey,
            [
                "contents" => [
                    [
                        "parts" => [
                            [
                                "text" => "Analyze this visiting card image and return ONLY valid JSON without markdown or explanation in this exact format:
{
  \"company_name\": \"\",
  \"person_name\": \"\",
  \"contact1\": \"\",
  \"contact2\": \"\",
  \"email\": \"\",
  \"website\": \"\",
  \"address\": \"\"
}"
                            ],
                            [
                                "inline_data" => [
                                    "mime_type" => $mimeType,
                                    "data" => $imageData
                                ]
                            ]
                        ]
                    ]
                ]
            ]
        );

        $text = $response['candidates'][0]['content']['parts'][0]['text'] ?? '';

        $text = trim($text);
        $text = str_replace(['```json', '```'], '', $text);

        $json = json_decode($text, true);

        if (!$json) {
            $json = [
                'company_name' => '',
                'person_name' => '',
                'contact1' => '',
                'contact2' => '',
                'email' => '',
                'website' => '',
                'address' => ''
            ];
        }

        return view('card-form', [
            'image' => $path,
            'company_name' => $json['company_name'] ?? '',
            'person_name' => $json['person_name'] ?? '',
            'contact1' => $json['contact1'] ?? '',
            'contact2' => $json['contact2'] ?? '',
            'email' => $json['email'] ?? '',
            'website' => $json['website'] ?? '',
            'address' => $json['address'] ?? ''
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category' => 'nullable|array',
            'exhibition_name' => 'nullable|string|max:255',
            'filled_by' => 'nullable|string|max:255',
            'card_image' => 'nullable|string',
            'company_name' => 'nullable|string|max:255',
            'person_name' => 'nullable|string|max:255',
            'contact1' => 'nullable|string|max:255',
            'contact2' => 'nullable|string|max:255',
            'email' => 'nullable|string|max:255',
            'website' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'other_info' => 'nullable|string',
        ]);

        $data['category'] = isset($data['category']) ? implode(',', $data['category']) : null;

        Card::create($data);

        return redirect('/cards')->with('success', 'Card Saved Successfully');
    }
}