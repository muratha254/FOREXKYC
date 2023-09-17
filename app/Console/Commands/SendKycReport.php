<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Exports\CustomerTransferExport;
use App\Models\Customer;
use App\Models\TransferProvider;
use App\Models\Transfer;
use Mail;
use Maatwebsite\Excel\Facades\Excel;

class SendKycReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'kyc:send';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send KYC Documents to Providers and Staff';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {



        $name = 'Junction Forex Bureau';
        $cc = ['info@junctionforex.co.ke'];
        $content ='Hello, Kindly find the attached KYC Documents for transactions made on '.date_format(date_create(date('Y-m-d')),'D dS m Y');
        $replyTo='info@junctionforex.co.ke';
        $transferProviders=TransferProvider::all();
        foreach($transferProviders as $transferProvider){
            $startTimeStamp=date('Y-m-d 00:00:00');
            $endTimeStamp=date('Y-m-d 23:59:59');
            $subject =date_format(date_create(date('Y-m-d')),'D dS M Y').' Junction Forex Bureau KYC Report for '.$transferProvider->name;
            $transfers=Transfer::where('transfer_provider_id','=', $transferProvider->id)->whereBetween('created_at', [$startTimeStamp, $endTimeStamp])->get();
            $ids=array();
            foreach($transfers as $transfer){
                $ids[]=$transfer->customer_id;
            }
            $recipients=explode(',',str_replace(' ', '', $transferProvider->email));
            $data=['name' => $name,'to' => $recipients, 'cc'=>$cc, 'subject' => $subject, 'content' => $content, 'replyTo' => $replyTo];
            Mail::send(['emails.document', 'emails.text'], $data, function ($message) use ($data, $ids) {
            $message->to($data['to'])->cc($data['cc'])->from('info@junctionforex.co.ke', $data['name'])->subject($data['subject'])->replyTo($data['replyTo']);
             for ($i=0; $i < count($ids); $i++) {
                    $customer=Customer::find($ids[$i]);
                    $message->attach(Excel::download(new CustomerTransferExport($ids[$i]), 'Money Transfer.xlsx')->getFile(), ['as' => $customer->name.'.xlsx']);
                }
            });
        }
    }
}
