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
                'phone' => '(404) 555-0168',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@redlatchfp.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(404) 555-0168',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@redlatchfp.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(404) 555-0168',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Redlatch Fire Protection',
            'company_phone' => '(404) 555-0168',
            'company_email' => 'hello@redlatchfp.example',
            'whatsapp' => '14045550168',
            'service_area' => 'Atlanta, Decatur, Marietta, Alpharetta & Metro Atlanta',
            'tax_rate' => '8.90',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Sprinkler Head 155F (box)', 'sku' => 'FP-HEAD-155', 'category' => 'heads', 'unit_cost' => 48, 'unit_price' => 9, 'stock_qty' => 200],
            ['name' => 'Sprinkler Head 200F (box)', 'sku' => 'FP-HEAD-200', 'category' => 'heads', 'unit_cost' => 36, 'unit_price' => 11, 'stock_qty' => 120],
            ['name' => '1in Grooved Coupling', 'sku' => 'FP-CPL-1', 'category' => 'fittings', 'unit_cost' => 22, 'unit_price' => 18, 'stock_qty' => 80],
            ['name' => 'Riser Gauge Kit', 'sku' => 'FP-GAUGE-K', 'category' => 'devices', 'unit_cost' => 35, 'unit_price' => 75, 'stock_qty' => 40],
            ['name' => 'Impairment Tag Pack', 'sku' => 'FP-TAG-25', 'category' => 'safety', 'unit_cost' => 12, 'unit_price' => 28, 'stock_qty' => 60],
            ['name' => 'Pipe Hanger Assortment', 'sku' => 'FP-HANG-A', 'category' => 'hangers', 'unit_cost' => 55, 'unit_price' => 110, 'stock_qty' => 25],
            ['name' => 'ITM Labor Hour', 'sku' => 'SVC-FP-ITM', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Hydro Test Day', 'sku' => 'SVC-FP-HYD', 'category' => 'service', 'unit_cost' => 450, 'unit_price' => 890, 'stock_qty' => 15],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Gina Alvarez', 'email' => 'gina@peachtreemgt.example', 'phone' => '(404) 555-5501', 'company' => 'Peachtree Property Mgmt', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30308', 'address' => '229 Peachtree St NE'],
            ['name' => 'Omar Blake', 'email' => 'omar@decaturlofts.example', 'phone' => '(404) 555-5510', 'company' => 'Decatur Lofts HOA', 'city' => 'Decatur', 'state' => 'GA', 'zip' => '30030', 'address' => '150 E Ponce de Leon Ave'],
            ['name' => 'Sara Kim', 'email' => 'sara@mariettaindustrial.example', 'phone' => '(770) 555-5599', 'company' => 'Marietta Industrial Park', 'city' => 'Marietta', 'state' => 'GA', 'zip' => '30060', 'address' => '860 Allgood Rd'],
            ['name' => 'Ben Foster', 'email' => 'ben.foster@example.com', 'phone' => '(678) 555-5588', 'company' => null, 'city' => 'Alpharetta', 'state' => 'GA', 'zip' => '30009', 'address' => '3000 Old Milton Pkwy'],
            ['name' => 'Nina Patel', 'email' => 'nina@midtownoffices.example', 'phone' => '(404) 555-5577', 'company' => 'Midtown Offices LLC', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30309', 'address' => '1180 Peachtree St NE'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Annual ITM — Peachtree tower', 'service_type' => 'inspect', 'status' => 'scheduled', 'sq_ft' => 420, 'quoted_amount' => 4800],
            ['customer' => 1, 'title' => 'Head relocates — Decatur Lofts', 'service_type' => 'mod', 'status' => 'in_progress', 'sq_ft' => 36, 'quoted_amount' => 9200],
            ['customer' => 2, 'title' => 'Warehouse wet system install', 'service_type' => 'install', 'status' => 'quoted', 'sq_ft' => 180, 'quoted_amount' => 68000],
            ['customer' => 3, 'title' => 'Riser leak repair — Foster', 'service_type' => 'repair', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 2100, 'final_amount' => 2050],
            ['customer' => 4, 'title' => 'Impairment restore — Midtown', 'service_type' => 'impair', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 3600, 'final_amount' => 3600],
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
                    'notes' => 'Seeded demo job for Redlatch ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.90/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.90/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.90/100), 2) : 0,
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
            ['title' => 'ITM walk — Peachtree'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'inspection',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Mod rough-in — Decatur'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'rough_in',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Impairment Tags Are Not Optional',
                'excerpt' => 'Shutdowns need a paper trail.',
                'cover' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Redlatch opens an impairment ticket until restore photos close it.",
            ],
            [
                'title' => 'ITM Deficiencies Should Feed Inventory',
                'excerpt' => 'Parts lists beat surprise truck runs.',
                'cover' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Inspection notes create pull lists before the return visit.",
            ],
            [
                'title' => 'Fit-Out Mods Without Blind Spots',
                'excerpt' => 'Density and coverage still matter.',
                'cover' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80',
                'body' => "We mark drawings and device counts so AHJs see the full story.",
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
            ['category' => 'issues', 'title' => 'Sprinkler head leaking after freeze', 'body' => "1. Isolate branch if safe.
2. Tag impairment.
3. Replace head and restore.
4. Log photos on the job."],
            ['category' => 'issues', 'title' => 'ITM deficiency repeat', 'body' => "Pull prior notes, order parts, schedule return with device inventory ready."],
            ['category' => 'guides', 'title' => 'Owner prep for annual inspect', 'body' => "1. Provide riser access.
2. Share prior reports.
3. Confirm fire alarm vendor if needed.
4. Clear storage from heads."],
            ['category' => 'guides', 'title' => 'From quote to hydrostatic test', 'body' => "Survey.
Design assist.
Material pull.
Hang.
Test.
Inspect.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a sprinkler job.
3. Schedule ITM.
4. Track heads and fittings.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Inventory shows zero heads', 'body' => "Return kits on completed mods. Adjust after count. Check open installs holding stock."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
