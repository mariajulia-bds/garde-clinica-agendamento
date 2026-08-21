<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    // Campos que podem ser preenchidos na criação ou atualização do agendamento
    protected $fillable = [
        'codigo_agendamento',
        'patient_name',
        'phone',
        'appointment_date',
        'appointment_time',
        'status',
    ];
}
