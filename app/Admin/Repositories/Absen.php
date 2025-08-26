<?php

namespace App\Admin\Repositories;

use App\Models\Absen as Model;
use Dcat\Admin\Repositories\EloquentRepository;

class Absen extends EloquentRepository
{
    /**
     * Model.
     *
     * @var string
     */
    protected $eloquentClass = Model::class;
}
