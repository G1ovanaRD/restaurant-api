<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\PlatilloController;

Route::apiResource('platillo', PlatilloController::class);

?>