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
                'phone' => '(303) 555-0162',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@stridewellfoot.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0162',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'clinic@stridewellfoot.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0162',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Stridewell Foot & Ankle',
            'company_phone' => '(303) 555-0162',
            'company_email' => 'hello@stridewellfoot.example',
            'whatsapp' => '13035550162',
            'service_area' => 'Denver, Boulder, Aurora & Front Range',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'New Patient Podiatry Visit', 'sku' => 'POD-NEW', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Sports Injury Consult', 'sku' => 'POD-SPT', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 210, 'stock_qty' => 999],
            ['name' => 'Custom Orthotic Pair', 'sku' => 'DME-ORTH', 'category' => 'equipment', 'unit_cost' => 90, 'unit_price' => 420, 'stock_qty' => 30],
            ['name' => 'Diabetic Foot Check', 'sku' => 'POD-DIA', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Nail Procedure', 'sku' => 'POD-NAIL', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Wound Dressing Kit', 'sku' => 'SUP-WND', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 35, 'stock_qty' => 100],
            ['name' => 'Footwear Assessment Add-On', 'sku' => 'POD-SHOE', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Injury Rehab Visit', 'sku' => 'POD-REH', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 140, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Alex Rivera', 'email' => 'alex@example.com', 'phone' => '(303) 555-3301', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1600 Wewatta St'],
            ['name' => 'Tara Nguyen', 'email' => 'tara@bouldertrails.run', 'phone' => '(303) 555-3310', 'company' => 'Boulder Trails Club', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1100 Pearl St'],
            ['name' => 'Marcus Webb', 'email' => 'ops@auroraworks.example', 'phone' => '(303) 555-3399', 'company' => 'Aurora Works Safety', 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80012', 'address' => '3000 S Havana St'],
            ['name' => 'Sofia Alvarez', 'email' => 'sofia.alvarez@example.com', 'phone' => '(303) 555-3188', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80218', 'address' => '900 E Colfax Ave'],
            ['name' => 'Ben Foster', 'email' => 'ben@frontangehr.com', 'phone' => '(303) 555-3177', 'company' => 'Front Range HR', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80203', 'address' => '455 Sherman St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Sports consult — Alex runner', 'service_type' => 'sports', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 420],
            ['customer' => 1, 'title' => 'Orthotics — Boulder Trails', 'service_type' => 'orthotic', 'status' => 'in_progress', 'sq_ft' => 3, 'quoted_amount' => 840],
            ['customer' => 2, 'title' => 'Diabetic checks — Aurora Works', 'service_type' => 'diabetic', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 960],
            ['customer' => 3, 'title' => 'Nail procedure — Sofia', 'service_type' => 'nail', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 320, 'final_amount' => 310],
            ['customer' => 4, 'title' => 'Wound care plan — Foster', 'service_type' => 'wound', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 840, 'final_amount' => 820],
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
                    'notes' => 'Seeded demo job for Stridewell ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.31/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2) : 0,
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
            ['title' => 'Sports consult — Alex Rivera'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'sports',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Orthotic dispense — Tara Nguyen'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'orthotic',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Your Running Shoes Matter to Foot Pain',
                'excerpt' => 'Mileage without shoe rotation shows up in the exam room.',
                'cover' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Stridewell pairs gait notes with footwear age before writing plans.",
            ],
            [
                'title' => 'Orthotic Break-In Without Abandoning the Pair',
                'excerpt' => 'Two-hour starts beat all-day first wears.',
                'cover' => 'https://images.unsplash.com/photo-1476480862126-209bfaa8edc8?auto=format&fit=crop&w=1200&q=80',
                'body' => "We schedule check-ins so pressure points get adjusted early.",
            ],
            [
                'title' => 'Diabetic Foot Checks That Catch Small Changes',
                'excerpt' => 'Skin and sensation trends beat once-a-year panic visits.',
                'cover' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Routine checks keep education and referrals timely.",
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
            ['category' => 'issues', 'title' => 'Orthotic blister after week one', 'body' => "1. Reduce wear time.
2. Photograph pressure spots.
3. Book a fit adjust.
4. Note shoe model on the case."],
            ['category' => 'issues', 'title' => 'Wound dressing supply low at home', 'body' => "Request a refill kit, confirm visit cadence, and update inventory on the wound plan."],
            ['category' => 'guides', 'title' => 'Prep for a sports podiatry visit', 'body' => "1. Bring current shoes.
2. Note weekly mileage.
3. List prior injuries.
4. Wear shorts if gait video is planned."],
            ['category' => 'guides', 'title' => 'From consult to orthotic dispense', 'body' => "Exam.
Cast/scan.
Lab order.
Dispense.
Break-in check.
Activity return plan."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients.
2. Create a care plan job.
3. Schedule visits.
4. Track orthotics/DME.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: clinical visit updates."],
            ['category' => 'troubleshoot', 'title' => 'Orthotic job stuck in fabrication', 'body' => "Confirm lab ship date on the project, update status, and notify the patient of the new dispense window."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
