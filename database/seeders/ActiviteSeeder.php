<?php

namespace Database\Seeders;

use App\Models\Activite;
use Illuminate\Database\Seeder;

class ActiviteSeeder extends Seeder
{
    public function run(): void
    {
        $activites = [
            // PARIS
            [
                'nom'            => 'Croisière sur la Seine',
                'nom_ar'         => 'رحلة بحرية في نهر السين',
                'type'           => 'culturel',
                'prix'           => 15.00,
                'horaire'        => '10:00 - 22:00',
                'description'    => 'Découvrez les monuments de Paris depuis le fleuve.',
                'description_ar' => 'اكتشف معالم باريس من النهر.',
                'destination'    => 'Paris',
                'destination_ar' => 'باريس',
                'latitude'       => 48.8566,
                'longitude'      => 2.3428,
                'est_actif'      => true
            ],
            [
                'nom'            => 'Dîner à Montmartre',
                'nom_ar'         => 'عشاء في مونمارتر',
                'type'           => 'detente',
                'prix'           => 40.00,
                'horaire'        => '19:00 - 23:00',
                'description'    => 'Une soirée romantique dans le quartier des artistes.',
                'description_ar' => 'سهرة رومانسية في حي الفنانين.',
                'destination'    => 'Paris',
                'destination_ar' => 'باريس',
                'latitude'       => 48.8867,
                'longitude'      => 2.3431,
                'est_actif'      => true
            ],
           [
    'nom'            => 'Cours de cuisine française',
    'nom_ar'         => 'دورة في الطبخ الفرنسي',
    'type'           => 'gastronomie',
    'prix'           => 75.00,
    'horaire'        => '10:00 - 13:00',
    'description'    => 'Apprenez à préparer des plats traditionnels français.',
    'description_ar' => 'تعلم إعداد الأطباق الفرنسية التقليدية.',
    'destination'    => 'Paris',
    'destination_ar' => 'باريس',
    'latitude'       => 48.8566,
    'longitude'      => 2.3522,
    'est_actif'      => true
],

[
    'nom'            => 'Dégustation de vins',
    'nom_ar'         => 'تذوق النبيذ',
    'type'           => 'gastronomie',
    'prix'           => 45.00,
    'horaire'        => '18:00 - 20:00',
    'description'    => 'Découvrez les meilleurs vins français.',
    'description_ar' => 'اكتشف أفضل أنواع النبيذ الفرنسية.',
    'destination'    => 'Paris',
    'destination_ar' => 'باريس',
    'latitude'       => 48.8600,
    'longitude'      => 2.3400,
    'est_actif'      => true
],

[
    'nom'            => 'Spectacle au Moulin Rouge',
    'nom_ar'         => 'عرض مولان روج',
    'type'           => 'culturel',
    'prix'           => 120.00,
    'horaire'        => '21:00 - 23:00',
    'description'    => 'Profitez du célèbre cabaret parisien.',
    'description_ar' => 'استمتع بأشهر عروض الكباريه في باريس.',
    'destination'    => 'Paris',
    'destination_ar' => 'باريس',
    'latitude'       => 48.8841,
    'longitude'      => 2.3324,
    'est_actif'      => true
],

[
    'nom'            => 'Tour en bus touristique',
    'nom_ar'         => 'جولة بالحافلة السياحية',
    'type'           => 'touristique',
    'prix'           => 35.00,
    'horaire'        => '09:00 - 18:00',
    'description'    => 'Découvrez les principaux monuments de Paris.',
    'description_ar' => 'اكتشف أهم معالم باريس السياحية.',
    'destination'    => 'Paris',
    'destination_ar' => 'باريس',
    'latitude'       => 48.8584,
    'longitude'      => 2.2945,
    'est_actif'      => true
],

[
    'nom'            => 'Séance photo à la Tour Eiffel',
    'nom_ar'         => 'جلسة تصوير عند برج إيفل',
    'type'           => 'detente',
    'prix'           => 30.00,
    'horaire'        => '08:00 - 19:00',
    'description'    => 'Immortalisez votre séjour avec un photographe professionnel.',
    'description_ar' => 'وثق رحلتك مع مصور محترف.',
    'destination'    => 'Paris',
    'destination_ar' => 'باريس',
    'latitude'       => 48.8584,
    'longitude'      => 2.2945,
    'est_actif'      => true
],

[
    'nom'            => 'Balade à vélo',
    'nom_ar'         => 'جولة بالدراجة',
    'type'           => 'sport',
    'prix'           => 20.00,
    'horaire'        => '09:00 - 17:00',
    'description'    => 'Explorez Paris à vélo avec un guide.',
    'description_ar' => 'استكشف باريس بالدراجة مع مرشد سياحي.',
    'destination'    => 'Paris',
    'destination_ar' => 'باريس',
    'latitude'       => 48.8650,
    'longitude'      => 2.3500,
    'est_actif'      => true
],

[
    'nom'            => 'Croisière avec dîner',
    'nom_ar'         => 'رحلة بحرية مع عشاء',
    'type'           => 'romantique',
    'prix'           => 95.00,
    'horaire'        => '19:30 - 22:30',
    'description'    => 'Dîner gastronomique sur la Seine.',
    'description_ar' => 'عشاء فاخر على نهر السين.',
    'destination'    => 'Paris',
    'destination_ar' => 'باريس',
    'latitude'       => 48.8570,
    'longitude'      => 2.3410,
    'est_actif'      => true
],

[
    'nom'            => 'Atelier de parfumerie',
    'nom_ar'         => 'ورشة صناعة العطور',
    'type'           => 'culturel',
    'prix'           => 60.00,
    'horaire'        => '14:00 - 16:00',
    'description'    => 'Créez votre propre parfum parisien.',
    'description_ar' => 'اصنع عطرك الباريسي الخاص.',
    'destination'    => 'Paris',
    'destination_ar' => 'باريس',
    'latitude'       => 48.8700,
    'longitude'      => 2.3300,
    'est_actif'      => true
],

[
    'nom'            => 'Shopping aux Galeries Lafayette',
    'nom_ar'         => 'التسوق في غاليري لافاييت',
    'type'           => 'shopping',
    'prix'           => 0.00,
    'horaire'        => '10:00 - 20:30',
    'description'    => 'Profitez des boutiques de luxe parisiennes.',
    'description_ar' => 'استمتع بالتسوق في أشهر المتاجر الباريسية.',
    'destination'    => 'Paris',
    'destination_ar' => 'باريس',
    'latitude'       => 48.8738,
    'longitude'      => 2.3324,
    'est_actif'      => true
],

[
    'nom'            => 'Escape Game Paris',
    'nom_ar'         => 'لعبة الهروب',
    'type'           => 'aventure',
    'prix'           => 25.00,
    'horaire'        => '11:00 - 22:00',
    'description'    => 'Résolvez des énigmes en équipe.',
    'description_ar' => 'حل الألغاز ضمن فريق.',
    'destination'    => 'Paris',
    'destination_ar' => 'باريس',
    'latitude'       => 48.8610,
    'longitude'      => 2.3490,
    'est_actif'      => true
],

            // MARRAKECH
            [
                'nom'            => 'Vol en montgolfière',
                'nom_ar'         => 'رحلة بالمنطاد',
                'type'           => 'sport',
                'prix'           => 180.00,
                'horaire'        => '06:00 - 09:00',
                'description'    => 'Survolez l\'Atlas au lever du soleil.',
                'description_ar' => 'حلق فوق جبال الأطلس عند شروق الشمس.',
                'destination'    => 'Marrakech',
                'destination_ar' => 'مراكش',
                'latitude'       => 31.6295,
                'longitude'      => -7.9811,
                'est_actif'      => true
            ],
            [
                'nom'            => 'Cours de cuisine marocaine',
                'nom_ar'         => 'دروس في الطبخ المغربي',
                'type'           => 'culturel',
                'prix'           => 35.00,
                'horaire'        => '10:00 - 14:00',
                'description'    => 'Apprenez à cuisiner un tajine traditionnel.',
                'description_ar' => 'تعلم كيفية طهي الطاجين التقليدي.',
                'destination'    => 'Marrakech',
                'destination_ar' => 'مراكش',
                'latitude'       => 31.6258,
                'longitude'      => -7.9891,
                'est_actif'      => true
            ],

            // DUBAI
            [
                'nom'            => 'Safari dans le désert',
                'nom_ar'         => 'سفاري في الصحراء',
                'type'           => 'sport',
                'prix'           => 60.00,
                'horaire'        => '15:00 - 21:00',
                'description'    => 'Dune bashing et dîner sous les étoiles.',
                'description_ar' => 'ركوب الكثبان الرملية وعشاء تحت النجوم.',
                'destination'    => 'Dubai',
                'destination_ar' => 'دبي',
                'latitude'       => 25.2048,
                'longitude'      => 55.2708,
                'est_actif'      => true
            ],
            // ===== NEW YORK =====
[
    'nom' => 'Central Park Picnic',
    'nom_ar' => 'نزهة في سنترال بارك',
    'type' => 'detente',
    'prix' => 10.00,
    'horaire' => '10:00 - 18:00',
    'description' => 'Relax in the heart of Manhattan.',
    'description_ar' => 'استرخِ في قلب مانهاتن.',
    'destination' => 'New York',
    'destination_ar' => 'نيويورك',
    'latitude' => 40.7851,
    'longitude' => -73.9683,
    'est_actif' => true,
],
[
    'nom' => 'Broadway Show',
    'nom_ar' => 'عرض برودواي',
    'type' => 'culturel',
    'prix' => 120.00,
    'horaire' => '18:00 - 22:00',
    'description' => 'Experience world-class theater.',
    'description_ar' => 'استمتع بعروض مسرحية عالمية.',
    'destination' => 'New York',
    'destination_ar' => 'نيويورك',
    'latitude' => 40.7590,
    'longitude' => -73.9845,
    'est_actif' => true,
],

// ===== LONDON =====
[
    'nom' => 'Thames River Cruise',
    'nom_ar' => 'رحلة نهر التايمز',
    'type' => 'culturel',
    'prix' => 25.00,
    'horaire' => '12:00 - 20:00',
    'description' => 'See London from the river.',
    'description_ar' => 'شاهد لندن من النهر.',
    'destination' => 'London',
    'destination_ar' => 'لندن',
    'latitude' => 51.5074,
    'longitude' => -0.1278,
    'est_actif' => true,
],

// ===== ROME =====
[
    'nom' => 'Italian Cooking Class',
    'nom_ar' => 'دروس الطبخ الإيطالي',
    'type' => 'culturel',
    'prix' => 55.00,
    'horaire' => '10:00 - 14:00',
    'description' => 'Learn authentic pasta making.',
    'description_ar' => 'تعلم صنع المعكرونة الإيطالية.',
    'destination' => 'Rome',
    'destination_ar' => 'روما',
    'latitude' => 41.9028,
    'longitude' => 12.4964,
    'est_actif' => true,
],

// ===== ISTANBUL =====
[
    'nom' => 'Bosporus Boat Tour',
    'nom_ar' => 'جولة في البوسفور',
    'type' => 'loisir',
    'prix' => 30.00,
    'horaire' => '09:00 - 17:00',
    'description' => 'Cruise between Europe and Asia.',
    'description_ar' => 'رحلة بين أوروبا وآسيا.',
    'destination' => 'Istanbul',
    'destination_ar' => 'إسطنبول',
    'latitude' => 41.0450,
    'longitude' => 29.0060,
    'est_actif' => true,
],

[
    'nom' => 'Surf à Agadir',
    'nom_ar' => 'ركوب الأمواج في أكادير',
    'type' => 'sport',
    'prix' => 30,
    'horaire' => '09:00 - 17:00',
    'description' => 'Cours de surf pour débutants et professionnels.',
    'description_ar' => 'دروس ركوب الأمواج للمبتدئين والمحترفين.',
    'destination' => 'Agadir',
    'destination_ar' => 'أكادير',
    'latitude' => 30.4278,
    'longitude' => -9.5981,
    'est_actif' => true,
],
[
    'nom' => 'Balade en calèche',
    'nom_ar' => 'جولة بالعربة',
    'type' => 'detente',
    'prix' => 20,
    'horaire' => '10:00 - 22:00',
    'description' => 'Découverte du centre-ville en calèche.',
    'description_ar' => 'اكتشاف وسط المدينة بالعربة.',
    'destination' => 'Marrakech',
    'destination_ar' => 'مراكش',
    'latitude' => 31.6295,
    'longitude' => -7.9811,
    'est_actif' => true,
],
[
    'nom' => 'Visite guidée de la Médina',
    'nom_ar' => 'جولة إرشادية في المدينة القديمة',
    'type' => 'culturel',
    'prix' => 15,
    'horaire' => '09:00 - 16:00',
    'description' => 'Explorez l’histoire de Fès avec un guide.',
    'description_ar' => 'استكشف تاريخ فاس مع مرشد سياحي.',
    'destination' => 'Fes',
    'destination_ar' => 'فاس',
    'latitude' => 34.0623,
    'longitude' => -4.9760,
    'est_actif' => true,
],
[
    'nom' => 'Excursion à Cap Spartel',
    'nom_ar' => 'رحلة إلى رأس سبارطيل',
    'type' => 'nature',
    'prix' => 18,
    'horaire' => '10:00 - 15:00',
    'description' => 'Découverte des paysages côtiers de Tanger.',
    'description_ar' => 'اكتشاف المناظر الساحلية في طنجة.',
    'destination' => 'Tanger',
    'destination_ar' => 'طنجة',
    'latitude' => 35.7846,
    'longitude' => -5.9345,
    'est_actif' => true,
],
        ];

        foreach ($activites as $a) {
            Activite::updateOrCreate(['nom' => $a['nom']], $a);
        }
    }
}