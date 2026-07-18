<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Task Manager API',
    description: 'REST API for managing tasks.'
)]

abstract class Controller
{
    //
}
