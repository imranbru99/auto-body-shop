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
                'phone' => '(303) 555-0164',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@panelridge.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0164',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'shop@panelridge.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0164',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Panelridge Collision',
            'company_phone' => '(303) 555-0164',
            'company_email' => 'hello@panelridge.example',
            'whatsapp' => '13035550164',
            'service_area' => 'Denver, Aurora, Lakewood, Boulder & Front Range',
            'tax_rate' => '8.81',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Basecoat Liter Mix', 'sku' => 'BD-PAINT-L', 'category' => 'paint', 'unit_cost' => 65, 'unit_price' => 140, 'stock_qty' => 24],
            ['name' => 'Clearcoat Quart', 'sku' => 'BD-CLEAR-Q', 'category' => 'paint', 'unit_cost' => 48, 'unit_price' => 110, 'stock_qty' => 30],
            ['name' => 'Bumper Cover Common', 'sku' => 'BD-BUMP-1', 'category' => 'parts', 'unit_cost' => 180, 'unit_price' => 380, 'stock_qty' => 8],
            ['name' => 'Clip Assortment Kit', 'sku' => 'BD-CLIP-KIT', 'category' => 'parts', 'unit_cost' => 22, 'unit_price' => 55, 'stock_qty' => 40],
            ['name' => 'Masking Supplies Case', 'sku' => 'BD-MASK-C', 'category' => 'supplies', 'unit_cost' => 35, 'unit_price' => 78, 'stock_qty' => 20],
            ['name' => 'Body Filler Kit', 'sku' => 'BD-FILL-1', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 42, 'stock_qty' => 35],
            ['name' => 'Body Labor Hour', 'sku' => 'SVC-BD-LAB', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Estimate Fee Credit', 'sku' => 'SVC-BD-EST', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 85, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lena Ortiz', 'email' => 'lena.ortiz@example.com', 'phone' => '(303) 555-3301', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80211', 'address' => '3200 W 32nd Ave'],
            ['name' => 'Chris Nguyen', 'email' => 'chris@aurorafleet.example', 'phone' => '(303) 555-3310', 'company' => 'Aurora Fleet Services', 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80012', 'address' => '1400 S Havana St'],
            ['name' => 'Priya Shah', 'email' => 'priya@lakewoodins.example', 'phone' => '(303) 555-3399', 'company' => 'Lakewood Mutual Claims', 'city' => 'Lakewood', 'state' => 'CO', 'zip' => '80226', 'address' => '300 S Wadsworth Blvd'],
            ['name' => 'Evan Brooks', 'email' => 'evan.brooks@example.com', 'phone' => '(303) 555-3388', 'company' => null, 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1100 Pearl St'],
            ['name' => 'Aisha Cole', 'email' => 'aisha@frontrangerental.example', 'phone' => '(303) 555-3377', 'company' => 'Front Range Rentals', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1600 17th St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Quarter panel — Ortiz Outback', 'service_type' => 'collision', 'status' => 'scheduled', 'sq_ft' => 18, 'quoted_amount' => 4200],
            ['customer' => 1, 'title' => 'Fleet side swipe — Aurora van 4', 'service_type' => 'collision', 'status' => 'in_progress', 'sq_ft' => 22, 'quoted_amount' => 5800],
            ['customer' => 2, 'title' => 'Hail PDR — Brooks sedan', 'service_type' => 'pdr', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 1600],
            ['customer' => 3, 'title' => 'Bumper & blend — Lakewood claim', 'service_type' => 'bumper', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 1450, 'final_amount' => 1420],
            ['customer' => 4, 'title' => 'Paint blend — Rental return', 'service_type' => 'paint', 'status' => 'invoiced', 'sq_ft' => 10, 'quoted_amount' => 2100, 'final_amount' => 2100],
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
                    'notes' => 'Seeded demo job for Panelridge ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.81/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.81/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.81/100), 2) : 0,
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
            ['title' => 'Estimate photos — Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'estimate',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Metal start — Aurora van'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'repair',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Photos Before Metal Moves',
                'excerpt' => 'Estimates need evidence.',
                'cover' => 'https://images.unsplash.com/photo-1625047509168-a7026f773de7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Panelridge uploads damage sets so supplements are less of a surprise.",
            ],
            [
                'title' => 'Paint Lots Are Not Optional',
                'excerpt' => 'Formulas belong on the job.',
                'cover' => 'https://images.unsplash.com/photo-1606577924006-27d39b132ae2?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log spectrophotometer results through blend and bake.",
            ],
            [
                'title' => 'ADAS After Bumper Work',
                'excerpt' => 'Sensors remount with notes.',
                'cover' => 'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?auto=format&fit=crop&w=1200&q=80',
                'body' => "Camera and radar recalibration flags stay on the RO until verified.",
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
            ['category' => 'issues', 'title' => 'Paint mismatch after blend', 'body' => "1. Re-spectrophotometer adjacent panels.
2. Adjust formula.
3. Blend further if needed.
4. Log lot on the job."],
            ['category' => 'issues', 'title' => 'Supplement delayed by adjuster', 'body' => "Attach photo set, OEM procedure printout, and parts invoices; update customer ETA."],
            ['category' => 'guides', 'title' => 'Owner prep for drop-off', 'body' => "1. Remove personal items.
2. Share claim number.
3. Confirm rental needs.
4. Photograph existing damage."],
            ['category' => 'guides', 'title' => 'From estimate to delivery', 'body' => "Photos.
Estimate.
Approve.
Parts.
Metal.
Paint.
Detail.
Deliver."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a body job.
3. Schedule booth days.
4. Track paint and parts.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: shop notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Inventory shows zero clearcoat', 'body' => "Return unused quarts on completed jobs. Adjust after count. Check open paint cycles holding stock."],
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
