<?php
/*
 * Front elevation of a three-storey walk-up, drawn as inline SVG.
 * Nine units, so nine mailboxes. $facadeSeed shifts which windows get
 * curtains, louvers or grilles so each page shows a slightly different day.
 */
$seed     = (int)($facadeSeed ?? 0);
$cols     = [152, 262, 372];
$floors   = [[413, 4], [553, 3], [693, 2]];          // [slab y, storey number]
$kinds    = ['louver', 'curtain', 'grille', 'curtain', 'louver', 'curtain', 'grille', 'louver', 'curtain'];
$curtains = ['#f2c230', '#f3f4f1', '#d4685d', '#92b8a4'];
$n        = 0;
?>
<svg class="facade" viewBox="0 0 600 900" preserveAspectRatio="xMidYMax meet" aria-hidden="true" focusable="false">
    <rect class="f-sky" width="600" height="900"/>
    <g class="f-cloud">
        <rect x="104" y="44" width="112" height="16" rx="8"/>
        <rect x="134" y="31" width="64" height="16" rx="8"/>
        <rect x="396" y="62" width="128" height="16" rx="8"/>
        <rect x="430" y="49" width="70" height="16" rx="8"/>
    </g>

    <!-- roof: tank, antenna -->
    <g>
        <rect class="f-ink" x="420" y="148" width="4" height="30" opacity=".55"/>
        <rect class="f-ink" x="462" y="148" width="4" height="30" opacity=".55"/>
        <rect class="f-tank" x="412" y="110" width="62" height="42" rx="11"/>
        <path d="M412 124h62M412 138h62" stroke="#aebbb8" stroke-width="2" fill="none"/>
        <rect class="f-tank" x="438" y="104" width="10" height="7" rx="2"/>
        <path d="M172 178v-52M158 140h28M162 152h20M165 164h14" stroke="#41504f" stroke-width="2.4" fill="none" stroke-linecap="round"/>
    </g>

    <!-- building -->
    <rect class="f-wall" x="100" y="190" width="400" height="610"/>
    <rect class="f-wall-deep" x="484" y="190" width="16" height="610"/>
    <rect class="f-trim" x="94" y="176" width="412" height="16"/>
    <rect x="100" y="192" width="400" height="8" fill="#15292d" opacity=".14"/>

    <!-- wall sign -->
    <rect class="f-trim" x="146" y="203" width="308" height="52" rx="2"/>
    <rect x="151" y="208" width="298" height="42" rx="1" fill="none" stroke="#f2c230" stroke-width="3"/>
    <text class="f-sign" x="300" y="241" text-anchor="middle">YU'S APARTMENTS</text>

    <?php foreach ($floors as [$S, $level]): ?>
        <?php foreach ($cols as $c => $x):
            $y    = $S - 130;
            $kind = $kinds[($n + $seed) % 9];
            $cur  = $curtains[($n * 2 + $seed) % 4];
            $unit = $level * 100 + $c + 1;
            $n++;
            ?>
            <rect class="f-trim" x="<?= $x - 4 ?>" y="<?= $y - 4 ?>" width="84" height="100" rx="2"/>
            <rect class="f-glass" x="<?= $x ?>" y="<?= $y ?>" width="76" height="92"/>
            <?php if ($kind === 'louver'): ?>
                <path class="f-louver" d="<?php for ($k = 8; $k < 92; $k += 8) { echo 'M', $x + 3, ' ', $y + $k, 'h70'; } ?>"/>
            <?php elseif ($kind === 'curtain'): ?>
                <rect x="<?= $x ?>" y="<?= $y ?>" width="46" height="92" fill="<?= $cur ?>"/>
                <path d="<?php for ($k = 8; $k < 46; $k += 9) { echo 'M', $x + $k, ' ', $y, 'v92'; } ?>" stroke="#15292d" stroke-opacity=".13" stroke-width="2" fill="none"/>
            <?php else: ?>
                <path class="f-bars" d="<?php for ($k = 13; $k < 76; $k += 12) { echo 'M', $x + $k, ' ', $y, 'v92'; } ?>"/>
            <?php endif; ?>
            <rect class="f-trim" x="<?= $x + 37 ?>" y="<?= $y ?>" width="2" height="92"/>

            <!-- balcony rail -->
            <rect class="f-trim" x="<?= $x - 6 ?>" y="<?= $S - 38 ?>" width="88" height="3"/>
            <path class="f-baluster" d="<?php for ($k = -3; $k < 82; $k += 8) { echo 'M', $x + $k, ' ', $S - 35, 'v35'; } ?>"/>

            <!-- door plate -->
            <rect class="f-plate" x="<?= $x + 86 ?>" y="<?= $y + 34 ?>" width="18" height="12" rx="1.5"/>
            <text class="f-unit" x="<?= $x + 95 ?>" y="<?= $y + 43 ?>" text-anchor="middle"><?= $unit ?></text>
        <?php endforeach; ?>
        <rect class="f-trim" x="94" y="<?= $S ?>" width="412" height="8"/>
    <?php endforeach; ?>

    <!-- laundry on 3rd floor, right -->
    <path d="M366 429q46 12 92 0" stroke="#15292d" stroke-width="1.4" fill="none"/>
    <rect x="378" y="436" width="16" height="30" fill="#f2c230"/>
    <rect x="406" y="438" width="22" height="22" fill="#f3f4f1"/>
    <rect x="438" y="436" width="14" height="32" fill="#d4685d"/>

    <!-- ground floor -->
    <rect class="f-trim" x="126" y="714" width="72" height="62" rx="2"/>
    <rect class="f-glass" x="130" y="718" width="64" height="54"/>
    <path class="f-louver" d="<?php for ($k = 8; $k < 54; $k += 8) { echo 'M133 ', 718 + $k, 'h58'; } ?>"/>

    <rect class="f-trim" x="236" y="708" width="128" height="86" rx="2"/>
    <rect class="f-dark" x="240" y="712" width="120" height="78"/>
    <path d="M252 790l24-22h12l-24 22M284 790l24-22h12l-24 22" fill="none" stroke="#2c4a50" stroke-width="2"/>
    <circle cx="300" cy="728" r="16" fill="#f2c230" opacity=".18"/>
    <circle cx="300" cy="728" r="4" fill="#f2c230"/>
    <rect class="f-yellow" x="240" y="712" width="120" height="46"/>
    <path d="<?php for ($k = 6; $k < 120; $k += 8) { echo 'M', 240 + $k, ' 712v46'; } ?>" stroke="#b78a0c" stroke-width="1.2" fill="none"/>
    <rect x="240" y="758" width="120" height="8" fill="#d9a915"/>
    <rect x="292" y="766" width="16" height="5" rx="1" fill="#15292d" opacity=".6"/>

    <rect class="f-trim" x="386" y="722" width="68" height="60" rx="2"/>
    <?php for ($r = 0; $r < 3; $r++): for ($q = 0; $q < 3; $q++): ?>
        <rect class="f-box" x="<?= 390 + $q * 21 ?>" y="<?= 726 + $r * 18 ?>" width="19" height="16"/>
        <rect class="f-ink" x="<?= 395 + $q * 21 ?>" y="<?= 731 + $r * 18 ?>" width="9" height="2" opacity=".55"/>
    <?php endfor; endfor; ?>

    <rect class="f-wall-deep" x="100" y="780" width="400" height="10"/>

    <!-- plant -->
    <g>
        <ellipse cx="206" cy="750" rx="6" ry="16" fill="#3f8a5a" transform="rotate(-24 206 762)"/>
        <ellipse cx="218" cy="748" rx="6" ry="17" fill="#2f7348" transform="rotate(20 218 762)"/>
        <ellipse cx="212" cy="746" rx="6" ry="18" fill="#4a9b68"/>
        <rect class="f-ink" x="202" y="762" width="20" height="26" rx="2" opacity=".85"/>
    </g>

    <!-- pavement and road -->
    <rect class="f-walk" x="-2400" y="790" width="5400" height="38"/>
    <rect class="f-step" x="226" y="790" width="148" height="7"/>
    <rect x="-2400" y="828" width="5400" height="6" fill="#d3dbd8"/>
    <rect class="f-road" x="-2400" y="834" width="5400" height="300"/>
    <path d="M-2400 868H3000" stroke="#f2c230" stroke-width="4" stroke-dasharray="46 46" fill="none" opacity=".9"/>

    <!-- utility pole and service drops -->
    <rect class="f-pole" x="46" y="86" width="9" height="742"/>
    <rect class="f-pole" x="22" y="116" width="58" height="6"/>
    <rect class="f-pole" x="14" y="152" width="48" height="5" opacity=".0"/>
    <rect class="f-ink" x="58" y="138" width="22" height="36" rx="3" opacity=".62"/>
    <circle cx="27" cy="114" r="3" fill="#dfe6e4"/>
    <circle cx="51" cy="114" r="3" fill="#dfe6e4"/>
    <circle cx="75" cy="114" r="3" fill="#dfe6e4"/>
    <path d="M27 114q-22 26-60 20M51 114q-30 40-90 38M75 114q22 54 25 118M51 114q26 70 49 136" stroke="#2a3534" stroke-width="1.3" fill="none"/>
</svg>
