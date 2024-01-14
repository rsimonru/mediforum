<?php

namespace App\Http\Livewire\Expenses;

use App\Exports\ExpensesExport;
use App\Models\ExpensesBudget;
use App\Models\ExpensesCategory;
use Livewire\Component;
use App\Traits\WithSorting;
use Illuminate\Support\Arr;
use Livewire\WithPagination;

class Expenses extends Component
{
    use WithPagination;
    use WithSorting;

    public $search;
    public $selected;
    public $filters;
    public $filter_categories;
    public $filter_date;
    public $working_fiscal_year;
    public $category_id;
    public $category_name;
    public $target_year;

    public function mount()
    {
        $this->sortBy = 'expenses_budgets.description';
        $this->sortDirection = 'asc';
        $this->filter_date = [
            0 => null,
            1 => null,
            2 => null,
        ];
        $this->selected = [];
        $this->working_fiscal_year = session('working_year');
    }

    public function deleteFilter()
    {
        $this->filter_date = [
            0 => [],
            1 => null,
            2 => null,
        ];
        $this->filter_categories = [];
        $this->resetPage();
    }

    public function filterExpenses()
    {
        $this->resetPage();
        $this->dispatchBrowserEvent('filtermodal', ['open' => false]);
    }

    public function excelExport() {
        $export = new ExpensesExport($this->filters);
        return $export->download();
    }

    public function updated($name, $value)
    {
        if ($name == 'working_fiscal_year') {
            session(['working_year' => $value]);
        }
    }
    public function editCategory($id, $name)
    {
        $this->category_id = $id;
        $this->category_name = $name;
    }
    public function cleanCategory()
    {
        $this->category_id = null;
        $this->category_name = null;
    }
    public function saveCategory()
    {
        $category = $this->category_id ? ExpensesCategory::emtGet($this->category_id) : null;
        if ($category) {
            $category->name = $this->category_name;
            $category->save();
        } else {
            $category = new ExpensesCategory();
            $category->name = $this->category_name;
            $category->save();
        }
    }
    public function copyExpenses()
    {
        $this->selected = Arr::where($this->selected, function($value, $key) {
            return $value;
        });
        if (empty($this->target_year)) {
            $this->dispatchBrowserEvent('notify', ['content' => __('expenses.no_date_selected'), 'type' => 'error']);
        } elseif ($this->target_year == $this->working_fiscal_year) {
            $this->dispatchBrowserEvent('notify', ['content' => __('expenses.same_year_selected'), 'type' => 'error']);
        } else {
            if (length($this->selected) > 0) {
                // $source_budgets = ExpensesBudget::emtGet(0, -1, [], ['expenses_ids' => array_keys($this->selected)], ['expenses']);
                $source_budgets = ExpensesBudget::whereIn('id', array_keys($this->selected))->with('expenses')->get();
                foreach ($source_budgets as $source_budget) {
                    $budget = $source_budget->replicate();
                    $budget->fiscal_year = $this->target_year;
                    $budget->save();
                    foreach ($source_budget->expenses as $source_expense) {
                        $expense = $source_expense->replicate();
                        $expense->budget_id = $budget->id;
                        $expense->save();
                    }
                }
                $this->selected=[];
                $this->dispatchBrowserEvent('notify', ['content' => __('generic.data_saved_success'), 'type' => 'success']);
            } else {
                $this->dispatchBrowserEvent('notify', ['content' => __('expenses.no_expenses_selected'), 'type' => 'error']);
            }
        }
        $this->dispatchBrowserEvent('copyexpensesmodal', ['open' => false]);
    }

    public function render()
    {
        $this->filters=[
            'company_id' => session('company')->id,
            'search' => $this->search,
            'categories_ids' => $this->filter_categories,
            'date' => !empty($this->filter_date[0]) ? $this->filter_date : [],
            'fiscal_year' => $this->working_fiscal_year,
        ];
        $expenses = ExpensesBudget::emtGet(0, 0, [$this->sortBy => $this->sortDirection], $this->filters, ['category']);
        $sumary = ExpensesBudget::emtGetSummary($this->filters);
        $categories = ExpensesCategory::emtGet(0, -1, ['name->'.app()->getLocale() => 'asc']);

        return view('livewire.expenses.expenses', [
            'expenses' => $expenses,
            'sumary' => $sumary,
            'categories' => $categories,
        ]);
    }
}
