<?php

use App\ORM_Model\PageList\Page_List;
use Illuminate\Database\Seeder;

class PageListSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Page_List::truncate();
        $pages = [
            [
                'Permission_Name' => 'd1',
                'Path_Name' => 'home',
                'Menu_Name' => 'Dashboard',
                'Page_Description' => 'Dashboard',
                'Create_By' => 'Relcon',
                'Create_Date' => date('Y-m-d H:i:s')
            ],
            [
                'Permission_Name' => 'd2',
                'Path_Name' => 'analytics/summary',
                'Menu_Name' => 'Dashboard Analytics',
                'Page_Description' => 'Dashboard Analytics',
                'Create_By' => 'Relcon',
                'Create_Date' => date('Y-m-d H:i:s')
            ],
            [
                'Permission_Name' => 's1',
                'Path_Name' => 'sitestatus/summary',
                'Menu_Name' => 'Site Status',
                'Page_Description' => 'Site Status',
                'Create_By' => 'Relcon',
                'Create_Date' => date('Y-m-d H:i:s')
            ],
            [
                'Permission_Name' => 'r1',
                'Path_Name' => 'transactions/summary',
                'Menu_Name' => 'Transaction Report',
                'Page_Description' => 'Transaction Report',
                'Create_By' => 'Relcon',
                'Create_Date' => date('Y-m-d H:i:s')
            ],
            [
                'Permission_Name' => 'r2',
                'Path_Name' => 'inventory/summary',
                'Menu_Name' => 'Inventory Report',
                'Page_Description' => 'Inventory Report',
                'Create_By' => 'Relcon',
                'Create_Date' => date('Y-m-d H:i:s')
            ],
            [
                'Permission_Name' => 'r3',
                'Path_Name' => 'ttreceipt/summary',
                'Menu_Name' => 'TT Receipt Report',
                'Page_Description' => 'TT Receipt Report',
                'Create_By' => 'Relcon',
                'Create_Date' => date('Y-m-d H:i:s')
            ],
            [
                'Permission_Name' => 'r4',
                'Path_Name' => 'alarm/summary',
                'Menu_Name' => 'Alarm Report',
                'Page_Description' => 'Alarm Report',
                'Create_By' => 'Relcon',
                'Create_Date' => date('Y-m-d H:i:s')
            ],
            [
                'Permission_Name' => 'r5',
                'Path_Name' => 'dailysales/summary',
                'Menu_Name' => 'Daily Sales Report',
                'Page_Description' => 'Daily Sales Report',
                'Create_By' => 'Relcon',
                'Create_Date' => date('Y-m-d H:i:s')
            ],
            [
                'Permission_Name' => 'r6',
                'Path_Name' => 'salessummary/summary',
                'Menu_Name' => 'Sales Summary Report',
                'Page_Description' => 'Sales Summary Report',
                'Create_By' => 'Relcon',
                'Create_Date' => date('Y-m-d H:i:s')
            ],
            [
                'Permission_Name' => 'r7',
                'Path_Name' => 'master/summary',
                'Menu_Name' => 'Master Data Report',
                'Page_Description' => 'Master Data Report',
                'Create_By' => 'Relcon',
                'Create_Date' => date('Y-m-d H:i:s')
            ],
            [
                'Permission_Name' => 'r8',
                'Path_Name' => 'reconciliation/summary',
                'Menu_Name' => 'Reconciliation Report',
                'Page_Description' => 'Reconciliation Report',
                'Create_By' => 'Relcon',
                'Create_Date' => date('Y-m-d H:i:s')
            ],
            [
                'Permission_Name' => 'r9',
                'Path_Name' => 'stampingreport/summary',
                'Menu_Name' => 'Stamping Report',
                'Page_Description' => 'Stamping Report',
                'Create_By' => 'Relcon',
                'Create_Date' => date('Y-m-d H:i:s')
            ],
            [
                'Permission_Name' => 'r10',
                'Path_Name' => 'issue/summary',
                'Menu_Name' => 'Division Wise Issue Report',
                'Page_Description' => 'Division Wise Issue Report',
                'Create_By' => 'Relcon',
                'Create_Date' => date('Y-m-d H:i:s')
            ],
            [
                'Permission_Name' => 'r11',
                'Path_Name' => 'divreceipt/summary',
                'Menu_Name' => 'Division Wise Receipt Report',
                'Page_Description' => 'Division Wise Receipt Report',
                'Create_By' => 'Relcon',
                'Create_Date' => date('Y-m-d H:i:s')
            ],
            [
                'Permission_Name' => 'r12',
                'Path_Name' => 'kmpl/summary',
                'Menu_Name' => 'KMPL Report',
                'Page_Description' => 'KMPL Report',
                'Create_By' => 'Relcon',
                'Create_Date' => date('Y-m-d H:i:s')
            ],
            [
                'Permission_Name' => 'i1',
                'Path_Name' => 'interlock/summary',
                'Menu_Name' => 'Interlock Configuration',
                'Page_Description' => 'Interlock Configuration',
                'Create_By' => 'Relcon',
                'Create_Date' => date('Y-m-d H:i:s')
            ],
            [
                'Permission_Name' => 'c1',
                'Path_Name' => 'site/summary',
                'Menu_Name' => 'Site Configuration',
                'Page_Description' => 'Site Configuration',
                'Create_By' => 'Relcon',
                'Create_Date' => date('Y-m-d H:i:s')
            ],
            [
                'Permission_Name' => 'c2',
                'Path_Name' => 'user/summary',
                'Menu_Name' => 'User Master Configuration',
                'Page_Description' => 'User Master Configuration',
                'Create_By' => 'Relcon',
                'Create_Date' => date('Y-m-d H:i:s')
            ],
            [
                'Permission_Name' => 'c3',
                'Path_Name' => 'stamping/summary',
                'Menu_Name' => 'Stamping Configuration',
                'Page_Description' => 'Stamping Configuration',
                'Create_By' => 'Relcon',
                'Create_Date' => date('Y-m-d H:i:s')
            ],
        ];
        Page_List::insert($pages);
    }
}
