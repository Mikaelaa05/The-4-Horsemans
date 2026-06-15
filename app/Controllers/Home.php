<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Gallery data structure integrated natively into the landing experience
        $gallery = [
            'categories' => ['Shellwalkers', 'Characters', 'Fowl Troops'],
            'Shellwalkers' => [
                [
                    'name' => 'Basic Shellwalker',
                    'desc' => 'The standard variant of the Shellwalker. They will have an average amount of HP, walk speed, attack damage, and attack speed.',
                    'img' => '/assets/img/A Basic Shellwalker Sketch.png',
                    'art2d' => '/assets/img/A Basic Shellwalker Sketch.png',
                    'art3d' => '/assets/img/A Basic Shellwalker Sketch.png',
                ],
                [
                    'name' => 'Salted Shellwalker',
                    'desc' => 'The “Salted Shellwalker” is a much more fragile Shellwalker that deals more damage and is much faster.',
                    'img' => '/assets/img/B Salted Shellwalker Sketch.png',
                    'art2d' => '/assets/img/B Salted Shellwalker Sketch.png',
                    'art3d' => '/assets/img/B Salted Shellwalker Sketch.png',
                ],
                [
                    'name' => 'Hard-Boiled Shellwalker',
                    'desc' => 'The “Hard-Boiled Shellwalker” is a tankier Shellwalker that is harder to take down.',
                    'img' => '/assets/img/C Hard-Boiled Shellwalker Sketch.png',
                    'art2d' => '/assets/img/C Hard-Boiled Shellwalker Sketch.png',
                    'art3d' => '/assets/img/C Hard-Boiled Shellwalker Sketch.png',
                ],
            ],
            'Characters' => [
                [
                    'name' => 'Shelldon',
                    'desc' => 'Shelldon is protagonist of EggSheld.',
                    'img' => '/assets/img/portraits/Shelldon EggSheld Color No BG - CROPPED.png',
                    'art2d' => '/assets/img/portraits/Shelldon EggSheld Color No BG - CROPPED.png',
                    'art3d' => '/assets/img/portraits/Shelldon EggSheld Color No BG - CROPPED.png',
                ],
                [
                    'name' => 'Eggsy',
                    'desc' => 'Eggsy is the first person Shelldon meets in the Egg World and owner of a poultry farm called the “Shellter”.',
                    'img' => '/assets/img/portraits/Eggsy EggSheld Color No BG - CROPPED.png',
                    'art2d' => '/assets/img/portraits/Eggsy EggSheld Color No BG - CROPPED.png',
                    'art3d' => '/assets/img/portraits/Eggsy EggSheld Color No BG - CROPPED.png',
                ],
                [
                    'name' => 'Eggward',
                    'desc' => 'Eggward is a local lumberjack and the serious guy of the group.',
                    'img' => '/assets/img/portraits/Eggward EggSheld Color No BG - CROPPED.png',
                    'art2d' => '/assets/img/portraits/Eggward EggSheld Color No BG - CROPPED.png',
                    'art3d' => '/assets/img/portraits/Eggward EggSheld Color No BG - CROPPED.png',
                ],
                [
                    'name' => 'Eggwin',
                    'desc' => 'Eggwin is a paranoid guy looking for a safe place to stay amidst all the chaos.',
                    'img' => '/assets/img/portraits/Eggwin EggSheld Color No BG - CROPPED.png',
                    'art2d' => '/assets/img/portraits/Eggwin EggSheld Color No BG - CROPPED.png',
                    'art3d' => '/assets/img/portraits/Eggwin EggSheld Color No BG - CROPPED.png',
                ],
                [
                    'name' => 'Megg',
                    'desc' => 'Megg is a nerdy girl who’s smart and does plenty of research on the Fowl Troops and Shellwalkers.',
                    'img' => '/assets/img/portraits/Megg EggSheld Color No BG - CROPPED.png',
                    'art2d' => '/assets/img/portraits/Megg EggSheld Color No BG - CROPPED.png',
                    'art3d' => '/assets/img/portraits/Megg EggSheld Color No BG - CROPPED.png',
                ],
                [
                    'name' => 'Eggatha',
                    'desc' => 'Eggatha is a goth girl who’s bored and disinterested in all of this, but would do anything for the opportunity to kill Shellwalkers to harvest their shells for research.',
                    'img' => '/assets/img/portraits/Eggatha EggSheld New No BG - CROPPED.png',
                    'art2d' => '/assets/img/portraits/Eggatha EggSheld New No BG - CROPPED.png',
                    'art3d' => '/assets/img/portraits/Eggatha EggSheld New No BG - CROPPED.png',
                ],
            ],
            'Fowl Troops' => [
                [
                    'name' => 'Hen',
                    'desc' => 'The “Hen” is a Fowl-Troop that produces eggs at a steady rate.',
                    'img' => '/assets/img/A Hen Fowl Troop Sketch.png',
                    'art2d' => '/assets/img/A Hen Fowl Troop Sketch.png',
                    'art3d' => '/assets/img/A Hen Fowl Troop Sketch.png',
                ],
                [
                    'name' => 'Hen-ry',
                    'desc' => 'The “Hen-ry” is a mutated Hen that produces eggs faster and can tank much more damage.',
                    'img' => '/assets/img/E Hen-ry Sketch.png',
                    'art2d' => '/assets/img/E Hen-ry Sketch.png',
                    'art3d' => '/assets/img/E Hen-ry Sketch.png',
                ],
                [
                    'name' => 'Hardy',
                    'desc' => 'The “Hardy” is a tanky Fowl Troop that can block incoming Shellwalkers with its durability.',
                    'img' => '/assets/img/D Hardy Sketch.png',
                    'art2d' => '/assets/img/D Hardy Sketch.png',
                    'art3d' => '/assets/img/D Hardy Sketch.png',
                ],
                [
                    'name' => 'Big-Daddy',
                    'desc' => 'The “Big-Daddy” is a mutated Hardy that has even greater durability and can now damage shellwalkers.',
                    'img' => '/assets/img/C Big Daddy Sketch.png',
                    'art2d' => '/assets/img/C Big Daddy Sketch.png',
                    'art3d' => '/assets/img/C Big Daddy Sketch.png',
                ],
                [
                    'name' => 'Broiwler',
                    'desc' => 'The “Broiwler” is a basic Broiwler that shoots projectiles.',
                    'img' => '/assets/img/B Broiwler Fowl Troop Sketch.png',
                    'art2d' => '/assets/img/B Broiwler Fowl Troop Sketch.png',
                    'art3d' => '/assets/img/B Broiwler Fowl Troop Sketch.png',
                ],
                [
                    'name' => 'Shocking Broiwler',
                    'desc' => 'The “Shocking Broiwler” is a variant of the Broiwler, it shoots a projectile that pierces through Shellwalkers within the lane.',
                    'img' => '/assets/img/B Broiwler Fowl Troop Sketch.png',
                    'art2d' => '/assets/img/B Broiwler Fowl Troop Sketch.png',
                    'art3d' => '/assets/img/B Broiwler Fowl Troop Sketch.png',
                ],
                [
                    'name' => 'Fried Broiwler',
                    'desc' => 'The “Fried Broiwler” is the 2nd variant of the Broiwler but deals higher damage and burns Shellwalkers, dealing damage over time.',
                    'img' => '/assets/img/B Broiwler Fowl Troop Sketch.png',
                    'art2d' => '/assets/img/B Broiwler Fowl Troop Sketch.png',
                    'art3d' => '/assets/img/B Broiwler Fowl Troop Sketch.png',
                ],
                [
                    'name' => 'Cooled Broiwler',
                    'desc' => 'The “Cooled Broiwler” is the last variant of the Broiwler, its projectiles slows down Shellwalkers upon impact.',
                    'img' => '/assets/img/B Broiwler Fowl Troop Sketch.png',
                    'art2d' => '/assets/img/B Broiwler Fowl Troop Sketch.png',
                    'art3d' => '/assets/img/B Broiwler Fowl Troop Sketch.png',
                ],
                [
                    'name' => 'Chicklet',
                    'desc' => 'The “Chicklet” is a cheaper version of the Broiwler, although it has a shorter range of fire.',
                    'img' => '/assets/img/B Broiwler Fowl Troop Sketch.png',
                    'art2d' => '/assets/img/B Broiwler Fowl Troop Sketch.png',
                    'art3d' => '/assets/img/B Broiwler Fowl Troop Sketch.png',
                ],
                [
                    'name' => 'Explosive Hens',
                    'desc' => 'The “Explosive Hens” explode once it’s placed down, dealing massive damage to nearby Shellwalkers.',
                    'img' => '/assets/img/B Broiwler Fowl Troop Sketch.png',
                    'art2d' => '/assets/img/B Broiwler Fowl Troop Sketch.png',
                    'art3d' => '/assets/img/B Broiwler Fowl Troop Sketch.png',
                ],
            ],
        ];

        return view('home', [
            'galleryJson' => json_encode($gallery, JSON_UNESCAPED_SLASHES)
        ]);
    }
}