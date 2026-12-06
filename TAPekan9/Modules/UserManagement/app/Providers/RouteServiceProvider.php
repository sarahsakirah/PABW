<?php
namespace Modules\UserManagement\Providers;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
class RouteServiceProvider extends ServiceProvider {public function boot():void{parent::boot();}public function map():void{Route::middleware('web')->group(module_path('UserManagement','routes/web.php'));}}
