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
                'phone' => '(617) 555-0162',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@boundlaneadvisors.example'],
            [
                'name' => 'Sofia Almeida',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(617) 555-0162',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'advisors@boundlaneadvisors.example'],
            [
                'name' => 'Ethan Cole',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(617) 555-0162',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Boundlane Advisors',
            'company_phone' => '(617) 555-0162',
            'company_email' => 'hello@boundlaneadvisors.example',
            'whatsapp' => '16175550162',
            'service_area' => 'Boston, Cambridge, Somerville & Greater Boston',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Program Match Shortlist', 'sku' => 'SAB-MATCH', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Application Coaching', 'sku' => 'SAB-APP', 'category' => 'service', 'unit_cost' => 110, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Visa Document Clinic', 'sku' => 'SAB-VISA', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Housing Guidance', 'sku' => 'SAB-HOUSE', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Pre-Departure Orientation', 'sku' => 'SAB-PRE', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 190, 'stock_qty' => 999],
            ['name' => 'Visa Packet Kit', 'sku' => 'KIT-VISA', 'category' => 'supplies', 'unit_cost' => 15, 'unit_price' => 0, 'stock_qty' => 35],
            ['name' => 'Travel Checklist Card', 'sku' => 'SUP-CHK', 'category' => 'supplies', 'unit_cost' => 3, 'unit_price' => 12, 'stock_qty' => 100],
            ['name' => 'Parent Briefing', 'sku' => 'SAB-PARENT', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 210, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Hannah Brooks', 'email' => 'hannah.brooks@example.com', 'phone' => '(617) 555-4401', 'company' => null, 'city' => 'Boston', 'state' => 'MA', 'zip' => '02115', 'address' => '360 Huntington Ave'],
            ['name' => 'Diego Alvarez', 'email' => 'diego@cambridgefamilies.org', 'phone' => '(617) 555-4410', 'company' => 'Cambridge Families Collective', 'city' => 'Cambridge', 'state' => 'MA', 'zip' => '02139', 'address' => '100 Mass Ave'],
            ['name' => 'Mei Chen', 'email' => 'ops@somervilleintl.org', 'phone' => '(617) 555-4499', 'company' => 'Somerville Intl Network', 'city' => 'Somerville', 'state' => 'MA', 'zip' => '02144', 'address' => '50 Broadway'],
            ['name' => 'Owen Hart', 'email' => 'owen.hart@example.com', 'phone' => '(617) 555-4188', 'company' => null, 'city' => 'Boston', 'state' => 'MA', 'zip' => '02116', 'address' => '200 Boylston St'],
            ['name' => 'Aisha Rahman', 'email' => 'aisha@bostonprep.example', 'phone' => '(617) 555-4177', 'company' => 'Boston Prep Pathways', 'city' => 'Boston', 'state' => 'MA', 'zip' => '02108', 'address' => '1 Beacon St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Program match — Hannah Brooks', 'service_type' => 'match', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 280],
            ['customer' => 1, 'title' => 'Visa clinic — Alvarez', 'service_type' => 'visa', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 240],
            ['customer' => 2, 'title' => 'Application coaching — Somerville', 'service_type' => 'app', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 420],
            ['customer' => 3, 'title' => 'Pre-departure — Owen Hart', 'service_type' => 'predep', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 190, 'final_amount' => 190],
            ['customer' => 4, 'title' => 'Parent briefing — Boston Prep', 'service_type' => 'parent', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 210, 'final_amount' => 210],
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
                    'notes' => 'Seeded demo job for Boundlane ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Program match — Hannah Brooks'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'match',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Visa clinic — Diego Alvarez'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'visa',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How to Shortlist Study Abroad Programs Without Panic',
                'excerpt' => 'Majors and budgets first.',
                'cover' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Boundlane ranks programs by academic fit and total cost of attendance.',
            ],
            [
                'title' => 'Visa Packet Mistakes We See Every Semester',
                'excerpt' => 'Checklists prevent embassy delays.',
                'cover' => 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Financial proofs and photo specs stall more students than essays.',
            ],
            [
                'title' => 'Pre-Departure Week: What Actually Matters',
                'excerpt' => 'Banking, SIMs, and arrival logistics.',
                'cover' => 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Orientation focuses on the first seven days abroad.',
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
            ['category' => 'issues', 'title' => 'Visa appointment postponed', 'body' => "1. Update Boundlane case notes.
2. Rebook embassy slot.
3. Refresh financial proofs.
4. Confirm travel insurance dates."],
            ['category' => 'issues', 'title' => 'Program deposit due before visa', 'body' => "Use the housing/visa checklist and escalate to your advisor for sequencing."],
            ['category' => 'guides', 'title' => 'Prep for a program match consult', 'body' => "1. List major requirements.
2. Note budget ceiling.
3. Share language level.
4. Bring prior abroad interest."],
            ['category' => 'guides', 'title' => 'From shortlist to wheels-up', 'body' => "Match.
Apply.
Visa clinic.
Housing.
Orientation.
Invoice closed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add student families.
2. Create abroad cases.
3. Schedule clinics.
4. Track visa packets.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: intake and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Missing visa packet items', 'body' => "Open the case checklist, assign owners, and set a same-week follow-up."],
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