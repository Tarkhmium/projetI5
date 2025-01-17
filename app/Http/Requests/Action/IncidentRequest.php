<?php

namespace App\Http\Requests\Action;

use App\Http\Requests\BaseRequest;
use App\Models\Loan;

class IncidentRequest extends BaseRequest
{
    public function authorize()
    {
        $user = $this->user();
         if (!$user) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        // users can only change loans that are parts of their communities
        if (Loan::accessibleBy($user)->find($this->get("loan_id"))) {
            return true;
        }

        return false;
    }
}
