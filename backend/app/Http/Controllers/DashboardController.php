<?php

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;





class DashboardController extends Controller{


    public function index()
    {
        
        return view('dashboard.index');
    }













}