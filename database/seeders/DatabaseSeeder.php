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
                'phone' => '(615) 555-0511',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@valebench.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(615) 555-0511',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@valebench.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(615) 555-0511',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Valebench Appraisal',
            'company_phone' => '(615) 555-0511',
            'company_email' => 'hello@valebench.example',
            'whatsapp' => '16155550511',
            'service_area' => 'Nashville, Franklin, Brentwood, Murfreesboro & Middle Tennessee',
            'tax_rate' => '9.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Purchase Appraisal', 'sku' => 'AP-PUR', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 525, 'stock_qty' => 999],
            ['name' => 'Refinance Appraisal', 'sku' => 'AP-REF', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 475, 'stock_qty' => 999],
            ['name' => 'Estate Appraisal', 'sku' => 'AP-EST', 'category' => 'service', 'unit_cost' => 240, 'unit_price' => 575, 'stock_qty' => 999],
            ['name' => 'Light Commercial', 'sku' => 'AP-COM', 'category' => 'service', 'unit_cost' => 380, 'unit_price' => 1200, 'stock_qty' => 999],
            ['name' => 'Desktop Review', 'sku' => 'AP-DESK', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 275, 'stock_qty' => 999],
            ['name' => 'Rush Fee', 'sku' => 'AP-RUSH', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 150, 'stock_qty' => 999],
            ['name' => 'Laser Measure Kit', 'sku' => 'SUP-LASER', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 12],
            ['name' => 'Photo Backup Drive', 'sku' => 'SUP-SSD', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 20],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dana Whitfield', 'email' => 'dana@musiccitylend.example', 'phone' => '(615) 555-4401', 'company' => 'Music City Lending', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37203', 'address' => '501 Broadway'],
            ['name' => 'Owen Briggs', 'email' => 'owen.briggs@example.com', 'phone' => '(615) 555-4410', 'company' => null, 'city' => 'Franklin', 'state' => 'TN', 'zip' => '37064', 'address' => '200 Main St'],
            ['name' => 'Priya Nair', 'email' => 'ops@brentwoodtitle.example', 'phone' => '(615) 555-4499', 'company' => 'Brentwood Title', 'city' => 'Brentwood', 'state' => 'TN', 'zip' => '37027', 'address' => '100 Maryland Way'],
            ['name' => 'Chris Malone', 'email' => 'chris.malone@example.com', 'phone' => '(615) 555-4188', 'company' => null, 'city' => 'Murfreesboro', 'state' => 'TN', 'zip' => '37129', 'address' => '500 Medical Center Pkwy'],
            ['name' => 'Elena Soto', 'email' => 'elena@midtnattorneys.example', 'phone' => '(615) 555-4177', 'company' => 'Mid-TN Attorneys', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37215', 'address' => '4200 Harding Pike'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Purchase appraisal — Whitfield/Music City', 'service_type' => 'purchase', 'status' => 'scheduled', 'sq_ft' => 2100, 'quoted_amount' => 525],
            ['customer' => 1, 'title' => 'Refinance — Briggs Franklin', 'service_type' => 'refi', 'status' => 'in_progress', 'sq_ft' => 1850, 'quoted_amount' => 475],
            ['customer' => 2, 'title' => 'Estate valuation — Mid-TN Attorneys', 'service_type' => 'estate', 'status' => 'quoted', 'sq_ft' => 2400, 'quoted_amount' => 575],
            ['customer' => 3, 'title' => 'Light commercial suite — Brentwood Title', 'service_type' => 'commercial', 'status' => 'completed', 'sq_ft' => 6200, 'quoted_amount' => 1180, 'final_amount' => 1150],
            ['customer' => 4, 'title' => 'Rush purchase — Malone', 'service_type' => 'rush', 'status' => 'invoiced', 'sq_ft' => 1600, 'quoted_amount' => 650, 'final_amount' => 640],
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
                    'notes' => 'Seeded demo job for Valebench ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2) : 0,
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
            ['title' => 'Site visit — Music City purchase'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'purchase',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Interior measure — Briggs refi'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'refi',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Photo Logs Belong on Every Appraisal Order',
                'excerpt' => 'Reviewers should see what the appraiser saw.',
                'cover' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1200&q=80',
                'body' => "Valebench attaches exterior, interior, and street context so Nashville lenders spend less time requesting extras.",
            ],
            [
                'title' => 'Refinance Windows That Survive Busy Seasons',
                'excerpt' => 'SLAs need a calendar, not a hope.',
                'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
                'body' => "We store promised delivery dates on the order so ops can rebalance when volume spikes.",
            ],
            [
                'title' => 'Estate Appraisals Need Cleaner Hand-offs',
                'excerpt' => 'Attorneys hate missing attachments.',
                'cover' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=80',
                'body' => "Probate packages include dated photos and clear scope notes.",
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
            ['category' => 'issues', 'title' => 'Lender requests more photos', 'body' => "1. Open the order photo set.
2. Re-shoot missing angles.
3. Upload and notify.
4. Log the revision."],
            ['category' => 'issues', 'title' => 'Access delayed on site visit', 'body' => "Confirm lockbox/gate codes. Reschedule window. Note delay on the job."],
            ['category' => 'guides', 'title' => 'How to order a purchase appraisal', 'body' => "1. Submit property address.
2. Share lender contact.
3. Confirm access.
4. Receive delivery date."],
            ['category' => 'guides', 'title' => 'From order to report delivery', 'body' => "Intake.
Schedule.
Inspect.
Analyze comps.
Deliver.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create an appraisal order.
3. Schedule the site visit.
4. Track supplies.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Rush fee not appearing on invoice', 'body' => "Confirm rush product on the order. Recreate invoice line. Record payment when paid."],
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
