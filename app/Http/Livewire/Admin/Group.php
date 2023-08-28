<?php

namespace App\Http\Livewire\Admin;

use App\Models\User;
use App\Models\Role;
use App\Models\Menu;
use App\Models\Level;
use App\Models\ModelHasRole;
use Livewire\Component;
use App\Traits\WithSorting;
use Livewire\WithPagination;
use App\Models\Permission;
use App\Models\RoleHasPermission;
use App\Models\RolesSchedule;
use Spatie\Permission\Models\Role as SpatieRole;

class Group extends Component
{
    use WithPagination;
    use WithSorting;

    public $session_user;
    public $group;
    public $groups_id;
    public $group_level_id;
    public $group_users;
    public $group_menus;
    public $group_fmenus;
    public $group_permissions;
    public $group_schedules;
    public $confirmed;
    public $downgrade_level;
    public $upgrade_level;
    public $active_tab;

    protected function rules()
    {
        return [
            'group.description' => 'required|min:4',
            'group_level_id' => 'required|min:1',
        ];
    }
    public function mount($id=-1)
    {
        $this->groups_id = $id;
        $this->session_user = User::emtGet(auth()->user()->id, 20, [], []);
        $this->confirmed = true;
        $this->downgrade_level = 0;
        $this->upgrade_level = 0;
        $this->active_tab = 'users';
        if ($this->groups_id > 0) {
            $this->group = Role::emtGet($this->groups_id, 20, [], []);
            $this->group_level_id = $this->group->level->id;
        } else {
            $this->group = new Role();
            $this->group_level_id = 0;
        }
    }
    public function confirmSave($state)
    {
        $this->confirmed = $state;
        if ( $this->downgrade_level > 0) {
            $this->dispatchBrowserEvent('downgrademodal', ['open' => false]);
        }
        if ( $this->upgrade_level > 0) {
            $this->dispatchBrowserEvent('upgrademodal', ['open' => false]);
        }
        if ($state==true) {
            $this->saveGroup();
        } else {
            $this->refreshGroup();
        }
        $this->confirmed = true;
        $this->downgrade_level = 0;
        $this->upgrade_level = 0;
    }
    public function confirmDelete($state)
    {
        if ($state==true) {
            ModelHasRole::where('role_id', $this->group->id)->delete();
            RoleHasPermission::where('role_id', $this->group->id)->delete();
            $this->group->delete();
            return redirect()->to(emt_signedRoute('admin.groups'));
        } else {
            $this->dispatchBrowserEvent('deletemodal', ['open' => false]);
        }
    }
    public function refreshGroup()
    {
        $this->group = Role::emtGet($this->groups_id,0,[],[]);
        $this->group_level_id = $this->group->level->id;
    }
    public function saveGroup()
    {
        if ($this->confirmed) {
            $this->validate();

            $this->group->name = $this->group->description;
            $this->group->level_id = $this->group_level_id;
            $this->group->save();
            if ($this->upgrade_level) {
                $users_ids = User::emtGet(0, 0, [], ['under_level' => $this->upgrade_level])->keys()->all();
                ModelHasRole::where('role_id', $this->group->id)->where('model_type', User::class)->whereIn('model_id', $users_ids)->delete();
            }
            if ($this->downgrade_level) {
                $permissions_ids = Permission::where('level', '>', $this->downgrade_level)->get()->keyBy('id')->keys()->all();
                RoleHasPermission::whereIn('permission_id', $permissions_ids)->where('role_id', $this->group->id)->delete();
            }
            if ($this->groups_id < 0) {
                return redirect()->to(emt_signedRoute('admin.groups.id', ['id' => $this->group->id]));
            }
            $this->refreshGroup();
            $this->dispatchBrowserEvent('notify', ['content' => __('generic.data_saved_success'), 'type' => 'success']);
        }
    }
    public function updating($name, $value)
    {
        if (strcmp($name,'group_level_id')==0) {
            $initial_level = ($this->group_level_id) ? Level::find($this->group_level_id)->level : 0;
            if ($value>0) {
                $new_level = Level::find($value)->level??0;
                $this->group_level_id=$value;
                if ($new_level<$initial_level) {
                    $this->confirmed = false;
                    $this->downgrade_level = $new_level;
                    $this->dispatchBrowserEvent('downgrademodal', ['open' => true]);
                }
                if ($new_level>$initial_level) {
                    $this->confirmed = false;
                    $this->upgrade_level = $new_level;
                    $this->dispatchBrowserEvent('upgrademodal', ['open' => true]);
                }
            }
        }
    }
    public function updated($name, $value)
    {
        if (strncmp($name,'group_users',11)==0) {
            $aValues = explode('.',$name);
            $user = User::find($aValues[1]);
            if ($value === false) {
                $user->removeRole($this->groups_id);
            } else {
                $user->assignRole($this->groups_id);
            }
            $this->refreshGroup();
        }
        if (strncmp($name,'group_menus', 11)==0) {
            $aValues = explode('.',$name);
            $role = SpatieRole::find($this->groups_id);
            if ($value === false) {
                $role->revokePermissionTo($aValues[1]);
            } else {
                $role->givePermissionTo($aValues[1]);
            }
            $this->refreshGroup();
        }
        if (strncmp($name,'group_fmenus', 12)==0) {
            $aValues = explode('.',$name);
            $role = SpatieRole::find($this->groups_id);
            $umenu = RoleHasPermission::where('permission_id',$aValues[1])->where('role_id', $this->groups_id)->get()->first();
            if ($value === false) {
                $umenu->favorite=0;
                RoleHasPermission::where('permission_id',$aValues[1])->where('role_id', $this->groups_id)->update(['favorite' => false]);
            } else {
                if (!$umenu) {
                    $role->givePermissionTo($aValues[1]);
                }
                RoleHasPermission::where('permission_id',$aValues[1])->where('role_id', $this->groups_id)->update(['favorite' => true]);
            }
            $this->refreshGroup();
        }
        if (strncmp($name,'group_permissions',17)==0) {
            $aValues = explode('.',$name);
            $role = SpatieRole::find($this->groups_id);
            if ($value === false) {
                $role->revokePermissionTo($aValues[1]);
            } else {
                $role->givePermissionTo($aValues[1]);
            }
            $this->refreshGroup();
        }
    }
    public function render()
    {
        $level = $this->group->level->level ?? auth()->user()->level->level;
        $users = User::emtGet(0,0,['name' => 'asc'], [
            'min_level' => $level
        ]);
        $menus = Menu::emtGetUser(0,0,0,$level);
        $permissions = Permission::whereNull('model')->where('level', '<=', $level)->orderBy('description->'.app()->getLocale(), 'asc')->get();

        $role = SpatieRole::find($this->groups_id);
        $this->group_users = ($role) ? $role->users->keyBy('id')->toArray() : [];
        $this->group_menus = $this->group->submenus->keyBy('id')->toArray();
        $this->group_fmenus = $this->group->fsubmenus->keyBy('id')->toArray();
        $this->group_permissions = ($this->groups_id > 0) ? $role->permissions->whereNull('model')->keyBy('id')->toArray() : [];

        return view('livewire.admin.group', [
            'users' => $users,
            'menus' => $menus,
            'permissions' => $permissions,
        ]);
    }
}
