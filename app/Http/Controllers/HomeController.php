<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    private function portfolioProjects()
    {
        return Project::whereIn('github', [
            'https://github.com/hajaj-Murad-M-2001/NexaBill',
            'https://github.com/hajaj-Murad-M-2001/document-assistant',
            'https://github.com/hajaj-Murad-M-2001/crm-system',
            'https://github.com/hajaj-Murad-M-2001/support-tickets',
            'https://github.com/hajaj-Murad-M-2001/inventory-ms',
            'https://github.com/hajaj-Murad-M-2001/finance-dashboard',
            'https://github.com/hajaj-Murad-M-2001/job-app-tracker',
            'https://github.com/hajaj-Murad-M-2001/clean-blog',
        ]);
    }

    public function index()
    {
        $projects = $this->portfolioProjects()
            ->orderBy('sort_order')
            ->get();

        $featuredProjects = $this->portfolioProjects()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        $projectsCount = $projects->count();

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

        unset($data['website_url']);

        Message::create([
            ...$data,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $successMessage = 'Your message has been sent successfully. Thank you!';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $successMessage,
            ]);
        }

        return back()->with('success', $successMessage);
    }
}
