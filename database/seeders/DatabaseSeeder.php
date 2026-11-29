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
                'phone' => '(612) 555-0142',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@layerhauscake.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0142',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'studio@layerhauscake.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0142',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Layerhaus Cake Studio',
            'company_phone' => '(612) 555-0142',
            'company_email' => 'hello@layerhauscake.example',
            'whatsapp' => '16125550142',
            'service_area' => 'Minneapolis, St. Paul, Edina, Bloomington & Twin Cities metro',
            'tax_rate' => '8.025',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Wedding Cake (3-tier)', 'sku' => 'CAKE-WED-3', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Birthday Sculpture', 'sku' => 'CAKE-BDAY', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Tasting Flight', 'sku' => 'CAKE-TASTE', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Corporate Tier', 'sku' => 'CAKE-CORP', 'category' => 'service', 'unit_cost' => 110, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Sheet Cake Full', 'sku' => 'CAKE-SHEET', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Fondant Color Kit', 'sku' => 'SUP-FOND', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Cake Board Pack', 'sku' => 'SUP-BOARD', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 80],
            ['name' => 'Timed Delivery Slot', 'sku' => 'CAKE-DEL', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 75, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Lindholm', 'email' => 'ava@example.com', 'phone' => '(612) 555-3301', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55401', 'address' => '200 S 2nd St'],
            ['name' => 'Noah Berg', 'email' => 'noah@northloopvenues.com', 'phone' => '(612) 555-3310', 'company' => 'North Loop Venues', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55415', 'address' => '700 Washington Ave S'],
            ['name' => 'Priya Shah', 'email' => 'ops@edinaweddings.org', 'phone' => '(612) 555-3399', 'company' => 'Edina Wedding Desk', 'city' => 'Edina', 'state' => 'MN', 'zip' => '55424', 'address' => '4801 W 50th St'],
            ['name' => 'Marcus Cole', 'email' => 'marcus.cole@example.com', 'phone' => '(612) 555-3188', 'company' => null, 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55102', 'address' => '100 W 7th St'],
            ['name' => 'Elena Park', 'email' => 'elena@twincitiescorp.com', 'phone' => '(612) 555-3177', 'company' => 'Twin Cities Corp Events', 'city' => 'Bloomington', 'state' => 'MN', 'zip' => '55425', 'address' => '7900 International Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Wedding cake — Lindholm', 'service_type' => 'wedding', 'status' => 'scheduled', 'sq_ft' => 120, 'quoted_amount' => 520],
            ['customer' => 1, 'title' => 'Birthday sculpture — Berg venue', 'service_type' => 'birthday', 'status' => 'in_progress', 'sq_ft' => 40, 'quoted_amount' => 240],
            ['customer' => 2, 'title' => 'Tasting flight — Edina desk', 'service_type' => 'tasting', 'status' => 'quoted', 'sq_ft' => 2, 'quoted_amount' => 65],
            ['customer' => 3, 'title' => 'Sheet cake — Cole office', 'service_type' => 'sheet', 'status' => 'completed', 'sq_ft' => 60, 'quoted_amount' => 110, 'final_amount' => 110],
            ['customer' => 4, 'title' => 'Corporate tier — Bloomington', 'service_type' => 'corporate', 'status' => 'invoiced', 'sq_ft' => 80, 'quoted_amount' => 320, 'final_amount' => 320],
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
                    'notes' => 'Seeded demo job for Layerhaus ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.025/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2) : 0,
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
            ['title' => 'Cake consult — Lindholm'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Delivery — Berg venue'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Lock a Cake Design Before Bake Day',
                'excerpt' => 'Sketches beat surprise frosting.',
                'cover' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1200&q=80',
                'body' => "Layerhaus attaches approved sketches and tier counts to every order so decorators share one plan.",
            ],
            [
                'title' => 'Tasting Flights Without Decision Fatigue',
                'excerpt' => 'Vote flavors, note allergens, leave with a quote path.',
                'cover' => 'https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?auto=format&fit=crop&w=1200&q=80',
                'body' => "We capture filling preferences on the job so final pricing is clear.",
            ],
            [
                'title' => 'Delivery Windows That Respect Venue Load-In',
                'excerpt' => 'Cake tables need timing, not hope.',
                'cover' => 'https://images.unsplash.com/photo-1535141192574-5d4897c12636?auto=format&fit=crop&w=1200&q=80',
                'body' => "Timed delivery includes contact, parking, and setup notes for Twin Cities venues.",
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
            ['category' => 'issues', 'title' => 'Cake design changed after deposit', 'body' => "1. Update the sketch on the order.
2. Recalculate servings and price.
3. Confirm new bake day.
4. Notify the client in writing."],
            ['category' => 'issues', 'title' => 'Allergen concern after tasting', 'body' => "Document the allergen on the job, propose a safe flavor swap, and never bake until confirmed."],
            ['category' => 'guides', 'title' => 'Prep for your cake consult', 'body' => "1. Bring inspiration photos.
2. Know guest count.
3. List allergens.
4. Confirm event date and venue."],
            ['category' => 'guides', 'title' => 'From consult to cut', 'body' => "Consult.
Sketch approval.
Deposit.
Bake day.
Delivery/setup.
Invoice closed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a cake order job.
3. Schedule consults and deliveries.
4. Track fondant and boards.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: consult intake and studio updates."],
            ['category' => 'troubleshoot', 'title' => 'Fondant kit shows zero before weekend', 'body' => "Return unused kits on completed cakes. Adjust stock after delivery. Check open jobs holding supplies."],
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
