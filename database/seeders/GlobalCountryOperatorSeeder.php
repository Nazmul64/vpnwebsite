<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;
use App\Models\Operator;
use App\Models\ConfigurationProvider;
use App\Models\VpnConfiguration;

class GlobalCountryOperatorSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Register Default Remote Configuration Provider
        $provider = ConfigurationProvider::updateOrCreate(
            ['provider_slug' => 'mk-tunnel-global-cloud'],
            [
                'provider_name' => 'MK Tunnel Global Cloud Config Repository',
                'api_url' => 'https://config.mktunnelvpn.xyz/api/v1/global-configs',
                'authentication_type' => 'api_key',
                'api_key' => 'mk_global_cloud_key_2026',
                'sync_interval_minutes' => 30,
                'status' => 'active',
                'cached_configs_count' => 120,
                'last_synced_at' => now(),
            ]
        );

        // 2. Global Countries and Operators Dataset
        $countries = [
            [
                'iso' => 'BD', 'name' => 'Bangladesh', 'flag' => '🇧🇩', 'phone' => '+880',
                'operators' => [
                    ['name' => 'Grameenphone', 'mcc' => '470', 'mnc' => '01', 'code' => '47001', 'logo' => 'globe'],
                    ['name' => 'Robi', 'mcc' => '470', 'mnc' => '02', 'code' => '47002', 'logo' => 'sim5g'],
                    ['name' => 'Banglalink', 'mcc' => '470', 'mnc' => '03', 'code' => '47003', 'logo' => 'sim5g'],
                    ['name' => 'Teletalk', 'mcc' => '470', 'mnc' => '04', 'code' => '47004', 'logo' => 'sim5g'],
                    ['name' => 'Airtel', 'mcc' => '470', 'mnc' => '07', 'code' => '47007', 'logo' => 'airtel'],
                ]
            ],
            [
                'iso' => 'AU', 'name' => 'Australia', 'flag' => '🇦🇺', 'phone' => '+61',
                'operators' => [
                    ['name' => 'Telstra', 'mcc' => '505', 'mnc' => '01', 'code' => '50501', 'logo' => 'sim5g'],
                    ['name' => 'Optus', 'mcc' => '505', 'mnc' => '02', 'code' => '50502', 'logo' => 'sim5g'],
                    ['name' => 'Vodafone AU', 'mcc' => '505', 'mnc' => '03', 'code' => '50503', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'CA', 'name' => 'Canada', 'flag' => '🇨🇦', 'phone' => '+1',
                'operators' => [
                    ['name' => 'Rogers', 'mcc' => '302', 'mnc' => '720', 'code' => '302720', 'logo' => 'sim5g'],
                    ['name' => 'Bell', 'mcc' => '302', 'mnc' => '610', 'code' => '302610', 'logo' => 'sim5g'],
                    ['name' => 'Telus', 'mcc' => '302', 'mnc' => '220', 'code' => '302220', 'logo' => 'sim5g'],
                    ['name' => 'Freedom Mobile', 'mcc' => '302', 'mnc' => '490', 'code' => '302490', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'ES', 'name' => 'Spain', 'flag' => '🇪🇸', 'phone' => '+34',
                'operators' => [
                    ['name' => 'Movistar', 'mcc' => '214', 'mnc' => '07', 'code' => '21407', 'logo' => 'sim5g'],
                    ['name' => 'Vodafone ES', 'mcc' => '214', 'mnc' => '01', 'code' => '21401', 'logo' => 'sim5g'],
                    ['name' => 'Orange ES', 'mcc' => '214', 'mnc' => '03', 'code' => '21403', 'logo' => 'sim5g'],
                    ['name' => 'Yoigo', 'mcc' => '214', 'mnc' => '04', 'code' => '21404', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'IE', 'name' => 'Ireland', 'flag' => '🇮🇪', 'phone' => '+353',
                'operators' => [
                    ['name' => 'Vodafone IE', 'mcc' => '272', 'mnc' => '01', 'code' => '27201', 'logo' => 'sim5g'],
                    ['name' => 'Three IE', 'mcc' => '272', 'mnc' => '05', 'code' => '27205', 'logo' => 'sim5g'],
                    ['name' => 'Eir', 'mcc' => '272', 'mnc' => '03', 'code' => '27203', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'MA', 'name' => 'Morocco', 'flag' => '🇲🇦', 'phone' => '+212',
                'operators' => [
                    ['name' => 'Maroc Telecom', 'mcc' => '604', 'mnc' => '01', 'code' => '60401', 'logo' => 'sim5g'],
                    ['name' => 'Orange MA', 'mcc' => '604', 'mnc' => '00', 'code' => '60400', 'logo' => 'sim5g'],
                    ['name' => 'Inwi', 'mcc' => '604', 'mnc' => '02', 'code' => '60402', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'IN', 'name' => 'India', 'flag' => '🇮🇳', 'phone' => '+91',
                'operators' => [
                    ['name' => 'Jio', 'mcc' => '405', 'mnc' => '840', 'code' => '405840', 'logo' => 'sim5g'],
                    ['name' => 'Airtel IN', 'mcc' => '404', 'mnc' => '45', 'code' => '40445', 'logo' => 'airtel'],
                    ['name' => 'Vi', 'mcc' => '404', 'mnc' => '20', 'code' => '40420', 'logo' => 'sim5g'],
                    ['name' => 'BSNL', 'mcc' => '404', 'mnc' => '51', 'code' => '40451', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'NP', 'name' => 'Nepal', 'flag' => '🇳🇵', 'phone' => '+977',
                'operators' => [
                    ['name' => 'Ncell', 'mcc' => '429', 'mnc' => '02', 'code' => '42902', 'logo' => 'sim5g'],
                    ['name' => 'Nepal Telecom', 'mcc' => '429', 'mnc' => '01', 'code' => '42901', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'ID', 'name' => 'Indonesia', 'flag' => '🇮🇩', 'phone' => '+62',
                'operators' => [
                    ['name' => 'Telkomsel', 'mcc' => '510', 'mnc' => '10', 'code' => '51010', 'logo' => 'sim5g'],
                    ['name' => 'Indosat Ooredoo', 'mcc' => '510', 'mnc' => '01', 'code' => '51001', 'logo' => 'sim5g'],
                    ['name' => 'XL Axiata', 'mcc' => '510', 'mnc' => '11', 'code' => '51011', 'logo' => 'sim5g'],
                    ['name' => 'Smartfren', 'mcc' => '510', 'mnc' => '28', 'code' => '51028', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'PK', 'name' => 'Pakistan', 'flag' => '🇵🇰', 'phone' => '+92',
                'operators' => [
                    ['name' => 'Jazz', 'mcc' => '410', 'mnc' => '01', 'code' => '41001', 'logo' => 'sim5g'],
                    ['name' => 'Telenor PK', 'mcc' => '410', 'mnc' => '06', 'code' => '41006', 'logo' => 'sim5g'],
                    ['name' => 'Zong', 'mcc' => '410', 'mnc' => '04', 'code' => '41004', 'logo' => 'sim5g'],
                    ['name' => 'Ufone', 'mcc' => '410', 'mnc' => '03', 'code' => '41003', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'UG', 'name' => 'Uganda', 'flag' => '🇺🇬', 'phone' => '+256',
                'operators' => [
                    ['name' => 'MTN Uganda', 'mcc' => '641', 'mnc' => '10', 'code' => '64110', 'logo' => 'sim5g'],
                    ['name' => 'Airtel UG', 'mcc' => '641', 'mnc' => '01', 'code' => '64101', 'logo' => 'airtel'],
                ]
            ],
            [
                'iso' => 'SA', 'name' => 'Saudi Arabia', 'flag' => '🇸🇦', 'phone' => '+966',
                'operators' => [
                    ['name' => 'STC', 'mcc' => '420', 'mnc' => '01', 'code' => '42001', 'logo' => 'stc'],
                    ['name' => 'Mobily', 'mcc' => '420', 'mnc' => '03', 'code' => '42003', 'logo' => 'mobily'],
                    ['name' => 'Zain SA', 'mcc' => '420', 'mnc' => '04', 'code' => '42004', 'logo' => 'sim5g'],
                    ['name' => 'Salam', 'mcc' => '420', 'mnc' => '06', 'code' => '42006', 'logo' => 'salam'],
                    ['name' => 'Jawwy', 'mcc' => '420', 'mnc' => '01', 'code' => '42001-J', 'logo' => 'jawwy'],
                ]
            ],
            [
                'iso' => 'AE', 'name' => 'United Arab Emirates', 'flag' => '🇦🇪', 'phone' => '+971',
                'operators' => [
                    ['name' => 'Etisalat', 'mcc' => '424', 'mnc' => '02', 'code' => '42402', 'logo' => 'sim5g'],
                    ['name' => 'Du', 'mcc' => '424', 'mnc' => '03', 'code' => '42403', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'MY', 'name' => 'Malaysia', 'flag' => '🇲🇾', 'phone' => '+60',
                'operators' => [
                    ['name' => 'Digi', 'mcc' => '502', 'mnc' => '16', 'code' => '50216', 'logo' => 'sim5g'],
                    ['name' => 'Maxis', 'mcc' => '502', 'mnc' => '12', 'code' => '50212', 'logo' => 'sim5g'],
                    ['name' => 'Celcom', 'mcc' => '502', 'mnc' => '19', 'code' => '50219', 'logo' => 'sim5g'],
                    ['name' => 'U Mobile', 'mcc' => '502', 'mnc' => '18', 'code' => '50218', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'SG', 'name' => 'Singapore', 'flag' => '🇸🇬', 'phone' => '+65',
                'operators' => [
                    ['name' => 'Singtel', 'mcc' => '525', 'mnc' => '01', 'code' => '52501', 'logo' => 'sim5g'],
                    ['name' => 'StarHub', 'mcc' => '525', 'mnc' => '05', 'code' => '52505', 'logo' => 'sim5g'],
                    ['name' => 'M1', 'mcc' => '525', 'mnc' => '03', 'code' => '52503', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'GB', 'name' => 'United Kingdom', 'flag' => '🇬🇧', 'phone' => '+44',
                'operators' => [
                    ['name' => 'EE', 'mcc' => '234', 'mnc' => '30', 'code' => '23430', 'logo' => 'sim5g'],
                    ['name' => 'O2 UK', 'mcc' => '234', 'mnc' => '10', 'code' => '23410', 'logo' => 'sim5g'],
                    ['name' => 'Vodafone UK', 'mcc' => '234', 'mnc' => '15', 'code' => '23415', 'logo' => 'sim5g'],
                    ['name' => 'Three UK', 'mcc' => '234', 'mnc' => '20', 'code' => '23420', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'US', 'name' => 'United States', 'flag' => '🇺🇸', 'phone' => '+1',
                'operators' => [
                    ['name' => 'Verizon', 'mcc' => '311', 'mnc' => '480', 'code' => '311480', 'logo' => 'sim5g'],
                    ['name' => 'AT&T', 'mcc' => '310', 'mnc' => '410', 'code' => '310410', 'logo' => 'sim5g'],
                    ['name' => 'T-Mobile US', 'mcc' => '310', 'mnc' => '260', 'code' => '310260', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'DE', 'name' => 'Germany', 'flag' => '🇩🇪', 'phone' => '+49',
                'operators' => [
                    ['name' => 'Telekom DE', 'mcc' => '262', 'mnc' => '01', 'code' => '26201', 'logo' => 'sim5g'],
                    ['name' => 'Vodafone DE', 'mcc' => '262', 'mnc' => '02', 'code' => '26202', 'logo' => 'sim5g'],
                    ['name' => 'O2 DE', 'mcc' => '262', 'mnc' => '03', 'code' => '26203', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'IQ', 'name' => 'Iraq', 'flag' => '🇮🇶', 'phone' => '+964',
                'operators' => [
                    ['name' => 'Asiacell', 'mcc' => '418', 'mnc' => '05', 'code' => '41805', 'logo' => 'sim5g'],
                    ['name' => 'Zain Iraq', 'mcc' => '418', 'mnc' => '20', 'code' => '41820', 'logo' => 'sim5g'],
                    ['name' => 'Korek Telecom', 'mcc' => '418', 'mnc' => '40', 'code' => '41840', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'IR', 'name' => 'Iran', 'flag' => '🇮🇷', 'phone' => '+98',
                'operators' => [
                    ['name' => 'Hamrah-e Aval (MCI)', 'mcc' => '432', 'mnc' => '11', 'code' => '43211', 'logo' => 'sim5g'],
                    ['name' => 'MTN Irancell', 'mcc' => '432', 'mnc' => '35', 'code' => '43235', 'logo' => 'sim5g'],
                    ['name' => 'RighTel', 'mcc' => '432', 'mnc' => '20', 'code' => '43220', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'IT', 'name' => 'Italy', 'flag' => '🇮🇹', 'phone' => '+39',
                'operators' => [
                    ['name' => 'TIM', 'mcc' => '222', 'mnc' => '01', 'code' => '22201', 'logo' => 'sim5g'],
                    ['name' => 'Vodafone IT', 'mcc' => '222', 'mnc' => '10', 'code' => '22210', 'logo' => 'sim5g'],
                    ['name' => 'WindTre', 'mcc' => '222', 'mnc' => '88', 'code' => '22288', 'logo' => 'sim5g'],
                    ['name' => 'Iliad', 'mcc' => '222', 'mnc' => '50', 'code' => '22250', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'CH', 'name' => 'Switzerland', 'flag' => '🇨🇭', 'phone' => '+41',
                'operators' => [
                    ['name' => 'Swisscom', 'mcc' => '228', 'mnc' => '01', 'code' => '22801', 'logo' => 'sim5g'],
                    ['name' => 'Sunrise', 'mcc' => '228', 'mnc' => '02', 'code' => '22802', 'logo' => 'sim5g'],
                    ['name' => 'Salt', 'mcc' => '228', 'mnc' => '03', 'code' => '22803', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'NZ', 'name' => 'New Zealand', 'flag' => '🇳🇿', 'phone' => '+64',
                'operators' => [
                    ['name' => 'One NZ', 'mcc' => '530', 'mnc' => '01', 'code' => '53001', 'logo' => 'sim5g'],
                    ['name' => 'Spark', 'mcc' => '530', 'mnc' => '05', 'code' => '53005', 'logo' => 'sim5g'],
                    ['name' => '2degrees', 'mcc' => '530', 'mnc' => '24', 'code' => '53024', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'HU', 'name' => 'Hungary', 'flag' => '🇭🇺', 'phone' => '+36',
                'operators' => [
                    ['name' => 'Magyar Telekom', 'mcc' => '216', 'mnc' => '30', 'code' => '21630', 'logo' => 'sim5g'],
                    ['name' => 'Yettel HU', 'mcc' => '216', 'mnc' => '01', 'code' => '21601', 'logo' => 'sim5g'],
                    ['name' => 'Vodafone HU', 'mcc' => '216', 'mnc' => '70', 'code' => '21670', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'CZ', 'name' => 'Czech Republic', 'flag' => '🇨🇿', 'phone' => '+420',
                'operators' => [
                    ['name' => 'T-Mobile CZ', 'mcc' => '230', 'mnc' => '01', 'code' => '23001', 'logo' => 'sim5g'],
                    ['name' => 'O2 CZ', 'mcc' => '230', 'mnc' => '02', 'code' => '23002', 'logo' => 'sim5g'],
                    ['name' => 'Vodafone CZ', 'mcc' => '230', 'mnc' => '03', 'code' => '23003', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'RU', 'name' => 'Russia', 'flag' => '🇷🇺', 'phone' => '+7',
                'operators' => [
                    ['name' => 'MTS', 'mcc' => '250', 'mnc' => '01', 'code' => '25001', 'logo' => 'sim5g'],
                    ['name' => 'MegaFon', 'mcc' => '250', 'mnc' => '02', 'code' => '25002', 'logo' => 'sim5g'],
                    ['name' => 'Beeline', 'mcc' => '250', 'mnc' => '99', 'code' => '25099', 'logo' => 'sim5g'],
                    ['name' => 'Tele2 RU', 'mcc' => '250', 'mnc' => '20', 'code' => '25020', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'JP', 'name' => 'Japan', 'flag' => '🇯🇵', 'phone' => '+81',
                'operators' => [
                    ['name' => 'NTT Docomo', 'mcc' => '440', 'mnc' => '10', 'code' => '44010', 'logo' => 'sim5g'],
                    ['name' => 'SoftBank', 'mcc' => '440', 'mnc' => '20', 'code' => '44020', 'logo' => 'sim5g'],
                    ['name' => 'au by KDDI', 'mcc' => '440', 'mnc' => '50', 'code' => '44050', 'logo' => 'sim5g'],
                    ['name' => 'Rakuten Mobile', 'mcc' => '440', 'mnc' => '11', 'code' => '44011', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'CN', 'name' => 'China', 'flag' => '🇨🇳', 'phone' => '+86',
                'operators' => [
                    ['name' => 'China Mobile', 'mcc' => '460', 'mnc' => '00', 'code' => '46000', 'logo' => 'sim5g'],
                    ['name' => 'China Unicom', 'mcc' => '460', 'mnc' => '01', 'code' => '46001', 'logo' => 'sim5g'],
                    ['name' => 'China Telecom', 'mcc' => '460', 'mnc' => '03', 'code' => '46003', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'ET', 'name' => 'Ethiopia', 'flag' => '🇪🇹', 'phone' => '+251',
                'operators' => [
                    ['name' => 'Ethio Telecom', 'mcc' => '636', 'mnc' => '01', 'code' => '63601', 'logo' => 'ethioSim'],
                    ['name' => 'Safaricom Ethiopia', 'mcc' => '636', 'mnc' => '02', 'code' => '63602', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'KW', 'name' => 'Kuwait', 'flag' => '🇰🇼', 'phone' => '+965',
                'operators' => [
                    ['name' => 'Zain KW', 'mcc' => '419', 'mnc' => '02', 'code' => '41902', 'logo' => 'sim5g'],
                    ['name' => 'Ooredoo KW', 'mcc' => '419', 'mnc' => '03', 'code' => '41903', 'logo' => 'sim5g'],
                    ['name' => 'stc KW', 'mcc' => '419', 'mnc' => '04', 'code' => '41904', 'logo' => 'stc'],
                ]
            ],
            [
                'iso' => 'YE', 'name' => 'Yemen', 'flag' => '🇾🇪', 'phone' => '+967',
                'operators' => [
                    ['name' => 'Yemen Mobile', 'mcc' => '421', 'mnc' => '03', 'code' => '42103', 'logo' => 'sim5g'],
                    ['name' => 'MTN Yemen', 'mcc' => '421', 'mnc' => '02', 'code' => '42102', 'logo' => 'sim5g'],
                    ['name' => 'Sabafon', 'mcc' => '421', 'mnc' => '01', 'code' => '42101', 'logo' => 'sim5g'],
                ]
            ],
            [
                'iso' => 'AF', 'name' => 'Afghanistan', 'flag' => '🇦🇫', 'phone' => '+93',
                'operators' => [
                    ['name' => 'Roshan', 'mcc' => '412', 'mnc' => '20', 'code' => '41220', 'logo' => 'sim5g'],
                    ['name' => 'Etisalat AF', 'mcc' => '412', 'mnc' => '50', 'code' => '41250', 'logo' => 'sim5g'],
                    ['name' => 'MTN AF', 'mcc' => '412', 'mnc' => '40', 'code' => '41240', 'logo' => 'sim5g'],
                ]
            ],
        ];

        foreach ($countries as $c) {
            $country = Country::updateOrCreate(
                ['iso_code' => $c['iso']],
                [
                    'country_name' => $c['name'],
                    'flag' => $c['flag'],
                    'phone_code' => $c['phone'],
                    'is_active' => true,
                ]
            );

            foreach ($c['operators'] as $op) {
                Operator::updateOrCreate(
                    [
                        'country_code' => $c['iso'],
                        'operator_name' => $op['name'],
                    ],
                    [
                        'country_id' => $country->id,
                        'mcc' => $op['mcc'],
                        'mnc' => $op['mnc'],
                        'operator_code' => $op['code'],
                        'logo' => $op['logo'],
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
