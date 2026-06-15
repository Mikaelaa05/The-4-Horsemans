<?php
namespace App\Controllers;

class About_Us extends BaseController
{
    public function index()
    {
        $team = [
            [
                'name' => 'Michael Andrae E. Cid',
                'role' => 'Project Manager, Web Developer',
                'desc' => 'Mikaela is the visionary leader of The 4 Horsemans, coordinating all aspects of the project.',
                'img' => '/assets/img/about_us/Mika Solo Serious No BG.png'
            ],
            [
                'name' => 'Baron Jamille J. Andres',
                'role' => '3D Artist, Assistant Programmer',
                'desc' => 'Alex is responsible for backend development and ensures the site runs smoothly.',
                'img' => '/assets/img/about_us/Jam Solo Serious No BG.png'
            ],
            [
                'name' => 'Syrrlian Nathaniel S. Castro',
                'role' => 'Lead Programmer',
                'desc' => 'Sam creates the stunning visuals and user experience for the project.',
                'img' => '/assets/img/about_us/Lian Solo Serious No BG.png'
            ],
            [
                'name' => 'Jan-Michael J.Laguesma II',
                'role' => 'Document Specialist, Assistant 3D Artist',
                'desc' => 'Jordan crafts the story and dialogue, bringing the world to life.',
                'img' => '/assets/img/about_us/JM Solo Serious No BG.png'
            ],
        ];

        return view('about_us', [
            'teamJson' => json_encode($team, JSON_UNESCAPED_SLASHES)
        ]);
    }
}