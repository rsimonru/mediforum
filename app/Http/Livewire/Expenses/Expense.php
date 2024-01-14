<?php

namespace App\Http\Livewire\Expenses;

use App\Models\ExpensesBudget;
use App\Models\Expense as ExpensesModel;
use App\Models\ExpensesCategory;
use Livewire\Component;
use App\Traits\WithSorting;
use Livewire\WithPagination;

class Expense extends Component
{
    use WithPagination;
    use WithSorting;

    public $expense;
    public $expenses;
    public $budget_id;

    protected function rules()
    {
        return [
            'expense.fiscal_year' => 'required',
            'expense.category_id' => 'required',
            'expense.description' => 'required',
            'expenses.*.amount' => '',
        ];
    }
    protected function validationAttributes()
    {
        return [
            'expense.category_id' => trans_choice('expenses.categories', 1),
            'amount' => __('generic.amount'),
        ];
    }

    public function mount($id=0)
    {
        $this->budget_id = $id;
        if ($this->budget_id) {
            $this->expense = ExpensesBudget::emtGet($this->budget_id,0,[],[]);
            session(['working_year' => $this->expense->fiscal_year]);
        } else {
            $this->expense = new ExpensesBudget();
            $this->expense->fiscal_year = session('working_year');
        }
        $this->assignExpenses();
    }
    public function assignExpenses()
    {
        $filters=[
            'budget_id' => $this->budget_id,
        ];
        $expenses = ExpensesModel::emtGet(0, -1, ['month' => 'asc'], $filters)->keyBy('month');
        for ($i=1; $i<=12; $i++) {
            if (isset($expenses[$i])) {
                $this->expenses[$i] = ['amount'=> $expenses[$i]->amount*1,];
            } else {
                $this->expenses[$i] = ['amount'=> 0];
            }
        }
    }
    public function confirmDelete($state)
    {
        if ($state==true) {
            ExpensesModel::where('budget_id', $this->budget_id)->delete();
            ExpensesBudget::where('id', $this->budget_id)->delete();
            return redirect()->to(emt_signedRoute('expenses.expenses'));
        } else {
            $this->dispatchBrowserEvent('deletemodal', ['open' => false]);
        }
    }
    // public function updated($name, $value)
    // {
    //     if ($name == 'expense.fiscal_year') {
    //         session(['working_year' => $value]);
    //     }
    // }
    public function saveExpense()
    {
        $this->validate();
        $this->expense->save();
        session(['working_year' => $this->expense->fiscal_year]);
        if (empty($this->budget_id)) {
            return redirect()->to(emt_signedRoute('expenses.expenses.id', ['id' => $this->expense->id]));
        } else {
            // Save expenses
            $filters=[
                'budget_id' => $this->budget_id,
            ];
            $expenses = ExpensesModel::emtGet(0, -1, ['month' => 'asc'], $filters)->keyBy('month');
            for ($i=1; $i<=12; $i++) {
                if (!isset($expenses[$i])) {
                    $expenses[$i] = new ExpensesModel();
                    $expenses[$i]->budget_id = $this->budget_id;
                    $expenses[$i]->month = $i;
                }
                $expenses[$i]->amount = $this->expenses[$i]['amount'];
                $expenses[$i]->save();
            }
        }
        $this->dispatchBrowserEvent('notify', ['content' => __('generic.data_saved_success'), 'type' => 'success']);
    }
    public function render()
    {
        return view('livewire.expenses.expense', [

        ]);
    }
}
