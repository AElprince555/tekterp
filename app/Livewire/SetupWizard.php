<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class SetupWizard extends Component
{
    /** Current wizard step (1–5) */
    public int $step = 1;

    // Step 1 – Environment
    public string $appName = 'tekt ERP';

    public string $appUrl = 'http://tekt.test';

    public string $dbHost = '127.0.0.1';

    public string $dbName = 'tekt';

    public string $dbUser = 'root';

    public string $dbPassword = '';

    // Step 2 & 3 – Modules
    public array $selectedSectors = [];

    public array $selectedSubModules = [];

    // Step 4 – Super admin
    public string $adminName = '';

    public string $adminEmail = '';

    public string $adminPassword = '';

    public string $adminPassword_confirmation = '';

    // UI feedback
    public string $statusMessage = '';

    /** Restore step from session on mount */
    public function mount(): void
    {
        $this->step = (int) session('setup_step', 1);

        // Pre-select all sectors and submodules
        if (empty($this->selectedSectors)) {
            $this->selectedSectors = array_keys(self::availableSectors());
        }

        if (empty($this->selectedSubModules)) {
            $this->selectAllSubModules();
        }
    }

    #[Layout('layouts.setup')]
    public function render(): View
    {
        return view('livewire.setup-wizard');
    }

    /** Clear status when user changes any field */
    public function updated(string $propertyName): void
    {
        $this->statusMessage = '';
    }

    /** Advance to the next step */
    public function nextStep(): void
    {
        match ($this->step) {
            1 => $this->validateConnection(),
            2 => $this->step++,
            3 => $this->installModules(),
            4 => $this->createAdmin(),
            5 => $this->finalize(),
            default => null,
        };

        session(['setup_step' => $this->step]);
    }

    /** Go back one step */
    public function prevStep(): void
    {
        $this->step = max(1, $this->step - 1);
        session(['setup_step' => $this->step]);
    }

    /** Toggle all sectors on/off */
    public function toggleAllSectors(): void
    {
        $allCodes = array_keys(self::availableSectors());

        if (count($this->selectedSectors) === count($allCodes)) {
            $this->selectedSectors = [];
        } else {
            $this->selectedSectors = $allCodes;
        }
    }

    /** Toggle all visible submodules on/off */
    public function toggleAllSubModules(): void
    {
        $allVisibleCodes = $this->getAllVisibleSubModuleCodes();

        if (count($this->selectedSubModules) === count($allVisibleCodes)) {
            $this->selectedSubModules = [];
        } else {
            $this->selectedSubModules = $allVisibleCodes;
        }
    }

    /** Select all submodules for all selected sectors */
    protected function selectAllSubModules(): void
    {
        $this->selectedSubModules = $this->getAllVisibleSubModuleCodes();
    }

    /**
     * Get all submodule codes for the currently selected sectors.
     *
     * @return array<int, string>
     */
    public function getAllVisibleSubModuleCodes(): array
    {
        $codes = [];
        $all = self::availableSubModules();

        foreach ($this->selectedSectors as $sectorCode) {
            foreach ($all[$sectorCode] ?? [] as $sub) {
                $codes[] = $sub['code'];
            }
        }

        return $codes;
    }

    /** Step 1 – test the DB connection and write .env */
    protected function validateConnection(): void
    {
        $this->validate([
            'appName' => 'required',
            'appUrl' => 'required|url',
            'dbHost' => 'required',
            'dbName' => 'required',
            'dbUser' => 'required',
            'dbPassword' => 'nullable',
        ]);

        try {
            Config::set('database.connections.setup', [
                'driver' => 'mysql',
                'host' => $this->dbHost,
                'database' => $this->dbName,
                'username' => $this->dbUser,
                'password' => $this->dbPassword,
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix' => '',
            ]);

            DB::connection('setup')->getPdo();

            $this->updateEnv();
            $this->step++;
            session(['db_setup_success' => true]);
        } catch (\Exception $e) {
            $this->addError('dbConnection', $e->getMessage());
            $this->statusMessage = 'Database connection failed.';
        }
    }

    /** Write updated values to .env */
    protected function updateEnv(): void
    {
        $path = base_path('.env');
        if (! file_exists($path)) {
            copy(base_path('.env.example'), $path);
        }

        $content = file_get_contents($path);
        $changes = [
            'APP_NAME' => $this->appName,
            'APP_URL' => $this->appUrl,
            'DB_HOST' => $this->dbHost,
            'DB_DATABASE' => $this->dbName,
            'DB_USERNAME' => $this->dbUser,
            'DB_PASSWORD' => $this->dbPassword,
        ];

        foreach ($changes as $key => $value) {
            $content = preg_replace('/^'.$key.'=.*/m', $key.'="'.$value.'"', $content);
        }

        file_put_contents($path, $content);
        Artisan::call('config:clear');
    }

    /**
     * Step 3 – run migrations, seed, then deactivate unselected modules.
     * Uses raw DB queries to avoid loading the Module model.
     */
    protected function installModules(): void
    {
        try {
            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('db:seed', [
                '--class' => 'Database\\Seeders\\System\\ModulesSeeder',
                '--force' => true,
            ]);

            // Deactivate sectors that were not selected
            $allSectorCodes = array_keys(self::availableSectors());
            $deactivatedSectors = array_diff($allSectorCodes, $this->selectedSectors);

            if (! empty($deactivatedSectors)) {
                DB::table('modules')
                    ->whereIn('code', $deactivatedSectors)
                    ->update(['is_active' => false]);
            }

            // Deactivate submodules that were not selected
            $allSubCodes = [];
            foreach ($this->selectedSectors as $sectorCode) {
                $subs = self::availableSubModules()[$sectorCode] ?? [];
                foreach ($subs as $sub) {
                    $allSubCodes[] = $sub['code'];
                }
            }
            $deactivatedSubs = array_diff($allSubCodes, $this->selectedSubModules);

            if (! empty($deactivatedSubs)) {
                DB::table('modules')
                    ->whereIn('code', $deactivatedSubs)
                    ->update(['is_active' => false]);
            }

            // Also deactivate all submodules of deactivated sectors
            if (! empty($deactivatedSectors)) {
                DB::table('modules')
                    ->where('level', 2)
                    ->where(function ($query) use ($deactivatedSectors) {
                        foreach ($deactivatedSectors as $code) {
                            $query->orWhere('code', 'LIKE', $code.'-%');
                        }
                    })
                    ->update(['is_active' => false]);
            }

            $this->step++;
        } catch (\Exception $e) {
            $this->statusMessage = 'Installation failed: '.$e->getMessage();
        }
    }

    /** Step 4 – create the super-admin user */
    protected function createAdmin(): void
    {
        $this->validate([
            'adminName' => 'required',
            'adminEmail' => 'required|email',
            'adminPassword' => 'required|min:8|confirmed',
        ]);

        try {
            $user = User::updateOrCreate(
                ['email' => $this->adminEmail],
                [
                    'name' => $this->adminName,
                    'password' => Hash::make($this->adminPassword),
                ]
            );

            if (class_exists(Role::class)) {
                Role::firstOrCreate(
                    ['name' => 'super_admin', 'guard_name' => 'web']
                );
                $user->assignRole('super_admin');
            }

            $this->step++;
        } catch (\Exception $e) {
            $this->statusMessage = 'Admin creation failed: '.$e->getMessage();
        }
    }

    /** Step 5 – write the installed marker and redirect */
    protected function finalize(): void
    {
        file_put_contents(storage_path('app/installed.txt'), now()->toDateTimeString());
        Artisan::call('key:generate', ['--force' => true]);
        Artisan::call('config:clear');

        session()->forget(['setup_step', 'db_setup_success']);
        $this->redirect('/');
    }

    // ============================================================
    //  Static sector & submodule data (mirrors the seeder)
    // ============================================================

    /**
     * Hardcoded sectors from ModulesSeeder.
     * Available before the DB is migrated.
     *
     * @return array<string, array{name: string, description: string, icon: string}>
     */
    public static function availableSectors(): array
    {
        return [
            'GEN' => [
                'name' => 'General Settings',
                'name_ar' => 'الإعدادات العامة',
                'description' => 'System core: users, permissions, and organizational structure.',
                'icon' => 'cog-6-tooth',
                'is_core' => true,
            ],
            'FIN' => [
                'name' => 'Financials',
                'name_ar' => 'الإدارة المالية',
                'description' => 'Full accounting cycle, GL, and fixed assets.',
                'icon' => 'banknotes',
            ],
            'INV' => [
                'name' => 'Inventory',
                'name_ar' => 'المخازن والمستودعات',
                'description' => 'Real-time stock control, items, and warehousing.',
                'icon' => 'archive-box',
            ],
            'HR' => [
                'name' => 'Human Resources',
                'name_ar' => 'الموارد البشرية',
                'description' => 'Personnel management, payroll, and recruitment.',
                'icon' => 'users',
            ],
            'PUR' => [
                'name' => 'Purchasing',
                'name_ar' => 'المشتريات والموردين',
                'description' => 'Supply chain, purchase requests, and vendor invoices.',
                'icon' => 'shopping-bag',
            ],
            'SAL' => [
                'name' => 'Sales',
                'name_ar' => 'المبيعات',
                'description' => 'Sales cycle, quotations, and POS management.',
                'icon' => 'shopping-cart',
            ],
            'CRM' => [
                'name' => 'CRM',
                'name_ar' => 'علاقات العملاء',
                'description' => 'Sales opportunities tracking and lead management.',
                'icon' => 'presentation-chart-line',
            ],
            'PRJ' => [
                'name' => 'Projects',
                'name_ar' => 'إدارة المشاريع',
                'description' => 'Project planning, cost tracking, and tasks.',
                'icon' => 'briefcase',
            ],
        ];
    }

    /**
     * Hardcoded submodules grouped by parent sector code.
     *
     * @return array<string, array<int, array{code: string, name: string, description: string}>>
     */
    public static function availableSubModules(): array
    {
        return [
            'GEN' => [
                ['code' => 'GEN-WRD', 'name' => 'World & Central Data', 'name_ar' => 'العالم والبيانات المركزية'],
                ['code' => 'GEN-SET', 'name' => 'System Settings', 'name_ar' => 'إعدادات النظام'],
                ['code' => 'GEN-SEC', 'name' => 'Security & Roles', 'name_ar' => 'الأمان والصلاحيات'],
                ['code' => 'GEN-AUD', 'name' => 'Audit & Logs', 'name_ar' => 'التدقيق والسجلات'],
                ['code' => 'GEN-NOT', 'name' => 'Notifications', 'name_ar' => 'الإشعارات والتنبيهات'],
                ['code' => 'GEN-FIL', 'name' => 'File Management', 'name_ar' => 'إدارة الملفات والأرشيف'],
                ['code' => 'GEN-APP', 'name' => 'General Apps', 'name_ar' => 'التطبيقات العامة'],
            ],
            'FIN' => [
                ['code' => 'FIN-GL', 'name' => 'General Ledger', 'name_ar' => 'الأستاذ العام'],
                ['code' => 'FIN-AP', 'name' => 'Accounts Payable', 'name_ar' => 'حسابات الدائنين'],
                ['code' => 'FIN-AR', 'name' => 'Accounts Receivable', 'name_ar' => 'حسابات المدينين'],
                ['code' => 'FIN-BNK', 'name' => 'Banks & Cheques', 'name_ar' => 'البنوك والشيكات'],
                ['code' => 'FIN-CSH', 'name' => 'Cash Management', 'name_ar' => 'الخزائن والنقدية'],
                ['code' => 'FIN-FND', 'name' => 'Petty Cash & Funds', 'name_ar' => 'العهد والتسويات'],
                ['code' => 'FIN-AST', 'name' => 'Fixed Assets', 'name_ar' => 'الأصول الثابتة'],
                ['code' => 'FIN-TAX', 'name' => 'Taxes & Returns', 'name_ar' => 'الضرائب والإقرارات'],
                ['code' => 'FIN-LON', 'name' => 'Loans & Facilities', 'name_ar' => 'القروض والتسهيلات'],
                ['code' => 'FIN-FCT', 'name' => 'Financial Forecasting', 'name_ar' => 'التوقعات المالية'],
                ['code' => 'FIN-RPT', 'name' => 'Financial Reports', 'name_ar' => 'التقارير المالية'],
                ['code' => 'FIN-BGT', 'name' => 'Budgets', 'name_ar' => 'الموازنات التقديرية'],
            ],
            'INV' => [
                ['code' => 'INV-MST', 'name' => 'Master Data', 'name_ar' => 'البيانات الأساسية'],
                ['code' => 'INV-OPS', 'name' => 'Inventory Operations', 'name_ar' => 'حركات المخازن'],
                ['code' => 'INV-STK', 'name' => 'Stock Taking', 'name_ar' => 'الجرد والتسويات'],
                ['code' => 'INV-VAL', 'name' => 'Valuation & Costing', 'name_ar' => 'التقييم والتكاليف'],
            ],
            'HR' => [
                ['code' => 'HR-ORG', 'name' => 'Organization', 'name_ar' => 'الهيكل التنظيمي'],
                ['code' => 'HR-EMP', 'name' => 'Personnel', 'name_ar' => 'شؤون الموظفين'],
                ['code' => 'HR-ATT', 'name' => 'Attendance', 'name_ar' => 'الحضور والانصراف'],
                ['code' => 'HR-PAY', 'name' => 'Payroll', 'name_ar' => 'الرواتب والأجور'],
                ['code' => 'HR-REC', 'name' => 'Recruitment', 'name_ar' => 'التوظيف'],
                ['code' => 'HR-PER', 'name' => 'Performance', 'name_ar' => 'تقييم الأداء'],
                ['code' => 'HR-ESS', 'name' => 'Self Service', 'name_ar' => 'الخدمة الذاتية'],
            ],
            'PUR' => [
                ['code' => 'PUR-VND', 'name' => 'Vendor Master', 'name_ar' => 'سجل الموردين'],
                ['code' => 'PUR-CON', 'name' => 'Contracts', 'name_ar' => 'العقود والاتفاقيات'],
                ['code' => 'PUR-REQ', 'name' => 'Requisitions', 'name_ar' => 'طلبات الاحتياج'],
                ['code' => 'PUR-RFQ', 'name' => 'RFQs', 'name_ar' => 'عروض الأسعار'],
                ['code' => 'PUR-ORD', 'name' => 'Purchase Orders', 'name_ar' => 'أوامر الشراء'],
                ['code' => 'PUR-INV', 'name' => 'Purchase Invoices', 'name_ar' => 'فواتير المشتريات'],
                ['code' => 'PUR-PAY', 'name' => 'Payments', 'name_ar' => 'المدفوعات'],
                ['code' => 'PUR-RET', 'name' => 'Returns', 'name_ar' => 'المرتجعات'],
            ],
            'SAL' => [
                ['code' => 'SAL-CON', 'name' => 'Sales Contracts', 'name_ar' => 'عقود البيع'],
                ['code' => 'SAL-QUO', 'name' => 'Quotations', 'name_ar' => 'عروض الأسعار'],
                ['code' => 'SAL-ORD', 'name' => 'Sales Orders', 'name_ar' => 'أوامر البيع'],
                ['code' => 'SAL-INV', 'name' => 'Sales Invoices', 'name_ar' => 'فواتير المبيعات'],
                ['code' => 'SAL-COL', 'name' => 'Collections', 'name_ar' => 'التحصيلات'],
                ['code' => 'SAL-POS', 'name' => 'POS', 'name_ar' => 'نقاط البيع'],
            ],
            'CRM' => [
                ['code' => 'CRM-LD', 'name' => 'Leads', 'name_ar' => 'العملاء المحتملين'],
                ['code' => 'CRM-OPP', 'name' => 'Opportunities', 'name_ar' => 'الفرص البيعية'],
                ['code' => 'CRM-ACT', 'name' => 'Activities', 'name_ar' => 'الأنشطة والمكالمات'],
                ['code' => 'CRM-CMP', 'name' => 'Campaigns', 'name_ar' => 'الحملات التسويقية'],
                ['code' => 'CRM-CST', 'name' => 'Customers', 'name_ar' => 'قاعدة العملاء'],
            ],
            'PRJ' => [
                ['code' => 'PRJ-MST', 'name' => 'Project Master', 'name_ar' => 'دليل المشاريع'],
                ['code' => 'PRJ-PLN', 'name' => 'Planning & WBS', 'name_ar' => 'تخطيط المشاريع'],
                ['code' => 'PRJ-RES', 'name' => 'Resources', 'name_ar' => 'الموارد والمعدات'],
                ['code' => 'PRJ-CST', 'name' => 'Project Costs', 'name_ar' => 'تكاليف المشاريع'],
                ['code' => 'PRJ-TSK', 'name' => 'Tasks & Progress', 'name_ar' => 'المهام والإنجاز'],
                ['code' => 'PRJ-DOC', 'name' => 'Documents', 'name_ar' => 'المستندات والمخططات'],
            ],
        ];
    }

    /**
     * Computed: get submodules filtered by selected sectors.
     *
     * @return array<string, array<int, array{code: string, name: string}>>
     */
    public function getFilteredSubModulesProperty(): array
    {
        $all = self::availableSubModules();
        $filtered = [];

        foreach ($this->selectedSectors as $sectorCode) {
            if (isset($all[$sectorCode])) {
                $filtered[$sectorCode] = $all[$sectorCode];
            }
        }

        return $filtered;
    }
}
