<?php

namespace App\Http\Livewire\Admin;

use App\Exports\MenusExport;
use Livewire\Component;
use App\Traits\WithSorting;
use Livewire\WithPagination;
use App\Models\Menu;

class Menus extends Component
{
    use WithPagination;
    use WithSorting;

    public $search;

    public function mount()
    {
        $this->sortBy = 'menus.description.'.app()->getLocale();
        $this->sortDirection = 'asc';
    }

    public function excelExport()
    {
        $export = new MenusExport([]);
        return $export->download();
    }

    public function render()
    {
        $menus = Menu::emtGet(0, -1, ['order' => 'asc','deep' => 'asc','description' => 'asc'], [
            'level' => auth()->user()->level->level,
            // 'description' => $this->search,
        ]);

        $users = Menu::getUsers($menus->keys()->all());
        $groups = Menu::getGroups($menus->keys()->all());
        // dd($users, $groups);
        $aMenus = [];
        foreach ($menus as $oMenu) {
            if($oMenu->deep==1){
                if (isset($aMenus[$oMenu->id]['submenu'])) {
                    $aMenus[$oMenu->id] = array_merge($oMenu->getAttributes(), $oMenu->getRelations(), $aMenus[$oMenu->id]);
                    $aMenus[$oMenu->id]['description'] = $oMenu->description;
                    $aMenus[$oMenu->id]['created_at'] = $oMenu->created_at;
                } else {
                    $aMenus[$oMenu->id] = array_merge($oMenu->getAttributes(), $oMenu->getRelations());
                    $aMenus[$oMenu->id]['description'] = $oMenu->description;
                    $aMenus[$oMenu->id]['created_at'] = $oMenu->created_at;
                    $aMenus[$oMenu->id]['submenu'] = array();
                    $aMenus[$oMenu->id]['users'] = $users[$oMenu->id] ?? [];
                    $aMenus[$oMenu->id]['groups'] = $groups[$oMenu->id] ?? [];
                }
            }
            if($oMenu->deep==2){
                if (isset($aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->id])) {
                    $aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->id] = array_merge($oMenu->getAttributes(), $oMenu->getRelations(), $aMenus[$oMenu->pmenus_id]);
                    $aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->id]['description'] = $oMenu->description;
                    $aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->id]['created_at'] = $oMenu->created_at;
                } else {
                    $aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->id] = array_merge($oMenu->getAttributes(), $oMenu->getRelations());
                    $aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->id]['description'] = $oMenu->description;
                    $aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->id]['created_at'] = $oMenu->created_at;
                    $aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->id]['submenu'] = array();
                    $aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->id]['users'] = $users[$oMenu->id] ?? [];
                    $aMenus[$oMenu->pmenus_id]['submenu'][$oMenu->id]['groups'] = $groups[$oMenu->id] ?? [];
                }
            }
        }

        return view('livewire.admin.menus', [
            'menus' => $aMenus,
        ]);
    }
}
