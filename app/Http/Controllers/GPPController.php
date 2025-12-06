<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GPPController extends Controller
{
public function home()
{
    return view('Pages.home');
}

public function work()
{
    return view('Pages.work');
}
public function contact()
{
    return view('Pages.contact-us');
}

public function opportunities()
{
    return view('Pages.opportunities');
}

public function donate()
{
    return view('Pages.donate');
}
public function ourStory()
{
    return view('Pages.About.our-story');
}
public function mission_vision()
{
    return view('Pages.About.mission-vision');
}

public function ourTeam()
{
    return view('Pages.About.team');
}

}
