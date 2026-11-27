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

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users
        $advocate = User::create([
            'name' => 'Adv. Vikramaditya Sharma',
            'email' => 'advocate@legaldesk.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+91 98100 11223',
            'designation' => 'Senior Advocate',
            'status' => 'active',
        ]);

        $associate = User::create([
            'name' => 'Adv. Meera Nair',
            'email' => 'meera@legaldesk.test',
            'password' => Hash::make('password'),
            'role' => 'advocate',
            'phone' => '+91 98100 44556',
            'designation' => 'Associate Counsel',
            'status' => 'active',
        ]);

        // 2. Settings
        $defaultSettings = [
            'advocate_name' => 'Adv. Vikramaditya Sharma',
            'firm_name' => 'Sharma & Associates Law Chambers',
            'enrollment_number' => 'D/2841/2012',
            'office_address' => 'Chamber No. 402, Lawyers Chambers Block-II, High Court Complex',
            'city' => 'New Delhi',
            'state' => 'Delhi',
            'postal_code' => '110003',
            'phone' => '+91 11 2338 4410',
            'email' => 'chambers@sharmalegal.in',
            'website' => 'www.sharmalegal.in',
            'currency_symbol' => '₹',
            'currency_code' => 'INR',
            'invoice_prefix' => 'INV',
            'receipt_prefix' => 'REC',
            'receipt_footer_note' => 'Thank you for your trust. Subject to realization of cheque/transfer. This is a computer-generated receipt.',
        ];
        foreach ($defaultSettings as $k => $v) {
            Setting::set($k, $v, 'firm');
        }

        // 3. Courts
        $courtsData = [
            ['name' => 'High Court of Delhi', 'court_type' => 'high', 'bench_or_room' => 'Original Side - Court 14', 'city' => 'New Delhi', 'state' => 'Delhi'],
            ['name' => 'Patiala House District Court', 'court_type' => 'district', 'bench_or_room' => 'Room No. 22', 'city' => 'New Delhi', 'state' => 'Delhi'],
            ['name' => 'Tis Hazari District & Sessions Court', 'court_type' => 'sessions', 'bench_or_room' => 'Court Room 108', 'city' => 'Delhi', 'state' => 'Delhi'],
            ['name' => 'Saket Family Court', 'court_type' => 'family', 'bench_or_room' => 'Principal Judge Room 3', 'city' => 'New Delhi', 'state' => 'Delhi'],
            ['name' => 'National Company Law Tribunal (NCLT)', 'court_type' => 'tribunal', 'bench_or_room' => 'Bench III', 'city' => 'New Delhi', 'state' => 'Delhi'],
            ['name' => 'State Consumer Disputes Redressal Commission', 'court_type' => 'tribunal', 'bench_or_room' => 'Bench I', 'city' => 'New Delhi', 'state' => 'Delhi'],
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
        $clientsData = [
            [
                'client_code' => 'CLI-' . date('Y') . '-0001',
                'name' => 'Rajeshwar Malhotra',
                'client_type' => 'individual',
                'phone' => '+91 98111 22334',
                'email' => 'r.malhotra@example.com',
                'address' => 'C-45, Defence Colony',
                'city' => 'New Delhi',
                'state' => 'Delhi',
                'postal_code' => '110024',
                'status' => 'active',
                'notes' => 'Long-standing client for ancestral property partition suit.',
            ],
            [
                'client_code' => 'CLI-' . date('Y') . '-0002',
                'name' => 'Apex InfraTech Pvt. Ltd.',
                'client_type' => 'corporate',
                'phone' => '+91 98200 55667',
                'email' => 'legal@apexinfratech.in',
                'company_name' => 'Apex InfraTech Pvt. Ltd.',
                'tax_id' => '07AABCA1234D1Z5',
                'address' => 'Tower B, 8th Floor, Cyber Hub',
                'city' => 'Gurugram',
                'state' => 'Haryana',
                'postal_code' => '122002',
                'status' => 'active',
                'notes' => 'Corporate retainer client. Represented by Director Mr. Sandeep Gupta.',
            ],
            [
                'client_code' => 'CLI-' . date('Y') . '-0003',
                'name' => 'Dr. Ananya Deshmukh',
                'client_type' => 'individual',
                'phone' => '+91 99102 33445',
                'email' => 'ananya.d@example.com',
                'address' => 'B-12, Vasant Vihar',
                'city' => 'New Delhi',
                'state' => 'Delhi',
                'postal_code' => '110057',
                'status' => 'active',
            ],
            [
                'client_code' => 'CLI-' . date('Y') . '-0004',
                'name' => 'Horizon Logistics LLP',
                'client_type' => 'corporate',
                'phone' => '+91 98712 88990',
                'email' => 'accounts@horizonlogistics.in',
                'company_name' => 'Horizon Logistics LLP',
                'tax_id' => '07AAAFH5678K1Z2',
                'address' => 'Plot 18, Okhla Industrial Area Phase II',
                'city' => 'New Delhi',
                'state' => 'Delhi',
                'postal_code' => '110020',
                'status' => 'active',
            ],
            [
                'client_code' => 'CLI-' . date('Y') . '-0005',
                'name' => 'Suresh Kumar Verma',
                'client_type' => 'individual',
                'phone' => '+91 98990 77112',
                'email' => 'suresh.verma@example.com',
                'address' => '44, Civil Lines',
                'city' => 'Delhi',
                'state' => 'Delhi',
                'postal_code' => '110054',
                'status' => 'active',
            ],
        ];
        $clients = [];
        foreach ($clientsData as $cld) {
            $clients[] = Client::create($cld);
        }

        $today = Carbon::today();

        // 6. Cases
        $casesData = [
            [
                'case_number' => 'LD-' . date('Y') . '-0001',
                'case_title' => 'Rajeshwar Malhotra vs. Devendra Malhotra & Ors.',
                'client_id' => $clients[0]->id,
                'case_category_id' => $categories[4]->id, // Property
                'court_id' => $courts[0]->id, // High Court
                'registration_number' => 'CS(OS) 412/' . date('Y'),
                'cnr_number' => 'DLHC010045122026',
                'plaintiff' => 'Rajeshwar Malhotra',
                'defendant' => 'Devendra Malhotra & 3 Ors.',
                'opposite_party_advocate' => 'Adv. R.K. Sinha',
                'judge_name' => 'Justice Prathiba M. Singh',
                'filing_date' => $today->copy()->subMonths(4),
                'next_hearing_date' => $today->copy(), // Today!
                'status' => 'hearing',
                'stage' => 'Arguments on Interim Injunction (Order 39 Rule 1 & 2)',
                'priority' => 'high',
                'total_agreed_fee' => 150000.00,
                'act_sections' => 'CPC Order 39 Rule 1 & 2, Partition Act',
                'description' => 'Suit for partition, permanent injunction, and rendition of accounts regarding ancestral residential property in Defence Colony.',
                'relief_sought' => '1/3rd share partition decree and ad-interim stay against third-party alienation.',
            ],
            [
                'case_number' => 'LD-' . date('Y') . '-0002',
                'case_title' => 'Apex InfraTech Pvt. Ltd. vs. Metro Builders Consortium',
                'client_id' => $clients[1]->id,
                'case_category_id' => $categories[2]->id, // Corporate
                'court_id' => $courts[4]->id, // NCLT
                'registration_number' => 'IB-782(ND)/' . date('Y'),
                'cnr_number' => 'DLNC020089112026',
                'plaintiff' => 'Apex InfraTech Pvt. Ltd.',
                'defendant' => 'Metro Builders Consortium',
                'opposite_party_advocate' => 'Khaitan & Co.',
                'judge_name' => 'Hon. Member (J) Ashok Kumar',
                'filing_date' => $today->copy()->subMonths(3),
                'next_hearing_date' => $today->copy()->addDays(3),
                'status' => 'arguments',
                'stage' => 'Final Arguments on Section 9 IBC Petition',
                'priority' => 'urgent',
                'total_agreed_fee' => 250000.00,
                'act_sections' => 'Insolvency & Bankruptcy Code, 2016 - Sec 9',
                'description' => 'Operational creditor application for unpaid construction milestone invoices totaling ₹1.45 Crores.',
                'relief_sought' => 'Admission of CIRP proceedings against Corporate Debtor.',
            ],
            [
                'case_number' => 'LD-' . date('Y') . '-0003',
                'case_title' => 'Dr. Ananya Deshmukh vs. Dr. Siddharth Deshmukh',
                'client_id' => $clients[2]->id,
                'case_category_id' => $categories[3]->id, // Family
                'court_id' => $courts[3]->id, // Family Court
                'registration_number' => 'HMA 219/' . date('Y'),
                'cnr_number' => 'DLSK030011222026',
                'plaintiff' => 'Dr. Ananya Deshmukh',
                'defendant' => 'Dr. Siddharth Deshmukh',
                'opposite_party_advocate' => 'Adv. Sunita Kapoor',
                'judge_name' => 'Ms. Kavita Bansal, Principal Judge',
                'filing_date' => $today->copy()->subMonths(2),
                'next_hearing_date' => $today->copy()->addDays(5),
                'status' => 'active',
                'stage' => 'Mediation & Interim Maintenance',
                'priority' => 'medium',
                'total_agreed_fee' => 75000.00,
                'act_sections' => 'Hindu Marriage Act Sec 13(1)(ia) & Sec 24',
                'description' => 'Matrimonial dispute and application for child custody & interim maintenance.',
            ],
            [
                'case_number' => 'LD-' . date('Y') . '-0004',
                'case_title' => 'Horizon Logistics LLP vs. Zenith Cargo Agencies',
                'client_id' => $clients[3]->id,
                'case_category_id' => $categories[0]->id, // Civil
                'court_id' => $courts[1]->id, // Patiala House
                'registration_number' => 'CC 1405/' . date('Y'),
                'cnr_number' => 'DLND010077412026',
                'plaintiff' => 'Horizon Logistics LLP',
                'defendant' => 'Zenith Cargo Agencies',
                'opposite_party_advocate' => 'Adv. Manoj Tiwari',
                'judge_name' => 'Sh. Vivek Gulia, MM',
                'filing_date' => $today->copy()->subMonths(5),
                'next_hearing_date' => $today->copy(), // Today!
                'status' => 'evidence',
                'stage' => 'Complainant Cross-Examination (CW-1)',
                'priority' => 'high',
                'total_agreed_fee' => 60000.00,
                'act_sections' => 'Negotiable Instruments Act Sec 138',
                'description' => 'Cheque bounce complaint for ₹18,50,000 dishonored due to insufficient funds.',
            ],
            [
                'case_number' => 'LD-' . date('Y') . '-0005',
                'case_title' => 'State vs. Suresh Kumar Verma',
                'client_id' => $clients[4]->id,
                'case_category_id' => $categories[1]->id, // Criminal
                'court_id' => $courts[2]->id, // Tis Hazari
                'registration_number' => 'CR Case 891/' . date('Y'),
                'cnr_number' => 'DLCT020033992026',
                'plaintiff' => 'State (NCT of Delhi)',
                'defendant' => 'Suresh Kumar Verma',
                'opposite_party_advocate' => 'APP State Prosecutor',
                'judge_name' => 'Sh. Rajesh Malik, ASJ',
                'filing_date' => $today->copy()->subMonths(6),
                'next_hearing_date' => $today->copy()->addDays(12),
                'status' => 'disposed',
                'stage' => 'Bail Granted & Quashing Allowed',
                'priority' => 'medium',
                'total_agreed_fee' => 85000.00,
                'act_sections' => 'BNS Sec 318 / IPC 420',
                'description' => 'Defense representation in commercial misunderstanding FIR; regular bail secured and matter settled.',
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
            'court_room' => 'High Court - Court Room 14',
            'judge_name' => 'Justice Prathiba M. Singh',
            'purpose' => 'Arguments on Interim Stay Application',
            'attended_by' => 'Adv. Vikramaditya Sharma',
            'status' => 'scheduled',
        ]);

        Hearing::create([
            'case_id' => $cases[3]->id,
            'hearing_date' => $today->copy(),
            'hearing_time' => '14:15:00',
            'court_room' => 'Patiala House - Room 22',
            'judge_name' => 'Sh. Vivek Gulia, MM',
            'purpose' => 'Cross-Examination of CW-1',
            'attended_by' => 'Adv. Meera Nair',
            'status' => 'scheduled',
        ]);

        Hearing::create([
            'case_id' => $cases[1]->id,
            'hearing_date' => $today->copy()->addDays(3),
            'hearing_time' => '11:00:00',
            'court_room' => 'NCLT Bench III',
            'judge_name' => 'Hon. Member (J) Ashok Kumar',
            'purpose' => 'Final Arguments on Section 9 Petition',
            'attended_by' => 'Adv. Vikramaditya Sharma',
            'status' => 'scheduled',
        ]);

        Hearing::create([
            'case_id' => $cases[2]->id,
            'hearing_date' => $today->copy()->addDays(5),
            'hearing_time' => '12:00:00',
            'court_room' => 'Saket Family Court - Room 3',
            'judge_name' => 'Ms. Kavita Bansal',
            'purpose' => 'Mediation Report & Maintenance Hearing',
            'attended_by' => 'Adv. Vikramaditya Sharma',
            'status' => 'scheduled',
        ]);

        // Past Hearing History
        Hearing::create([
            'case_id' => $cases[0]->id,
            'hearing_date' => $today->copy()->subDays(21),
            'hearing_time' => '10:30:00',
            'court_room' => 'High Court - Court Room 14',
            'judge_name' => 'Justice Prathiba M. Singh',
            'purpose' => 'Completion of Pleadings',
            'summary_of_proceedings' => 'Written statement taken on record. Replication filed by Plaintiff.',
            'order_details' => 'Status quo as to title and possession ordered to be maintained until next date.',
            'next_hearing_date' => $today->copy(),
            'next_hearing_purpose' => 'Arguments on Interim Stay Application',
            'attended_by' => 'Adv. Vikramaditya Sharma',
            'status' => 'concluded',
        ]);

        // 8. Tasks
        Task::create([
            'title' => 'Prepare Written Submissions for Order 39 Application',
            'description' => 'Compile Supreme Court precedents on co-owner injunction.',
            'case_id' => $cases[0]->id,
            'client_id' => $clients[0]->id,
            'assigned_to' => $associate->id,
            'due_date' => $today->copy(),
            'priority' => 'urgent',
            'status' => 'in_progress',
        ]);

        Task::create([
            'title' => 'File Affidavit of Admission/Denial of Documents',
            'description' => 'Verify annexures A-1 to A-14 with Mr. Sandeep Gupta before notarization.',
            'case_id' => $cases[1]->id,
            'client_id' => $clients[1]->id,
            'assigned_to' => $advocate->id,
            'due_date' => $today->copy()->addDays(2),
            'priority' => 'high',
            'status' => 'pending',
        ]);

        Task::create([
            'title' => 'Collect Certified Copy of Bail & Quashing Order',
            'description' => 'Apply at Copying Agency, Tis Hazari Courts.',
            'case_id' => $cases[4]->id,
            'client_id' => $clients[4]->id,
            'assigned_to' => $associate->id,
            'due_date' => $today->copy()->subDays(1),
            'priority' => 'medium',
            'status' => 'completed',
            'completed_at' => $today->copy()->subDays(1),
        ]);

        // 9. Invoices & Payments
        $inv1 = Invoice::create([
            'invoice_number' => 'INV-' . date('Y') . '-0001',
            'client_id' => $clients[0]->id,
            'case_id' => $cases[0]->id,
            'title' => 'Drafting of Plaint, Vakalatnama & Initial Appearance Fee',
            'fee_type' => 'professional_fee',
            'subtotal' => 75000.00,
            'tax_percentage' => 0,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => 75000.00,
            'paid_amount' => 75000.00,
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
            'amount' => 75000.00,
            'payment_date' => $today->copy()->subMonths(2)->addDays(3),
            'payment_method' => 'bank_transfer',
            'transaction_reference' => 'NEFT2609114582',
            'bank_name' => 'HDFC Bank',
            'status' => 'completed',
            'idempotency_key' => Str::random(32),
            'received_by' => $advocate->id,
        ]);

        $inv2 = Invoice::create([
            'invoice_number' => 'INV-' . date('Y') . '-0002',
            'client_id' => $clients[1]->id,
            'case_id' => $cases[1]->id,
            'title' => 'NCLT Section 9 IBC Petition Drafting & Filing Retainer',
            'fee_type' => 'retainer',
            'subtotal' => 150000.00,
            'tax_percentage' => 0,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => 150000.00,
            'paid_amount' => 100000.00,
            'balance_amount' => 50000.00,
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
            'amount' => 100000.00,
            'payment_date' => $today->copy()->subDays(12),
            'payment_method' => 'cheque',
            'cheque_number' => '448192',
            'cheque_date' => $today->copy()->subDays(14),
            'bank_name' => 'ICICI Bank',
            'status' => 'completed',
            'idempotency_key' => Str::random(32),
            'received_by' => $advocate->id,
        ]);

        $inv3 = Invoice::create([
            'invoice_number' => 'INV-' . date('Y') . '-0003',
            'client_id' => $clients[3]->id,
            'case_id' => $cases[3]->id,
            'title' => 'NI Act Sec 138 Trial & Cross-Examination Stage Fee',
            'fee_type' => 'appearance',
            'subtotal' => 35000.00,
            'tax_percentage' => 0,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => 35000.00,
            'paid_amount' => 0.00,
            'balance_amount' => 35000.00,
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
            'amount' => 12500.00,
            'expense_date' => $today->copy()->subDays(18),
            'payment_method' => 'bank_transfer',
            'vendor_or_payee' => 'Delhi High Court Stock Holding e-Court Fee',
            'is_billable' => true,
            'notes' => 'Ad-valorem court fee stamp paid on partition plaint.',
            'created_by' => $advocate->id,
        ]);

        Expense::create([
            'expense_number' => 'EXP-' . date('Y') . '-0002',
            'case_id' => $cases[1]->id,
            'category' => 'printing_photocopy',
            'amount' => 2400.00,
            'expense_date' => $today->copy()->subDays(7),
            'payment_method' => 'cash',
            'vendor_or_payee' => 'High Court Photostat & Binding Centre',
            'is_billable' => true,
            'notes' => '3 sets spiral-bound paperbooks of 400 pages each for NCLT filing.',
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
            'location' => 'Chamber No. 402',
            'type' => 'case_discussion',
            'status' => 'scheduled',
            'notes' => 'Discuss settlement terms before Saket Family Court mediation session.',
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
            'description' => "Payment received: REC-" . date('Y') . "-0002 of 100000.00 from Apex InfraTech Pvt. Ltd.",
        ]);
    }
}
