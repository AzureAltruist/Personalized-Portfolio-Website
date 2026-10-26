<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::create([
            'title' => 'Interactive Distributed Software Systems',
            'lang' => 'Java',
            'status' => 'In progress',
            'started' => '2026-02-01',
            'repo' => 'https://github.com/AzureAltruist',
            'desc' => 'Semester project covering client/server architecture, distributed state, and interactive real-time features. Built collaboratively as part of the E26 course.',
        ]);

        Project::create([
            'title'   => 'Bitburner Automation Suite',
            'lang'    => 'JavaScript',
            'status'  => 'Completed',
            'started' => '2025-11-10',
            'repo'    => 'https://github.com/AzureAltruist',
            'desc'    => 'A set of scripts for the Bitburner programming game — automated money generation, server management, and market/stock trading logic.'
        ]);
        
        Project::create([
            'title'   => 'Library Database Schema',
            'lang'    => 'SQL',
            'status'  => 'Completed',
            'started' => '2025-09-05',
            'repo'    => 'https://github.com/AzureAltruist',
            'desc'    => 'ER modelling, normalization, and query practice project. Demonstrating relational schema design.'
        ]);
        
        Project::create([
            'title'   => 'Claude Skill Builder',
            'lang'    => 'Python',
            'status'  => 'Planned',
            'started' => '2026-03-01',
            'repo'    => 'https://github.com/AzureAltruist',
            'desc'    => 'A reusable skill for scaffolding new Claude tooling, built with the skill-creator approach.'
        ]);
    }
}
