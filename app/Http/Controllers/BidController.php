<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class BidController extends Controller
{
    public function indexByProject($projectId)
    {
        $project = Project::find($projectId);

        if (!$project) {
            return response()->json(['message' => 'Project not found'], 404);
        }

        $bids = $project->bids()->with('freelancer')->get();

        return response()->json($bids, 200);
    }

    public function store(Request $request, $projectId)
    {
        $project = Project::find($projectId);

        if (!$project) {
            return response()->json(['message' => 'Project not found'], 404);
        }

        if ($project->status !== 'open') {
            return response()->json(['message' => 'This project is not open for bids'], 422);
        }

        $validator = Validator::make($request->all(), [
            'proposed_price' => 'required|numeric|min:0',
            'proposed_deadline' => 'nullable|date',
            'message' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $bid = Bid::create([
            'project_id' => $projectId,
            'freelancer_id' => $request->user()->id,
            'proposed_price' => $request->proposed_price,
            'proposed_deadline' => $request->proposed_deadline,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Bid submitted successfully',
            'bid' => $bid,
        ], 201);
    }

    public function accept(Request $request, $id)
    {
        $bid = Bid::with('project')->find($id);

        if (!$bid) {
            return response()->json(['message' => 'Bid not found'], 404);
        }

        if ($bid->project->client_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            DB::transaction(function () use ($bid) {
                $bid->update(['status' => 'accepted']);
                $bid->project->update(['status' => 'in_progress']);

                Bid::where('project_id', $bid->project_id)
                    ->where('id', '!=', $bid->id)
                    ->update(['status' => 'rejected']);
            });
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to accept bid, all changes were rolled back',
                'error' => $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'message' => 'Bid accepted successfully',
            'bid' => $bid->fresh(),
        ], 200);
    }
}