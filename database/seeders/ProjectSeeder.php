<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'NexaBill',
                'description' => 'A SaaS subscription and billing platform built with Laravel. Includes subscription plans, team management, invoicing, payment workflows, and an administrative dashboard.',
                'image' => null,
                'link' => 'https://nexabill-2qib.onrender.com/',
                'github' => 'https://github.com/hajaj-Murad-M-2001/NexaBill',
                'is_featured' => true,
                'category' => 'Full-Stack',
                'technologies' => ['Laravel', 'PHP', 'MySQL', 'Stripe', 'PayPal', 'Tailwind CSS'],
                'sort_order' => 1,
            ],
            [
                'title' => 'Document Assistant API',
                'description' => 'An AI-powered document assistant project focused on processing and interacting with document content through an API.',
                'image' => null,
                'link' => null,
                'github' => 'https://github.com/hajaj-Murad-M-2001/document-assistant',
                'is_featured' => false,
                'category' => 'Backend',
                'technologies' => ['Laravel', 'PHP', 'AI', 'REST API'],
                'sort_order' => 2,
            ],
            [
                'title' => 'CRM System',
                'description' => 'A customer relationship management system focused on organizing customer information and managing sales pipeline workflows.',
                'image' => null,
                'link' => null,
                'github' => 'https://github.com/hajaj-Murad-M-2001/crm-system',
                'is_featured' => false,
                'category' => 'Backend',
                'technologies' => ['Laravel', 'PHP', 'REST API'],
                'sort_order' => 3,
            ],
            [
                'title' => 'Support Ticket System',
                'description' => 'A support ticket management API designed to organize customer support requests and track their progress.',
                'image' => null,
                'link' => null,
                'github' => 'https://github.com/hajaj-Murad-M-2001/support-tickets',
                'is_featured' => false,
                'category' => 'Backend',
                'technologies' => ['Laravel', 'PHP', 'REST API'],
                'sort_order' => 4,
            ],
            [
                'title' => 'Inventory Management System',
                'description' => 'An inventory management API for organizing products, stock records, and inventory operations.',
                'image' => null,
                'link' => null,
                'github' => 'https://github.com/hajaj-Murad-M-2001/inventory-ms',
                'is_featured' => false,
                'category' => 'Backend',
                'technologies' => ['Laravel', 'PHP', 'REST API'],
                'sort_order' => 5,
            ],
            [
                'title' => 'Personal Finance Dashboard',
                'description' => 'A personal finance project for organizing financial information and presenting it through a dashboard.',
'image' => null,
                'link' => null,
                'github' => 'https://github.com/hajaj-Murad-M-2001/finance-dashboard',
                'is_featured' => false,
                'category' => 'Full-Stack',
                'technologies' => ['Laravel', 'PHP', 'Dashboard'],
                'sort_order' => 6,
            ],
            [
                'title' => 'Job Application Tracker',
                'description' => 'An application for tracking job applications and organizing the recruitment journey.',
                'image' => null,
                'link' => null,
                'github' => 'https://github.com/hajaj-Murad-M-2001/job-app-tracker',
                'is_featured' => false,
                'category' => 'Backend',
                'technologies' => ['Laravel', 'PHP', 'REST API'],
                'sort_order' => 7,
            ],
            [
                'title' => 'Clean Blog CMS',
                'description' => 'A bilingual content management system built with Laravel, PHP, and MySQL, featuring a public blog interface and an administration dashboard.',
                'image' => null,
                'link' => 'https://mostaql.com/portfolio/3793451-%D8%AA%D8%B7%D9%88%D9%8A%D8%B1-%D9%88%D8%AA%D8%A3%D9%85%D9%8A%D9%86-%D9%86%D8%B8%D8%A7%D9%85-%D8%A5%D8%AF%D8%A7%D8%B1%D8%A9-%D9%85%D8%AD%D8%AA%D9%88%D9%89-%D9%85%D8%AA%D9%83%D8%A7%D9%85%D9%84-clean-blog-cms-%D8%A8%D8%A7%D8%B3%D8%AA%D8%AE%D8%AF%D8%A7%D9%85-laravel',
                'github' => 'https://github.com/hajaj-Murad-M-2001/clean-blog',
                'is_featured' => false,
                'category' => 'Full-Stack',
                'technologies' => ['Laravel', 'PHP', 'MySQL', 'Arabic', 'English'],
                'sort_order' => 8,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(
                ['github' => $project['github']],
                $project
            );
        }
    }
}
