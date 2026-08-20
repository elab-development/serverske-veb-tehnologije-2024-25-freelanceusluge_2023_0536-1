<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use App\Http\Resources\ProfileResource;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{

    public function index()
    {
        $profiles = Profile::with(['user', 'skills'])->get();

        return ProfileResource::collection($profiles);
    }

    public function show($id)
    {
        $profile = Profile::with(['user', 'skills'])->find($id);

        if (!$profile) {
            return response()->json(['message' => 'Profile not found'], 404);
        }

        return new ProfileResource($profile);
    }

    public function store(Request $request)
    {
        if ($request->user()->profile) {
            return response()->json(['message' => 'Profile already exists'], 422);
        }

        $validator = Validator::make($request->all(), [
            'bio' => 'nullable|string',
            'github_link' => 'nullable|url|regex:/^https:\/\/(www\.)?github\.com\/.+/',
            'hourly_rate' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $profile = Profile::create([
            'user_id' => $request->user()->id,
            'bio' => $request->bio,
            'github_link' => $request->github_link,
            'hourly_rate' => $request->hourly_rate,
        ]);

        return response()->json([
            'message' => 'Profile created successfully',
            'profile' => $profile,
        ], 201);
    }

    public function update(Request $request)
    {
        $profile = $request->user()->profile;

        if (!$profile) {
            return response()->json(['message' => 'Profile not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'bio' => 'nullable|string',
            'github_link' => 'nullable|url|regex:/^https:\/\/(www\.)?github\.com\/.+/',
            'hourly_rate' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $profile->update($request->only(['bio', 'github_link', 'hourly_rate']));

        return response()->json([
            'message' => 'Profile updated successfully',
            'profile' => $profile,
        ], 200);
    }

    public function attachSkills(Request $request)
    {
        $profile = $request->user()->profile;

        if (!$profile) {
            return response()->json(['message' => 'Profile not found. Create a profile first.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'skill_ids' => 'required|array',
            'skill_ids.*' => 'exists:skills,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $profile->skills()->syncWithoutDetaching($request->skill_ids);

        return response()->json([
            'message' => 'Skills attached successfully',
            'profile' => $profile->load('skills'),
        ], 200);
    }

    public function githubRepos($id)
    {
        $profile = Profile::find($id);

        if (!$profile) {
            return response()->json(['message' => 'Profile not found'], 404);
        }

        if (!$profile->github_link) {
            return response()->json(['message' => 'This profile has no GitHub link'], 422);
        }

        $parsedHost = parse_url($profile->github_link, PHP_URL_HOST);

        if (!in_array($parsedHost, ['github.com', 'www.github.com'])) {
            return response()->json(['message' => 'Invalid GitHub URL - SSRF protection triggered'], 422);
        }

        $username = trim(parse_url($profile->github_link, PHP_URL_PATH), '/');

        $response = Http::withHeaders([
            'Accept' => 'application/vnd.github+json',
        ])->get("https://api.github.com/users/{$username}/repos", [
                    'sort' => 'updated',
                    'per_page' => 10,
                ]);

        if (!$response->successful()) {
            return response()->json([
                'message' => 'Failed to fetch repositories from GitHub',
                'github_status' => $response->status(),
            ], 502);
        }

        $repos = collect($response->json())->map(function ($repo) {
            return [
                'name' => $repo['name'],
                'description' => $repo['description'],
                'url' => $repo['html_url'],
                'language' => $repo['language'],
                'stars' => $repo['stargazers_count'],
                'updated_at' => $repo['updated_at'],
            ];
        });

        return response()->json([
            'username' => $username,
            'repos' => $repos,
        ], 200);
    }

    public function uploadCv(Request $request)
    {
        $profile = $request->user()->profile;

        if (!$profile) {
            return response()->json(['message' => 'Profile not found. Create a profile first.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        if ($profile->cv_path) {
            \Storage::disk('public')->delete($profile->cv_path);
        }

        $path = $request->file('cv')->store('cvs', 'public');

        $profile->update(['cv_path' => $path]);

        return response()->json([
            'message' => 'CV uploaded successfully',
            'cv_url' => asset('storage/' . $path),
        ], 200);
    }
}