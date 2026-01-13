<?php

namespace App\Jobs;

use App\Models\Patient;
use App\Repositories\MedicinePriceRepository;
use App\ThirdParties\RsDeltaSurya\ApiConnector;
use App\ThirdParties\RsDeltaSurya\Services\ActualPrice;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessInvoice implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(
        public Patient $patient,
    ) {
        // nothing todo...
    }

    /**
     * Execute the job.
     */
    public function handle(ApiConnector $services, MedicinePriceRepository $prices): void
    {
        // first we need to remove any
        // synced price from invoice
        //
        $this->patient->invoice->prices()->detach();

        // than destroy the entire price from
        // medicine relationship
        //
        ($medicines = $this->patient
            ->recipe
            ->medicines)
            ->each(
                fn ($medicine) => $medicine->price?->deleteQuietly() ?? true
            );

        $callback = fn (string $medicineId) => collect($services
            ->request()
            ->get("/medicines/{$medicineId}/prices")
            ->json('prices'));

        $priceIds = [];

        foreach ($medicines as $medicine) {

            // do creating with the repostory
            // so it will fallback to previouse url
            // if there is trigger any exception
            //
            $prices->store([
                'medicine_id' => $medicine->id,
            ] + $price = (new ActualPrice($callback($medicine->id)))->getPriceByCheckupDate($this->patient->checkup_date));

            $priceIds[] = $price['id'];
        }

        // last but not least we recover again the
        // medicine price over invoices
        //
        $this->patient->invoice->prices()->attach($priceIds);
    }
}
