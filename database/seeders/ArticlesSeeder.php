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

        Article::create([
            'titre' => "Au-delà des clichés : la musique orientale",
            'resume' => "Lorsqu’on parle de musique orientale, on pense souvent aux éléments suivants : les instruments traditionnels aux sonorités particulières, la culture des pays de l’Orient tels que le Maroc et l’Algérie, ou encore la danse orientale...",
            'texte' => "Lorsqu’on parle de musique orientale, on pense souvent aux éléments suivants : les instruments traditionnels aux sonorités particulières, la culture des pays de l’Orient tels que le Maroc et l’Algérie, ou encore la danse orientale, plus connue sous le nom de danse du ventre.

De base souvent associée à la religion musulmane, la musique orientale a beaucoup évolué au fil des années : l’arrivée du rap, les influences occidentales,.. de nombreux artistes ont su s’adapter aux nouveautés pour moderniser ce genre. 

Pour le côté traditionnel, nous pouvons par exemple citer Oum Kalthoum (chanteuse égyptienne du 20e siècle) très populaire pour avoir révolutionné la façon d’exprimer l’amour dans la musique : elle a neutralisé l’être aimé, abandonnant le masculin et le féminin, et mis l’accent sur les doutes et ses propres sentiments. 

Dans les années 1960, une jeune chanteuse égyptienne d’origine italienne est repérée par l’animateur radio Lucien Morisse : Iolanda Cristina Gigliotti, plus connue sous le nom de Dalida. En 1977, sa chanson Salma Ya Salama rencontre un franc succès en atteignant la troisième place du hit parade et la quatrième place des ventes en France, conquérant le cœur de ces derniers. 
Connu depuis les années 1970 dans son pays (l’Algérie), le chanteur Khaled s’installe en France en 1986 et continue sa carrière musicale, s’adaptant à la culture française sans abandonner sa propre identité. Connu comme l’ambassadeur du Raï dans le monde occidental, Khaled sort deux titres ancrés dans la tête de tous : Aïcha (1996) et C’est la vie (2012) qui a même été repris par le chanteur américano-portoricain Marc Anthony (Vivir Mi Vida). 

Il y a encore beaucoup d’artistes ayant participé à l’évolution de ce genre musical : aujourd’hui, on y retrouve du rap (par exemple dans Maghreb Gang) et de nombreux artistes populaires dans le monde (comme DJ Snake) participent à mettre en lumière ce dernier. 
Peu importe votre origine ou votre style musical préféré, vous trouverez forcément une chanson à votre goût !",
            'image' => '/images/oum_kalthoum.jpg',
            'media' => 'https://malik-dev.com/music/salma-ya-salama.mp3',
            "en_ligne" => 1,
            "nb_vues" => 31,
            "user_id" => 1,
            "rythme_id" => 4,
            "accessibilite_id" => 4,
            "conclusion_id" => 4,
        ]);

        Article::create([
            'titre' => "Entre traditions figées et modernité kitsch : l'impasse du son oriental",
            'resume' => "Souvent, la musique orientale, malgré ses nombreux aspects et ses particularités, peut rebuter les gens. 
Contrairement...",
            'texte' => "Souvent, la musique orientale, malgré ses nombreux aspects et ses particularités, peut rebuter les gens. 

Contrairement aux musiques occidentales qui privilégient une grande diversité instrumentale et des changements rythmiques plutôt fréquents, les sonorités orientales peuvent sembler très similaires d’une chanson à l’autre de par le manque de diversité des instruments (bien que très riches en eux-mêmes). La prédominance de mélodies répétitives donnent à ces musiques un aspect monotone aux yeux des non-connaisseurs, rendant l’écoute plus compliquée.

La différence de culture est également un obstacle majeur : le fossé culturel entre l’Orient et l’Occident est tel que les auditeurs ont tendance à manquer certaines références qui permettent de comprendre la musique dans son entièreté. La barrière de la langue, empêchant la compréhension des paroles, renforce ce sentiment de “blocage”.

Vous voulez des musiques entraînantes ? Méfiez-vous ! Ces musiques sont souvent mélancoliques, basées sur la douleur et la nostalgie (en prenant par exemple les chansons d’Oum Kalthoum). Sinon, à l’extrême, ces musiques font très “mariage” (des classiques considérés comme l’équivalent de notre Madison) et ce n’est pas au goût de tout le monde.
Se moderniser, c’est bien ; mais il faut savoir le faire sans manquer d’originalité : maintenant, les artistes ont tendance à se répéter, copiant les codes de la pop occidentale tout en y intégrant des clichés traditionnels. Cette méthode entraîne souvent la création de musiques considérées comme “kitsch” ou “datées”. Plutôt que de créer un mélange authentique entre modernité et tradition, ces œuvres semblent souvent “vides” et dénaturent l’héritage musical sans vraiment apporter d’éléments qualitatifs de la pop occidentale : ce système renforce donc généralement les stéréotypes ainsi que les jugements que les artistes eux-mêmes cherchent, en théorie, à dépasser. 
",
            'image' => '/images/instruments.jpg',
            'media' => 'https://malik-dev.com/music/salma-ya-salama.mp3',
            "en_ligne" => 1,
            "nb_vues" => 13,
            "user_id" => 1,
            "rythme_id" => 1,
            "accessibilite_id" => 1,
            "conclusion_id" => 1,
        ]);
    }
}
