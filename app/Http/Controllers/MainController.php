<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class MainController extends Controller
{
    public function home(): View {

        $data = [
            "value04" => "Valor de variável definida no controller"
        ];

        return view("home")->with($data);
    }
}
