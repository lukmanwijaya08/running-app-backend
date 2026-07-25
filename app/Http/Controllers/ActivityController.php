<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil daftar aktivitas user yang login beserta splits-nya
        $activities = Activity::where('user_id', $request->user()->id)
            ->with('splits')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($activities);
    }

    public function show($id)
    {
        $activity = Activity::with('splits')->findOrFail($id);
        return response()->json($activity);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'distance' => 'required|numeric',
            'moving_time' => 'required|integer', // detik
            'total_time' => 'required|integer', // detik
            'average_pace' => 'required|string',
            'fastest_pace' => 'nullable|string',
            'elevation_gain' => 'required|numeric',
            'max_elevation' => 'required|numeric',
            'steps' => 'nullable|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gpx_file' => 'nullable|file|mimes:xml,gpx|max:5120',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('activity_images', 'public');
        }

        $gpxPath = null;
        if ($request->hasFile('gpx_file')) {
            $gpxPath = $request->file('gpx_file')->store('gpx_files', 'public');
            // Jika ada logika parsing GPX lebih lanjut, bisa dilakukan di sini.
            // Saat ini kita menyimpan filenya dan mengandalkan input manual dari frontend.
        }

        $activity = Activity::create([
            'user_id' => $request->user()->id,
            'title' => $request->title,
            'description' => $request->description,
            'distance' => $request->distance,
            'moving_time' => $request->moving_time,
            'total_time' => $request->total_time,
            'average_pace' => $request->average_pace,
            'fastest_pace' => $request->fastest_pace,
            'elevation_gain' => $request->elevation_gain,
            'max_elevation' => $request->max_elevation,
            'steps' => $request->steps,
            'image_path' => $imagePath,
            'gpx_file_path' => $gpxPath,
        ]);

        // Simpan data Split jika dikirim dari frontend (contoh input berbentuk JSON array)
        if ($request->has('splits')) {
            $splits = json_decode($request->splits, true);
            if (is_array($splits)) {
                foreach ($splits as $split) {
                    $activity->splits()->create([
                        'kilometer' => $split['kilometer'],
                        'pace' => $split['pace'],
                        'elevation' => $split['elevation'] ?? 0,
                    ]);
                }
            }
        }

        return response()->json([
            'message' => 'Aktivitas berhasil disimpan',
            'activity' => $activity->load('splits')
        ], 201);
    }

    // Fitur Khusus Admin: Menampilkan semua aktivitas semua user
    public function adminGetAllActivities()
    {
        $activities = Activity::with(['user', 'splits'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($activities);
    }
}