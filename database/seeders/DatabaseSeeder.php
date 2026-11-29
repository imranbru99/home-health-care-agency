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
                'phone' => '(612) 555-0414',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@kindroot.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0414',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@kindroot.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0414',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Kindroot Home Health',
            'company_phone' => '(612) 555-0414',
            'company_email' => 'hello@kindroot.example',
            'whatsapp' => '16125550414',
            'service_area' => 'Minneapolis, St. Paul, Bloomington & Hennepin County',
            'tax_rate' => '8.025',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Skilled Nursing Visit', 'sku' => 'HH-SN-1', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'PT Visit', 'sku' => 'HH-PT-1', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 155, 'stock_qty' => 999],
            ['name' => 'OT Visit', 'sku' => 'HH-OT-1', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 155, 'stock_qty' => 999],
            ['name' => 'Aide Visit (hour)', 'sku' => 'HH-AIDE-1', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 48, 'stock_qty' => 999],
            ['name' => 'Start-of-Care Assessment', 'sku' => 'HH-SOC-1', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 210, 'stock_qty' => 999],
            ['name' => 'Wound Supply Kit', 'sku' => 'SUP-WND-1', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 90],
            ['name' => 'PPE Visit Pack', 'sku' => 'SUP-PPE-1', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'Recert Visit', 'sku' => 'HH-REC-1', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 180, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Bakker', 'email' => 'helen@example.com', 'phone' => '(612) 555-3301', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55415', 'address' => '100 Washington Ave S'],
            ['name' => 'Robert Singh', 'email' => 'robert@stpaulcare.example', 'phone' => '(651) 555-3310', 'company' => null, 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55102', 'address' => '400 W 7th'],
            ['name' => 'Anita Flores', 'email' => 'anita@bloomington.example', 'phone' => '(952) 555-3399', 'company' => null, 'city' => 'Bloomington', 'state' => 'MN', 'zip' => '55425', 'address' => '7800 American Blvd'],
            ['name' => 'James Okafor', 'email' => 'james.okafor@example.com', 'phone' => '(612) 555-3188', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55408', 'address' => '2800 Lyndale'],
            ['name' => 'Clinic Liaison Desk', 'email' => 'liaison@northriverhospital.example', 'phone' => '(612) 555-3177', 'company' => 'North River Hospital', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55404', 'address' => '900 Chicago Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'SOC + nursing — Bakker', 'service_type' => 'soc', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 210],
            ['customer' => 1, 'title' => 'PT episode — Singh', 'service_type' => 'pt', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 930],
            ['customer' => 2, 'title' => 'Aide support — Flores', 'service_type' => 'aide', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 384],
            ['customer' => 3, 'title' => 'Wound nursing — Okafor', 'service_type' => 'nursing', 'status' => 'completed', 'sq_ft' => 5, 'quoted_amount' => 825, 'final_amount' => 825],
            ['customer' => 4, 'title' => 'Hospital referral batch — North River', 'service_type' => 'recert', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 540, 'final_amount' => 540],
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
                    'notes' => 'Seeded demo job for Kindroot ERP.',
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
            ['title' => 'SOC — Bakker'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'soc',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'PT visit — Singh'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'therapy',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What Happens at Start of Care',
                'excerpt' => 'Assessment day sets the episode.',
                'cover' => 'https://images.unsplash.com/photo-1505751172876-fa1943b3ac2c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kindroot reviews orders, home safety, and goals before stacking nursing and therapy visits.",
            ],
            [
                'title' => 'Coordinating Aide and Skilled Visits',
                'excerpt' => 'Gaps create risk.',
                'cover' => 'https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1200&q=80',
                'body' => "Shared calendars keep personal care aligned with clinical days.",
            ],
            [
                'title' => 'How Visit Notes Feed Clean Billing',
                'excerpt' => 'Time stamps matter.',
                'cover' => 'https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clinician documentation and invoices share one episode record.",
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
            ['category' => 'issues', 'title' => 'Clinician late due to weather', 'body' => "Notify patient, update ETA on the visit, and log mileage exception if needed."],
            ['category' => 'issues', 'title' => 'Supply kit missing wound items', 'body' => "Restock from agency inventory, adjust stock_qty, and note substitution on the visit."],
            ['category' => 'guides', 'title' => 'Family checklist before SOC', 'body' => "Clear a workspace. List medications. Confirm pet safety. Share gate codes."],
            ['category' => 'guides', 'title' => 'From referral to recert', 'body' => "Referral.
SOC.
Weekly visits.
Interdisciplinary update.
Recert or discharge."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients.
2. Create an episode.
3. Schedule skilled and aide visits.
4. Track supply kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: episodes, staffing, invoices, scheduling.
Staff: visit notes and appointments."],
            ['category' => 'troubleshoot', 'title' => 'Visit shows complete but invoice missing', 'body' => "Check episode status and generate invoice from the completed visit set."],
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
