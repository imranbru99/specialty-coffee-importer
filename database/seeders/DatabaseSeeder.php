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
                'phone' => '(206) 555-0198',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@originlane.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0198',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'cupping@originlane.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0198',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Originlane Coffee',
            'company_phone' => '(206) 555-0198',
            'company_email' => 'hello@originlane.example',
            'whatsapp' => '12065550198',
            'service_area' => 'Seattle, Tacoma, Portland OR & Pacific Northwest roasters',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Ethiopia Natural Lot Sample', 'sku' => 'GC-ETH-NAT-S', 'category' => 'sample', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 60],
            ['name' => 'Colombia Washed 69kg Bag', 'sku' => 'GC-COL-WSH', 'category' => 'green', 'unit_cost' => 280, 'unit_price' => 420, 'stock_qty' => 90],
            ['name' => 'Kenya AA 60kg Bag', 'sku' => 'GC-KEN-AA', 'category' => 'green', 'unit_cost' => 310, 'unit_price' => 480, 'stock_qty' => 40],
            ['name' => 'Cupping Table Seat', 'sku' => 'SVC-CUP', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Container Share Deposit', 'sku' => 'SVC-CONT-DEP', 'category' => 'service', 'unit_cost' => 500, 'unit_price' => 2500, 'stock_qty' => 999],
            ['name' => 'Warehouse Handling Fee', 'sku' => 'SVC-WH', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'GrainPro Liner', 'sku' => 'PKG-GP', 'category' => 'packaging', 'unit_cost' => 3, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'Origin Story Kit', 'sku' => 'SVC-STORY', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 180, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Avery Kim', 'email' => 'avery@cascaderoasters.example', 'phone' => '(206) 555-3301', 'company' => 'Cascade Roasters', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98104', 'address' => '1201 1st Ave'],
            ['name' => 'Noah Brooks', 'email' => 'ops@tacomacup.example', 'phone' => '(253) 555-3310', 'company' => 'Tacoma Cup Co', 'city' => 'Tacoma', 'state' => 'WA', 'zip' => '98402', 'address' => '748 Market St'],
            ['name' => 'Sofia Alvarez', 'email' => 'sofia@pdxfire.example', 'phone' => '(503) 555-3399', 'company' => 'PDX Fire Coffee', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '1120 NW Glisan St'],
            ['name' => 'Ben Okada', 'email' => 'ben@emeraldroast.example', 'phone' => '(206) 555-3188', 'company' => 'Emerald Roast', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '500 108th Ave NE'],
            ['name' => 'Clara Nguyen', 'email' => 'clara@soundwave.example', 'phone' => '(206) 555-3177', 'company' => 'Soundwave Cafe Group', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98122', 'address' => '1400 E Madison St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Ethiopia offer — Cascade', 'service_type' => 'lot_offer', 'status' => 'scheduled', 'sq_ft' => 1380, 'quoted_amount' => 18400],
            ['customer' => 1, 'title' => 'Cupping table — Tacoma', 'service_type' => 'cupping', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 440],
            ['customer' => 2, 'title' => 'Container share — PDX Fire', 'service_type' => 'container', 'status' => 'quoted', 'sq_ft' => 12000, 'quoted_amount' => 62000],
            ['customer' => 3, 'title' => 'Warehouse release — Emerald', 'service_type' => 'warehouse', 'status' => 'completed', 'sq_ft' => 690, 'quoted_amount' => 2898, 'final_amount' => 2898],
            ['customer' => 4, 'title' => 'Origin kit — Soundwave', 'service_type' => 'story', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 180, 'final_amount' => 180],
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
                    'notes' => 'Seeded demo job for Originlane ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Cupping — Tacoma new arrivals'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'cupping',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Lot review — Cascade Ethiopia'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[0]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Write a Lot Offer',
                'excerpt' => 'Scores and ETAs together.',
                'cover' => 'https://images.unsplash.com/photo-1447933601403-0c6688de566e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Originlane never sends a price without a sample score sheet and arrival window.",
            ],
            [
                'title' => 'Reading GrainPro vs Traditional Bags',
                'excerpt' => 'Moisture risk notes.',
                'cover' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log liner type on warehouse receipts so roast teams know storage risk.",
            ],
            [
                'title' => 'Container Shares Without Surprises',
                'excerpt' => 'Cost splits before sail.',
                'cover' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1200&q=80',
                'body' => "Partner roasters see bag ownership before the vessel leaves origin.",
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
            ['category' => 'issues', 'title' => 'Sample score diverges from arrival cup', 'body' => "1. Re-cup retained samples.
2. Check warehouse humidity logs.
3. Open a claim note.
4. Offer replacement lots."],
            ['category' => 'issues', 'title' => 'Container delayed at port', 'body' => "Update ETA on the job, notify buyers, and adjust invoice due dates if needed."],
            ['category' => 'guides', 'title' => 'Prep checklist before cupping table', 'body' => "1. Label jars by lot ID.
2. Confirm roast date of samples.
3. Print score sheets.
4. Book water and grinders."],
            ['category' => 'guides', 'title' => 'From offer to warehouse release', 'body' => "Offer.
Deposit.
Arrival.
Cupping.
Invoice.
Release."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add roast accounts.
2. Create a lot offer job.
3. Schedule cuppings.
4. Track green bags and samples.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: offers, inventory, invoices, scheduling.
Staff: cupping notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Green bag count mismatch', 'body' => "Recount warehouse, adjust inventory, and check open release jobs."],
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
