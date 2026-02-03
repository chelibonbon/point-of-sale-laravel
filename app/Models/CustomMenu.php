<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class CustomMenu extends Model
{
    protected $fillable = [
        'menu_key',
        'menu_name',
        'description',
        'icon',
        'route',
        'url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get all active custom menus
     */
    public static function getActiveMenus()
    {
        // Check if table exists
        if (!Schema::hasTable('custom_menus')) {
            return [];
        }
        
        try {
            return self::where('is_active', true)
                ->orderBy('menu_name')
                ->pluck('menu_name', 'menu_key')
                ->toArray();
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Check if a menu is custom
     */
    public static function isCustomMenu($menuKey)
    {
        // Check if table exists
        if (!Schema::hasTable('custom_menus')) {
            return false;
        }
        
        try {
            return self::where('menu_key', $menuKey)
                ->where('is_active', true)
                ->exists();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Add new custom menu
     */
    public static function addMenu($menuKey, $menuName, $description = null)
    {
        // Check if table exists
        if (!Schema::hasTable('custom_menus')) {
            return null;
        }
        
        try {
            return self::updateOrCreate(
                ['menu_key' => $menuKey],
                [
                    'menu_name' => $menuName,
                    'description' => $description,
                    'is_active' => true,
                ]
            );
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Deactivate a menu
     */
    public static function deactivateMenu($menuKey)
    {
        // Check if table exists
        if (!Schema::hasTable('custom_menus')) {
            return false;
        }
        
        try {
            return self::where('menu_key', $menuKey)
                ->update(['is_active' => false]);
        } catch (\Exception $e) {
            return false;
        }
    }
}
