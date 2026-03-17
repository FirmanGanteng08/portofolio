<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            // Frontend
            ['name' => 'HTML',          'percentage' => 95, 'category' => 'frontend', 'icon' => 'fab fa-html5',      'color' => '#e34f26', 'sort_order' => 1],
            ['name' => 'CSS',           'percentage' => 90, 'category' => 'frontend', 'icon' => 'fab fa-css3-alt',   'color' => '#264de4', 'sort_order' => 2],
            ['name' => 'JavaScript',    'percentage' => 85, 'category' => 'frontend', 'icon' => 'fab fa-js-square',  'color' => '#f7df1e', 'sort_order' => 3],
            ['name' => 'Vue.js',        'percentage' => 75, 'category' => 'frontend', 'icon' => 'fab fa-vuejs',      'color' => '#42b883', 'sort_order' => 4],
            ['name' => 'React',         'percentage' => 70, 'category' => 'frontend', 'icon' => 'fab fa-react',      'color' => '#61dafb', 'sort_order' => 5],
            // Backend
            ['name' => 'PHP',           'percentage' => 90, 'category' => 'backend',  'icon' => 'fab fa-php',        'color' => '#777bb4', 'sort_order' => 1],
            ['name' => 'Laravel',       'percentage' => 88, 'category' => 'backend',  'icon' => 'fab fa-laravel',    'color' => '#ff2d20', 'sort_order' => 2],
            ['name' => 'Python',        'percentage' => 75, 'category' => 'backend',  'icon' => 'fab fa-python',     'color' => '#3572A5', 'sort_order' => 3],
            ['name' => 'Node.js',       'percentage' => 70, 'category' => 'backend',  'icon' => 'fab fa-node-js',    'color' => '#68a063', 'sort_order' => 4],
            // Database
            ['name' => 'MySQL',         'percentage' => 85, 'category' => 'database', 'icon' => 'fas fa-database',   'color' => '#4479a1', 'sort_order' => 1],
            ['name' => 'PostgreSQL',    'percentage' => 72, 'category' => 'database', 'icon' => 'fas fa-database',   'color' => '#336791', 'sort_order' => 2],
            ['name' => 'Redis',         'percentage' => 65, 'category' => 'database', 'icon' => 'fas fa-database',   'color' => '#dc382d', 'sort_order' => 3],
            // Tools
            ['name' => 'Git',           'percentage' => 88, 'category' => 'tools',    'icon' => 'fab fa-git-alt',    'color' => '#f05032', 'sort_order' => 1],
            ['name' => 'Docker',        'percentage' => 70, 'category' => 'tools',    'icon' => 'fab fa-docker',     'color' => '#2496ed', 'sort_order' => 2],
            ['name' => 'Linux',         'percentage' => 80, 'category' => 'tools',    'icon' => 'fab fa-linux',      'color' => '#fcc624', 'sort_order' => 3],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(['name' => $skill['name']], $skill);
        }
    }
}
