<?php

namespace App\Console\Commands;

use App\Models\Proposal;
use App\Notifications\SendNotice;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class SendProposalsNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:proposals-notifications';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send proposals notifications';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $proposals = Proposal::where('state_id', config('constants.states.pending'))->where('notice_date', today())
            ->with(['assigned_user', 'company'])->get();
        foreach ($proposals as $proposal) {
            // dd($proposal);
            $message_text = 'La propuesta '. $proposal->number. ' de fecha '. $proposal->created_at->format('d-m-Y'). ', para el cliente '. $proposal->thirdparty->legal_form.', sigue en estado PENDIENTE.';
            Notification::route('mail', $proposal->assigned_user->email)->notify(new SendNotice(proposal: $proposal, from: $proposal->company->email, subject: 'Aviso de propuesta vencida', message_text: $message_text));
        }
    }
}
