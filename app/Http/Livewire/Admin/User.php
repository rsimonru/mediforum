<?php

namespace App\Http\Livewire\Admin;

use App\Models\Level;
use App\Models\Menu;
use App\Models\ModelHasPermission;
use App\Models\ModelHasRole;
use App\Models\User as UserModel;
use Livewire\Component;
use App\Traits\WithSorting;
use Illuminate\Support\Facades\Hash;
use Livewire\WithPagination;
use App\Models\Permission;
use App\Models\Role;

class User extends Component
{
    use WithPagination;
    use WithSorting;

    public $session_user;
    public $users_id;
    public $user_level_id;
    public $user;
    public $user_groups;
    public $user_menus;
    public $user_fmenus;
    public $user_permissions;
    public $user_schedules;
    public $shows_permissions;
    public $installations_permissions;
    public $confirmed;
    public $downgrade_level;
    public $active_tab;

    protected function rules()
    {
        return [
            'user.name' => 'required|min:4',
            'user_level_id' => 'required',
            'user.email' => 'required|unique:users,email,'.$this->users_id.'|email:rfc,dns',
            'user.active' => 'required|boolean',
            'user.commission_on_invoices' => 'required|boolean',
            'user_permissions' => 'array'
        ];
    }
    public function mount($id=0)
    {
        $this->users_id = $id;
        $this->session_user = UserModel::emtGet(auth()->user()->id,20,[],[]);
        $this->confirmed = true;
        $this->downgrade_level = 0;
        $this->active_tab = 'groups';
        if ($this->users_id) {
            $this->user = UserModel::emtGet($this->users_id,0,[],[]);
            $this->user_level_id = $this->user->level_id;
        } else {
            $this->user = new UserModel();
            $this->user->active = true;
            $this->user->commission_on_invoices = false;
            $this->user_level_id = null;
        }
    }
    public function confirmSave($state)
    {
        $this->confirmed = $state;
        $this->dispatchBrowserEvent('downgrademodal', ['open' => false]);
        if ($state==true) {
            $this->user_level_id = $this->user->level->id;
            $this->saveUser();
        } else {
            $this->user_level_id = $this->user->level->id;
        }
        $this->confirmed = true;
        $this->downgrade_level = 0;
    }
    public function refreshUser()
    {
        $this->user = UserModel::emtGet($this->users_id,0,[],[]);
        $this->user_level_id = $this->user->level_id;
    }
    public function saveUser()
    {
        if ($this->confirmed) {
            $this->validate();

            if (empty($this->users_id)){
                $this->user->level_id=$this->user_level_id;
                $this->user->company_id=1;
                $this->user->password = Hash::make(time());
            }
            $this->user->save();
            if ($this->downgrade_level) {
                $roles_ids = Role::select('roles.*')
                    ->join('levels as l', 'l.id', 'roles.level_id')
                    ->where('l.level', '>', $this->downgrade_level)
                    ->get()->keyBy('id')->keys()->all();
                ModelHasRole::whereIn('role_id', $roles_ids)->where('model_type', UserModel::class)->where('model_id', $this->user->id)->delete();

                $permissions_ids = Permission::where('level', '>', $this->downgrade_level)->get()->keyBy('id')->keys()->all();
                ModelHasPermission::whereIn('permission_id', $permissions_ids)->where('model_type', UserModel::class)->where('model_id', $this->user->id)->delete();
            }
            if (empty($this->users_id)) {
                return redirect()->to(emt_signedRoute('admin.users.id', ['id' => $this->user->id]));
            }
            $this->refreshUser();
            $this->dispatchBrowserEvent('notify', ['content' => __('generic.data_saved_success'), 'type' => 'success']);
        }
    }
    public function updating($name, $value)
    {
        if (strcmp($name,'user_level_id')==0) {

            $initial_level = ($this->user_level_id) ? Level::find($this->user_level_id)->level : 0;
            $new_level = Level::find($value)->level??0;

            $this->user_level_id=$value;
            if ($new_level<$initial_level) {
                $this->confirmed = false;
                $this->downgrade_level = $new_level;
                $this->dispatchBrowserEvent('downgrademodal', ['open' => true]);
            }
        }
    }
    public function updated($name, $value)
    {
        if (strncmp($name,'user_groups',11)==0) {
            $aValues = explode('.',$name);
            if ($value === false) {
                $this->user->removeRole($aValues[1]);
            } else {
                $this->user->assignRole($aValues[1]);
            }
            $this->refreshUser();
        }
        if (strncmp($name,'user_menus',10)==0) {
            $aValues = explode('.',$name);
            if ($value === false) {
                $this->user->revokePermissionTo($aValues[1]);
            } else {
                $this->user->givePermissionTo($aValues[1]);
            }
            $this->refreshUser();
        }
        if (strncmp($name,'user_fmenus',11)==0) {
            $aValues = explode('.',$name);
            $umenu = ModelHasPermission::where('permission_id',$aValues[1])->where('model_type', UserModel::class)->where('model_id',$this->users_id)->get()->first();
            if ($value === false) {
                $umenu->favorite=0;
                ModelHasPermission::where('permission_id',$aValues[1])->where('model_type', UserModel::class)->where('model_id',$this->users_id)->update(['favorite' => false]);
            } else {
                if (!$umenu) {
                    $this->user->givePermissionTo($aValues[1]);
                }
                ModelHasPermission::where('permission_id',$aValues[1])->where('model_type', UserModel::class)->where('model_id',$this->users_id)->update(['favorite' => true]);
            }
            $this->refreshUser();
        }
        if (strncmp($name,'user_permissions', 16) == 0) {
            $aValues = explode('.',$name);
            if ($value === false) {
                $this->user->revokePermissionTo($aValues[1]);
            } else {
                $this->user->givePermissionTo($aValues[1]);
            }
            $this->refreshUser();
        }
    }
    public function render()
    {
        $level = $this->user->level->level ?? auth()->user()->level->level;
        $roles = Role::emtGet(0, -1, ['description->'.app()->getLocale() => 'asc'], [
            'level' => $level
        ]);

        $menus = Menu::emtGetUser(0, -1, $level);
        $permissions = Permission::whereNull('model')->where('level', '<=', $level)->orderBy('description->'.app()->getLocale(), 'asc')->get();

        $this->user_groups = $this->user->roles->keyBy('id')->toArray();
        $this->user_menus = $this->user->menus->keyBy('id')->toArray();
        $this->user_fmenus = $this->user->fsubmenus->keyBy('id')->toArray();
        $this->user_permissions = $this->user->permissions->whereNull('model')->keyBy('id')->toArray();


        // dd($menus, $this->user_menus);

        return view('livewire.admin.user', [
            'roles' => $roles,
            'menus' => $menus,
            'permissions' => $permissions,
        ]);
    }
}
