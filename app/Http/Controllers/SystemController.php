<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ActivityLog;
use App\Models\MenuAccess;
use App\Models\CustomMenu;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class SystemController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Settings
    public function settings()
    {
        $settings = $this->getSettings();
        return view('system.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'app_name' => 'required|string|max:255',
            'app_logo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'company_name' => 'nullable|string|max:255',
            'company_phone' => 'nullable|string|max:20',
            'company_address' => 'nullable|string|max:500',
            'company_email' => 'nullable|email|max:255',
            'currency' => 'required|string|max:10',
            'date_format' => 'required|string',
            'items_per_page' => 'required|integer|min:5|max:100',
            'backup_enabled' => 'boolean',
            'maintenance_mode' => 'boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $settings = $this->getSettings();
        
        // Handle logo upload
        if ($request->hasFile('app_logo')) {
            $logo = $request->file('app_logo');
            $logoName = 'logo_' . time() . '.' . $logo->getClientOriginalExtension();
            
            // Create uploads directory if it doesn't exist
            $uploadPath = public_path('uploads');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            
            // Delete old logo if exists
            if (!empty($settings['app_logo']) && file_exists(public_path($settings['app_logo']))) {
                unlink(public_path($settings['app_logo']));
            }
            
            // Upload new logo
            $logo->move($uploadPath, $logoName);
            $settings['app_logo'] = 'uploads/' . $logoName;
        }

        // Update other settings
        $settings['app_name'] = $request->app_name;
        $settings['company_name'] = $request->company_name;
        $settings['company_phone'] = $request->company_phone;
        $settings['company_address'] = $request->company_address;
        $settings['company_email'] = $request->company_email;
        $settings['currency'] = $request->currency;
        $settings['date_format'] = $request->date_format;
        $settings['items_per_page'] = $request->items_per_page;
        $settings['backup_enabled'] = $request->has('backup_enabled');
        $settings['maintenance_mode'] = $request->has('maintenance_mode');

        // Save settings to config file
        $this->saveSettings($settings);

        // Log activity
        $this->logActivity('update_settings', 'System settings updated');

        return back()->with('success', 'Settings updated successfully!');
    }

    public function clearCache()
    {
        try {
            // Clear Laravel cache
            \Artisan::call('cache:clear');
            \Artisan::call('config:clear');
            \Artisan::call('route:clear');
            \Artisan::call('view:clear');
            
            // Log activity
            $this->logActivity('clear_cache', 'Application cache cleared');
            
            return response()->json(['success' => true, 'message' => 'Cache berhasil dibersihkan!']);
        } catch (\Exception $e) {
            \Log::error("Failed to clear cache: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal membersihkan cache!']);
        }
    }

    // Hak Akses (User Management)
    public function hakAkses()
    {
        // Get permission management data for admin/superadmin
        $menus = [];
        $roles = [];
        $accessData = [];
        $customMenus = [];
        
        if (Auth::user()->role === 'superadmin' || Auth::user()->role === 'admin') {
            $menus = MenuAccess::getAvailableMenus();
            $roles = MenuAccess::getAvailableRoles();
            $customMenus = MenuAccess::getCustomMenus();
            
            foreach ($roles as $roleKey => $roleLabel) {
                $accessData[$roleKey] = MenuAccess::getAccessByRole($roleKey);
            }
        }
        
        return view('system.hak-akses', compact('menus', 'roles', 'accessData', 'customMenus'));
    }

    public function createUser()
    {
        return view('system.create-user');
    }

    public function storeUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:superadmin,admin,leader_kasir,kasir,manajer',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_active' => $request->has('is_active'),
        ]);

        $this->logActivity('create_user', "User created: {$user->name} ({$user->email})");

        return redirect()->route('system.hak-akses')->with('success', 'User created successfully!');
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('system.edit-user', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:superadmin,admin,leader_kasir,kasir,manajer',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'is_active' => $request->has('is_active'),
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        $this->logActivity('update_user', "User updated: {$user->name} ({$user->email})");

        return redirect()->route('system.hak-akses')->with('success', 'User updated successfully!');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot delete your own account!');
        }

        $userName = $user->name;
        $user->delete();

        $this->logActivity('delete_user', "User deleted: {$userName}");

        return redirect()->route('system.hak-akses')->with('success', 'User deleted successfully!');
    }

    // Log Activity
    public function logActivityIndex()
    {
        $query = ActivityLog::with('user')->orderBy('created_at', 'desc');

        // Filter based on user role
        if (Auth::user()->role !== 'superadmin') {
            $query->where('user_id', Auth::id());
        }

        $logs = $query->paginate(20);

        return view('system.log-activity', compact('logs'));
    }

    public function clearLogs()
    {
        if (Auth::user()->role !== 'superadmin') {
            return back()->with('error', 'Unauthorized action!');
        }

        ActivityLog::truncate();

        $this->logActivity('clear_logs', 'Activity logs cleared');

        return back()->with('success', 'Activity logs cleared successfully!');
    }

    // Backup Database
    public function backupDatabase()
    {
        if (Auth::user()->role !== 'superadmin') {
            return back()->with('error', 'Unauthorized action!');
        }

        try {
            // Get database information
            $db = DB::connection();
            $tables = $db->select('SHOW TABLES');
            $totalTables = count($tables);
            
            // Get database size
            $dbName = env('DB_DATABASE');
            $sizeQuery = $db->select("SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS 'size' 
                                   FROM information_schema.tables 
                                   WHERE table_schema = '{$dbName}'");
            $dbSize = $sizeQuery[0]->size ?? 0;
            
            // Get last backup file
            $backupPath = storage_path('app/backups');
            $lastBackupTime = 'Never';
            
            if (is_dir($backupPath)) {
                $files = glob($backupPath . '/*.sql');
                if (!empty($files)) {
                    $latestFile = max($files);
                    $lastBackupTime = date('Y-m-d H:i:s', filemtime($latestFile));
                }
            }

            return view('system.backup-database', compact('totalTables', 'dbSize', 'lastBackupTime'));

        } catch (\Exception $e) {
            return view('system.backup-database', [
                'totalTables' => 0,
                'dbSize' => 0,
                'lastBackupTime' => 'Error'
            ]);
        }
    }

    public function exportDatabase()
    {
        if (Auth::user()->role !== 'superadmin') {
            return back()->with('error', 'Unauthorized action!');
        }

        try {
            $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
            $backupPath = storage_path('app/backups/' . $filename);

            // Create backups directory if not exists
            if (!Storage::disk('local')->exists('backups')) {
                Storage::disk('local')->makeDirectory('backups');
            }

            // Get database connection
            $db = DB::connection();
            $tables = $db->select('SHOW TABLES');
            
            // Convert tables array to simple array of table names
            $tableNames = [];
            foreach ($tables as $table) {
                $tableNames[] = array_values((array)$table)[0];
            }

            // Order tables by foreign key dependencies
            $orderedTables = $this->orderTablesByDependencies($db, $tableNames);

            // Verify all tables are included
            if (count($orderedTables) !== count($tableNames)) {
                \Log::warning('Table count mismatch:', [
                    'original' => count($tableNames),
                    'ordered' => count($orderedTables),
                    'missing' => array_diff($tableNames, $orderedTables)
                ]);
            }

            $sql = "-- Database Backup\n";
            $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
            $sql .= "-- Database: " . env('DB_DATABASE') . "\n";
            $sql .= "-- Total Tables: " . count($orderedTables) . "\n";
            $sql .= "-- MySQL Dump\n\n";

            // Disable foreign key checks at the beginning
            $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

            $exportedTables = 0;
            
            foreach ($orderedTables as $tableName) {
                try {
                    // Get table structure
                    $createTable = $db->select("SHOW CREATE TABLE `{$tableName}`");
                    if (!empty($createTable)) {
                        $originalCreate = $createTable[0]->{'Create Table'};
                        
                        $sql .= "-- Table structure for `{$tableName}`\n";
                        $sql .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                        $sql .= $originalCreate . ";\n\n";
                        $exportedTables++;

                        // Get table data
                        try {
                            $rows = $db->select("SELECT * FROM `{$tableName}`");
                            if (!empty($rows)) {
                                $sql .= "-- Data for table `{$tableName}` (" . count($rows) . " rows)\n";
                                foreach ($rows as $row) {
                                    $values = [];
                                    foreach ($row as $value) {
                                        $values[] = $value === null ? 'NULL' : "'" . addslashes($value) . "'";
                                    }
                                    $sql .= "INSERT INTO `{$tableName}` VALUES (" . implode(', ', $values) . ");\n";
                                }
                                $sql .= "\n";
                            }
                        } catch (\Exception $e) {
                            \Log::warning("Could not export data for table {$tableName}: " . $e->getMessage());
                            $sql .= "-- Warning: Could not export data for table {$tableName}\n\n";
                        }
                    } else {
                        \Log::warning("Could not get CREATE TABLE for: {$tableName}");
                        $sql .= "-- Warning: Could not get CREATE TABLE for {$tableName}\n\n";
                    }
                } catch (\Exception $e) {
                    \Log::error("Error exporting table {$tableName}: " . $e->getMessage());
                    $sql .= "-- Error exporting table {$tableName}: " . $e->getMessage() . "\n\n";
                    // Continue with other tables
                }
            }

            // Re-enable foreign key checks at the end
            $sql .= "SET FOREIGN_KEY_CHECKS=1;\n\n";
            $sql .= "-- Backup completed: {$exportedTables} tables exported\n";

            // Check if any tables were missed and add them at the end
            $missedTables = array_diff($tableNames, $orderedTables);
            if (!empty($missedTables)) {
                $sql .= "\n-- MISSED TABLES (fallback)\n";
                foreach ($missedTables as $tableName) {
                    try {
                        $createTable = $db->select("SHOW CREATE TABLE `{$tableName}`");
                        if (!empty($createTable)) {
                            $originalCreate = $createTable[0]->{'Create Table'};
                            
                            $sql .= "-- Table structure for missed table `{$tableName}`\n";
                            $sql .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                            $sql .= $originalCreate . ";\n\n";
                            $exportedTables++;

                            $rows = $db->select("SELECT * FROM `{$tableName}`");
                            if (!empty($rows)) {
                                $sql .= "-- Data for missed table `{$tableName}` (" . count($rows) . " rows)\n";
                                foreach ($rows as $row) {
                                    $values = [];
                                    foreach ($row as $value) {
                                        $values[] = $value === null ? 'NULL' : "'" . addslashes($value) . "'";
                                    }
                                    $sql .= "INSERT INTO `{$tableName}` VALUES (" . implode(', ', $values) . ");\n";
                                }
                                $sql .= "\n";
                            }
                        }
                    } catch (\Exception $e) {
                        \Log::error("Error exporting missed table {$tableName}: " . $e->getMessage());
                    }
                }
                $sql .= "-- Fallback completed: Total tables exported: {$exportedTables}\n";
            }

            // Save backup file
            file_put_contents($backupPath, $sql);

            // Log activity (with error handling)
            try {
                $this->logActivity('export_database', "Database exported: {$filename}");
            } catch (\Exception $e) {
                // Log error but don't fail the export
                \Log::warning("Could not log export activity: " . $e->getMessage());
            }

            // Download file
            return response()->download($backupPath, $filename)->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to export database: ' . $e->getMessage());
        }
    }

    /**
     * Extract foreign key constraints from CREATE TABLE (phpMyAdmin style)
     */
    private function extractForeignKeysPhpMyAdminStyle($createTableSql, $tableName, &$foreignKeyStatements)
    {
        $cleanCreate = $createTableSql;
        
        // Pattern untuk CONSTRAINT `name` FOREIGN KEY
        $pattern1 = '/,\s*CONSTRAINT\s+`([^`]+)`\s+FOREIGN\s+KEY\s*\(`([^`]+)`\)\s*REFERENCES\s+`([^`]+)`\s*\(`([^`]+)`\)([^,)]*)/i';
        
        if (preg_match_all($pattern1, $createTableSql, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $constraintName = $match[1];
                $column = $match[2];
                $referencedTable = $match[3];
                $referencedColumn = $match[4];
                $extraClauses = $match[5] ?? '';
                
                // Create ALTER TABLE statement (phpMyAdmin style)
                $alterSql = "ALTER TABLE `{$tableName}` ADD CONSTRAINT `{$constraintName}` FOREIGN KEY (`{$column}`) REFERENCES `{$referencedTable}` (`{$referencedColumn}`)";
                
                // Add ON DELETE/ON UPDATE clauses
                if (preg_match('/ON\s+DELETE\s+(CASCADE|SET\s+NULL|RESTRICT|NO\s+ACTION)/i', $extraClauses, $match)) {
                    $alterSql .= " ON DELETE " . strtoupper(str_replace(' ', '', $match[1]));
                }
                if (preg_match('/ON\s+UPDATE\s+(CASCADE|SET\s+NULL|RESTRICT|NO\s+ACTION)/i', $extraClauses, $match)) {
                    $alterSql .= " ON UPDATE " . strtoupper(str_replace(' ', '', $match[1]));
                }
                
                $foreignKeyStatements[] = $alterSql;
                
                // Remove from CREATE TABLE
                $cleanCreate = str_replace($match[0], '', $cleanCreate);
            }
        }
        
        // Pattern untuk FOREIGN KEY tanpa CONSTRAINT name
        $pattern2 = '/,\s*FOREIGN\s+KEY\s*\(`([^`]+)`\)\s*REFERENCES\s+`([^`]+)`\s*\(`([^`]+)`\)([^,)]*)/i';
        
        if (preg_match_all($pattern2, $cleanCreate, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $column = $match[1];
                $referencedTable = $match[2];
                $referencedColumn = $match[3];
                $extraClauses = $match[4] ?? '';
                
                // Generate constraint name (phpMyAdmin style)
                $constraintName = "fk_{$tableName}_{$column}";
                
                // Create ALTER TABLE statement
                $alterSql = "ALTER TABLE `{$tableName}` ADD CONSTRAINT `{$constraintName}` FOREIGN KEY (`{$column}`) REFERENCES `{$referencedTable}` (`{$referencedColumn}`)";
                
                // Add ON DELETE/ON UPDATE clauses
                if (preg_match('/ON\s+DELETE\s+(CASCADE|SET\s+NULL|RESTRICT|NO\s+ACTION)/i', $extraClauses, $match)) {
                    $alterSql .= " ON DELETE " . strtoupper(str_replace(' ', '', $match[1]));
                }
                if (preg_match('/ON\s+UPDATE\s+(CASCADE|SET\s+NULL|RESTRICT|NO\s+ACTION)/i', $extraClauses, $match)) {
                    $alterSql .= " ON UPDATE " . strtoupper(str_replace(' ', '', $match[1]));
                }
                
                $foreignKeyStatements[] = $alterSql;
                
                // Remove from CREATE TABLE
                $cleanCreate = str_replace($match[0], '', $cleanCreate);
            }
        }
        
        // Clean up trailing commas
        $cleanCreate = preg_replace('/,\s*\)\s*ENGINE=/', ') ENGINE=', $cleanCreate);
        $cleanCreate = preg_replace('/,\s*\)/', ')', $cleanCreate);
        
        return $cleanCreate;
    }

    /**
     * Extract foreign key constraints from CREATE TABLE and return clean CREATE TABLE + ALTER statements
     */
    private function extractAndRemoveForeignKeys($createTableSql, $tableName, &$foreignKeyStatements)
    {
        $cleanCreate = $createTableSql;
        
        // Pattern 1: CONSTRAINT `name` FOREIGN KEY (`col`) REFERENCES `table`(`col`)
        $pattern1 = '/,\s*CONSTRAINT\s+`([^`]+)`\s+FOREIGN\s+KEY\s*\(`([^`]+)`\)\s*REFERENCES\s+`([^`]+)`\s*\(`([^`]+)`\)([^,)]*)?/i';
        
        if (preg_match_all($pattern1, $createTableSql, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $constraintName = $match[1];
                $column = $match[2];
                $referencedTable = $match[3];
                $referencedColumn = $match[4];
                $extraClauses = $match[5] ?? '';
                
                // Create ALTER TABLE statement
                $alterSql = "ALTER TABLE `{$tableName}` ADD CONSTRAINT `{$constraintName}` FOREIGN KEY (`{$column}`) REFERENCES `{$referencedTable}` (`{$referencedColumn}`)";
                
                // Add ON DELETE/ON UPDATE clauses if they exist
                if (stripos($extraClauses, 'ON DELETE') !== false) {
                    if (preg_match('/ON\s+DELETE\s+(CASCADE|SET\s+NULL|RESTRICT|NO\s+ACTION)/i', $extraClauses, $onDeleteMatch)) {
                        $alterSql .= " ON DELETE " . strtoupper(str_replace(' ', '', $onDeleteMatch[1]));
                    }
                }
                
                if (stripos($extraClauses, 'ON UPDATE') !== false) {
                    if (preg_match('/ON\s+UPDATE\s+(CASCADE|SET\s+NULL|RESTRICT|NO\s+ACTION)/i', $extraClauses, $onUpdateMatch)) {
                        $alterSql .= " ON UPDATE " . strtoupper(str_replace(' ', '', $onUpdateMatch[1]));
                    }
                }
                
                $foreignKeyStatements[] = $alterSql;
                
                // Remove the foreign key constraint from CREATE TABLE
                $cleanCreate = str_replace($match[0], '', $cleanCreate);
            }
        }
        
        // Pattern 2: FOREIGN KEY (`col`) REFERENCES `table`(`col`) (without CONSTRAINT name)
        $pattern2 = '/,\s*FOREIGN\s+KEY\s*\(`([^`]+)`\)\s*REFERENCES\s+`([^`]+)`\s*\(`([^`]+)`\)([^,)]*)?/i';
        
        if (preg_match_all($pattern2, $cleanCreate, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $column = $match[1];
                $referencedTable = $match[2];
                $referencedColumn = $match[3];
                $extraClauses = $match[4] ?? '';
                
                // Generate constraint name
                $constraintName = "fk_{$tableName}_{$column}";
                
                // Create ALTER TABLE statement
                $alterSql = "ALTER TABLE `{$tableName}` ADD CONSTRAINT `{$constraintName}` FOREIGN KEY (`{$column}`) REFERENCES `{$referencedTable}` (`{$referencedColumn}`)";
                
                // Add ON DELETE/ON UPDATE clauses if they exist
                if (stripos($extraClauses, 'ON DELETE') !== false) {
                    if (preg_match('/ON\s+DELETE\s+(CASCADE|SET\s+NULL|RESTRICT|NO\s+ACTION)/i', $extraClauses, $onDeleteMatch)) {
                        $alterSql .= " ON DELETE " . strtoupper(str_replace(' ', '', $onDeleteMatch[1]));
                    }
                }
                
                if (stripos($extraClauses, 'ON UPDATE') !== false) {
                    if (preg_match('/ON\s+UPDATE\s+(CASCADE|SET\s+NULL|RESTRICT|NO\s+ACTION)/i', $extraClauses, $onUpdateMatch)) {
                        $alterSql .= " ON UPDATE " . strtoupper(str_replace(' ', '', $onUpdateMatch[1]));
                    }
                }
                
                $foreignKeyStatements[] = $alterSql;
                
                // Remove the foreign key constraint from CREATE TABLE
                $cleanCreate = str_replace($match[0], '', $cleanCreate);
            }
        }
        
        // Clean up any trailing commas before closing parenthesis
        $cleanCreate = preg_replace('/,\s*\)\s*ENGINE/', ') ENGINE', $cleanCreate);
        $cleanCreate = preg_replace('/,\s*\)/', ')', $cleanCreate);
        
        return $cleanCreate;
    }

    /**
     * Order tables by foreign key dependencies
     * Tables with no foreign keys come first, then tables that reference them
     */
    private function orderTablesByDependencies($db, $tables)
    {
        $orderedTables = [];
        $remainingTables = $tables;
        
        // Build dependency map from SQL content (since tables don't exist yet)
        $dependencies = [];
        
        foreach ($tables as $tableName) {
            $dependencies[$tableName] = [];
            
            // Skip special keys like _other
            if ($tableName === '_other') continue;
            
            // Try to get foreign key info from information_schema
            // This might not work during import since tables don't exist yet
            try {
                $constraints = $db->select("
                    SELECT REFERENCED_TABLE_NAME
                    FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
                    WHERE TABLE_SCHEMA = DATABASE() 
                    AND TABLE_NAME = '{$tableName}' 
                    AND REFERENCED_TABLE_NAME IS NOT NULL
                ");
                
                foreach ($constraints as $constraint) {
                    $referencedTable = $constraint->REFERENCED_TABLE_NAME;
                    if (in_array($referencedTable, $tables)) {
                        $dependencies[$tableName][] = $referencedTable;
                    }
                }
            } catch (\Exception $e) {
                // If we can't get dependencies, assume no dependencies
                // This is common during import when tables don't exist yet
                \Log::info("Could not get dependencies for {$tableName} during import, assuming no dependencies");
            }
        }
        
        // First pass: Add tables with no dependencies
        foreach ($remainingTables as $tableName) {
            if ($tableName === '_other') continue;
            if (empty($dependencies[$tableName])) {
                $orderedTables[] = $tableName;
            }
        }
        
        // Remove added tables from remaining
        $remainingTables = array_diff($remainingTables, $orderedTables);
        
        // Second pass: Add remaining tables in dependency order
        $maxIterations = count($tables) * 2;
        $iterations = 0;
        
        while (!empty($remainingTables) && $iterations < $maxIterations) {
            $iterations++;
            $tablesToAdd = [];
            
            foreach ($remainingTables as $tableName) {
                if ($tableName === '_other') continue;
                
                $canAdd = true;
                foreach ($dependencies[$tableName] as $depTable) {
                    // If dependency table is not yet in ordered tables, can't add yet
                    if (!in_array($depTable, $orderedTables)) {
                        $canAdd = false;
                        break;
                    }
                }
                
                if ($canAdd) {
                    $tablesToAdd[] = $tableName;
                }
            }
            
            // Add tables that can be added
            foreach ($tablesToAdd as $table) {
                $orderedTables[] = $table;
                $remainingTables = array_diff($remainingTables, [$table]);
            }
            
            // If no progress made, break to prevent infinite loop
            if (empty($tablesToAdd)) {
                break;
            }
        }
        
        // Add any remaining tables (for circular dependencies or edge cases)
        foreach ($remainingTables as $table) {
            if ($table !== '_other') {
                $orderedTables[] = $table;
            }
        }
        
        // Debug: Log the ordering
        \Log::info('Import table ordering:', [
            'total_tables' => count($tables),
            'ordered_tables' => count($orderedTables),
            'remaining' => count($remainingTables),
            'order' => $orderedTables
        ]);
        
        return $orderedTables;
    }

    public function importDatabase(Request $request)
    {
        if (Auth::user()->role !== 'superadmin') {
            return back()->with('error', 'Unauthorized action!');
        }

        $validator = Validator::make($request->all(), [
            'sql_file' => 'required|file|max:10240', // Max 10MB
        ], [
            'sql_file.required' => 'File SQL harus diupload.',
            'sql_file.file' => 'Harus berupa file.',
            'sql_file.max' => 'File terlalu besar. Maksimal 10MB.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $file = $request->file('sql_file');
            
            // Check if file is actually a SQL file by extension
            $extension = $file->getClientOriginalExtension();
            if (strtolower($extension) !== 'sql') {
                return back()->with('error', 'File harus berformat SQL (.sql). File yang diupload: ' . $extension);
            }
            
            $content = file_get_contents($file->getPathname());
            
            // Basic validation - check if content looks like SQL
            if (empty($content)) {
                return back()->with('error', 'File kosong. Silakan pilih file SQL yang valid.');
            }
            
            if (!preg_match('/(CREATE|INSERT|DROP|ALTER|UPDATE|DELETE|TRUNCATE)/i', $content)) {
                return back()->with('error', 'File tidak mengandung perintah SQL yang valid. Pastikan file adalah backup database yang benar.');
            }

            // Import database using direct execution (no parsing)
            try {
                // Drop all existing tables first
                $db = DB::connection();
                $tables = $db->select('SHOW TABLES');
                foreach ($tables as $table) {
                    $tableName = array_values((array)$table)[0];
                    try {
                        $db->statement("DROP TABLE IF EXISTS `{$tableName}`");
                    } catch (\Exception $e) {
                        \Log::warning("Could not drop table {$tableName}: " . $e->getMessage());
                    }
                }

                // Execute the entire SQL file at once
                DB::unprepared($content);
                
                // Log activity (with error handling)
                try {
                    $this->logActivity('import_database', "Database imported: {$file->getClientOriginalName()}");
                } catch (\Exception $e) {
                    // Log error but don't fail the import
                    \Log::warning("Could not log import activity: " . $e->getMessage());
                }

                return back()->with('success', "Database berhasil diimport!");

            } catch (\Exception $e) {
                return back()->with('error', 'Gagal mengimport database: ' . $e->getMessage());
            }

        } catch (\Exception $e) {
            // Log the full error for debugging
            \Log::error("Database Import Failed: " . $e->getMessage());
            \Log::error("Stack Trace: " . $e->getTraceAsString());
            
            return back()->with('error', 'Gagal mengimport database: ' . $e->getMessage());
        }
    }

    /**
     * Organize SQL statements by table
     */
    private function organizeStatementsByTable($statements)
    {
        $tableStatements = [];
        
        foreach ($statements as $statement) {
            $statement = trim($statement);
            
            // Skip comments and SET statements
            if (preg_match('/^(--|#|\/\*|SET)/i', $statement)) {
                $tableStatements['_other'][] = $statement;
                continue;
            }
            
            // Extract table name for CREATE TABLE
            if (preg_match('/CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?`?(\w+)`?/i', $statement, $matches)) {
                $tableName = $matches[1];
                $tableStatements[$tableName]['create'][] = $statement;
            }
            // Extract table name for INSERT
            elseif (preg_match('/INSERT\s+INTO\s+`?(\w+)`?/i', $statement, $matches)) {
                $tableName = $matches[1];
                $tableStatements[$tableName]['insert'][] = $statement;
            }
            // Extract table name for ALTER TABLE (foreign keys)
            elseif (preg_match('/ALTER\s+TABLE\s+(?:IF\s+EXISTS\s+)?`?(\w+)`?/i', $statement, $matches)) {
                $tableName = $matches[1];
                $tableStatements[$tableName]['alter'][] = $statement;
            }
            // Other statements
            else {
                $tableStatements['_other'][] = $statement;
            }
        }
        
        return $tableStatements;
    }
    
    /**
     * Order tables by dependencies for import
     */
    private function orderTablesByDependenciesForImport($tableStatements)
    {
        $tables = array_keys($tableStatements);
        $tables = array_filter($tables, function($table) {
            return $table !== '_other';
        });
        
        if (empty($tables)) {
            return [];
        }
        
        // Simple dependency ordering based on common patterns
        $orderedTables = [];
        $remainingTables = $tables;
        
        // Tables that usually have no dependencies (come first)
        $noDependencyTables = ['users', 'categories', 'suppliers', 'customers', 'payment_methods', 'units'];
        
        // Add no dependency tables first
        foreach ($noDependencyTables as $table) {
            if (in_array($table, $remainingTables)) {
                $orderedTables[] = $table;
                $remainingTables = array_diff($remainingTables, [$table]);
            }
        }
        
        // Tables that usually have dependencies (come second)
        $dependencyTables = ['products', 'services', 'expenses', 'discounts'];
        
        foreach ($dependencyTables as $table) {
            if (in_array($table, $remainingTables)) {
                $orderedTables[] = $table;
                $remainingTables = array_diff($remainingTables, [$table]);
            }
        }
        
        // Transaction tables (come third)
        $transactionTables = ['transactions', 'sales', 'purchases'];
        
        foreach ($transactionTables as $table) {
            if (in_array($table, $remainingTables)) {
                $orderedTables[] = $table;
                $remainingTables = array_diff($remainingTables, [$table]);
            }
        }
        
        // Transaction detail tables (come last)
        $detailTables = ['transaction_items', 'stock_movements', 'activity_logs'];
        
        foreach ($detailTables as $table) {
            if (in_array($table, $remainingTables)) {
                $orderedTables[] = $table;
                $remainingTables = array_diff($remainingTables, [$table]);
            }
        }
        
        // Add any remaining tables
        foreach ($remainingTables as $table) {
            $orderedTables[] = $table;
        }
        
        return $orderedTables;
    }
    
    /**
     * Remove foreign key constraints from CREATE TABLE statement
     */
    private function removeForeignKeysFromCreate($createStatement)
    {
        // Remove CONSTRAINT ... FOREIGN KEY ...
        $pattern1 = '/,\s*CONSTRAINT\s+`[^`]+`\s+FOREIGN\s+KEY\s*\([^)]+\)\s*REFERENCES\s+`[^`]+`\s*\([^)]+\)([^,)]*)?/i';
        $cleanStatement = preg_replace($pattern1, '', $createStatement);
        
        // Remove simple FOREIGN KEY ... (without constraint name)
        $pattern2 = '/,\s*FOREIGN\s+KEY\s*\([^)]+\)\s*REFERENCES\s+`[^`]+`\s*\([^)]+\)([^,)]*)?/i';
        $cleanStatement = preg_replace($pattern2, '', $cleanStatement);
        
        // Clean up trailing commas before closing parenthesis
        $cleanStatement = preg_replace('/,\s*\)\s*ENGINE/i', ') ENGINE', $cleanStatement);
        $cleanStatement = preg_replace('/,\s*\)/', ')', $cleanStatement);
        
        return $cleanStatement;
    }

    /**
     * Split SQL content into individual statements (phpMyAdmin style)
     */
    private function splitSqlStatements($content)
    {
        $statements = [];
        $currentStatement = '';
        $inString = false;
        $escapeChar = '';
        $parenthesesCount = 0;
        
        $lines = explode("\n", $content);
        
        foreach ($lines as $lineNumber => $lineContent) {
            $line = trim($lineContent);
            
            // Skip empty lines and comments
            if (empty($line) || 
                strpos($line, '--') === 0 || 
                strpos($line, '#') === 0 ||
                (strpos($line, '/*') === 0 && strpos($line, '*/') !== false)) {
                continue;
            }
            
            // Handle multi-line comments
            if (strpos($line, '/*') === 0 && strpos($line, '*/') === false) {
                continue;
            }
            
            // Add line to current statement
            $currentStatement .= $line . "\n";
            
            // Track string literals and parentheses
            for ($i = 0; $i < strlen($line); $i++) {
                $char = $line[$i];
                
                if ($inString) {
                    if ($char === $escapeChar) {
                        $escapeChar = ($escapeChar === '') ? $char : '';
                    } elseif ($char === $inString) {
                        $inString = false;
                    }
                } elseif ($char === "'" || $char === '"' || $char === '`') {
                    $inString = $char;
                    $escapeChar = '';
                } elseif ($char === '(') {
                    $parenthesesCount++;
                } elseif ($char === ')') {
                    $parenthesesCount--;
                }
            }
            
            // Check if line ends with semicolon (not in string and parentheses balanced)
            if (!$inString && $parenthesesCount === 0 && substr($line, -1) === ';') {
                // Remove trailing semicolon and add to statements
                $statement = trim($currentStatement);
                if (!empty($statement)) {
                    // Validate statement before adding
                    if ($this->isValidSqlStatement($statement)) {
                        $statements[] = $statement;
                    } else {
                        \Log::warning("Skipping invalid SQL statement: " . substr($statement, 0, 100) . "...");
                    }
                }
                $currentStatement = '';
            }
        }
        
        // Add any remaining statement
        $statement = trim($currentStatement);
        if (!empty($statement)) {
            if ($this->isValidSqlStatement($statement)) {
                $statements[] = $statement;
            } else {
                \Log::warning("Skipping invalid SQL statement: " . substr($statement, 0, 100) . "...");
            }
        }
        
        return $statements;
    }
    
    /**
     * Validate if a statement is a valid SQL statement
     */
    private function isValidSqlStatement($statement)
    {
        $statement = trim($statement);
        
        // Must not be empty
        if (empty($statement)) {
            return false;
        }
        
        // Must start with a valid SQL keyword
        $validStarts = [
            'CREATE', 'DROP', 'ALTER', 'INSERT', 'UPDATE', 'DELETE', 
            'TRUNCATE', 'SET', 'BEGIN', 'COMMIT', 'ROLLBACK',
            'SELECT', 'SHOW', 'DESCRIBE', 'EXPLAIN'
        ];
        
        foreach ($validStarts as $keyword) {
            if (stripos($statement, $keyword) === 0) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Parse SQL content and organize statements by table
     */
    private function parseAndOrganizeSQL($content)
    {
        $statements = [];
        
        // Split by semicolon and clean up
        $rawStatements = array_filter(array_map('trim', explode(';', $content)));
        
        foreach ($rawStatements as $statement) {
            if (empty($statement)) continue;
            
            $statement = trim($statement);
            
            // Skip comments and SET statements
            if (preg_match('/^(--|#|\/\*|SET)/i', $statement)) {
                $statements['_other'][] = $statement;
                continue;
            }
            
            // Extract table name for CREATE TABLE
            if (preg_match('/CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?`?(\w+)`?/i', $statement, $matches)) {
                $tableName = $matches[1];
                $statements[$tableName]['create'][] = $statement;
            }
            // Extract table name for INSERT
            elseif (preg_match('/INSERT\s+INTO\s+`?(\w+)`?/i', $statement, $matches)) {
                $tableName = $matches[1];
                $statements[$tableName]['insert'][] = $statement;
            }
            // Extract table name for ALTER TABLE (foreign keys)
            elseif (preg_match('/ALTER\s+TABLE\s+(?:IF\s+EXISTS\s+)?`?(\w+)`?/i', $statement, $matches)) {
                $tableName = $matches[1];
                $statements[$tableName]['alter'][] = $statement;
            }
            // Other statements
            else {
                $statements['_other'][] = $statement;
            }
        }
        
        return $statements;
    }

    public function saveHakAkses(Request $request)
    {
        if (Auth::user()->role !== 'superadmin' && Auth::user()->role !== 'admin') {
            return back()->with('error', 'Unauthorized action!');
        }

        try {
            $access = $request->input('access', []);
            
            foreach ($access as $role => $menus) {
                foreach ($menus as $menuName => $canAccess) {
                    MenuAccess::updateAccess($role, $menuName, true);
                }
            }

            // Set all unchecked permissions to false
            $allMenus = MenuAccess::getAvailableMenus();
            $allRoles = MenuAccess::getAvailableRoles();

            foreach ($allRoles as $roleKey => $roleLabel) {
                foreach ($allMenus as $menuKey => $menuLabel) {
                    if (!isset($access[$roleKey][$menuKey])) {
                        MenuAccess::updateAccess($roleKey, $menuKey, false);
                    }
                }
            }

            $this->logActivity('update_menu_access', 'Menu access permissions updated');

            return back()->with('success', 'Hak akses berhasil disimpan!');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyimpan hak akses: ' . $e->getMessage());
        }
    }

    public function addMenu(Request $request)
    {
        if (Auth::user()->role !== 'superadmin' && Auth::user()->role !== 'admin') {
            return back()->with('error', 'Unauthorized action!');
        }

        $validator = Validator::make($request->all(), [
            'menu_name' => 'required|string|max:255|unique:custom_menus,menu_name',
            'menu_key' => 'required|string|max:100|unique:custom_menus,menu_key|regex:/^[a-zA-Z0-9_]+$/',
        ], [
            'menu_key.regex' => 'Kode menu hanya boleh mengandung huruf, angka, dan underscore.',
            'menu_key.unique' => 'Kode menu sudah digunakan.',
            'menu_name.unique' => 'Nama menu sudah digunakan.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            // Add custom menu
            $customMenu = CustomMenu::addMenu($request->menu_key, $request->menu_name);
            
            // Initialize permissions for all roles
            MenuAccess::initializeMenuPermissions($request->menu_key);

            // Log activity
            $this->logActivity('add_menu', "Custom menu added: {$request->menu_name} ({$request->menu_key})");

            return back()->with('success', 'Menu baru berhasil ditambahkan!');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menambah menu: ' . $e->getMessage());
        }
    }

    // Helper methods
    private function getSettings()
    {
        return config('app_settings');
    }

    private function saveSettings($settings)
    {
        try {
            // Update config file
            $configPath = config_path('app_settings.php');
            
            $configContent = "<?php\n\nreturn [\n";
            foreach ($settings as $key => $value) {
                if (is_bool($value)) {
                    $configContent .= "    '{$key}' => " . ($value ? 'true' : 'false') . ",\n";
                } elseif (is_string($value)) {
                    $configContent .= "    '{$key}' => '" . addslashes($value) . "',\n";
                } elseif (is_numeric($value)) {
                    $configContent .= "    '{$key}' => {$value},\n";
                }
            }
            $configContent .= "];\n";
            
            file_put_contents($configPath, $configContent);
            
            // Clear config cache
            app()->make('config')->set('app_settings', $settings);
            
            // Log activity
            $this->logActivity('save_settings', 'Settings saved to config file');
            
        } catch (\Exception $e) {
            \Log::error("Failed to save settings: " . $e->getMessage());
        }
    }

    private function logActivity($action, $description)
    {
        try {
            // Check if activity_logs table exists
            if (!Schema::hasTable('activity_logs')) {
                return;
            }
            
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'description' => $description,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            // Log error but don't fail the main operation
            \Log::warning("Could not log activity: " . $e->getMessage());
        }
    }
}
