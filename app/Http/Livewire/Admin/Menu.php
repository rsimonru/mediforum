<?php

namespace App\Http\Livewire\Admin;

use App\Models\User;
use App\Models\Role;
use Livewire\Component;
use App\Traits\WithSorting;
use Livewire\WithPagination;
use App\Models\Menu as MenuModel;
use App\Models\ModelHasPermission;
use App\Models\RoleHasPermission;
use Spatie\Permission\Models\Role as SpatieRole;

class Menu extends Component
{
    use WithPagination;
    use WithSorting;

    public $session_user;
    public $menus_id;
    public $menu;
    public $menu_groups;
    public $menu_users;
    public $fmenu_groups;
    public $fmenu_users;
    public $active_tab;

    protected function rules()
    {
        return [
            'menu.description' => 'required|min:4',
        ];
    }

    public function mount($id=0)
    {
        $this->menus_id = $id;
        $this->session_user = User::emtGet(auth()->user()->id,20,[],[]);
        $this->active_tab = 'users';
    }

    public function saveMenu()
    {
        $this->validate();
        $this->menu->save();

        if (empty($this->menus_id)) {
            return redirect()->to(emt_signedRoute('admin.menus.id', ['id' => $this->menu->id]));
        }
        $this->dispatchBrowserEvent('notify', ['content' => __('generic.data_saved_success'), 'type' => 'success']);
    }

    public function updated($name, $value)
    {
        if (strncmp($name,'menu_users', 10)==0) {
            $aValues = explode('.',$name);
            $user = User::emtGet($aValues[1]);
            if ($value === false) {
                $user->revokePermissionTo($this->menu->permission->id);
            } else {
                $user->givePermissionTo($this->menu->permission->id);
            }
        }
        if (strncmp($name,'fmenu_users', 11)==0) {
            $aValues = explode('.', $name);
            $user = User::emtGet($aValues[1]);
            $umenu = ModelHasPermission::where('permission_id', $this->menu->permission->id)->where('model_type', User::class)->where('model_id', $user->id)->get()->first();
            // dd($umenu);
            if ($value === false) {
                $umenu->favorite=0;
                ModelHasPermission::where('permission_id', $this->menu->permission->id)->where('model_type', User::class)->where('model_id', $user->id)->update(['favorite' => false]);
            } else {
                if (!$umenu) {
                    $user->givePermissionTo($this->menu->permission->id);
                }
                ModelHasPermission::where('permission_id', $this->menu->permission->id)->where('model_type', User::class)->where('model_id', $user->id)->update(['favorite' => true]);
            }
        }
        if (strncmp($name,'menu_groups', 11)==0) {
            $aValues = explode('.',$name);
            $role = SpatieRole::find($aValues[1]);
            if ($value === false) {
                $role->revokePermissionTo($this->menu->permission->id);
            } else {
                $role->givePermissionTo($this->menu->permission->id);
            }
        }
        if (strncmp($name,'fmenu_groups', 12)==0) {
            $aValues = explode('.',$name);
            $role = SpatieRole::find($aValues[1]);
            $umenu = RoleHasPermission::where('permission_id', $this->menu->permission->id)->where('role_id', $aValues[1])->get()->first();
            if ($value === false) {
                $umenu->favorite=0;
                RoleHasPermission::where('permission_id',$this->menu->permission->id)->where('role_id', $aValues[1])->update(['favorite' => false]);
            } else {
                if (!$umenu) {
                    $role->givePermissionTo($this->menu->permission->id);
                }
                RoleHasPermission::where('permission_id',$this->menu->permission->id)->where('role_id', $aValues[1])->update(['favorite' => true]);
            }
        }
    }

    public function render()
    {
        if ($this->menus_id) {
            $this->menu = MenuModel::emtGet($this->menus_id);

            $this->menu_users = MenuModel::getUsers([$this->menus_id])->first();
            $this->menu_groups = MenuModel::getGroups([$this->menus_id])->first();
            $this->menu_users = ($this->menu_users) ? $this->menu_users->keyBy('id')->toArray() : [];
            $this->menu_groups = ($this->menu_groups) ? $this->menu_groups->keyBy('id')->toArray() : [];

            $this->fmenu_users = MenuModel::getUsers([$this->menus_id], true)->first();
            $this->fmenu_groups = MenuModel::getGroups([$this->menus_id], true)->first();
            $this->fmenu_users = ($this->fmenu_users) ? $this->fmenu_users->keyBy('id')->toArray() : [];
            $this->fmenu_groups = ($this->fmenu_groups) ? $this->fmenu_groups->keyBy('id')->toArray() : [];
            // dd($this->menu_users, $this->menu_fusers);
        } else {
            $this->menu = new MenuModel();
        }
        $level = $this->menu->level;
        $session_level = auth()->user()->level->level;
        $users = User::emtGet(0,0,['name' => 'asc'], [
            'min_level' => $level,
            'max_level' => $session_level,
        ]);
        $groups = Role::emtGet(0,0,['description' => 'asc'], [
            'min_level' => $level,
            'max_level' => $session_level,
        ]);

        return view('livewire.admin.menu', [
            'groups' => $groups,
            'users' => $users,
        ]);
    }
}
