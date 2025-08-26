<?php

namespace App\Admin\Repositories;

use App\Models\Penjualan as Model;
use Dcat\Admin\Repositories\EloquentRepository;

class Penjualan extends EloquentRepository
{
    /**
     * Model.
     *
     * @var string
     */
    protected $eloquentClass = Model::class;
}
