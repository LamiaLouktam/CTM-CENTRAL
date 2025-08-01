<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Delivery extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'deliveries';

    protected $fillable = [
        'code_delivery', 'site_code', 'dateTimeDelivery', 'statut', 'type', 'construction_site', 'N_lines', 'print_count',
        'external_customer_name', 'external_driver_name', 'external_vehicle_registration',
        'customer_code', 'customer_social_reason',
        'driver_matricule', 'driver_name',
        'vehicle_matricule', 'vehicle_type', 'vehicle_capacity',
        'product_1_code', 'product_1_description', 'product_1_quantity', 'product_1_unit',
        'product_2_code', 'product_2_description', 'product_2_quantity', 'product_2_unit',
        'is_created_sync', 'is_update_sync',
    ];


}
