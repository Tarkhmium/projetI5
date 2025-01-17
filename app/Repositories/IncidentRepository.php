<?php

namespace App\Repositories;

use App\Models\Incident;
use App\Models\Image;

class IncidentRepository extends RestRepository
{
    public function __construct(Incident $model)
    {
        $this->model = $model;
    }

    public function create($data)
    {
        $model = parent::create($data);
        if (sizeof($model->reports)) {
            foreach($model->reports as $i => $report) {
                // Save report pictures
                $ids = [];
                foreach($data['reports'][$i]['pictures'] as $j => $image) {
                    $ids[] = $image['id'];
                    $report->pictures()->save(Image::find($image['id']));
                }
            }
        }
        return $model;
    }
}
