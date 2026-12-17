<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();

        $featuredProjects = Project::query()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        $projectsCount = Project::count();

        $skills = Skill::all();

        return view('welcome', [
            'projects' => $projects,
            'featuredProjects' => $featuredProjects,
            'projectsCount' => $projectsCount,
            'skills' => $skills,
        ]);
    }

    public function storeMessage(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string'],
            'website_url' => ['nullable', 'max:0'],
        ]);

        if (!empty($data['website_url'])) {
            return response()->json([
                'message' => 'تم رفض الطلب.',
            ], 422);
        }

        unset($data['website_url']);

        Message::create([
            ...$data,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'تم إرسال رسالتك بنجاح، شكرًا لك!',
            ], 201);
        }

        return back()->with(
            'success',
            'تم إرسال رسالتك بنجاح، شكرًا لك!'
        );
    }
}
