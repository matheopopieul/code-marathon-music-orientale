<?php

namespace Database\Seeders;

use App\Models\Article;

use Faker\Factory;
use Illuminate\Database\Seeder;

class ArticlesSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Factory::create('fr_FR');

        for ($i = 1; $i <= 50; $i++) {

            $titreOriental = $faker->randomElement([
                'Nuit de raï à Oran',
                'Maqâm sur le toit de Tunis',
                'Chaâbi dans les ruelles de la Casbah',
                'Baladi sous les lanternes du Caire',
                'Tarab au bord de la Méditerranée',
                'Oud et qanun au café',
                'Danse orientale et darbuka',
                'Session improvisée de maqâm',
                'Raï moderne et héritage ancien',
                'Festival de musique arabe à la plage',
            ]);

            $resumeOriental = $faker->randomElement([
                "Une performance de musique orientale mêlant oud, violon et percussions dans une ambiance intimiste.",
                "Un concert où le raï rencontre le chaâbi et le tarab, entre nostalgie et énergie de fête.",
                "Une soirée consacrée aux maqâm-s classiques, entre improvisations et chants populaires.",
                "Un groupe réinvente les rythmes orientaux avec des arrangements modernes.",
                "Un voyage musical des cafés d’Alger aux terrasses de Beyrouth en passant par Le Caire.",
            ]);

            $texteOriental = $faker->randomElement([
                "Dans une petite salle éclairée par des lanternes, la soirée s’ouvre sur un taqsim de oud, nu et fragile. La darbuka entre ensuite, posant un rythme baladi qui fait doucement bouger les épaules du public. Le chanteur invoque des mélodies inspirées de la musique arabe classique, mais laisse aussi la place à quelques influences de raï et de chaâbi. Chaque morceau devient un dialogue entre la tradition et la modernité, comme si les vieux cafés musicaux renaissaient le temps d’un concert.<br />",
                "Le groupe installe progressivement une atmosphère de tarab : longues introductions instrumentales, modulations surprenantes, ornementations vocales qui suspendent le temps. Le violon pleure puis sourit, le qanun déroule des cascades de notes, et la contrebasse maintient l’ensemble dans une pulsation douce. Le public, partagé entre contemplation et envie de chanter, accompagne parfois les refrains en chœur, comme dans les grandes nuits du Caire ou de Damas.<br />",
                "Sur scène, les musiciens enchaînent des pièces inspirées du maqâm hijaz, nahawand et bayati. Chaque mode apporte une couleur particulière : tantôt mélancolique, tantôt lumineuse, toujours profondément expressive. Les percussions alternent entre rythmes lents et grooves plus dansants, rappelant tour à tour les mariages du Maghreb et les soirées de dabké au Levant. La musique orientale se dévoile ici comme un langage commun entre plusieurs cultures.<br />",
            ]);

            $imageIndex = ($i % 9) ?: 9;

            Article::create([
                'titre' => $titreOriental,
                'resume' => $resumeOriental,
                'texte' => $texteOriental,
                'image' => "/images/img{$imageIndex}.jpg",
                'media' => "https://malik-dev.com/music/music-reggada-maroc.mp3",
                'user_id' => $faker->numberBetween(1, 50),
                'rythme_id' => $faker->numberBetween(1, 5),
                'accessibilite_id' => $faker->numberBetween(1, 5),
                'conclusion_id' => $faker->numberBetween(1, 5),
                'en_ligne' => $faker->numberBetween(0, 1),
                'nb_vues' => $faker->numberBetween(0, 20),
            ]);
        }
    }
    }
