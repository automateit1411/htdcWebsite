<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TeacherApplication;
use Illuminate\Http\Request;

class TeacherApplicationApiController extends Controller
{
    public function index(Request $request)
    {
        $query = TeacherApplication::query();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 0);
        }

        if ($request->has('limit')) {
            $limit = min((int) $request->limit, 100);
            $applications = $query->latest()->limit($limit)->get();
        } else {
            $applications = $query->latest()->get();
        }

        $applications->transform(function ($app) {
            if ($app->photo && !filter_var($app->photo, FILTER_VALIDATE_URL)) {
                $app->photo = asset('storage/' . $app->photo);
            }
            return $app;
        });

        return response()->json($applications);
    }

    public function show($id)
    {
        $application = TeacherApplication::where(function ($query) use ($id) {
                $query->where('id', $id)
                      ->orWhere('pinCode', $id);
            })
            ->where('status', 0)
            ->first();

        if (!$application) {
            return response()->json(['message' => 'Application not found'], 404);
        }

        if ($application->photo && !filter_var($application->photo, FILTER_VALIDATE_URL)) {
            $application->photo = asset('storage/' . $application->photo);
        }

        return response()->json($application);
    }

    public function publicIndex(Request $request)
    {
        $query = TeacherApplication::query();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 0);
        }

        if ($request->has('limit')) {
            $limit = min((int) $request->limit, 100);
            $applications = $query->latest()->limit($limit)->get();
        } else {
            $applications = $query->latest()->get();
        }

        $applications->transform(function ($app) {
            if ($app->photo && !filter_var($app->photo, FILTER_VALIDATE_URL)) {
                $app->photo = asset('storage/' . $app->photo);
            }
            return $app;
        });

        return response()->json($applications);
    }

    public function publicShow($id)
    {
        $application = TeacherApplication::where(function ($query) use ($id) {
                $query->where('id', $id)
                      ->orWhere('pinCode', $id);
            })
            ->where('status', 0)
            ->first();

        if (!$application) {
            return response()->json(['message' => 'Application not found'], 404);
        }

        if ($application->photo && !filter_var($application->photo, FILTER_VALIDATE_URL)) {
            $application->photo = asset('storage/' . $application->photo);
        }

        return response()->json($application);
    }

    public function publicUpdateStatus(Request $request, $id)
    {
        $application = TeacherApplication::find($id);

        if (!$application) {
            return response()->json(['message' => 'Application not found'], 404);
        }

        $status = $request->input('status', 1);

        if (!in_array($status, [0, 1, 2])) {
            return response()->json(['message' => 'Invalid status value. Allowed: 0, 1, 2'], 422);
        }

        $application->update(['status' => $status]);

        return response()->json([
            'message' => 'Status updated successfully',
            'application' => $application
        ]);
    }
}
