<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasTranslations;
use App\Traits\WithExtensions;
use Spatie\Permission\Traits\HasRoles;

class Role extends Model
{
    use HasFactory;
    use HasTranslations;
    use WithExtensions;
    use HasRoles;

    public $translatable = ['description'];

    public $casts = [
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    public $attributes = [
        'guard_name' => 'web',
    ];

    /**
     * Get records
     *
     * @param int model_id
     * @param int $records_in_page
     * @param array $sort (attribute => 'asc'/'desc')
     * @param array $filters
     * @return mixed Collection
     *
     */
    public static function emtGet(
        int $model_id=0,
        int $records_in_page = 0,
        array $sort = [],
        array $filters = []
    ) {
        $oQuery = static::select('roles.*')
        ->selectRaw('count(mhr.model_id) as users_number')
        ->join('levels as l', 'l.id', 'roles.level_id')
        ->leftJoin('model_has_roles as mhr', function($join) {
            $join->on('roles.id', 'mhr.role_id')
                ->where('mhr.model_type', User::class)
            ;
        })
        ->when($model_id != 0, function($query) use ($model_id) {
            return $query->where('roles.id', $model_id);
        })
        ->where('l.level', '<=', auth()->user()->level->level);

        $oQuery = static::dlApplyFilters($oQuery, $filters);

        $oQuery->groupBy('roles.id');

        foreach ($sort as $key => $value) {
            $oQuery->orderBy($key, $value);
        }
        // $oQuery->dd();
        return static::getModelData($oQuery, $model_id, $records_in_page);
    }

    public static function dlApplyFilters(
        $oQuery,
        ?array $filters = []
    ) {

        $oQuery->when(isset($filters['level']) && $filters['level']>0, function($query) use ($filters) {
            return $query->where('l.level', '<=', $filters['level']);
        })
        ->when(isset($filters['min_level']) && !empty($filters['min_level']), function($query) use ($filters) {
            return $query->where('l.level', '>=', $filters['min_level']);
        })
        ->when(isset($filters['description']) && !empty($filters['description']), function($query) use ($filters) {
            $query->whereRaw('lower(roles.description->"$.'.app()->getLocale().'") COLLATE utf8mb4_unicode_ci like "%'.strtolower($filters['description']).'%"');
        });

        return $oQuery;
    }

    public function level() {
        return $this->hasOne(Level::class, 'id', 'level_id');
    }
    public function menus() {
        return $this->hasManyThrough(Permission::class, RoleHasPermission::class, 'role_id', 'id', 'id' , 'permission_id')
            ->join('menus', 'menus.id', 'permissions.model_id')
            ->where('permissions.model', Menu::class)
            ->with('menu');
    }
    public function submenus() {
        return $this->hasManyThrough(Permission::class, RoleHasPermission::class, 'role_id', 'id', 'id' , 'permission_id')
            ->join('menus', 'menus.id', 'permissions.model_id')
            ->where('permissions.model', Menu::class)
            ->whereColumn('menus.id', '<>', 'menus.pmenus_id')
            ->with('menu');
    }
    public function fsubmenus() {
        return $this->hasManyThrough(Permission::class, RoleHasPermission::class, 'role_id', 'id', 'id' , 'permission_id')
            ->join('menus', 'menus.id', 'permissions.model_id')
            ->where('role_has_permissions.favorite', 1)
            ->where('permissions.model', Menu::class)
            ->whereColumn('menus.id', '<>', 'menus.pmenus_id')
            ->with('menu');
    }
}

