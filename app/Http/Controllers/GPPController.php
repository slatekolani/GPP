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

public function gallery()
{
    $images = [
        [
            'path' => '/images/5Z7D2651.jpg',
            'title' => 'Community Engagement',
            'category' => 'community',
            'description' => 'Working together with local communities for sustainable change'
        ],
        [
            'path' => '/images/5Z7D2824.jpg',
            'title' => 'Youth Empowerment',
            'category' => 'youth',
            'description' => 'Empowering the next generation of environmental leaders'
        ],
        [
            'path' => '/images/5Z7D2830.jpg',
            'title' => 'Environmental Education',
            'category' => 'education',
            'description' => 'Teaching sustainable practices in schools'
        ],
        [
            'path' => '/images/5Z7D2902.jpg',
            'title' => 'Team Collaboration',
            'category' => 'team',
            'description' => 'Our dedicated team working towards a greener future'
        ],
        [
            'path' => '/images/5Z7D3050.jpg',
            'title' => 'Team Collaboration',
            'category' => 'team',
            'description' => 'Our dedicated team working towards a greener future'
        ],
        [
            'path' => '/images/5Z7D3051.jpg',
            'title' => 'Youth Climate Action',
            'category' => 'youth',
            'description' => 'Young activists leading climate initiatives'
        ],
        [
            'path' => '/images/GPP Planting.jpeg',
            'title' => 'Tree Planting Campaign',
            'category' => 'projects',
            'description' => 'Reforestation efforts across Tanzania'
        ],
        [
            'path' => '/images/Planting Trees 2.jpeg',
            'title' => 'Community Tree Planting',
            'category' => 'community',
            'description' => 'Communities coming together to plant trees'
        ],
        [
            'path' => '/images/Planting tree.jpg',
            'title' => 'Green Planet Plan',
            'category' => 'projects',
            'description' => 'Together in making the planet green'
        ],
        [
            'path' => '/images/Janja 3-12.jpg',
            'title' => 'Lead-Free Initiative',
            'category' => 'projects',
            'description' => 'Community health and safety programs'
        ],
        [
            'path' => '/images/Janja 3-13.jpg',
            'title' => 'Health Education',
            'category' => 'education',
            'description' => 'Educating communities about environmental health'
        ],
        [
            'path' => '/images/Janja 3-17.jpg',
            'title' => 'Community Outreach',
            'category' => 'community',
            'description' => 'Reaching out to local communities'
        ],
        [
            'path' => '/images/Janja 3-21.jpg',
            'title' => 'Environmental Workshop',
            'category' => 'education',
            'description' => 'Interactive workshops on environmental conservation'
        ],
        [
            'path' => '/images/Janja 3-70.jpg',
            'title' => 'Environmental Workshop',
            'category' => 'education',
            'description' => 'Interactive workshops on environmental conservation'
        ],
        [
            'path' => '/images/Janja 3-93.jpg',
            'title' => 'Project Planning',
            'category' => 'team',
            'description' => 'Strategic planning for environmental projects'
        ],
        [
            'path' => '/images/IMG_5328.jpg',
            'title' => 'Kilimanjaro Tree Planting (KILI-RAHA)',
            'category' => 'projects',
            'description' => 'Implementing renewable energy projects'
        ],
        [
            'path' => '/images/Brand GPP.jpg',
            'title' => 'Green Planet Plan',
            'category' => 'brand',
            'description' => 'Our mission, our vision, our commitment'
        ]
    ];

    return view('Pages.gallery', compact('images'));
}

}
