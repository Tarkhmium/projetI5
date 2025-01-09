<?php

namespace App\Models;

class Bike extends Loanable
{
    public static $rules = [
        "bike_type" => ["required"],
        "comments" => ["present"],
        "instructions" => ["present"],
        "location_description" => ["present"],
        "model" => ["required"],
        "name" => ["required"],
        "size" => ["required"],
        "type" => ["required", "in:bike"],
        "cost_per_km" => ["numeric", "present", "min:0"],
        "cost_per_month" => ["numeric", "present", "min:0"],
        "owner_compensation" => ["numeric", "present", "min:0"],
        "cost_per_hour" => ["numeric", "present", "min:0"],
    ];

    public static function getRules($action = "", $auth = null)
    {
        $rules = parent::getRules($action, $auth);
        if($action === "template") {
            $rules["cost_per_km"][0] = "decimal";
            $rules["cost_per_month"][0] = "decimal";
            $rules["owner_compensation"][0] = "decimal";
            $rules["cost_per_hour"][0] = "decimal";
        }
        return $rules;
    }

    protected $fillable = [
        "is_self_service",
        "availability_json",
        "availability_mode",
        "bike_type",
        "comments",
        "instructions",
        "location_description",
        "model",
        "name",
        "share_with_parent_communities",
        "size",
        "cost_per_km",
        "cost_per_month",
        "owner_compensation",
        "cost_per_hour",
    ];

    public static function getColumnsDefinition()
    {
        return [
            "*" => function ($query = null) {
                if (!$query) {
                    return "bikes.*";
                }

                return $query->selectRaw("bikes.*");
            },
        ];
    }

    protected $table = "bikes";

    public $readOnly = false;

    protected $appends = ["type"];

    public function getTypeAttribute()
    {
        return "bike";
    }

    public function loans()
    {
        return $this->hasMany(Loan::class, "loanable_id");
    }

    public function coowners()
    {
        return $this->hasMany(Coowner::class, "loanable_id");
    }
}
