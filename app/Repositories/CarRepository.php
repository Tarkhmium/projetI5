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

        if (sizeof($this->model->reports)) {
            foreach($this->model->reports as $report) {
                $reportRepo = new ReportRepository($report);
                $data_report = array_first($data['reports'], function ($r) use ($report) {
                    return array_key_exists('id', $r) && $r['id'] == $report->id;
                });
                if(!$data_report) {
                    $data_report = array_first($data['reports'], function ($r) use ($report) {
                        return !array_key_exists('id', $r) && $r['location'] == $report->location;
                    });
                }
                if($data_report) $reportRepo->saveRelations($data_report);
            }
        }

        $this->model->save();

        $className = get_class($this->model);
        $this->model = new $className();

        return $this->model->find($id);
    }
}
