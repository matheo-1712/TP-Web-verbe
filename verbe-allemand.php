<?php
$verben = [
  'sein' => [
    'infinitif'   => 'sein',
    'auxiliaire'    => 'sein',
    'participe_passe' => 'gewesen',
    'present' => [
      'ich'=>'bin','du'=>'bist','er_sie_es'=>'ist','wir'=>'sind','ihr'=>'seid','sie_Sie'=>'sind'
    ],
    'passe_simple' => [
      'ich'=>'war','du'=>'warst','er_sie_es'=>'war','wir'=>'waren','ihr'=>'wart','sie_Sie'=>'waren'
    ],
    'passe_compose' => [
      'ich'=>'bin gewesen','du'=>'bist gewesen','er_sie_es'=>'ist gewesen',
      'wir'=>'sind gewesen','ihr'=>'seid gewesen','sie_Sie'=>'sind gewesen'
    ],
  ],

  'haben' => [
    'infinitif'=>'haben','auxiliaire'=>'haben','participe_passe'=>'gehabt',
    'present'=>['ich'=>'habe','du'=>'hast','er_sie_es'=>'hat','wir'=>'haben','ihr'=>'habt','sie_Sie'=>'haben'],
    'passe_simple'=>['ich'=>'hatte','du'=>'hattest','er_sie_es'=>'hatte','wir'=>'hatten','ihr'=>'hattet','sie_Sie'=>'hatten'],
    'passe_compose'=>['ich'=>'habe gehabt','du'=>'hast gehabt','er_sie_es'=>'hat gehabt','wir'=>'haben gehabt','ihr'=>'habt gehabt','sie_Sie'=>'haben gehabt'],
  ],

  'gehen' => [
    'infinitif'=>'gehen','auxiliaire'=>'sein','participe_passe'=>'gegangen',
    'present'=>['ich'=>'gehe','du'=>'gehst','er_sie_es'=>'geht','wir'=>'gehen','ihr'=>'geht','sie_Sie'=>'gehen'],
    'passe_simple'=>['ich'=>'ging','du'=>'gingst','er_sie_es'=>'ging','wir'=>'gingen','ihr'=>'gingt','sie_Sie'=>'gingen'],
    'passe_compose'=>['ich'=>'bin gegangen','du'=>'bist gegangen','er_sie_es'=>'ist gegangen','wir'=>'sind gegangen','ihr'=>'seid gegangen','sie_Sie'=>'sind gegangen'],
  ],

  'machen' => [
    'infinitif'=>'machen','auxiliaire'=>'haben','participe_passe'=>'gemacht',
    'present'=>['ich'=>'mache','du'=>'machst','er_sie_es'=>'macht','wir'=>'machen','ihr'=>'macht','sie_Sie'=>'machen'],
    'passe_simple'=>['ich'=>'machte','du'=>'machtest','er_sie_es'=>'machte','wir'=>'machten','ihr'=>'machtet','sie_Sie'=>'machten'],
    'passe_compose'=>['ich'=>'habe gemacht','du'=>'hast gemacht','er_sie_es'=>'hat gemacht','wir'=>'haben gemacht','ihr'=>'habt gemacht','sie_Sie'=>'haben gemacht'],
  ],

  'kommen' => [
    'infinitif'=>'kommen','auxiliaire'=>'sein','participe_passe'=>'gekommen',
    'present'=>['ich'=>'komme','du'=>'kommst','er_sie_es'=>'kommt','wir'=>'kommen','ihr'=>'kommt','sie_Sie'=>'kommen'],
    'passe_simple'=>['ich'=>'kam','du'=>'kamst','er_sie_es'=>'kam','wir'=>'kamen','ihr'=>'kamt','sie_Sie'=>'kamen'],
    'passe_compose'=>['ich'=>'bin gekommen','du'=>'bist gekommen','er_sie_es'=>'ist gekommen','wir'=>'sind gekommen','ihr'=>'seid gekommen','sie_Sie'=>'sind gekommen'],
  ],

  'sprechen' => [
    'infinitif'=>'sprechen','auxiliaire'=>'haben','participe_passe'=>'gesprochen',
    'present'=>['ich'=>'spreche','du'=>'sprichst','er_sie_es'=>'spricht','wir'=>'sprechen','ihr'=>'sprecht','sie_Sie'=>'sprechen'],
    'passe_simple'=>['ich'=>'sprach','du'=>'sprachst','er_sie_es'=>'sprach','wir'=>'sprachen','ihr'=>'spracht','sie_Sie'=>'sprachen'],
    'passe_compose'=>['ich'=>'habe gesprochen','du'=>'hast gesprochen','er_sie_es'=>'hat gesprochen','wir'=>'haben gesprochen','ihr'=>'habt gesprochen','sie_Sie'=>'haben gesprochen'],
  ],

  'fahren' => [
    'infinitif'=>'fahren','auxiliaire'=>'sein','participe_passe'=>'gefahren',
    'present'=>['ich'=>'fahre','du'=>'fährst','er_sie_es'=>'fährt','wir'=>'fahren','ihr'=>'fahrt','sie_Sie'=>'fahren'],
    'passe_simple'=>['ich'=>'fuhr','du'=>'fuhrst','er_sie_es'=>'fuhr','wir'=>'fuhren','ihr'=>'fuhrt','sie_Sie'=>'fuhren'],
    'passe_compose'=>['ich'=>'bin gefahren','du'=>'bist gefahren','er_sie_es'=>'ist gefahren','wir'=>'sind gefahren','ihr'=>'seid gefahren','sie_Sie'=>'sind gefahren'],
  ],

  'können' => [
    'infinitif'=>'können','auxiliaire'=>'haben','participe_passe'=>'gekonnt',
    'present'=>['ich'=>'kann','du'=>'kannst','er_sie_es'=>'kann','wir'=>'können','ihr'=>'könnt','sie_Sie'=>'können'],
    'passe_simple'=>['ich'=>'konnte','du'=>'konntest','er_sie_es'=>'konnte','wir'=>'konnten','ihr'=>'konntet','sie_Sie'=>'konnten'],
    'passe_compose'=>['ich'=>'habe gekonnt','du'=>'hast gekonnt','er_sie_es'=>'hat gekonnt','wir'=>'haben gekonnt','ihr'=>'habt gekonnt','sie_Sie'=>'haben gekonnt'],
  ],

  'müssen' => [
    'infinitif'=>'müssen','auxiliaire'=>'haben','participe_passe'=>'gemusst',
    'present'=>['ich'=>'muss','du'=>'musst','er_sie_es'=>'muss','wir'=>'müssen','ihr'=>'müsst','sie_Sie'=>'müssen'],
    'passe_simple'=>['ich'=>'musste','du'=>'musstest','er_sie_es'=>'musste','wir'=>'mussten','ihr'=>'musstet','sie_Sie'=>'mussten'],
    'passe_compose'=>['ich'=>'habe gemusst','du'=>'hast gemusst','er_sie_es'=>'hat gemusst','wir'=>'haben gemusst','ihr'=>'habt gemusst','sie_Sie'=>'haben gemusst'],
  ],

  'werden' => [
    'infinitif'=>'werden','auxiliaire'=>'sein','participe_passe'=>'geworden',
    'present'=>['ich'=>'werde','du'=>'wirst','er_sie_es'=>'wird','wir'=>'werden','ihr'=>'werdet','sie_Sie'=>'werden'],
    'passe_simple'=>['ich'=>'wurde','du'=>'wurdest','er_sie_es'=>'wurde','wir'=>'wurden','ihr'=>'wurdet','sie_Sie'=>'wurden'],
    'passe_compose'=>['ich'=>'bin geworden','du'=>'bist geworden','er_sie_es'=>'ist geworden','wir'=>'sind geworden','ihr'=>'seid geworden','sie_Sie'=>'sind geworden'],
  ],
];

// Exemple utilisation echo $verben['gehen']['present']['ich']; // "gehe"
?>