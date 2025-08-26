<?php

namespace App\Admin\Repositories;

use App\Models\Pelanggan as Model;
use Dcat\Admin\Repositories\EloquentRepository;

class Pelanggan extends EloquentRepository
{
    /**
     * Model.
     *
     * @var string
     */
    protected $eloquentClass = Model::class;
}
