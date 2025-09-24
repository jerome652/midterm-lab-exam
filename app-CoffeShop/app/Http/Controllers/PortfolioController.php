<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller

{

    public function index()

    {

        // Your portfolio data - you can modify these details

        $portfolio = [

            'name' => '',

            'title' => 'FOR THE LOVE OF COFFEE',

            'email' => 'john.doe@example.com',

            'phone' => '+639074562134',

            'location' => 'PH, Manila',

            'bio' => 'Get the inside scoop on all there is to know about our coffee, from its origins to the inspiring flavours found around the world.

            ',

            'profile_image' => 'https://t4.ftcdn.net/jpg/12/71/11/03/360_F_1271110359_TvfNECAJ2wW4EBpzp5FvUJzvE9FQD1Me.jpg',

            'skills' => ['Laravel', 'PHP', 'JavaScript', 'HTML5', 'CSS3'],



        ];

        return view('portfolio.index', compact('portfolio'));

    }

}