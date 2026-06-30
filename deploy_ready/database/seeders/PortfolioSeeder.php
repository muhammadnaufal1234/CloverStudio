<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $portfolios = [
            [
                'title' => 'Business Strategy Consulting for Retail Company',
                'slug' => 'business-strategy-retail',
                'description' => 'Helped a retail company increase their market share by 35% through strategic restructuring and digital transformation.',
                'content' => "We conducted a comprehensive analysis of the client's business operations and identified key areas for improvement.\n\nOur team developed a strategic roadmap that focused on:\n- Digital transformation of sales channels\n- Inventory management optimization\n- Customer experience enhancement\n- Staff training and development\n\nThe results exceeded expectations with a 35% increase in market share within 12 months.",
                'category' => 'Business Strategy',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Financial Advisory for Tech Startup',
                'slug' => 'financial-advisory-tech-startup',
                'description' => 'Provided financial modeling and investor preparation for a Series A funded technology startup.',
                'content' => "Our financial advisory team helped the startup prepare for their Series A funding round.\n\nServices provided:\n- Financial model development\n- Investor pitch preparation\n- Due diligence support\n- Valuation analysis\n\nSuccessfully raised $2.5M in Series A funding.",
                'category' => 'Financial Advisory',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Marketing Strategy for E-commerce Platform',
                'slug' => 'marketing-strategy-ecommerce',
                'description' => 'Developed and implemented a comprehensive digital marketing strategy that boosted sales by 200%.',
                'content' => "We created a data-driven marketing strategy that revolutionized the client's online presence.\n\nKey initiatives:\n- SEO optimization\n- Social media marketing\n- Email campaign automation\n- Influencer partnerships\n\nResults: 200% increase in online sales within 6 months.",
                'category' => 'Marketing',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Organizational Restructuring for Manufacturing Firm',
                'slug' => 'organizational-restructuring',
                'description' => 'Led organizational transformation resulting in 40% improvement in operational efficiency.',
                'content' => "The client needed to restructure their organization to improve efficiency and reduce costs.\n\nOur approach:\n- Organizational assessment\n- Process optimization\n- Leadership development\n- Change management\n\nAchieved 40% improvement in operational efficiency.",
                'category' => 'Organizational Development',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Risk Management Framework for Banking Client',
                'slug' => 'risk-management-banking',
                'description' => 'Designed and implemented a comprehensive risk management framework for compliance with regulatory requirements.',
                'content' => "Developed a robust risk management framework aligned with Basel III requirements.\n\nDeliverables:\n- Risk assessment methodology\n- Policy documentation\n- Training programs\n- Monitoring dashboards\n\nFull regulatory compliance achieved.",
                'category' => 'Risk Management',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Digital Transformation for Healthcare Provider',
                'slug' => 'digital-transformation-healthcare',
                'description' => 'Guided a healthcare organization through digital transformation improving patient satisfaction by 60%.',
                'content' => "Led the digital transformation journey for a regional healthcare provider.\n\nKey achievements:\n- Telemedicine platform implementation\n- Electronic health records integration\n- Patient portal development\n- Staff digital literacy training\n\nPatient satisfaction increased by 60%.",
                'category' => 'Digital Transformation',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($portfolios as $portfolio) {
            Portfolio::create($portfolio);
        }
    }
}
