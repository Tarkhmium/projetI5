<?php

namespace App\Repositories;

use App\Models\Car;
use App\Models\Image;

class CarRepository extends RestRepository
{
    public function __construct(Car $model)
    {
        $this->model = $model;
        $this->columnsDefinition = $model::getColumnsDefinition();
    }

    public function update($request, $id, $data)
    {
        $query = $this->model;

        if (method_exists($query, "scopeAccessibleBy")) {
            $query = $query->accessibleBy($request->user());
        }

        $this->model = $query->findOrFail($id);

        $this->model->fill($data);

        $this->model->save();

        $this->saveRelations($data);

        $this->model->save();

        
        if (sizeof($this->model->reports)) {
            foreach($this->model->reports as $i => $report) {
                // Save report pictures
                $ids = [];
                foreach($data['reports'][$i]['pictures'] as $j => $image) {
                    $ids[] = $image['id'];
                    $report->pictures()->save(Image::find($image['id']));
                }
                // Remove old pictures
                foreach( $report->pictures->whereNotIn('id', $ids) as $picture ){
                    $picture->forceDelete();
                }
            }
        }

        $className = get_class($this->model);
        $this->model = new $className();

        return $this->model->find($id);
    }
}
