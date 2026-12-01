<?php
// ===== All pictures of the site in one place =====
// Free photos from Wikimedia Commons (https://commons.wikimedia.org).
// To change a picture, change only its link here - every page will use the new one.
//
// Usage on a page:
//   1) at the top:  $images = require "includes/images.php";
//   2) in HTML:     put $images["helsinki"] into the src of an img tag

$wiki = "https://thumb.wikimedia.org/wikipedia/commons/thumb";

return [
    "helsinki"    => "$wiki/c/c2/Helsinki_Senate_Square_and_Helsinki_Cathedral_in_May_2026.jpg/1280px-Helsinki_Senate_Square_and_Helsinki_Cathedral_in_May_2026.jpg",
    "harbour"     => "$wiki/2/29/Ferry_terminal_South_Harbour._Helsinki%2C_Finland.jpg/1280px-Ferry_terminal_South_Harbour._Helsinki%2C_Finland.jpg",
    "suomenlinna" => "$wiki/d/da/Suomenlinna.jpg/1280px-Suomenlinna.jpg",
    "aurora"      => "$wiki/1/1e/Northern_lights_band_swirls_above_Vuopajanniemi%2C_Inari%2C_Lapland%2C_Finland%2C_2018_March.jpg/1280px-Northern_lights_band_swirls_above_Vuopajanniemi%2C_Inari%2C_Lapland%2C_Finland%2C_2018_March.jpg",
    "aurora2"     => "$wiki/6/66/Aurora_borealis_over_Saana_fell.jpg/1280px-Aurora_borealis_over_Saana_fell.jpg",
    "santa"       => "$wiki/b/bd/Santa_Claus_Village_%285306867729%29.jpg/1280px-Santa_Claus_Village_%285306867729%29.jpg",
    "saimaa"      => "$wiki/8/8d/Typical_rocky_shores_of_Lake_Saimaa.jpg/1280px-Typical_rocky_shores_of_Lake_Saimaa.jpg",
    "saimaa2"     => "$wiki/f/fd/Lake_Saimaa_aerial.jpg/1280px-Lake_Saimaa_aerial.jpg",
    "koli"        => "$wiki/c/cc/Koli_National_Park%2C_Finland_%2852164949338%29.jpg/1280px-Koli_National_Park%2C_Finland_%2852164949338%29.jpg",
    "turku"       => "$wiki/2/25/Turku_Castle_in_September_2024.jpg/1280px-Turku_Castle_in_September_2024.jpg",
    "sauna"       => "$wiki/d/d3/Lakeside_sauna_1950_%28JOKAMT2Ma41-1%29.tif/lossy-page1-1280px-Lakeside_sauna_1950_%28JOKAMT2Ma41-1%29.tif.jpg",
];
