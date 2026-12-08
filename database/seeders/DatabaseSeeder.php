<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Setting;
use App\Models\Court;
use App\Models\CaseCategory;
use App\Models\Client;
use App\Models\LegalCase;
use App\Models\Hearing;
use App\Models\Task;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\Appointment;
use App\Models\ActivityLog;
use App\Support\CountryProfile;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $country = CountryProfile::seedCode();
        $advocateName = 'Adv. ' . CountryProfile::samplePerson(0, $country);
        $associateName = 'Adv. ' . CountryProfile::samplePerson(1, $country);

        // 1. Users
        $advocate = User::create([
            'name' => $advocateName,
            'email' => CountryProfile::demoEmail('advocate'),
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => CountryProfile::samplePhone(0, $country),
            'designation' => 'Senior Advocate',
            'status' => 'active',
        ]);

        $associate = User::create([
            'name' => $associateName,
            'email' => CountryProfile::demoEmail('associate'),
            'password' => Hash::make('password'),
            'role' => 'advocate',
            'phone' => CountryProfile::samplePhone(1, $country),
            'designation' => 'Associate Counsel',
            'status' => 'active',
        ]);

        $city = CountryProfile::city($country);
        $state = CountryProfile::state($country);

        // 2. Settings
        $defaultSettings = [
            'advocate_name' => $advocateName,
            'firm_name' => config('branding.name'),
            'enrollment_number' => $country . '/2841/2012',
            'office_address' => CountryProfile::street($country),
            'city' => $city,
            'state' => $state,
            'postal_code' => CountryProfile::postalCode($country),
            'phone' => CountryProfile::phone($country),
            'email' => CountryProfile::brandEmail(),
            'website' => 'www.' . CountryProfile::brandDomain(),
            'currency_symbol' => CountryProfile::currencySymbol($country),
            'currency_code' => CountryProfile::currencyCode($country),
            'invoice_prefix' => 'INV',
            'receipt_prefix' => 'REC',
            'receipt_footer_note' => 'Thank you for your trust. Subject to realization of cheque/transfer. This is a computer-generated receipt.',
        ];
        foreach ($defaultSettings as $k => $v) {
            Setting::set($k, $v, 'firm');
        }

        // 3. Courts
        $courtsData = [
            ['name' => "High Court of {$state}", 'court_type' => 'high', 'bench_or_room' => 'Original Side - Court 14', 'city' => $city, 'state' => $state],
            ['name' => "{$city} District Court", 'court_type' => 'district', 'bench_or_room' => 'Room No. 22', 'city' => $city, 'state' => $state],
            ['name' => "{$city} Sessions Court", 'court_type' => 'sessions', 'bench_or_room' => 'Court Room 108', 'city' => $city, 'state' => $state],
            ['name' => "{$city} Family Court", 'court_type' => 'family', 'bench_or_room' => 'Principal Judge Room 3', 'city' => $city, 'state' => $state],
            ['name' => 'Commercial & Company Law Tribunal', 'court_type' => 'tribunal', 'bench_or_room' => 'Bench III', 'city' => $city, 'state' => $state],
            ['name' => 'Consumer Disputes Redressal Commission', 'court_type' => 'tribunal', 'bench_or_room' => 'Bench I', 'city' => $city, 'state' => $state],
        ];
        $courts = [];
        foreach ($courtsData as $cd) {
            $courts[] = Court::create($cd);
        }

        // 4. Case Categories
        $categoriesData = [
            ['name' => 'Civil Litigation', 'code' => 'CIV', 'color' => '#2563eb'],
            ['name' => 'Criminal Defense', 'code' => 'CRM', 'color' => '#dc2626'],
            ['name' => 'Corporate & Commercial', 'code' => 'CORP', 'color' => '#0891b2'],
            ['name' => 'Family & Matrimonial', 'code' => 'FAM', 'color' => '#9333ea'],
            ['name' => 'Real Estate & Property', 'code' => 'PROP', 'color' => '#d97706'],
            ['name' => 'Arbitration & Mediation', 'code' => 'ARB', 'color' => '#059669'],
            ['name' => 'Consumer Protection', 'code' => 'CONS', 'color' => '#4f46e5'],
        ];
        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[] = CaseCategory::create($cat);
        }

        // 5. Clients
        $loc0 = CountryProfile::sampleLocation(0, $country);
        $loc1 = CountryProfile::sampleLocation(1, $country);
        $loc2 = CountryProfile::sampleLocation(2, $country);
        $loc3 = CountryProfile::sampleLocation(3, $country);
        $loc4 = CountryProfile::sampleLocation(4, $country);

        $person0 = CountryProfile::samplePerson(2, $country);
        $company1 = CountryProfile::sampleCompany(0, $country);
        $person2 = 'Dr. ' . CountryProfile::samplePerson(3, $country);
        $company3 = CountryProfile::sampleCompany(1, $country);
        $person4 = CountryProfile::samplePerson(4, $country);

        $clientsData = [
            [
                'client_code' => 'CLI-' . date('Y') . '-0001',
                'name' => $person0,
                'client_type' => 'individual',
                'phone' => CountryProfile::samplePhone(2, $country),
                'email' => Str::slug($person0, '.') . '@example.com',
                'address' => $loc0['street'],
                'city' => $loc0['city'],
                'state' => $loc0['state'],
                'postal_code' => $loc0['postal_code'],
                'status' => 'active',
                'notes' => 'Long-standing client for residential property partition suit.',
            ],
            [
                'client_code' => 'CLI-' . date('Y') . '-0002',
                'name' => $company1,
                'client_type' => 'corporate',
                'phone' => CountryProfile::samplePhone(3, $country),
                'email' => 'legal@' . Str::slug($company1, '') . '.example.com',
                'company_name' => $company1,
                'tax_id' => CountryProfile::sampleTaxId(0, $country),
                'address' => $loc1['street'],
                'city' => $loc1['city'],
                'state' => $loc1['state'],
                'postal_code' => $loc1['postal_code'],
                'status' => 'active',
                'notes' => 'Corporate retainer client. Represented by Managing Director.',
            ],
            [
                'client_code' => 'CLI-' . date('Y') . '-0003',
                'name' => $person2,
                'client_type' => 'individual',
                'phone' => CountryProfile::samplePhone(4, $country),
                'email' => Str::slug(CountryProfile::samplePerson(3, $country), '.') . '@example.com',
                'address' => $loc2['street'],
                'city' => $loc2['city'],
                'state' => $loc2['state'],
                'postal_code' => $loc2['postal_code'],
                'status' => 'active',
            ],
            [
                'client_code' => 'CLI-' . date('Y') . '-0004',
                'name' => $company3,
                'client_type' => 'corporate',
                'phone' => CountryProfile::samplePhone(5, $country),
                'email' => 'accounts@' . Str::slug($company3, '') . '.example.com',
                'company_name' => $company3,
                'tax_id' => CountryProfile::sampleTaxId(1, $country),
                'address' => $loc3['street'],
                'city' => $loc3['city'],
                'state' => $loc3['state'],
                'postal_code' => $loc3['postal_code'],
                'status' => 'active',
            ],
            [
                'client_code' => 'CLI-' . date('Y') . '-0005',
                'name' => $person4,
                'client_type' => 'individual',
                'phone' => CountryProfile::samplePhone(6, $country),
                'email' => Str::slug($person4, '.') . '@example.com',
                'address' => $loc4['street'],
                'city' => $loc4['city'],
                'state' => $loc4['state'],
                'postal_code' => $loc4['postal_code'],
                'status' => 'active',
            ],
        ];
        $clients = [];
        foreach ($clientsData as $cld) {
            $clients[] = Client::create($cld);
        }

        $today = Carbon::today();
        $oppPerson1 = CountryProfile::samplePerson(5, $country);
        $oppPerson2 = CountryProfile::samplePerson(6, $country);
        $oppAdv1 = 'Adv. ' . CountryProfile::samplePerson(7, $country);
        $oppAdv2 = 'Adv. ' . CountryProfile::samplePerson(8, $country);
        $oppAdv3 = 'Adv. ' . CountryProfile::samplePerson(9, $country);
        $judge1 = 'Justice ' . CountryProfile::samplePerson(10, $country);
        $judge2 = 'Hon. Member ' . CountryProfile::samplePerson(11, $country);
        $oppCompany1 = CountryProfile::sampleCompany(2, $country);
        $oppCompany2 = CountryProfile::sampleCompany(3, $country);

        $disputeAmount1 = CountryProfile::formatMoney(CountryProfile::scaledAmount(14500000, $country), 0, $country);
        $disputeAmount2 = CountryProfile::formatMoney(CountryProfile::scaledAmount(1850000, $country), 0, $country);

        // 6. Cases
        $casesData = [
            [
                'case_number' => 'TL-' . date('Y') . '-0001',
                'case_title' => "{$clients[0]->name} vs. {$oppPerson1} & Ors.",
                'client_id' => $clients[0]->id,
                'case_category_id' => $categories[4]->id, // Property
                'court_id' => $courts[0]->id, // High Court
                'registration_number' => 'CS(OS) 412/' . date('Y'),
                'cnr_number' => $country . 'HC01004512' . date('Y'),
                'plaintiff' => $clients[0]->name,
                'defendant' => "{$oppPerson1} & 3 Ors.",
                'opposite_party_advocate' => $oppAdv1,
                'judge_name' => $judge1,
                'filing_date' => $today->copy()->subMonths(4),
                'next_hearing_date' => $today->copy(), // Today!
                'status' => 'hearing',
                'stage' => 'Arguments on Interim Injunction',
                'priority' => 'high',
                'total_agreed_fee' => CountryProfile::scaledAmount(150000.00, $country),
                'act_sections' => 'Civil Procedure & Property Partition Statute',
                'description' => "Suit for partition, permanent injunction, and rendition of accounts regarding residential property in {$loc0['city']}.",
                'relief_sought' => '1/3rd share partition decree and ad-interim stay against third-party alienation.',
            ],
            [
                'case_number' => 'TL-' . date('Y') . '-0002',
                'case_title' => "{$clients[1]->name} vs. {$oppCompany1}",
                'client_id' => $clients[1]->id,
                'case_category_id' => $categories[2]->id, // Corporate
                'court_id' => $courts[4]->id, // Tribunal
                'registration_number' => 'IB-782/' . date('Y'),
                'cnr_number' => $country . 'TR02008911' . date('Y'),
                'plaintiff' => $clients[1]->name,
                'defendant' => $oppCompany1,
                'opposite_party_advocate' => 'Meridian Legal LLP',
                'judge_name' => $judge2,
                'filing_date' => $today->copy()->subMonths(3),
                'next_hearing_date' => $today->copy()->addDays(3),
                'status' => 'arguments',
                'stage' => 'Final Arguments on Commercial Insolvency Petition',
                'priority' => 'urgent',
                'total_agreed_fee' => CountryProfile::scaledAmount(250000.00, $country),
                'act_sections' => 'Commercial Insolvency & Creditor Recovery Act',
                'description' => "Operational creditor application for unpaid construction milestone invoices totaling {$disputeAmount1}.",
                'relief_sought' => 'Admission of insolvency resolution proceedings against Corporate Debtor.',
            ],
            [
                'case_number' => 'TL-' . date('Y') . '-0003',
                'case_title' => "{$clients[2]->name} vs. {$oppPerson2}",
                'client_id' => $clients[2]->id,
                'case_category_id' => $categories[3]->id, // Family
                'court_id' => $courts[3]->id, // Family Court
                'registration_number' => 'FAM 219/' . date('Y'),
                'cnr_number' => $country . 'FC03001122' . date('Y'),
                'plaintiff' => $clients[2]->name,
                'defendant' => $oppPerson2,
                'opposite_party_advocate' => $oppAdv2,
                'judge_name' => 'Hon. Principal Family Judge',
                'filing_date' => $today->copy()->subMonths(2),
                'next_hearing_date' => $today->copy()->addDays(5),
                'status' => 'active',
                'stage' => 'Mediation & Interim Maintenance',
                'priority' => 'medium',
                'total_agreed_fee' => CountryProfile::scaledAmount(75000.00, $country),
                'act_sections' => 'Family Law & Maintenance Provisions',
                'description' => 'Matrimonial dispute and application for child custody & interim maintenance.',
            ],
            [
                'case_number' => 'TL-' . date('Y') . '-0004',
                'case_title' => "{$clients[3]->name} vs. {$oppCompany2}",
                'client_id' => $clients[3]->id,
                'case_category_id' => $categories[0]->id, // Civil
                'court_id' => $courts[1]->id, // District Court
                'registration_number' => 'CC 1405/' . date('Y'),
                'cnr_number' => $country . 'DC01007741' . date('Y'),
                'plaintiff' => $clients[3]->name,
                'defendant' => $oppCompany2,
                'opposite_party_advocate' => $oppAdv3,
                'judge_name' => 'Hon. District Magistrate',
                'filing_date' => $today->copy()->subMonths(5),
                'next_hearing_date' => $today->copy(), // Today!
                'status' => 'evidence',
                'stage' => 'Complainant Cross-Examination (CW-1)',
                'priority' => 'high',
                'total_agreed_fee' => CountryProfile::scaledAmount(60000.00, $country),
                'act_sections' => 'Negotiable Instruments & Payment Recovery Law',
                'description' => "Dishonored payment instrument complaint for {$disputeAmount2} due to insufficient funds.",
            ],
            [
                'case_number' => 'TL-' . date('Y') . '-0005',
                'case_title' => "State vs. {$clients[4]->name}",
                'client_id' => $clients[4]->id,
                'case_category_id' => $categories[1]->id, // Criminal
                'court_id' => $courts[2]->id, // Sessions Court
                'registration_number' => 'CR Case 891/' . date('Y'),
                'cnr_number' => $country . 'SC02003399' . date('Y'),
                'plaintiff' => "State ({$state})",
                'defendant' => $clients[4]->name,
                'opposite_party_advocate' => 'State Prosecutor',
                'judge_name' => 'Hon. Sessions Judge',
                'filing_date' => $today->copy()->subMonths(6),
                'next_hearing_date' => $today->copy()->addDays(12),
                'status' => 'disposed',
                'stage' => 'Bail Granted & Proceedings Quashed',
                'priority' => 'medium',
                'total_agreed_fee' => CountryProfile::scaledAmount(85000.00, $country),
                'act_sections' => 'Criminal Code - Commercial Dispute Defense',
                'description' => 'Defense representation in commercial misunderstanding complaint; regular bail secured and matter settled.',
            ],
        ];

        $cases = [];
        foreach ($casesData as $csd) {
            $cases[] = LegalCase::create($csd);
        }

        // 7. Hearings (Today, Upcoming, Past)
        Hearing::create([
            'case_id' => $cases[0]->id,
            'hearing_date' => $today->copy(),
            'hearing_time' => '10:30:00',
            'court_room' => "{$courts[0]->name} - Court Room 14",
            'judge_name' => $judge1,
            'purpose' => 'Arguments on Interim Stay Application',
            'attended_by' => $advocateName,
            'status' => 'scheduled',
        ]);

        Hearing::create([
            'case_id' => $cases[3]->id,
            'hearing_date' => $today->copy(),
            'hearing_time' => '14:15:00',
            'court_room' => "{$courts[1]->name} - Room 22",
            'judge_name' => 'Hon. District Magistrate',
            'purpose' => 'Cross-Examination of CW-1',
            'attended_by' => $associateName,
            'status' => 'scheduled',
        ]);

        Hearing::create([
            'case_id' => $cases[1]->id,
            'hearing_date' => $today->copy()->addDays(3),
            'hearing_time' => '11:00:00',
            'court_room' => 'Tribunal Bench III',
            'judge_name' => $judge2,
            'purpose' => 'Final Arguments on Commercial Petition',
            'attended_by' => $advocateName,
            'status' => 'scheduled',
        ]);

        Hearing::create([
            'case_id' => $cases[2]->id,
            'hearing_date' => $today->copy()->addDays(5),
            'hearing_time' => '12:00:00',
            'court_room' => "{$courts[3]->name} - Room 3",
            'judge_name' => 'Hon. Principal Family Judge',
            'purpose' => 'Mediation Report & Maintenance Hearing',
            'attended_by' => $advocateName,
            'status' => 'scheduled',
        ]);

        // Past Hearing History
        Hearing::create([
            'case_id' => $cases[0]->id,
            'hearing_date' => $today->copy()->subDays(21),
            'hearing_time' => '10:30:00',
            'court_room' => "{$courts[0]->name} - Court Room 14",
            'judge_name' => $judge1,
            'purpose' => 'Completion of Pleadings',
            'summary_of_proceedings' => 'Written statement taken on record. Replication filed by Plaintiff.',
            'order_details' => 'Status quo as to title and possession ordered to be maintained until next date.',
            'next_hearing_date' => $today->copy(),
            'next_hearing_purpose' => 'Arguments on Interim Stay Application',
            'attended_by' => $advocateName,
            'status' => 'concluded',
        ]);

        // 8. Tasks
        Task::create([
            'title' => 'Prepare Written Submissions for Injunction Application',
            'description' => 'Compile appellate precedents on co-owner injunction.',
            'case_id' => $cases[0]->id,
            'client_id' => $clients[0]->id,
            'assigned_to' => $associate->id,
            'due_date' => $today->copy(),
            'priority' => 'urgent',
            'status' => 'in_progress',
        ]);

        Task::create([
            'title' => 'File Affidavit of Admission/Denial of Documents',
            'description' => "Verify annexures A-1 to A-14 with {$clients[1]->name} before notarization.",
            'case_id' => $cases[1]->id,
            'client_id' => $clients[1]->id,
            'assigned_to' => $advocate->id,
            'due_date' => $today->copy()->addDays(2),
            'priority' => 'high',
            'status' => 'pending',
        ]);

        Task::create([
            'title' => 'Collect Certified Copy of Bail & Quashing Order',
            'description' => "Apply at Copying Registry, {$courts[2]->name}.",
            'case_id' => $cases[4]->id,
            'client_id' => $clients[4]->id,
            'assigned_to' => $associate->id,
            'due_date' => $today->copy()->subDays(1),
            'priority' => 'medium',
            'status' => 'completed',
            'completed_at' => $today->copy()->subDays(1),
        ]);

        // 9. Invoices & Payments
        $inv1Amount = CountryProfile::scaledAmount(75000.00, $country);
        $inv1 = Invoice::create([
            'invoice_number' => 'INV-' . date('Y') . '-0001',
            'client_id' => $clients[0]->id,
            'case_id' => $cases[0]->id,
            'title' => 'Drafting of Plaint, Representation Mandate & Initial Appearance Fee',
            'fee_type' => 'professional_fee',
            'subtotal' => $inv1Amount,
            'tax_percentage' => 0,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => $inv1Amount,
            'paid_amount' => $inv1Amount,
            'balance_amount' => 0.00,
            'status' => 'paid',
            'invoice_date' => $today->copy()->subMonths(2),
            'due_date' => $today->copy()->subMonths(2)->addDays(15),
            'created_by' => $advocate->id,
        ]);

        Payment::create([
            'payment_number' => 'REC-' . date('Y') . '-0001',
            'invoice_id' => $inv1->id,
            'client_id' => $clients[0]->id,
            'case_id' => $cases[0]->id,
            'amount' => $inv1Amount,
            'payment_date' => $today->copy()->subMonths(2)->addDays(3),
            'payment_method' => 'bank_transfer',
            'transaction_reference' => 'TXN2609114582',
            'bank_name' => 'First Commercial Bank',
            'status' => 'completed',
            'idempotency_key' => Str::random(32),
            'received_by' => $advocate->id,
        ]);

        $inv2Amount = CountryProfile::scaledAmount(150000.00, $country);
        $inv2Paid = CountryProfile::scaledAmount(100000.00, $country);
        $inv2Balance = round($inv2Amount - $inv2Paid, 2);

        $inv2 = Invoice::create([
            'invoice_number' => 'INV-' . date('Y') . '-0002',
            'client_id' => $clients[1]->id,
            'case_id' => $cases[1]->id,
            'title' => 'Commercial Tribunal Petition Drafting & Filing Retainer',
            'fee_type' => 'retainer',
            'subtotal' => $inv2Amount,
            'tax_percentage' => 0,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => $inv2Amount,
            'paid_amount' => $inv2Paid,
            'balance_amount' => $inv2Balance,
            'status' => 'partially_paid',
            'invoice_date' => $today->copy()->subDays(20),
            'due_date' => $today->copy()->subDays(5),
            'created_by' => $advocate->id,
        ]);

        Payment::create([
            'payment_number' => 'REC-' . date('Y') . '-0002',
            'invoice_id' => $inv2->id,
            'client_id' => $clients[1]->id,
            'case_id' => $cases[1]->id,
            'amount' => $inv2Paid,
            'payment_date' => $today->copy()->subDays(12),
            'payment_method' => 'cheque',
            'cheque_number' => '448192',
            'cheque_date' => $today->copy()->subDays(14),
            'bank_name' => 'Metro Trust Bank',
            'status' => 'completed',
            'idempotency_key' => Str::random(32),
            'received_by' => $advocate->id,
        ]);

        $inv3Amount = CountryProfile::scaledAmount(35000.00, $country);
        $inv3 = Invoice::create([
            'invoice_number' => 'INV-' . date('Y') . '-0003',
            'client_id' => $clients[3]->id,
            'case_id' => $cases[3]->id,
            'title' => 'Trial & Cross-Examination Stage Fee',
            'fee_type' => 'appearance',
            'subtotal' => $inv3Amount,
            'tax_percentage' => 0,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => $inv3Amount,
            'paid_amount' => 0.00,
            'balance_amount' => $inv3Amount,
            'status' => 'unpaid',
            'invoice_date' => $today->copy()->subDays(10),
            'due_date' => $today->copy()->addDays(5),
            'created_by' => $advocate->id,
        ]);

        // 10. Expenses
        Expense::create([
            'expense_number' => 'EXP-' . date('Y') . '-0001',
            'case_id' => $cases[0]->id,
            'category' => 'court_fees',
            'amount' => CountryProfile::scaledAmount(12500.00, $country),
            'expense_date' => $today->copy()->subDays(18),
            'payment_method' => 'bank_transfer',
            'vendor_or_payee' => "{$courts[0]->name} e-Filing Fee Registry",
            'is_billable' => true,
            'notes' => 'Ad-valorem court fee stamp paid on partition plaint.',
            'created_by' => $advocate->id,
        ]);

        Expense::create([
            'expense_number' => 'EXP-' . date('Y') . '-0002',
            'case_id' => $cases[1]->id,
            'category' => 'printing_photocopy',
            'amount' => CountryProfile::scaledAmount(2400.00, $country),
            'expense_date' => $today->copy()->subDays(7),
            'payment_method' => 'cash',
            'vendor_or_payee' => 'Court Complex Print & Binding Centre',
            'is_billable' => true,
            'notes' => '3 sets spiral-bound paperbooks of 400 pages each for tribunal filing.',
            'created_by' => $associate->id,
        ]);

        // 11. Appointments
        Appointment::create([
            'client_id' => $clients[2]->id,
            'client_name' => $clients[2]->name,
            'case_id' => $cases[2]->id,
            'title' => 'Mediation Strategy Discussion',
            'appointment_date' => $today->copy()->addDays(2),
            'start_time' => '16:30:00',
            'end_time' => '17:30:00',
            'location' => 'Main Office Conference Room',
            'type' => 'case_discussion',
            'status' => 'scheduled',
            'notes' => "Discuss settlement terms before {$courts[3]->name} mediation session.",
            'created_by' => $advocate->id,
        ]);

        // 12. Activity Logs
        ActivityLog::create([
            'user_id' => $advocate->id,
            'subject_type' => LegalCase::class,
            'subject_id' => $cases[0]->id,
            'action' => 'created',
            'description' => "Case file opened: {$cases[0]->case_title} ({$cases[0]->case_number})",
        ]);

        ActivityLog::create([
            'user_id' => $advocate->id,
            'subject_type' => Payment::class,
            'subject_id' => 2,
            'action' => 'payment_received',
            'description' => "Payment received: REC-" . date('Y') . "-0002 of " . number_format($inv2Paid, 2) . " from {$clients[1]->name}.",
        ]);
    }
}
