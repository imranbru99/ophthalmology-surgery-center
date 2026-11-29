<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(919) 555-0982',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@cedarvaultsurgery.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(919) 555-0982',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'or@cedarvaultsurgery.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(919) 555-0982',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cedarvault Ophthalmology Surgery',
            'company_phone' => '(919) 555-0982',
            'company_email' => 'hello@cedarvaultsurgery.example',
            'whatsapp' => '19195550982',
            'service_area' => 'Raleigh, Cary, Durham & Triangle North Carolina',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Surgical Consult', 'sku' => 'CV-CONS', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Cataract Facility Fee', 'sku' => 'CV-CAT', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 3200, 'stock_qty' => 999],
            ['name' => 'Glaucoma Procedure Visit', 'sku' => 'CV-GLA', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 2100, 'stock_qty' => 999],
            ['name' => 'Post-Op Check', 'sku' => 'CV-PO', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Standard IOL Implant', 'sku' => 'CV-IOL', 'category' => 'implant', 'unit_cost' => 185, 'unit_price' => 0, 'stock_qty' => 24],
            ['name' => 'Premium IOL Implant', 'sku' => 'CV-PIOL', 'category' => 'implant', 'unit_cost' => 890, 'unit_price' => 0, 'stock_qty' => 8],
            ['name' => 'OR Pack Standard', 'sku' => 'CV-ORP', 'category' => 'supplies', 'unit_cost' => 42, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Post-Op Drop Kit', 'sku' => 'CV-DROP', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 60],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortiz', 'email' => 'maya@example.com', 'phone' => '(919) 555-3301', 'company' => null, 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27609', 'address' => '3300 Wake Forest Rd'],
            ['name' => 'Jonah Blake', 'email' => 'jonah@caryeyecare.example', 'phone' => '(919) 555-3310', 'company' => 'Cary Eye Care Partners', 'city' => 'Cary', 'state' => 'NC', 'zip' => '27513', 'address' => '2000 Walnut Street'],
            ['name' => 'Priya Singh', 'email' => 'ops@durhamvision.example', 'phone' => '(919) 555-3399', 'company' => 'Durham Vision Group', 'city' => 'Durham', 'state' => 'NC', 'zip' => '27705', 'address' => '40 Duke Medicine Cir'],
            ['name' => 'Eli Navarro', 'email' => 'eli.navarro@example.com', 'phone' => '(919) 555-3188', 'company' => null, 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27603', 'address' => '500 Fayetteville St'],
            ['name' => 'Grace Kim', 'email' => 'grace@triangleor.example', 'phone' => '(919) 555-3177', 'company' => 'Triangle OR Network', 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27601', 'address' => '1 Exchange Plaza'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Surgical consult - Ortiz', 'service_type' => 'consult', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 185],
            ['customer' => 1, 'title' => 'Cataract OD - Cary Eye Care', 'service_type' => 'cataract', 'status' => 'in_progress', 'sq_ft' => 45, 'quoted_amount' => 3200],
            ['customer' => 2, 'title' => 'Glaucoma procedure - Durham Vision', 'service_type' => 'glaucoma', 'status' => 'quoted', 'sq_ft' => 50, 'quoted_amount' => 2100],
            ['customer' => 3, 'title' => 'Post-op pathway - Navarro', 'service_type' => 'postop', 'status' => 'completed', 'sq_ft' => 20, 'quoted_amount' => 95, 'final_amount' => 95],
            ['customer' => 4, 'title' => 'Oculoplastics - Triangle OR Network', 'service_type' => 'oculoplastics', 'status' => 'invoiced', 'sq_ft' => 40, 'quoted_amount' => 1800, 'final_amount' => 1800],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Cedarvault ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Consult - Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Day-one post-op - Navarro'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'postop',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(10, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Implant Lots Belong on the Same Case Board',
                'excerpt' => 'A lens sticker in a chart drawer is not a tracking system.',
                'cover' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Cedarvault keeps IOL model, power, and laterality with the OR block so Triangle patients see a cleaner surgical path.",
            ],
            [
                'title' => 'Day-One Visits Should Be Booked Before Discharge',
                'excerpt' => 'Post-op windows fail when they are an afterthought.',
                'cover' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=80',
                'body' => "We publish the first check before the patient leaves pre-op.",
            ],
            [
                'title' => 'Clearance Notes Reduce Same-Day Cancellations',
                'excerpt' => 'Missing meds and escort plans stall OR days.',
                'cover' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f72?auto=format&fit=crop&w=1200&q=80',
                'body' => "Consult files store escort, NPO, and medication holds on one board.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Blurry vision after day-one cataract check', 'body' => "1. Confirm drop schedule.
2. Note pain or pressure spikes.
3. Avoid rubbing the eye.
4. Keep the scheduled follow-up."],
            ['category' => 'issues', 'title' => 'OR block moved because clearance is incomplete', 'body' => "Open the consult, finish escort and medication notes, then rebook the next open block."],
            ['category' => 'guides', 'title' => 'First surgery consult checklist', 'body' => "1. Bring medication list.
2. Note which eye is more bothersome.
3. Arrange an escort for OR day.
4. Arrive 15 minutes early."],
            ['category' => 'guides', 'title' => 'From consult to day-one recovery', 'body' => "Consult.
Clearance.
OR block.
Implant check.
Day-one visit.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients and referrers.
2. Create surgical cases.
3. Schedule OR blocks.
4. Track implants and OR packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: pre-op calls and day-one check-in."],
            ['category' => 'troubleshoot', 'title' => 'IOL lot not showing on the case', 'body' => "Confirm the implant SKU was issued from inventory, then attach lot notes on the surgical job."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }
    }
}
