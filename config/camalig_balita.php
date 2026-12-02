<?php

// Shared source of truth for Balita (community feed) posts, used by both
// citizen/announcements.blade.php (full feed) and citizen/dashboard.blade.php
// (compact preview) so the two stay in sync instead of drifting apart.

return [

    'categories' => ['All', 'Official', 'Community', 'Health', 'Public Service', 'Advisory', 'Livelihood'],

    // Occasion greetings left Balita on 2026-10-21: a post is a post, and the
    // pop-ups residents see on an occasion are kept in Banners & Occasions
    // (config/camalig_occasions.php).

    'mediaLibrary' => [
        ['name' => 'Fiesta Rehearsal Photo.jpg', 'category' => 'IMG'],
        ['name' => 'Barangay Cleanup.jpg', 'category' => 'IMG'],
        ['name' => 'Medical Mission Clip.mp4', 'category' => 'VID'],
        ['name' => 'Salamat Po.gif', 'category' => 'GIF'],
        ['name' => 'Clapping Hands.gif', 'category' => 'GIF'],
    ],

    'posts' => [
        [
            'official' => true, 'author' => 'Camalig LGU', 'barangay' => null, 'category' => 'Community',
            'time' => 'Posted yesterday', 'body' => 'Nagsimula na ang DSWD Bicol cash-for-work para sa mga evacuee ng Bulkang Mayon, kasama ang mga pamilya mula sa Brgy. Anoling. ₱5,005 para sa 11 araw ng trabaho sa paglilinis at pag-aayos ng mga evacuation center. Magtanong sa MSWDO desk ng inyong evacuation center. 🙌',
            'image' => 'camalig-mayon-road.jpg', 'video' => false,
            'likes' => 214, 'shares' => 58,
            'comments' => [
                ['author' => 'Rosemarie Tan', 'body' => 'Salamat po, malaking tulong ito habang nasa evacuation center kami. 🙏', 'time' => '20 hrs ago', 'likes' => 6, 'liked' => false],
                ['author' => 'Elmer Bantillo', 'body' => 'Pwede rin po ba ang mga taga-Quirangay?', 'time' => '18 hrs ago', 'likes' => 2, 'liked' => false],
            ],
        ],
        [
            'official' => false, 'author' => 'Elmer Bantillo', 'barangay' => 'Libod', 'category' => null,
            'time' => '3 hrs ago', 'body' => 'Successful po ang blood donation drive natin ngayong araw dito sa Brgy. Libod! Umabot ng 40+ na donors. Maraming salamat sa lahat ng dumalo at sa Red Cross Albay! 🩸🙏',
            'image' => 'camalig-church.jpg', 'video' => false,
            'likes' => 47, 'shares' => 6,
            'comments' => [
                ['author' => 'Maria Fe Bacaltos', 'body' => 'Ang galing naman nito! Sana makasali ako sa susunod.', 'time' => '2 hrs ago', 'likes' => 3, 'liked' => false],
            ],
        ],
        [
            'official' => true, 'author' => 'Camalig LGU', 'barangay' => null, 'category' => 'Health',
            'time' => 'Posted 3 days ago', 'body' => "Libreng check-up, dental extraction, at pamimigay ng gamot sa Rural Health Unit sa Municipal Hall compound. Magdala po ng valid ID at PhilHealth card kung meron. Sa lahat, halina't makinabang!",
            'image' => 'camalig-rafts.jpg', 'video' => false,
            'likes' => 156, 'shares' => 31,
            'comments' => [
                ['author' => 'Teresita Salazar', 'body' => 'Pwede po ba isama ang lola ko na senior citizen?', 'time' => '2 days ago', 'likes' => 1, 'liked' => false],
            ],
        ],
        [
            'official' => false, 'author' => 'Michael Bacus', 'barangay' => 'Comun', 'category' => null,
            'time' => '1 day ago', 'body' => 'May nakakita po ba nito? Nawala malapit sa covered court kagabi. Itim na may puting paa, mahiyain pero friendly naman. Tulungan niyo po ako i-share. 🐕💔',
            'image' => 'camalig-church.jpg', 'video' => false,
            'likes' => 29, 'shares' => 22,
            'comments' => [],
        ],
        [
            'official' => false, 'author' => 'Josefina Marbella', 'barangay' => 'Baligang', 'category' => null,
            'time' => '1 day ago', 'body' => 'Gusto ko lang po magpasalamat sa MSWDO at OSCA sa mabilis na pag-asikaso ng aking social pension application. Simple lang pero malaking tulong na po sa amin. Maraming salamat po talaga! 🙏',
            'image' => null, 'video' => false,
            'likes' => 83, 'shares' => 4,
            'comments' => [
                ['author' => 'Lourdes L. Llana', 'body' => 'Salamat din po sa patuloy na tiwala sa aming serbisyo, Nanay Josefina! 💙', 'time' => '20 hrs ago', 'likes' => 9, 'liked' => false],
            ],
        ],
        [
            'official' => false, 'author' => 'Angelica Fajardo', 'barangay' => 'Mina', 'category' => null,
            'time' => '2 days ago', 'body' => 'Coverage ng Bakuna Eskwela sa aming paaralan kanina! Salamat sa mga nurse ng RHU at sa mga magulang na pumirma ng consent form. 💉📚',
            'image' => 'camalig-rafts.jpg', 'video' => true,
            'likes' => 61, 'shares' => 9,
            'comments' => [],
        ],
        [
            'official' => true, 'author' => 'Camalig LGU', 'barangay' => null, 'category' => 'Public Service',
            'time' => 'Posted 5 days ago', 'body' => 'Maaari na pong bayaran online ang processing fees ng inyong document requests gamit ang GCash — hindi na kailangang pumila pa sa Municipal Hall.',
            'image' => 'camalig-church.jpg', 'video' => false,
            'likes' => 98, 'shares' => 27,
            'comments' => [],
        ],
        [
            'official' => false, 'author' => 'Teresita Salazar', 'barangay' => 'Sumlang', 'category' => null,
            'time' => '4 days ago', 'body' => 'Tanong lang po, kailan po ulit ang susunod na free medical mission? Gusto ko sanang isama ang lola ko na senior citizen. Salamat po sa sasagot!',
            'image' => null, 'video' => false,
            'likes' => 12, 'shares' => 1,
            'comments' => [
                ['author' => 'Camalig LGU', 'body' => 'Magandang araw po! Target po namin ang susunod na medical mission sa Brgy. Bongabong sa susunod na buwan. Aabisuhan po namin dito sa Balita.', 'time' => '3 days ago', 'likes' => 5, 'liked' => false],
            ],
        ],
        [
            'official' => true, 'author' => 'Camalig LGU', 'barangay' => null, 'category' => 'Advisory',
            'time' => 'Posted 1 week ago', 'body' => 'Nananatili sa Alert Level 3 ang Bulkang Mayon ayon sa PHIVOLCS. Bawal pa rin pumasok sa 6-km permanent danger zone. Pinapaalalahanan ang mga residente ng Anoling, Quirangay, Sua at Tumpa na sundan ang mga update mula sa MDRRMO, lalo na kapag malakas ang ulan dahil sa banta ng lahar.',
            'image' => 'camalig-rafts.jpg', 'video' => false,
            'likes' => 74, 'shares' => 35,
            'comments' => [],
        ],
    ],

];
