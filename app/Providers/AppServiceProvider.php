<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //create a defualt user and password
        $this->defaultUser();

    }

    private function defaultUser(){
        $user=User::where('email','admin@gmail.com')->first();
        if(!$user){
            $user=new User();
            $user->name="admin";
            $user->email="admin@gmail.com";
            $user->password=Hash::make('password');
            $user->save();
        }else{
            Log::info("user already exist!!!");
        }
    }
}
