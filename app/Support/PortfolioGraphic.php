<?php

namespace App\Support;

class PortfolioGraphic
{
    public static function portraitPlaceholderDataUri(string $monogram = 'AZ'): string
    {
        $m = htmlspecialchars(strtoupper(substr($monogram ?: 'AZ', 0, 4)), ENT_QUOTES, 'UTF-8');
        $svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 440 550' width='440' height='550'>
          <rect width='440' height='550' fill='#11161d'/>
          <line x1='0' y1='110' x2='440' y2='110' stroke='#1e2631' stroke-width='1'/>
          <line x1='0' y1='440' x2='440' y2='440' stroke='#1e2631' stroke-width='1'/>
          <line x1='80' y1='0' x2='80' y2='550' stroke='#1e2631' stroke-width='1'/>
          <line x1='360' y1='0' x2='360' y2='550' stroke='#1e2631' stroke-width='1'/>
          <circle cx='220' cy='215' r='64' fill='#1a232e' stroke='#38bdf8' stroke-width='1.5'/>
          <path d='M110 440 C110 355 330 355 330 440 Z' fill='#1a232e' stroke='#313e4f' stroke-width='1.5'/>
          <text x='220' y='225' text-anchor='middle' fill='#f2f5f8' font-family='monospace' font-size='28' font-weight='bold'>{$m}</text>
          <text x='220' y='492' text-anchor='middle' fill='#94a3b5' font-family='monospace' font-size='12'>[PROFILE PHOTO PLACEHOLDER]</text>
        </svg>";

        return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
    }

    public static function projectSchematicDataUri(string $type, string $num, string $title): string
    {
        $safeTitle = htmlspecialchars(strtoupper($title), ENT_QUOTES, 'UTF-8');
        $safeNum = htmlspecialchars($num, ENT_QUOTES, 'UTF-8');

        if ($type === 'billing') {
            $graphic = "<rect x='40' y='65' width='180' height='110' fill='#141c26' stroke='#38bdf8' stroke-width='1.5'/>
              <rect x='255' y='65' width='265' height='50' fill='#141c26' stroke='#313e4f'/>
              <rect x='255' y='125' width='265' height='50' fill='#141c26' stroke='#313e4f'/>
              <line x1='220' y1='120' x2='255' y2='90' stroke='#38bdf8' stroke-width='1.5'/>
              <line x1='220' y1='120' x2='255' y2='150' stroke='#38bdf8' stroke-width='1.5'/>
              <text x='56' y='100' fill='#f2f5f8' font-family='monospace' font-size='12'>PPPoE / MIKROTIK</text>
              <text x='56' y='125' fill='#94a3b5' font-family='monospace' font-size='11'>OLT + GENIEACS</text>
              <text x='272' y='95' fill='#f2f5f8' font-family='monospace' font-size='11'>PAYMENT GATEWAY</text>
              <text x='272' y='155' fill='#f2f5f8' font-family='monospace' font-size='11'>WHATSAPP NOTIFICATION</text>";
        } elseif ($type === 'fiber') {
            $graphic = "<circle cx='95' cy='125' r='22' fill='#141c26' stroke='#38bdf8' stroke-width='2'/>
              <circle cx='255' cy='95' r='18' fill='#141c26' stroke='#f2f5f8' stroke-width='1.5'/>
              <circle cx='255' cy='160' r='18' fill='#141c26' stroke='#f2f5f8' stroke-width='1.5'/>
              <circle cx='430' cy='80' r='13' fill='#141c26' stroke='#38bdf8'/>
              <circle cx='430' cy='128' r='13' fill='#141c26' stroke='#38bdf8'/>
              <circle cx='430' cy='175' r='13' fill='#141c26' stroke='#38bdf8'/>
              <line x1='117' y1='120' x2='237' y2='97' stroke='#38bdf8' stroke-width='1.5'/>
              <line x1='117' y1='130' x2='237' y2='158' stroke='#38bdf8' stroke-width='1.5'/>
              <line x1='273' y1='95' x2='417' y2='80' stroke='#94a3b5'/>
              <line x1='273' y1='98' x2='417' y2='128' stroke='#94a3b5'/>
              <line x1='273' y1='160' x2='417' y2='175' stroke='#94a3b5'/>
              <text x='83' y='129' fill='#f2f5f8' font-family='monospace' font-size='11'>ODC</text>
              <text x='244' y='99' fill='#f2f5f8' font-family='monospace' font-size='10'>ODP</text>
              <text x='452' y='132' fill='#94a3b5' font-family='monospace' font-size='11'>ONT</text>";
        } elseif ($type === 'monitoring') {
            $graphic = "<rect x='45' y='70' width='470' height='115' fill='#121821' stroke='#313e4f'/>
              <polyline points='65,155 135,130 195,142 265,98 335,118 405,88 485,104' fill='none' stroke='#38bdf8' stroke-width='2'/>
              <text x='65' y='94' fill='#94a3b5' font-family='monospace' font-size='11'>ZTE OLT / ONU OPTICAL SIGNAL TELEMETRY</text>";
        } elseif ($type === 'saas') {
            $graphic = "<rect x='55' y='70' width='135' height='110' fill='#141c26' stroke='#38bdf8'/>
              <rect x='212' y='70' width='135' height='110' fill='#141c26' stroke='#313e4f'/>
              <rect x='370' y='70' width='135' height='110' fill='#141c26' stroke='#313e4f'/>
              <text x='75' y='128' fill='#f2f5f8' font-family='monospace' font-size='11'>TENANT 01</text>
              <text x='232' y='128' fill='#94a3b5' font-family='monospace' font-size='11'>TENANT 02</text>
              <text x='390' y='128' fill='#94a3b5' font-family='monospace' font-size='11'>TENANT 03</text>";
        } else {
            $graphic = "<rect x='60' y='75' width='440' height='100' fill='#141c26' stroke='#38bdf8'/>
              <line x1='205' y1='75' x2='205' y2='175' stroke='#313e4f'/>
              <line x1='355' y1='75' x2='355' y2='175' stroke='#313e4f'/>
              <text x='86' y='130' fill='#f2f5f8' font-family='monospace' font-size='11'>CONNECTIVITY</text>
              <text x='244' y='130' fill='#f2f5f8' font-family='monospace' font-size='11'>SOFTWARE</text>
              <text x='388' y='130' fill='#f2f5f8' font-family='monospace' font-size='11'>CONSULTING</text>";
        }

        $svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 560 340' width='560' height='340'>
          <rect width='560' height='340' fill='#0c1015'/>
          <rect x='16' y='16' width='528' height='308' fill='none' stroke='#1e2631'/>
          <text x='36' y='44' fill='#38bdf8' font-family='monospace' font-size='12'>PROJECT {$safeNum} // ARCHITECTURE PREVIEW</text>
          {$graphic}
          <line x1='36' y1='255' x2='524' y2='255' stroke='#1e2631'/>
          <text x='36' y='286' fill='#f2f5f8' font-family='sans-serif' font-size='15' font-weight='bold'>{$safeTitle}</text>
          <text x='36' y='306' fill='#94a3b5' font-family='monospace' font-size='11'>[SYSTEM SCHEMATIC PREVIEW]</text>
        </svg>";

        return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
    }
}
