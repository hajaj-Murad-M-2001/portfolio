<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            ['name' => 'PHP', 'percentage' => '90%', 'category' => 'Backend'],
            ['name' => 'Laravel', 'percentage' => '88%', 'category' => 'Backend'],
            ['name' => 'JavaScript', 'percentage' => '85%', 'category' => 'Frontend'],
            ['name' => 'React.js', 'percentage' => '80%', 'category' => 'Frontend'],
            ['name' => 'HTML & CSS', 'percentage' => '95%', 'category' => 'Frontend'],
            ['name' => 'SQL & MongoDB', 'percentage' => '90%', 'category' => 'Database'],
            ['name' => 'Git & GitHub', 'percentage' => '85%', 'category' => 'Tools'],
            ['name' => 'UI/UX & Responsive', 'percentage' => '90%', 'category' => 'Frontend'],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['name' => $skill['name']],
                $skill
            );
        }
    }
}
