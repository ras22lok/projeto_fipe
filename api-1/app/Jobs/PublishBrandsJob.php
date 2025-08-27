<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Services\FipeService;
use App\Models\Brand;
use App\Models\Vehicle;

class PublishBrandsJob implements ShouldQueue
{
    use Queueable;

    private $mark;

    /**
     * Create a new job instance.
     */
    public function __construct(array $mark)
    {
        $this->mark = $mark;
    }

    /**
     * Execute the job.
     */
    public function handle(FipeService $fipeService): void
    {
        $mark = Brand::firstOrCreate(
            [
                'id'=>$this->mark['codigo']
            ],[
                'name'=>$this->mark['nome']
            ]
        );

        $models = $fipeService->searchForModels($this->mark['codigo']);

        foreach ($models['modelos'] as $model) {
            Vehicle::updateOrCreate(
                [
                    'cod'=>$model['codigo'], 
                    'mark_id'=>$mark->id
                ],[
                    'model'=>$model['nome']
                ]
            );
        }
    }
}
