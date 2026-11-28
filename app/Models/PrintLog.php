<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrintLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_identifier',
        'client_machine_id',
        'computer_user',
        'computer_name',
        'client_ip',
        'printer_id',
        'printer_name',
        'printer_ip',
        'document_name',
        'file_extension',
        'pages',
        'copies',
        'total_pages',
        'color_mode',
        'paper_size',
        'cost_per_page',
        'total_cost',
        'printed_at',
    ];

    protected $casts = [
        'cost_per_page' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'printed_at' => 'datetime',
    ];

    public function printer(): BelongsTo
    {
        return $this->belongsTo(Printer::class);
    }

    public function clientMachine(): BelongsTo
    {
        return $this->belongsTo(ClientMachine::class);
    }
}
