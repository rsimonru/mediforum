<?php

use App\Http\Controllers\PanelController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\UserCompanyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/test', [TestController::class, 'test'])->name('test');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/', [PanelController::class, 'show'])->name('panel');

    if (env('APP_DEBUG', false)) {
        Route::get('/test', [TestController::class, 'test'])->name('test');
    }

    Route::middleware(['emt-signed'])->group(function()
    {
        Route::get('/user-company/{company_id}', [UserCompanyController::class, 'show'])->name('user-company');
        // PDF download
        Route::get('/general/pdf-download/{model}/{id}', [App\Http\Controllers\PdfDownloadController::class, 'download'])->name('general.pdf-download');

        // Admin
        Route::get('/admin/users', App\Http\Livewire\Admin\Users::class)->name('admin.users');
        Route::get('/admin/user', App\Http\Livewire\Admin\User::class)->name('admin.user.new');
        Route::get('/admin/users/{id}', App\Http\Livewire\Admin\User::class)->name('admin.users.id');
        Route::get('/admin/groups', App\Http\Livewire\Admin\Groups::class)->name('admin.groups');
        Route::get('/admin/group', App\Http\Livewire\Admin\Group::class)->name('admin.group.new');
        Route::get('/admin/groups/{id}', App\Http\Livewire\Admin\Group::class)->name('admin.groups.id');
        Route::get('/admin/menus', App\Http\Livewire\Admin\Menus::class)->name('admin.menus');
        Route::get('/admin/menu', App\Http\Livewire\Admin\Menu::class)->name('admin.menu.new');
        Route::get('/admin/menus/{id}', App\Http\Livewire\Admin\Menu::class)->name('admin.menus.id');
        Route::get('/admin/permissions', App\Http\Livewire\Admin\Permissions::class)->name('admin.permissions');
        Route::get('/admin/permission', App\Http\Livewire\Admin\Permission::class)->name('admin.permission.new');
        Route::get('/admin/permissions/{id}', App\Http\Livewire\Admin\Permission::class)->name('admin.permissions.id');
        Route::get('/admin/companies', App\Http\Livewire\Admin\Companies::class)->name('admin.companies');
        Route::get('/admin/company', App\Http\Livewire\Admin\Company::class)->name('admin.company.new');
        Route::get('/admin/companies/{id}', App\Http\Livewire\Admin\Company::class)->name('admin.companies.id');

        Route::get('/thirdparties/thirdparties', App\Http\Livewire\Thirdparties\Thirdparties::class)->name('thirdparties.thirdparties');
        Route::get('/thirdparties/thirdparty', App\Http\Livewire\Thirdparties\Thirdparty::class)->name('thirdparties.thirdparty.new');
        Route::get('/thirdparties/thirdparties/{id}', App\Http\Livewire\Thirdparties\Thirdparty::class)->name('thirdparties.thirdparties.id');

        Route::get('/sales/invoices', App\Http\Livewire\Sales\Invoices::class)->name('sales.invoices');
        Route::get('/sales/invoice', App\Http\Livewire\Sales\Invoice::class)->name('sales.invoice.new');
        Route::get('/sales/invoices/{id}', App\Http\Livewire\Sales\Invoice::class)->name('sales.invoices.id');

        Route::get('/sales/budgets', App\Http\Livewire\Sales\Budgets::class)->name('sales.budgets');
        Route::get('/sales/budget', App\Http\Livewire\Sales\Budget::class)->name('sales.budget.new');
        Route::get('/sales/budgets/{id}', App\Http\Livewire\Sales\Budget::class)->name('sales.budgets.id');

        Route::get('/sales/services', App\Http\Livewire\Sales\Services::class)->name('sales.services');
        Route::get('/sales/service', App\Http\Livewire\Sales\Service::class)->name('sales.service.new');
        Route::get('/sales/services/{id}', App\Http\Livewire\Sales\Service::class)->name('sales.services.id');
        Route::get('/sales/services-billing', App\Http\Livewire\Sales\ServicesBilling::class)->name('sales.services-billing');

        Route::get('/sales/proposals', App\Http\Livewire\Sales\Proposals::class)->name('sales.proposals');
        Route::get('/sales/proposal', App\Http\Livewire\Sales\Proposal::class)->name('sales.proposal.new');
        Route::get('/sales/proposals/{id}', App\Http\Livewire\Sales\Proposal::class)->name('sales.proposals.id');

        Route::get('/reports/dashboard', App\Http\Livewire\Reports\Dashboard::class)->name('sales.reports.dashboard');
        Route::get('/reports/invoices-by-customers', App\Http\Livewire\Reports\InvoicesSummaryCustomers::class)->name('reports.invoices-by-customers');
        Route::get('/reports/invoices-by-companies', App\Http\Livewire\Reports\InvoicesSummaryCompanies::class)->name('reports.invoices-by-companies');
        Route::get('/reports/expenses-by-companies', App\Http\Livewire\Reports\ExpensesSummaryCompanies::class)->name('reports.expenses-by-companies');
        Route::get('/reports/consolidated', App\Http\Livewire\Reports\Consolidated::class)->name('reports.consolidated');

        Route::get('/staff/employees', App\Http\Livewire\Staff\Employees::class)->name('staff.employees');
        Route::get('/staff/employee', App\Http\Livewire\Staff\Employee::class)->name('staff.employee.new');
        Route::get('/staff/employees/{id}', App\Http\Livewire\Staff\Employee::class)->name('staff.employees.id');

        Route::get('/expenses/expenses', App\Http\Livewire\Expenses\Expenses::class)->name('expenses.expenses');
        Route::get('/expenses/expense', App\Http\Livewire\Expenses\Expense::class)->name('expenses.expense.new');
        Route::get('/expenses/expenses/{id}', App\Http\Livewire\Expenses\Expense::class)->name('expenses.expenses.id');

    });
});
