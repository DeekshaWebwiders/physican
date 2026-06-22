<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountriesTableSeeder extends Seeder
{
    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        DB::table('countries')->delete();
        
        DB::table('countries')->insert(
            array(
                0 => 
                array (
                    'code' => 'AF',
                    'id' => 1,
                    'name' => 'Afghanistan',
                    'phone_code' => '+93',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                1 => 
                array (
                    'code' => 'AL',
                    'id' => 2,
                    'name' => 'Albania',
                    'phone_code' => '+355',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                2 => 
                array (
                    'code' => 'DZ',
                    'id' => 3,
                    'name' => 'Algeria',
                    'phone_code' => '+213',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                3 => 
                array (
                    'code' => 'AS',
                    'id' => 4,
                    'name' => 'American Samoa',
                    'phone_code' => '+1684',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                4 => 
                array (
                    'code' => 'AD',
                    'id' => 5,
                    'name' => 'Andorra',
                    'phone_code' => '+376',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                5 => 
                array (
                    'code' => 'AO',
                    'id' => 6,
                    'name' => 'Angola',
                    'phone_code' => '+244',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                6 => 
                array (
                    'code' => 'AI',
                    'id' => 7,
                    'name' => 'Anguilla',
                    'phone_code' => '+1264',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                7 => 
                array (
                    'code' => 'AQ',
                    'id' => 8,
                    'name' => 'Antarctica',
                    'phone_code' => '+672',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                8 => 
                array (
                    'code' => 'AG',
                    'id' => 9,
                    'name' => 'Antigua And Barbuda',
                    'phone_code' => '+1268',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                9 => 
                array (
                    'code' => 'AR',
                    'id' => 10,
                    'name' => 'Argentina',
                    'phone_code' => '+54',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                10 => 
                array (
                    'code' => 'AM',
                    'id' => 11,
                    'name' => 'Armenia',
                    'phone_code' => '+374',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                11 => 
                array (
                    'code' => 'AW',
                    'id' => 12,
                    'name' => 'Aruba',
                    'phone_code' => '+297',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                12 => 
                array (
                    'code' => 'AU',
                    'id' => 13,
                    'name' => 'Australia',
                    'phone_code' => '+61',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                13 => 
                array (
                    'code' => 'AT',
                    'id' => 14,
                    'name' => 'Austria',
                    'phone_code' => '+43',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                14 => 
                array (
                    'code' => 'AZ',
                    'id' => 15,
                    'name' => 'Azerbaijan',
                    'phone_code' => '+994',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                15 => 
                array (
                    'code' => 'BS',
                    'id' => 16,
                    'name' => 'Bahamas The',
                    'phone_code' => '+1242',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                16 => 
                array (
                    'code' => 'BH',
                    'id' => 17,
                    'name' => 'Bahrain',
                    'phone_code' => '+973',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                17 => 
                array (
                    'code' => 'BD',
                    'id' => 18,
                    'name' => 'Bangladesh',
                    'phone_code' => '+880',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                18 => 
                array (
                    'code' => 'BB',
                    'id' => 19,
                    'name' => 'Barbados',
                    'phone_code' => '+1246',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                19 => 
                array (
                    'code' => 'BY',
                    'id' => 20,
                    'name' => 'Belarus',
                    'phone_code' => '+375',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                20 => 
                array (
                    'code' => 'BE',
                    'id' => 21,
                    'name' => 'Belgium',
                    'phone_code' => '+32',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                21 => 
                array (
                    'code' => 'BZ',
                    'id' => 22,
                    'name' => 'Belize',
                    'phone_code' => '+501',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                22 => 
                array (
                    'code' => 'BJ',
                    'id' => 23,
                    'name' => 'Benin',
                    'phone_code' => '+229',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                23 => 
                array (
                    'code' => 'BM',
                    'id' => 24,
                    'name' => 'Bermuda',
                    'phone_code' => '+1441',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                24 => 
                array (
                    'code' => 'BT',
                    'id' => 25,
                    'name' => 'Bhutan',
                    'phone_code' => '+975',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                25 => 
                array (
                    'code' => 'BO',
                    'id' => 26,
                    'name' => 'Bolivia',
                    'phone_code' => '+591',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                26 => 
                array (
                    'code' => 'BA',
                    'id' => 27,
                    'name' => 'Bosnia and Herzegovina',
                    'phone_code' => '+387',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                27 => 
                array (
                    'code' => 'BW',
                    'id' => 28,
                    'name' => 'Botswana',
                    'phone_code' => '+267',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                28 => 
                array (
                    'code' => 'BV',
                    'id' => 29,
                    'name' => 'Bouvet Island',
                    'phone_code' => '+55',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                29 => 
                array (
                    'code' => 'BR',
                    'id' => 30,
                    'name' => 'Brazil',
                    'phone_code' => '+55',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                30 => 
                array (
                    'code' => 'IO',
                    'id' => 31,
                    'name' => 'British Indian Ocean Territory',
                    'phone_code' => '+246',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                31 => 
                array (
                    'code' => 'BN',
                    'id' => 32,
                    'name' => 'Brunei',
                    'phone_code' => '+673',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                32 => 
                array (
                    'code' => 'BG',
                    'id' => 33,
                    'name' => 'Bulgaria',
                    'phone_code' => '+359',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                33 => 
                array (
                    'code' => 'BF',
                    'id' => 34,
                    'name' => 'Burkina Faso',
                    'phone_code' => '+226',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                34 => 
                array (
                    'code' => 'BI',
                    'id' => 35,
                    'name' => 'Burundi',
                    'phone_code' => '+257',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                35 => 
                array (
                    'code' => 'KH',
                    'id' => 36,
                    'name' => 'Cambodia',
                    'phone_code' => '+855',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                36 => 
                array (
                    'code' => 'CM',
                    'id' => 37,
                    'name' => 'Cameroon',
                    'phone_code' => '+237',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                37 => 
                array (
                    'code' => 'CA',
                    'id' => 38,
                    'name' => 'Canada',
                    'phone_code' => '+1',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ),
                38 => 
                array (
                    'code' => 'CV',
                    'id' => 39,
                    'name' => 'Cape Verde',
                    'phone_code' => '+238',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                39 => 
                array (
                    'code' => 'KY',
                    'id' => 40,
                    'name' => 'Cayman Islands',
                    'phone_code' => '+1345',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                40 => 
                array (
                    'code' => 'CF',
                    'id' => 41,
                    'name' => 'Central African Republic',
                    'phone_code' => '+236',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                41 => 
                array (
                    'code' => 'TD',
                    'id' => 42,
                    'name' => 'Chad',
                    'phone_code' => '+235',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                42 => 
                array (
                    'code' => 'CL',
                    'id' => 43,
                    'name' => 'Chile',
                    'phone_code' => '+56',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                43 => 
                array (
                    'code' => 'CN',
                    'id' => 44,
                    'name' => 'China',
                    'phone_code' => '+86',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                44 => 
                array (
                    'code' => 'CX',
                    'id' => 45,
                    'name' => 'Christmas Island',
                    'phone_code' => '+61',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                45 => 
                array (
                    'code' => 'CC',
                    'id' => 46,
                    'name' => 'Cocos (Keeling) Islands',
                    'phone_code' => '+672',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                46 => 
                array (
                    'code' => 'CO',
                    'id' => 47,
                    'name' => 'Colombia',
                    'phone_code' => '+57',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                47 => 
                array (
                    'code' => 'KM',
                    'id' => 48,
                    'name' => 'Comoros',
                    'phone_code' => '+269',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                48 => 
                array (
                    'code' => 'CG',
                    'id' => 49,
                    'name' => 'Republic Of The Congo',
                    'phone_code' => '+242',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                49 => 
                array (
                    'code' => 'CD',
                    'id' => 50,
                    'name' => 'Democratic Republic Of The Congo',
                    'phone_code' => '+242',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                50 => 
                array (
                    'code' => 'CK',
                    'id' => 51,
                    'name' => 'Cook Islands',
                    'phone_code' => '+682',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                51 => 
                array (
                    'code' => 'CR',
                    'id' => 52,
                    'name' => 'Costa Rica',
                    'phone_code' => '+506',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                52 => 
                array (
                    'code' => 'CI',
                    'id' => 53,
                    'name' => 'Cote D\'Ivoire (Ivory Coast)',
                    'phone_code' => '+225',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                53 => 
                array (
                    'code' => 'HR',
                    'id' => 54,
                    'name' => 'Croatia (Hrvatska)',
                    'phone_code' => '+385',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                54 => 
                array (
                    'code' => 'CU',
                    'id' => 55,
                    'name' => 'Cuba',
                    'phone_code' => '+53',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                55 => 
                array (
                    'code' => 'CY',
                    'id' => 56,
                    'name' => 'Cyprus',
                    'phone_code' => '+357',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                56 => 
                array (
                    'code' => 'CZ',
                    'id' => 57,
                    'name' => 'Czech Republic',
                    'phone_code' => '+420',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                57 => 
                array (
                    'code' => 'DK',
                    'id' => 58,
                    'name' => 'Denmark',
                    'phone_code' => '+45',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                58 => 
                array (
                    'code' => 'DJ',
                    'id' => 59,
                    'name' => 'Djibouti',
                    'phone_code' => '+253',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                59 => 
                array (
                    'code' => 'DM',
                    'id' => 60,
                    'name' => 'Dominica',
                    'phone_code' => '+1767',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                60 => 
                array (
                    'code' => 'DO',
                    'id' => 61,
                    'name' => 'Dominican Republic',
                    'phone_code' => '+1809',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                61 => 
                array (
                    'code' => 'TP',
                    'id' => 62,
                    'name' => 'East Timor',
                    'phone_code' => '+670',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                62 => 
                array (
                    'code' => 'EC',
                    'id' => 63,
                    'name' => 'Ecuador',
                    'phone_code' => '+593',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                63 => 
                array (
                    'code' => 'EG',
                    'id' => 64,
                    'name' => 'Egypt',
                    'phone_code' => '+20',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                64 => 
                array (
                    'code' => 'SV',
                    'id' => 65,
                    'name' => 'El Salvador',
                    'phone_code' => '+503',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                65 => 
                array (
                    'code' => 'GQ',
                    'id' => 66,
                    'name' => 'Equatorial Guinea',
                    'phone_code' => '+240',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                66 => 
                array (
                    'code' => 'ER',
                    'id' => 67,
                    'name' => 'Eritrea',
                    'phone_code' => '+291',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                67 => 
                array (
                    'code' => 'EE',
                    'id' => 68,
                    'name' => 'Estonia',
                    'phone_code' => '+372',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                68 => 
                array (
                    'code' => 'ET',
                    'id' => 69,
                    'name' => 'Ethiopia',
                    'phone_code' => '+251',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                69 => 
                array (
                    'code' => 'XA',
                    'id' => 70,
                    'name' => 'External Territories of Australia',
                    'phone_code' => '+61',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                70 => 
                array (
                    'code' => 'FK',
                    'id' => 71,
                    'name' => 'Falkland Islands',
                    'phone_code' => '+500',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                71 => 
                array (
                    'code' => 'FO',
                    'id' => 72,
                    'name' => 'Faroe Islands',
                    'phone_code' => '+298',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                72 => 
                array (
                    'code' => 'FJ',
                    'id' => 73,
                    'name' => 'Fiji Islands',
                    'phone_code' => '+679',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                73 => 
                array (
                    'code' => 'FI',
                    'id' => 74,
                    'name' => 'Finland',
                    'phone_code' => '+358',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                74 => 
                array (
                    'code' => 'FR',
                    'id' => 75,
                    'name' => 'France',
                    'phone_code' => '+33',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                75 => 
                array (
                    'code' => 'GF',
                    'id' => 76,
                    'name' => 'French Guiana',
                    'phone_code' => '+594',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                76 => 
                array (
                    'code' => 'PF',
                    'id' => 77,
                    'name' => 'French Polynesia',
                    'phone_code' => '+689',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                77 => 
                array (
                    'code' => 'TF',
                    'id' => 78,
                    'name' => 'French Southern Territories',
                    'phone_code' => '+262',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                78 => 
                array (
                    'code' => 'GA',
                    'id' => 79,
                    'name' => 'Gabon',
                    'phone_code' => '+241',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                79 => 
                array (
                    'code' => 'GM',
                    'id' => 80,
                    'name' => 'Gambia The',
                    'phone_code' => '+220',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                80 => 
                array (
                    'code' => 'GE',
                    'id' => 81,
                    'name' => 'Georgia',
                    'phone_code' => '+995',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                81 => 
                array (
                    'code' => 'DE',
                    'id' => 82,
                    'name' => 'Germany',
                    'phone_code' => '+49',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                82 => 
                array (
                    'code' => 'GH',
                    'id' => 83,
                    'name' => 'Ghana',
                    'phone_code' => '+233',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                83 => 
                array (
                    'code' => 'GI',
                    'id' => 84,
                    'name' => 'Gibraltar',
                    'phone_code' => '+350',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                84 => 
                array (
                    'code' => 'GR',
                    'id' => 85,
                    'name' => 'Greece',
                    'phone_code' => '+30',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                85 => 
                array (
                    'code' => 'GL',
                    'id' => 86,
                    'name' => 'Greenland',
                    'phone_code' => '+299',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                86 => 
                array (
                    'code' => 'GD',
                    'id' => 87,
                    'name' => 'Grenada',
                    'phone_code' => '+1473',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                87 => 
                array (
                    'code' => 'GP',
                    'id' => 88,
                    'name' => 'Guadeloupe',
                    'phone_code' => '+590',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                88 => 
                array (
                    'code' => 'GU',
                    'id' => 89,
                    'name' => 'Guam',
                    'phone_code' => '+1671',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                89 => 
                array (
                    'code' => 'GT',
                    'id' => 90,
                    'name' => 'Guatemala',
                    'phone_code' => '+502',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                90 => 
                array (
                    'code' => 'XU',
                    'id' => 91,
                    'name' => 'Guernsey and Alderney',
                    'phone_code' => '+44',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                91 => 
                array (
                    'code' => 'GN',
                    'id' => 92,
                    'name' => 'Guinea',
                    'phone_code' => '+224',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                92 => 
                array (
                    'code' => 'GW',
                    'id' => 93,
                    'name' => 'Guinea-Bissau',
                    'phone_code' => '+245',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                93 => 
                array (
                    'code' => 'GY',
                    'id' => 94,
                    'name' => 'Guyana',
                    'phone_code' => '+592',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                94 => 
                array (
                    'code' => 'HT',
                    'id' => 95,
                    'name' => 'Haiti',
                    'phone_code' => '+509',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                95 => 
                array (
                    'code' => 'HM',
                    'id' => 96,
                    'name' => 'Heard and McDonald Islands',
                    'phone_code' => '+672',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                96 => 
                array (
                    'code' => 'HN',
                    'id' => 97,
                    'name' => 'Honduras',
                    'phone_code' => '+504',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                97 => 
                array (
                    'code' => 'HK',
                    'id' => 98,
                    'name' => 'Hong Kong S.A.R.',
                    'phone_code' => '+852',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                98 => 
                array (
                    'code' => 'HU',
                    'id' => 99,
                    'name' => 'Hungary',
                    'phone_code' => '+36',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                99 => 
                array (
                    'code' => 'IS',
                    'id' => 100,
                    'name' => 'Iceland',
                    'phone_code' => '+354',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                100 => 
                array (
                    'code' => 'IN',
                    'id' => 101,
                    'name' => 'India',
                    'phone_code' => '+91',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                101 => 
                array (
                    'code' => 'ID',
                    'id' => 102,
                    'name' => 'Indonesia',
                    'phone_code' => '+62',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                102 => 
                array (
                    'code' => 'IR',
                    'id' => 103,
                    'name' => 'Iran',
                    'phone_code' => '+98',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                103 => 
                array (
                    'code' => 'IQ',
                    'id' => 104,
                    'name' => 'Iraq',
                    'phone_code' => '+964',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                104 => 
                array (
                    'code' => 'IE',
                    'id' => 105,
                    'name' => 'Ireland',
                    'phone_code' => '+353',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                105 => 
                array (
                    'code' => 'IL',
                    'id' => 106,
                    'name' => 'Israel',
                    'phone_code' => '+972',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                106 => 
                array (
                    'code' => 'IT',
                    'id' => 107,
                    'name' => 'Italy',
                    'phone_code' => '+39',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                107 => 
                array (
                    'code' => 'JM',
                    'id' => 108,
                    'name' => 'Jamaica',
                    'phone_code' => '+1876',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                108 => 
                array (
                    'code' => 'JP',
                    'id' => 109,
                    'name' => 'Japan',
                    'phone_code' => '+81',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                109 => 
                array (
                    'code' => 'XJ',
                    'id' => 110,
                    'name' => 'Jersey',
                    'phone_code' => '+44',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                110 => 
                array (
                    'code' => 'JO',
                    'id' => 111,
                    'name' => 'Jordan',
                    'phone_code' => '+962',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                111 => 
                array (
                    'code' => 'KZ',
                    'id' => 112,
                    'name' => 'Kazakhstan',
                    'phone_code' => '+7',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                112 => 
                array (
                    'code' => 'KE',
                    'id' => 113,
                    'name' => 'Kenya',
                    'phone_code' => '+254',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                113 => 
                array (
                    'code' => 'KI',
                    'id' => 114,
                    'name' => 'Kiribati',
                    'phone_code' => '+686',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                114 => 
                array (
                    'code' => 'KP',
                    'id' => 115,
                    'name' => 'Korea North',
                    'phone_code' => '+850',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                115 => 
                array (
                    'code' => 'KR',
                    'id' => 116,
                    'name' => 'Korea South',
                    'phone_code' => '+82',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                116 => 
                array (
                    'code' => 'KW',
                    'id' => 117,
                    'name' => 'Kuwait',
                    'phone_code' => '+965',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                117 => 
                array (
                    'code' => 'KG',
                    'id' => 118,
                    'name' => 'Kyrgyzstan',
                    'phone_code' => '+996',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                118 => 
                array (
                    'code' => 'LA',
                    'id' => 119,
                    'name' => 'Laos',
                    'phone_code' => '+856',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                119 => 
                array (
                    'code' => 'LV',
                    'id' => 120,
                    'name' => 'Latvia',
                    'phone_code' => '+371',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                120 => 
                array (
                    'code' => 'LB',
                    'id' => 121,
                    'name' => 'Lebanon',
                    'phone_code' => '+961',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                121 => 
                array (
                    'code' => 'LS',
                    'id' => 122,
                    'name' => 'Lesotho',
                    'phone_code' => '+266',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                122 => 
                array (
                    'code' => 'LR',
                    'id' => 123,
                    'name' => 'Liberia',
                    'phone_code' => '+231',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                123 => 
                array (
                    'code' => 'LY',
                    'id' => 124,
                    'name' => 'Libya',
                    'phone_code' => '+218',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                124 => 
                array (
                    'code' => 'LI',
                    'id' => 125,
                    'name' => 'Liechtenstein',
                    'phone_code' => '+423',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                125 => 
                array (
                    'code' => 'LT',
                    'id' => 126,
                    'name' => 'Lithuania',
                    'phone_code' => '+370',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                126 => 
                array (
                    'code' => 'LU',
                    'id' => 127,
                    'name' => 'Luxembourg',
                    'phone_code' => '+352',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                127 => 
                array (
                    'code' => 'MO',
                    'id' => 128,
                    'name' => 'Macau S.A.R.',
                    'phone_code' => '+853',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                128 => 
                array (
                    'code' => 'MK',
                    'id' => 129,
                    'name' => 'Macedonia',
                    'phone_code' => '+389',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                129 => 
                array (
                    'code' => 'MG',
                    'id' => 130,
                    'name' => 'Madagascar',
                    'phone_code' => '+261',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                130 => 
                array (
                    'code' => 'MW',
                    'id' => 131,
                    'name' => 'Malawi',
                    'phone_code' => '+265',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                131 => 
                array (
                    'code' => 'MY',
                    'id' => 132,
                    'name' => 'Malaysia',
                    'phone_code' => '+60',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                132 => 
                array (
                    'code' => 'MV',
                    'id' => 133,
                    'name' => 'Maldives',
                    'phone_code' => '+960',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                133 => 
                array (
                    'code' => 'ML',
                    'id' => 134,
                    'name' => 'Mali',
                    'phone_code' => '+223',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                134 => 
                array (
                    'code' => 'MT',
                    'id' => 135,
                    'name' => 'Malta',
                    'phone_code' => '+356',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                135 => 
                array (
                    'code' => 'XM',
                    'id' => 136,
                'name' => 'Man (Isle of)',
                    'phone_code' => '+44',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                136 => 
                array (
                    'code' => 'MH',
                    'id' => 137,
                    'name' => 'Marshall Islands',
                    'phone_code' => '+692',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                137 => 
                array (
                    'code' => 'MQ',
                    'id' => 138,
                    'name' => 'Martinique',
                    'phone_code' => '+596',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                138 => 
                array (
                    'code' => 'MR',
                    'id' => 139,
                    'name' => 'Mauritania',
                    'phone_code' => '+222',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                139 => 
                array (
                    'code' => 'MU',
                    'id' => 140,
                    'name' => 'Mauritius',
                    'phone_code' => '+230',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                140 => 
                array (
                    'code' => 'YT',
                    'id' => 141,
                    'name' => 'Mayotte',
                    'phone_code' => '+269',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                141 => 
                array (
                    'code' => 'MX',
                    'id' => 142,
                    'name' => 'Mexico',
                    'phone_code' => '+52',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                142 => 
                array (
                    'code' => 'FM',
                    'id' => 143,
                    'name' => 'Micronesia',
                    'phone_code' => '+691',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                143 => 
                array (
                    'code' => 'MD',
                    'id' => 144,
                    'name' => 'Moldova',
                    'phone_code' => '+373',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                144 => 
                array (
                    'code' => 'MC',
                    'id' => 145,
                    'name' => 'Monaco',
                    'phone_code' => '+377',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                145 => 
                array (
                    'code' => 'MN',
                    'id' => 146,
                    'name' => 'Mongolia',
                    'phone_code' => '+976',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                146 => 
                array (
                    'code' => 'MS',
                    'id' => 147,
                    'name' => 'Montserrat',
                    'phone_code' => '+1664',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                147 => 
                array (
                    'code' => 'MA',
                    'id' => 148,
                    'name' => 'Morocco',
                    'phone_code' => '+212',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                148 => 
                array (
                    'code' => 'MZ',
                    'id' => 149,
                    'name' => 'Mozambique',
                    'phone_code' => '+258',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                149 => 
                array (
                    'code' => 'MM',
                    'id' => 150,
                    'name' => 'Myanmar',
                    'phone_code' => '+95',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                150 => 
                array (
                    'code' => 'NA',
                    'id' => 151,
                    'name' => 'Namibia',
                    'phone_code' => '+264',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                151 => 
                array (
                    'code' => 'NR',
                    'id' => 152,
                    'name' => 'Nauru',
                    'phone_code' => '+674',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                152 => 
                array (
                    'code' => 'NP',
                    'id' => 153,
                    'name' => 'Nepal',
                    'phone_code' => '+977',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                153 => 
                array (
                    'code' => 'AN',
                    'id' => 154,
                    'name' => 'Netherlands Antilles',
                    'phone_code' => '+599',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                154 => 
                array (
                    'code' => 'NL',
                    'id' => 155,
                    'name' => 'Netherlands The',
                    'phone_code' => '+31',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                155 => 
                array (
                    'code' => 'NC',
                    'id' => 156,
                    'name' => 'New Caledonia',
                    'phone_code' => '+687',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                156 => 
                array (
                    'code' => 'NZ',
                    'id' => 157,
                    'name' => 'New Zealand',
                    'phone_code' => '+64',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                157 => 
                array (
                    'code' => 'NI',
                    'id' => 158,
                    'name' => 'Nicaragua',
                    'phone_code' => '+505',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                158 => 
                array (
                    'code' => 'NE',
                    'id' => 159,
                    'name' => 'Niger',
                    'phone_code' => '+227',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                159 => 
                array (
                    'code' => 'NG',
                    'id' => 160,
                    'name' => 'Nigeria',
                    'phone_code' => '+234',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                160 => 
                array (
                    'code' => 'NU',
                    'id' => 161,
                    'name' => 'Niue',
                    'phone_code' => '+683',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                161 => 
                array (
                    'code' => 'NF',
                    'id' => 162,
                    'name' => 'Norfolk Island',
                    'phone_code' => '+672',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                162 => 
                array (
                    'code' => 'MP',
                    'id' => 163,
                    'name' => 'Northern Mariana Islands',
                    'phone_code' => '+1670',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                163 => 
                array (
                    'code' => 'NO',
                    'id' => 164,
                    'name' => 'Norway',
                    'phone_code' => '+47',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                164 => 
                array (
                    'code' => 'OM',
                    'id' => 165,
                    'name' => 'Oman',
                    'phone_code' => '+968',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                165 => 
                array (
                    'code' => 'PK',
                    'id' => 166,
                    'name' => 'Pakistan',
                    'phone_code' => '+92',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                166 => 
                array (
                    'code' => 'PW',
                    'id' => 167,
                    'name' => 'Palau',
                    'phone_code' => '+680',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                167 => 
                array (
                    'code' => 'PS',
                    'id' => 168,
                    'name' => 'Palestinian Territory Occupied',
                    'phone_code' => '+970',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                168 => 
                array (
                    'code' => 'PA',
                    'id' => 169,
                    'name' => 'Panama',
                    'phone_code' => '+507',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                169 => 
                array (
                    'code' => 'PG',
                    'id' => 170,
                    'name' => 'Papua new Guinea',
                    'phone_code' => '+675',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                170 => 
                array (
                    'code' => 'PY',
                    'id' => 171,
                    'name' => 'Paraguay',
                    'phone_code' => '+595',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                171 => 
                array (
                    'code' => 'PE',
                    'id' => 172,
                    'name' => 'Peru',
                    'phone_code' => '+51',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                172 => 
                array (
                    'code' => 'PH',
                    'id' => 173,
                    'name' => 'Philippines',
                    'phone_code' => '+63',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                173 => 
                array (
                    'code' => 'PN',
                    'id' => 174,
                    'name' => 'Pitcairn Island',
                    'phone_code' => '+870',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                174 => 
                array (
                    'code' => 'PL',
                    'id' => 175,
                    'name' => 'Poland',
                    'phone_code' => '+48',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                175 => 
                array (
                    'code' => 'PT',
                    'id' => 176,
                    'name' => 'Portugal',
                    'phone_code' => '+351',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                176 => 
                array (
                    'code' => 'PR',
                    'id' => 177,
                    'name' => 'Puerto Rico',
                    'phone_code' => '+1787',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                177 => 
                array (
                    'code' => 'QA',
                    'id' => 178,
                    'name' => 'Qatar',
                    'phone_code' => '+974',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                178 => 
                array (
                    'code' => 'RE',
                    'id' => 179,
                    'name' => 'Reunion',
                    'phone_code' => '+262',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                179 => 
                array (
                    'code' => 'RO',
                    'id' => 180,
                    'name' => 'Romania',
                    'phone_code' => '+40',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                180 => 
                array (
                    'code' => 'RU',
                    'id' => 181,
                    'name' => 'Russia',
                    'phone_code' => '+70',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                181 => 
                array (
                    'code' => 'RW',
                    'id' => 182,
                    'name' => 'Rwanda',
                    'phone_code' => '+250',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                182 => 
                array (
                    'code' => 'SH',
                    'id' => 183,
                    'name' => 'Saint Helena',
                    'phone_code' => '+290',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                183 => 
                array (
                    'code' => 'KN',
                    'id' => 184,
                    'name' => 'Saint Kitts And Nevis',
                    'phone_code' => '+1869',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                184 => 
                array (
                    'code' => 'LC',
                    'id' => 185,
                    'name' => 'Saint Lucia',
                    'phone_code' => '+1758',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                185 => 
                array (
                    'code' => 'PM',
                    'id' => 186,
                    'name' => 'Saint Pierre and Miquelon',
                    'phone_code' => '+508',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                186 => 
                array (
                    'code' => 'VC',
                    'id' => 187,
                    'name' => 'Saint Vincent And The Grenadines',
                    'phone_code' => '+1784',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                187 => 
                array (
                    'code' => 'WS',
                    'id' => 188,
                    'name' => 'Samoa',
                    'phone_code' => '+684',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                188 => 
                array (
                    'code' => 'SM',
                    'id' => 189,
                    'name' => 'San Marino',
                    'phone_code' => '+378',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                189 => 
                array (
                    'code' => 'ST',
                    'id' => 190,
                    'name' => 'Sao Tome and Principe',
                    'phone_code' => '+239',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                190 => 
                array (
                    'code' => 'SA',
                    'id' => 191,
                    'name' => 'Saudi Arabia',
                    'phone_code' => '+966',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                191 => 
                array (
                    'code' => 'SN',
                    'id' => 192,
                    'name' => 'Senegal',
                    'phone_code' => '+221',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                192 => 
                array (
                    'code' => 'RS',
                    'id' => 193,
                    'name' => 'Serbia',
                    'phone_code' => '+381',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                193 => 
                array (
                    'code' => 'SC',
                    'id' => 194,
                    'name' => 'Seychelles',
                    'phone_code' => '+248',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                194 => 
                array (
                    'code' => 'SL',
                    'id' => 195,
                    'name' => 'Sierra Leone',
                    'phone_code' => '+232',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                195 => 
                array (
                    'code' => 'SG',
                    'id' => 196,
                    'name' => 'Singapore',
                    'phone_code' => '+65',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                196 => 
                array (
                    'code' => 'SK',
                    'id' => 197,
                    'name' => 'Slovakia',
                    'phone_code' => '+421',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                197 => 
                array (
                    'code' => 'SI',
                    'id' => 198,
                    'name' => 'Slovenia',
                    'phone_code' => '+386',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                198 => 
                array (
                    'code' => 'XG',
                    'id' => 199,
                    'name' => 'Smaller Territories of the UK',
                    'phone_code' => '+44',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                199 => 
                array (
                    'code' => 'SB',
                    'id' => 200,
                    'name' => 'Solomon Islands',
                    'phone_code' => '+677',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                200 => 
                array (
                    'code' => 'SO',
                    'id' => 201,
                    'name' => 'Somalia',
                    'phone_code' => '+252',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                201 => 
                array (
                    'code' => 'ZA',
                    'id' => 202,
                    'name' => 'South Africa',
                    'phone_code' => '+27',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                202 => 
                array (
                    'code' => 'GS',
                    'id' => 203,
                    'name' => 'South Georgia',
                    'phone_code' => '+500',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                203 => 
                array (
                    'code' => 'SS',
                    'id' => 204,
                    'name' => 'South Sudan',
                    'phone_code' => '+211',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                204 => 
                array (
                    'code' => 'ES',
                    'id' => 205,
                    'name' => 'Spain',
                    'phone_code' => '+34',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                205 => 
                array (
                    'code' => 'LK',
                    'id' => 206,
                    'name' => 'Sri Lanka',
                    'phone_code' => '+94',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                206 => 
                array (
                    'code' => 'SD',
                    'id' => 207,
                    'name' => 'Sudan',
                    'phone_code' => '+249',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                207 => 
                array (
                    'code' => 'SR',
                    'id' => 208,
                    'name' => 'Suriname',
                    'phone_code' => '+597',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                208 => 
                array (
                    'code' => 'SJ',
                    'id' => 209,
                    'name' => 'Svalbard And Jan Mayen Islands',
                    'phone_code' => '+47',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                209 => 
                array (
                    'code' => 'SZ',
                    'id' => 210,
                    'name' => 'Swaziland',
                    'phone_code' => '+268',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                210 => 
                array (
                    'code' => 'SE',
                    'id' => 211,
                    'name' => 'Sweden',
                    'phone_code' => '+46',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                211 => 
                array (
                    'code' => 'CH',
                    'id' => 212,
                    'name' => 'Switzerland',
                    'phone_code' => '+41',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                212 => 
                array (
                    'code' => 'SY',
                    'id' => 213,
                    'name' => 'Syria',
                    'phone_code' => '+963',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                213 => 
                array (
                    'code' => 'TW',
                    'id' => 214,
                    'name' => 'Taiwan',
                    'phone_code' => '+886',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                214 => 
                array (
                    'code' => 'TJ',
                    'id' => 215,
                    'name' => 'Tajikistan',
                    'phone_code' => '+992',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                215 => 
                array (
                    'code' => 'TZ',
                    'id' => 216,
                    'name' => 'Tanzania',
                    'phone_code' => '+255',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                216 => 
                array (
                    'code' => 'TH',
                    'id' => 217,
                    'name' => 'Thailand',
                    'phone_code' => '+66',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                217 => 
                array (
                    'code' => 'TG',
                    'id' => 218,
                    'name' => 'Togo',
                    'phone_code' => '+228',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                218 => 
                array (
                    'code' => 'TK',
                    'id' => 219,
                    'name' => 'Tokelau',
                    'phone_code' => '+690',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                219 => 
                array (
                    'code' => 'TO',
                    'id' => 220,
                    'name' => 'Tonga',
                    'phone_code' => '+676',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                220 => 
                array (
                    'code' => 'TT',
                    'id' => 221,
                    'name' => 'Trinidad And Tobago',
                    'phone_code' => '+1868',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                221 => 
                array (
                    'code' => 'TN',
                    'id' => 222,
                    'name' => 'Tunisia',
                    'phone_code' => '+216',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                222 => 
                array (
                    'code' => 'TR',
                    'id' => 223,
                    'name' => 'Turkey',
                    'phone_code' => '+90',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                223 => 
                array (
                    'code' => 'TM',
                    'id' => 224,
                    'name' => 'Turkmenistan',
                    'phone_code' => '+7370',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                224 => 
                array (
                    'code' => 'TC',
                    'id' => 225,
                    'name' => 'Turks And Caicos Islands',
                    'phone_code' => '+1649',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                225 => 
                array (
                    'code' => 'TV',
                    'id' => 226,
                    'name' => 'Tuvalu',
                    'phone_code' => '+688',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                226 => 
                array (
                    'code' => 'UG',
                    'id' => 227,
                    'name' => 'Uganda',
                    'phone_code' => '+256',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                227 => 
                array (
                    'code' => 'UA',
                    'id' => 228,
                    'name' => 'Ukraine',
                    'phone_code' => '+380',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                228 => 
                array (
                    'code' => 'AE',
                    'id' => 229,
                    'name' => 'United Arab Emirates',
                    'phone_code' => '+971',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                229 => 
                array (
                    'code' => 'GB',
                    'id' => 230,
                    'name' => 'United Kingdom',
                    'phone_code' => '+44',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                230 => 
                array (
                    'code' => 'US',
                    'id' => 231,
                    'name' => 'United States',
                    'phone_code' => '+1',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ),
                231 => 
                array (
                    'code' => 'UM',
                    'id' => 232,
                    'name' => 'United States Minor Outlying Islands',
                    'phone_code' => '+1',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                232 => 
                array (
                    'code' => 'UY',
                    'id' => 233,
                    'name' => 'Uruguay',
                    'phone_code' => '+598',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                233 => 
                array (
                    'code' => 'UZ',
                    'id' => 234,
                    'name' => 'Uzbekistan',
                    'phone_code' => '+998',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                234 => 
                array (
                    'code' => 'VU',
                    'id' => 235,
                    'name' => 'Vanuatu',
                    'phone_code' => '+678',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                235 => 
                array (
                    'code' => 'VA',
                    'id' => 236,
                'name' => 'Vatican City State (Holy See)',
                    'phone_code' => '+39',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                236 => 
                array (
                    'code' => 'VE',
                    'id' => 237,
                    'name' => 'Venezuela',
                    'phone_code' => '+58',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                237 => 
                array (
                    'code' => 'VN',
                    'id' => 238,
                    'name' => 'Vietnam',
                    'phone_code' => '+84',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                238 => 
                array (
                    'code' => 'VG',
                    'id' => 239,
                'name' => 'Virgin Islands (British)',
                    'phone_code' => '+1284',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                239 => 
                array (
                    'code' => 'VI',
                    'id' => 240,
                    'name' => 'Virgin Islands (US)',
                    'phone_code' => '+1340',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                240 => 
                array (
                    'code' => 'WF',
                    'id' => 241,
                    'name' => 'Wallis And Futuna Islands',
                    'phone_code' => '+681',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                241 => 
                array (
                    'code' => 'EH',
                    'id' => 242,
                    'name' => 'Western Sahara',
                    'phone_code' => '+212',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                242 => 
                array (
                    'code' => 'YE',
                    'id' => 243,
                    'name' => 'Yemen',
                    'phone_code' => '+967',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                243 => 
                array (
                    'code' => 'YU',
                    'id' => 244,
                    'name' => 'Yugoslavia',
                    'phone_code' => '+38',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                244 => 
                array (
                    'code' => 'ZM',
                    'id' => 245,
                    'name' => 'Zambia',
                    'phone_code' => '+260',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
                245 => 
                array (
                    'code' => 'ZW',
                    'id' => 246,
                    'name' => 'Zimbabwe',
                    'phone_code' => '+263',
                    'status' => 'active',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ),
            )
        );
        
        
    }
}