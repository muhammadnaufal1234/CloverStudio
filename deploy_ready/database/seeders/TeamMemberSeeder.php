<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [
            [
                'name' => 'Ahmad Wijaya',
                'position' => 'Lead Business Strategist',
                'bio' => 'With over 15 years of experience in business strategy and corporate transformation, Ahmad has helped numerous Fortune 500 companies achieve sustainable growth. His expertise lies in strategic planning, market analysis, and organizational restructuring.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Sarah Putri',
                'position' => 'Financial Advisory Director',
                'bio' => 'Sarah is a CFA charterholder with extensive experience in investment banking and corporate finance. She specializes in M&A advisory, capital raising, and financial modeling for businesses across various industries.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Budi Santoso',
                'position' => 'Digital Transformation Lead',
                'bio' => 'A technology visionary with deep expertise in digital transformation, cloud computing, and AI implementation. Budi has successfully led digital initiatives for leading enterprises in Southeast Asia.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Maya Lestari',
                'position' => 'Marketing Strategy Consultant',
                'bio' => 'Maya brings over a decade of experience in brand management and digital marketing. She has helped startups and established brands build powerful marketing strategies that drive engagement and ROI.',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($members as $member) {
            TeamMember::create($member);
        }
    }
}
