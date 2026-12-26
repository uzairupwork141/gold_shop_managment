<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
        return inertia('category/index',[
                'categories' => [
                    'data' => [
                        [
                            'id' => 1,
                            'name' => 'Gold Rings',
                            'description' => '22K and 24K traditional and modern gold rings',
                            'created_at' => '2026-12-20 10:15:00',
                        ],
                        [
                            'id' => 2,
                            'name' => 'Necklaces & Sets',
                            'description' => 'Bridal sets, chokers, and lightweight chains',
                            'created_at' => '2026-12-21 14:30:00',
                        ],
                ]
            ]
        ]);
    }


}
