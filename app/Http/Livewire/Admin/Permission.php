<?php

namespace App\Http\Livewire\Admin;

use App\Models\User;
use App\Models\Role;
use Livewire\Component;
use App\Traits\WithSorting;
use Livewire\WithPagination;
use App\Models\Permission as PermissionModel;
use Spatie\Permission\Models\Role as SpatieRole;

class Permission extends Component
{
    use WithPagination;
    use WithSorting;

    public $session_user;
    public $permissions_id;
    public $permission;
    public $permission_groups;
    public $permission_users;
    public $active_tab;

    protected function rules()
    {
        return [
            'permission.name' => 'required|min:4',
            'permission.description' => 'required|min:4',
            'permission.level' => 'required|integer',
        ];
    }

    public function mount($id=0)
    {
        $this->permissions_id = $id;
        $this->session_user = User::emtGet(auth()->user()->id,20,[],[]);
        $this->active_tab = 'users';
    }

    public function savePermission()
    {
        $this->validate();
        $this->permission->guard_name='web';
        $this->permission->save();

        if (empty($this->permissions_id)) {
            return redirect()->to(emt_signedRoute('admin.permissions.id', ['id' => $this->permission->id]));
        }
        $this->dispatchBrowserEvent('notify', ['content' => __('generic.data_saved_success'), 'type' => 'success']);
    }

    public function updated($name, $value)
    {
        if (strncmp($name,'permission_users',16)==0) {
            $aValues = explode('.',$name);
            $user = User::find($aValues[1]);
            if ($value === false) {
                $user->revokePermissionTo($this->permissions_id);
            } else {
                $user->givePermissionTo($this->permissions_id);
            }
        }
        if (strncmp($name,'permission_groups',17)==0) {
            $aValues = explode('.',$name);
            $role = SpatieRole::find($aValues[1]);
            if ($value === false) {
                $role->revokePermissionTo($this->permissions_id);
            } else {
                $role->givePermissionTo($this->permissions_id);
            }
        }
    }

    public function render()
    {
        if ($this->permissions_id) {
            $this->permission = PermissionModel::find($this->permissions_id);
            $this->permission_users = $this->permission->users->keyBy('id')->toArray();
            $this->permission_groups = $this->permission->groups->keyBy('id')->toArray();
        } else {
            $this->permission = new PermissionModel();
        }

        $level = session('user_level');
        $users = User::emtGet(0,0,['name' => 'asc'], [
            'level' => $level
        ]);
        $groups = Role::emtGet(0, -1, ['description->'.app()->getLocale() => 'asc'], [
            'level' => $level
        ]);

        return view('livewire.admin.permission', [
            'groups' => $groups,
            'users' => $users,
        ]);
    }
}
