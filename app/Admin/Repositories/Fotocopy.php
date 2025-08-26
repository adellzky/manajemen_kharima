<?php

namespace App\Admin\Repositories;

use App\Models\Fotocopy as Model;
use Dcat\Admin\Repositories\EloquentRepository;

class Fotocopy extends EloquentRepository
{
    /**
     * Model.
     *
     * @var string
     */
    protected $eloquentClass = Model::class;
}
