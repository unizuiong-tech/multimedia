<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['admin_id', 'client_ip', 'detail_summary'])]
class AdminAuditLog extends Model
{
    //
}
