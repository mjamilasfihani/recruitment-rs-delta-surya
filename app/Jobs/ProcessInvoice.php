<?php

namespace App\Jobs;

use App\Models\Patient;
use App\Repositories\MedicinePriceRepository;
use App\ThirdParties\RsDeltaSurya\ApiConnector;
use App\ThirdParties\RsDeltaSurya\Services\ActualPrice;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Http;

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
        $services->authenticate();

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

        $responses = Http::pool(fn (Pool $pool) => $medicines->mapWithKeys(fn ($m) => [
            $pool->as("{$m->data['id']}")->baseUrl($services->baseUrl())->withToken(...$services->token()->redeem())->get("/medicines/{$m->data['id']}/prices"),
        ])->all());

        $priceIds = [];

        foreach ($medicines as $medicine) {

            // do creating with the repostory
            // so it will fallback to previouse url
            // if there is trigger any exception
            //
            $price = $prices->store([
                'medicine_id' => $medicine->id,
                'data' => (new ActualPrice(collect($responses[$medicine->data['id']]->json('prices'))))->getPriceByCheckupDate($this->patient->checkup_date),
            ]);

            $priceIds[] = $price->id;
        }

        // last but not least we recover again the
        // medicine price over invoices
        //
        $this->patient->invoice->prices()->attach($priceIds);
    }
}
