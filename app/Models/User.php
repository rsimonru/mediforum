<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use App\Classes\Panel;
use App\Notifications\ResetPasswordMail;
use App\Traits\HasTranslations;
use App\Traits\WithExtensions;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Permission\PermissionRegistrar;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;
    use WithExtensions;
    use HasRoles;
    use HasTranslations;

    public $translatable = ['level_name'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'created_at' => 'datetime',
        'last_login' => 'datetime',
        'filters' => 'array',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get users
     *
     * @param int $iModels_id
     * @param int $iRecordsInPage
     * @param array $aSort (attribute => 'asc'/'desc')
     * @param array $aFilters
     * @return mixed Collection
     *
     */
    public static function emtGet(
        int $iModels_id=0,
        int $iRecordsInPage = 0,
        array $aSort = [],
        array $aFilters = [],
        array $aWith = []
    ) {

        $oQuery = static::select('users.*', 'l.name as level_name', 'l.level as level_number')
        ->join('levels as l', 'l.id', 'users.level_id')
        ->when($iModels_id>0, function($query) use ($iModels_id) {
            return $query->where('users.id', $iModels_id);
        })
        ;

        $oQuery = static::dlApplyFilters($oQuery, $aFilters);

        foreach ($aSort as $key => $value) {
            $oQuery->orderBy($key, $value);
        }

        // $oQuery->dd();
        return static::getModelData($oQuery, $iModels_id, $iRecordsInPage, $aWith);
    }

    /**
     * Apply filters.
     *
     * @param $oQuery
     * @param array $aFilters
     * @return mixed Query
     *
     */
    public static function dlApplyFilters(
        $oQuery,
        ?array $aFilters = []
    ) {

        $oQuery
        ->when(isset($aFilters['active']) && ($aFilters['active'] == 1 || $aFilters['active'] == 0), function($query) use ($aFilters) {
            return $query->where('users.active', $aFilters['active']);
        })
        ->when(isset($aFilters['level']) && !empty($aFilters['level']), function($query) use ($aFilters) {
            return $query->where('l.level', '<=', $aFilters['level']);
        })
        ->when(isset($aFilters['under_level']) && !empty($aFilters['under_level']), function($query) use ($aFilters) {
            return $query->where('l.level', '<', $aFilters['under_level']);
        })
        ->when(isset($aFilters['min_level']) && !empty($aFilters['min_level']), function($query) use ($aFilters) {
            return $query->where('l.level', '>=', $aFilters['min_level']);
        })
        ->when(isset($aFilters['max_level']) && !empty($aFilters['max_level']), function($query) use ($aFilters) {
            return $query->where('l.level', '<=', $aFilters['max_level']);
        })
        ->when(isset($aFilters['level_id']) && !empty($aFilters['level_id']), function($query) use ($aFilters) {
            return $query->where('users.level_id',$aFilters['level_id']);
        })
        ->when(isset($aFilters['commission_on_invoices']) && $aFilters['commission_on_invoices'] !== null, function($query) use ($aFilters) {
            return $query->where('users.commission_on_invoices',$aFilters['commission_on_invoices']);
        })
        ->when(isset($aFilters['levels']) && !empty($aFilters['levels']), function($query) use ($aFilters) {
            return $query->whereIn('users.level_id',$aFilters['levels']);
        })
        ->when(isset($aFilters['user']) && !empty($aFilters['user']), function($query) use ($aFilters) {
            return $query->where(function ($query) use ($aFilters) {
                $query->where('users.email', 'like', '%'.$aFilters['user'].'%')
                ->orWhere('users.name', 'like', '%'.$aFilters['user'].'%');
            });
        });

        return $oQuery;
    }

    /**
     * Get user filters.
     *
     * @return mixed aFilters array()
     *
     */
    public static function getFilters($key = '')
    {
        $oUser = User::find(auth()->user()->id);
        $aUFilters = $oUser->filters;
        $templates = config('filters');
        $flist = [
            'FilterOn' => 0,
            //'ModalName' => 'modal_Filter',
            'aValues' => [],
        ];
        $filters = [];
        $filters_defaults = [];

        if (!empty($key)) { // Si la clave del filtro no está vacía
            if (!isset($aUFilters[$key]) || empty($aUFilters[$key])) { // Si el usuario no tiene filtros para esa clave
                if (isset($templates[$key][0])) { // Si existe plantilla para esa clave
                    $aUFilters[$key] = $templates[$key][0];
                    $oUser->filters = $aUFilters;
                    $oUser->save();
                } else {
                    return array(); // No hay plantilla para esa clave
                }
            }

            $filters = $aUFilters;
            foreach ($templates[$key][1] as $key1 => $value) {
                $aValues = [];
                $label = '';
                if ($aUFilters[$key][$key1]) {
                    switch ($value[0]) {
                        case 'text':
                            $aValues = [$aUFilters[$key][$key1]];
                            $label = $value[2];
                            break;
                        case 'array':
                            $aValuesF = (is_array($aUFilters[$key][$key1])) ? $aUFilters[$key][$key1] : explode(',', $aUFilters[$key][$key1]);
                            if (is_array($value[1])) {
                                $aValues = array_intersect_key($value[1], array_combine(array_values($aValuesF), array_values($aValuesF)));
                            } else {
                                $aTable = explode(":", $value[1]);
                                $vcModel = $aTable[0];
                                $vcAttrib = $aTable[1];
                                if ($vcModel == 'Select') {
                                    $aTmpValues = Select::emtGet($vcAttrib);
                                    $aValues = [];
                                    foreach ($aTmpValues as $key2 => $value2) {
                                        $aValues[$value2['value']] = $value2['option'];
                                    }
                                    $aValues = array_intersect_key($aValues, array_combine(array_values($aValuesF), array_values($aValuesF)));
                                } else {
                                    $vcModel = "App\\Models\\" . $vcModel;
                                    $aTmpValues = $vcModel::selectRaw('id,`' . $vcAttrib . '` `value`')->get()->toArray();
                                    $aValues = [];
                                    foreach ($aTmpValues as $key2 => $value2) {
                                        $aValues[$value2['id']] = $value2['value'];
                                    }
                                    $aValues = array_intersect_key($aValues, array_combine(array_values($aValuesF), array_values($aValuesF)));
                                }
                            }
                            $label = $value[2];
                            break;
                        case 'date':
                            $date_from = new Carbon($aUFilters[$key][$key1][1]);
                            $date_to = new Carbon($aUFilters[$key][$key1][2]);
                            $label = config('constants.date_type.' . $aUFilters[$key][$key1][0]);
                            $aValues = [$label . ' de ' . $date_from->format('d-m-Y') . ' a ' . $date_to->format('d-m-Y')];
                            break;
                    }
                    if (!empty($aValues)) {
                        $flist['FilterOn'] = 1;
                    }
                    $flist['aValues'][$key1] = array(
                        'aValues' => $aValues,
                        'label' => $label
                    );
                }
            }
            // Valor por defecto para los filtros
            if (isset($templates[$key][2])) {
                foreach ($templates[$key][2] as $key1 => $value) {
                    if (isset($templates[$key][1][$key1])) {
                        if ($templates[$key][1][$key1][0] == 'date') {
                            $filters_defaults[$key][$key1]['aValues'] = $value;

                            $date_from = new Carbon($value[1]);
                            $date_to = new Carbon($value[2]);
                            $label = config('constants.date_type.' . $value[0]);
                            $filters_defaults[$key][$key1]['label'] = [$label . ' de ' . $date_from->format('d-m-Y') . ' a ' . $date_to->format('d-m-Y')];
                        }
                    }
                }
            }

            $result = [
                'flist' => $flist,
                'ufilters' => $aUFilters[$key],
                'filters' => $filters,
                'filters_defaults' => $filters_defaults,
            ];
            return $result;
        } else {
            return []; // Se ha pasado una clave de filtro vacía
        }
    }
    /**
     * Save user filters.
     *
     * @return mixed aResult(iResult, vcMessage)
     *
     */
    public static function saveFilters($key, $filters)
    {
        $oUser = User::find(auth()->user()->id);
        $aUFilters = $oUser->filters;
        $templates = config('filters');
        $aClean = array();

        if (!empty($filters) && !empty($key)) {
            foreach ($filters as $key1 => $value) {
                if ($key1 != '_token' && $key1 != 'page' && $key1 != 'signature') {
                    //$key = substr($key,strpos($key,'_')+1);
                    $aClean[$key1] = $value;
                }
            }
            $aDif = array_diff_key($templates[$key][0], $aClean);
            $aMerge = array_merge($aClean, $aDif);
            $aUFilters[$key] = $aMerge;
            $oUser->filters = $aUFilters;
            $oUser->save();
            return ['iResult' => $oUser->id];
        } else {
            return ['iResult' => -1, 'vcMessage' => 'Clave o valores de filtro vacíos'];
        }
    }
    /**
     * Reset user filters.
     *
     * @param int $iUsers_id
     * @param array $aAttributes array (attribute => value)
     * @return mixed aResult(iResult, vcMessage)
     *
     */
    public static function resetFilters($ids = [], $prefix = '')
    {
        $aResult = ['iResult' => 0, 'vcMessage' => ''];
        if (empty($prefix)) {
            User::where('id', '>', 0)
                ->when(!empty($ids), function ($query) use ($ids) {
                    return $query->whereIn('id', $ids);
                })
                ->update(['filters' => null]);
        } else {
            if (empty($ids)) {
                $ids = User::all()->keyBy('id')->keys()->all();
            }
            foreach ($ids as $id) {
                $user = User::find($id);
                $filters = $user->filters;
                if (!empty($filters)) {
                    $filters = array_filter($filters, function ($key) use ($prefix) {
                        return !str_starts_with($key, $prefix);
                    }, ARRAY_FILTER_USE_KEY);
                    User::where('id', $id)->update(['filters' => $filters]);
                }
            }
        }
        return $aResult;
    }
    public function roles() {
        return $this->belongsToMany(Role::class, ModelHasRole::class, 'model_id', 'role_id')
            ->where('model_has_roles.model_type', User::class);
    }
    public function level() {
        return $this->hasOne(Level::class, 'id', 'level_id');
    }
    public function menus() {
        return $this->hasManyThrough(Permission::class, ModelHasPermission::class, 'model_id', 'id', 'id' , 'permission_id')
            ->join('menus', 'menus.id', 'permissions.model_id')
            ->where('model_has_permissions.model_type', User::class)
            ->where('permissions.model', Menu::class)
            ->with('menu');
    }
    public function submenus() {
        return $this->hasManyThrough(Permission::class, ModelHasPermission::class, 'model_id', 'id', 'id' , 'permission_id')
            ->join('menus', 'menus.id', 'permissions.model_id')
            ->where('model_has_permissions.model_type', User::class)
            ->where('permissions.model', Menu::class)
            ->whereColumn('menus.id', '<>', 'menus.pmenus_id')
            ->with('menu');
    }
    public function fsubmenus() {
        return $this->hasManyThrough(Permission::class, ModelHasPermission::class, 'model_id', 'id', 'id' , 'permission_id')
            ->join('menus', 'menus.id', 'permissions.model_id')
            ->where('model_has_permissions.model_type', User::class)
            ->where('model_has_permissions.favorite', 1)
            ->where('permissions.model', Menu::class)
            ->whereColumn('menus.id', '<>', 'menus.pmenus_id')
            ->with('menu');
    }

    /**
	 * Overload model save.
	 */
    public function save (array $options = array(), $do_log = true)
    {

        parent::save($options); // Calls Default Save
    }

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordMail($token));
    }

    /**
     * A model may have multiple direct permissions.
     */
    public function permissions(): BelongsToMany
    {
        $relation = $this->morphToMany(
            config('permission.models.permission'),
            'model',
            config('permission.table_names.model_has_permissions'),
            config('permission.column_names.model_morph_key'),
            PermissionRegistrar::$pivotPermission
        )->withPivot('favorite');

        if (! PermissionRegistrar::$teams) {
            return $relation;
        }

        return $relation->wherePivot(PermissionRegistrar::$teamsKey, getPermissionsTeamId());
    }

}
