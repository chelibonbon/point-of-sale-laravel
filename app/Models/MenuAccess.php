<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuAccess extends Model
{
    protected $fillable = [
        'role_name',
        'menu_name',
        'has_access',
    ];

    protected $casts = [
        'has_access' => 'boolean',
    ];

    /**
     * Get access permissions for a specific role
     */
    public static function getAccessByRole($role)
    {
        return self::where('role_name', $role)
            ->pluck('has_access', 'menu_name')
            ->toArray();
    }

    /**
     * Check if a role has access to a specific menu
     */
    public static function hasAccess($role, $menuName)
    {
        return self::where('role_name', $role)
            ->where('menu_name', $menuName)
            ->where('has_access', true)
            ->exists();
    }

    /**
     * Update or create access permission
     */
    public static function updateAccess($role, $menuName, $canAccess)
    {
        return self::updateOrCreate(
            ['role_name' => $role, 'menu_name' => $menuName],
            ['has_access' => $canAccess]
        );
    }

    /**
     * Get all available menus (default + custom)
     */
    public static function getAvailableMenus()
    {
        // Default menus
        $defaultMenus = [
            'dashboard' => 'Dashboard',
            'pos' => 'POS (Kasir)',
            'gudang_lihat' => 'Gudang (Lihat Produk)',
            'gudang_kelola' => 'Gudang (Kelola: Tambah/Edit)',
            'kategori' => 'Kategori',
            'metode_pembayaran' => 'Metode Pembayaran',
            'stok_masuk' => 'Stok Masuk (Inventory)',
            'riwayat_transaksi' => 'Riwayat Trans',
            'laporan_penjualan' => 'Laporan Penjualan',
            'laporan_stok' => 'Laporan Stok',
            'laporan_keuangan' => 'Laporan Keuangan',
            'pengaturan' => 'Pengaturan',
            'backup_restore' => 'Backup & Restore',
            'log_activity' => 'Log Activity',
            'manajemen_user' => 'Manajemen User',
            'manajemen_hak_akses' => 'Manajemen Hak Akses',
        ];

        // Get custom menus
        $customMenus = CustomMenu::getActiveMenus();

        // Merge default and custom menus
        return array_merge($defaultMenus, $customMenus);
    }

    /**
     * Get all available roles
     */
    public static function getAvailableRoles()
    {
        return [
            'admin' => 'Admin',
            'leader_kasir' => 'Leader Kasir',
            'kasir' => 'Kasir',
            'manajer' => 'Manajer',
        ];
    }

    /**
     * Get custom menus only
     */
    public static function getCustomMenus()
    {
        return CustomMenu::getActiveMenus();
    }

    /**
     * Check if menu is custom
     */
    public static function isCustomMenu($menuKey)
    {
        return CustomMenu::isCustomMenu($menuKey);
    }

    /**
     * Initialize permissions for new menu across all roles
     */
    public static function initializeMenuPermissions($menuKey)
    {
        $roles = self::getAvailableRoles();
        
        foreach ($roles as $roleKey => $roleLabel) {
            self::updateOrCreate(
                ['role_name' => $roleKey, 'menu_name' => $menuKey],
                ['has_access' => false]
            );
        }
    }
}
