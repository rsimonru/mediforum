<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Icons extends Component
{
    public $icon;
    public $noText;
    public $class;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($icon = '', $noText = false, $class="")
    {
        $this->noText = $noText;
        $this->class = $class;
        switch ($icon) {
            case 'copy':
                $this->icon = 'fas fa-copy';
                break;
            case 'expand':
                $this->icon = 'fas fa-expand';
                break;
            case 'wheelchair':
                $this->icon = 'fas fa-wheelchair';
                break;
            case 'accept':
                $this->icon = 'fas fa-check';
                break;
            case 'calculator':
                $this->icon = 'fas fa-calculator';
                break;
            case 'info':
                $this->icon = 'fas fa-info';
                break;
            case 'save':
                $this->icon = 'fas fa-save';
                break;
            case 'edit':
                $this->icon = 'fas fa-edit';
                break;
            case 'new':
                $this->icon = 'fas fa-file';
                break;
            case 'delete':
                $this->icon = 'fas fa-trash-alt';
                break;
            case 'home':
                $this->icon = 'fas fa-home';
                break;
            case 'search':
                $this->icon = 'fas fa-search';
                break;
            case 'filter':
                $this->icon = 'fas fa-filter';
                break;
            case 'send':
                $this->icon = 'fas fa-paper-plane';
                break;
            case 'invoice':
                $this->icon = 'far fa-file-alt';
                break;
            case 'note':
                $this->icon = 'far fa-clipboard';
                break;
            case 'return':
                $this->icon = 'fas fa-undo-alt';
                break;
            case 'cancel':
                $this->icon = 'fas fa-times';
                break;
            case 'times':
                $this->icon = 'far fa-clock';
                break;
            case 'user':
                $this->icon = 'fas fa-user';
                break;
            case 'users':
                $this->icon = 'fas fa-users';
                break;
            case 'coins':
                $this->icon = 'fas fa-coins';
                break;
            case 'excel':
                $this->icon = 'fas fa-file-excel';
                break;
            case 'pdf':
                $this->icon = 'fas fa-file-pdf';
                break;
            case 'erase':
                $this->icon = 'fas fa-eraser';
                break;
            case 'load':
                $this->icon = 'fas fa-upload';
                break;
            case 'euro':
                $this->icon = 'las la-euro-sign';
                break;
            case 'camera':
                $this->icon = 'fas fa-camera';
                break;
            case 'uploads':
                $this->icon = 'fas fa-cloud-upload-alt';
                break;
            case 'downloads':
                $this->icon = 'fas fa-cloud-download-alt';
                break;
            case 'extract':
                $this->icon = 'fas fa-sign-out-alt';
                break;
            case 'tool':
                $this->icon = 'fas fa-wrench';
                break;
            case 'key':
                $this->icon = 'fa fa-key';
                break;
            case 'star':
                $this->icon = 'fa fa-star';
                break;
            case 'plus':
                $this->icon = 'fas fa-plus';
                break;
            case 'redo':
                $this->icon = 'la la-redo-alt';
                break;
            case 'numbers':
                $this->icon = 'fas fa-list-ol';
                break;
            case 'feet':
                $this->icon = 'fas fa-shoe-prints';
                break;
            case 'back':
                $this->icon = 'fas fa-angle-left';
                break;
            case 'objective':
                $this->icon = 'fas fa-bullseye';
                break;
            default:
                # code...
                break;
        }
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.icons');
    }
}
