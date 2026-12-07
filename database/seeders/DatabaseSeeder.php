<?php

namespace Database\Seeders;

use App\Models\Lead;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'name' => 'Farah Nabilah',
                'phone' => '012-3894410',
                'company_or_interest' => 'Bunga Raya Café — Corporate Website & QR Menu',
                'source' => 'TikTok',
                'stage' => 'New',
                'deal_value' => 2800.00,
                'assigned_to' => 'Aiman',
                'next_followup' => now()->toDateString(),
                'last_contacted_at' => null,
                'logs' => [
                    ['type' => 'created', 'description' => 'New inbound enquiry captured via TikTok bio link.'],
                ],
            ],
            [
                'name' => 'Kelvin Wong',
                'phone' => '016-7721904',
                'company_or_interest' => 'KW Renovation Sdn Bhd — Booking & Lead Portal',
                'source' => 'WhatsApp',
                'stage' => 'New',
                'deal_value' => 4500.00,
                'assigned_to' => 'Priya',
                'next_followup' => now()->subDay()->toDateString(),
                'last_contacted_at' => null,
                'logs' => [
                    ['type' => 'created', 'description' => 'Direct WhatsApp enquiry asking for custom system quote.'],
                ],
            ],
            [
                'name' => 'Dr. Hafiz Roslan',
                'phone' => '019-5508123',
                'company_or_interest' => 'Klinik Keluarga Sejahtera — Appointment System',
                'source' => 'Referral',
                'stage' => 'Contacted',
                'deal_value' => 3600.00,
                'assigned_to' => 'Aiman',
                'next_followup' => now()->toDateString(),
                'last_contacted_at' => now()->subHours(5),
                'logs' => [
                    ['type' => 'created', 'description' => 'Referred by existing client in Petaling Jaya.'],
                    ['type' => 'whatsapp', 'description' => 'Sent WhatsApp discovery message & demo video link.'],
                ],
            ],
            [
                'name' => 'Nurul Izzati',
                'phone' => '011-29304811',
                'company_or_interest' => 'Luxe Hijab Boutique — E-Commerce & Inventory',
                'source' => 'Website',
                'stage' => 'Quoted',
                'deal_value' => 5200.00,
                'assigned_to' => 'Priya',
                'next_followup' => now()->subDays(2)->toDateString(),
                'last_contacted_at' => now()->subDays(3),
                'logs' => [
                    ['type' => 'created', 'description' => 'Submitted quote request via /enquire widget.'],
                    ['type' => 'status', 'description' => 'Stage moved to Quoted (RM 5,200.00 proposal PDF sent).'],
                ],
            ],
            [
                'name' => 'Marcus Lim',
                'phone' => '017-6049218',
                'company_or_interest' => 'Apex Auto Detailing — CRM & WhatsApp Reminder',
                'source' => 'TikTok',
                'stage' => 'Quoted',
                'deal_value' => 3200.00,
                'assigned_to' => 'Aiman',
                'next_followup' => now()->addDays(2)->toDateString(),
                'last_contacted_at' => now()->subDay(),
                'logs' => [
                    ['type' => 'created', 'description' => 'Lead captured from TikTok showcase video.'],
                    ['type' => 'whatsapp', 'description' => 'Sent itemized quotation & timeline via WhatsApp.'],
                ],
            ],
            [
                'name' => 'Siti Aminah',
                'phone' => '013-8410299',
                'company_or_interest' => 'Murni Tuition Centre — Student & Fee Tracker',
                'source' => 'Walk-In',
                'stage' => 'Won',
                'deal_value' => 4800.00,
                'assigned_to' => 'Priya',
                'next_followup' => null,
                'last_contacted_at' => now()->subDays(2),
                'logs' => [
                    ['type' => 'created', 'description' => 'Met during SME digitalisation consultation.'],
                    ['type' => 'status', 'description' => 'Deal Closed Won! 50% deposit invoice settled.'],
                ],
            ],
            [
                'name' => 'Jason Teoh',
                'phone' => '014-9083321',
                'company_or_interest' => 'JT Logistics — Fleet Maintenance Log',
                'source' => 'Website',
                'stage' => 'Won',
                'deal_value' => 6500.00,
                'assigned_to' => 'Aiman',
                'next_followup' => null,
                'last_contacted_at' => now()->subDays(4),
                'logs' => [
                    ['type' => 'created', 'description' => 'Inbound enquiry via website contact form.'],
                    ['type' => 'status', 'description' => 'Deal Closed Won! Kickoff scheduled for Monday.'],
                ],
            ],
        ];

        foreach ($samples as $item) {
            $logs = $item['logs'];
            unset($item['logs']);
            $lead = Lead::create($item);

            foreach ($logs as $log) {
                $lead->activities()->create($log);
            }
        }
    }
}