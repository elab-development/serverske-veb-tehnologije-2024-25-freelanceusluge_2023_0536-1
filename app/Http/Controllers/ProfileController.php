<?php

namespace App\Http\Controllers;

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
            'github_link' => 'nullable|url',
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
}