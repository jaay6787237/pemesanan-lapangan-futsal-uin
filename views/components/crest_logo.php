<?php

declare(strict_types=1);

function renderCrestLogoSvg(string $className = 'w-full h-full drop-shadow-md'): string
{
    $safeClass = htmlspecialchars($className, ENT_QUOTES, 'UTF-8');
    return <<<SVG
<svg viewBox="0 0 200 200" class="{$safeClass}" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Logo Resmi Futsal UIN Raden Intan">
    <circle cx="100" cy="100" r="96" fill="#0B0F0D" stroke="#F2D624" stroke-width="2"/>
    <g fill="#F2D624">
        <path d="M96 168 C62 162, 34 138, 26 102 C22 82, 28 60, 42 46 C38 64, 38 86, 46 108 C54 130, 74 150, 102 162 Z"/>
        <ellipse cx="32" cy="116" rx="5" ry="11" transform="rotate(-35 32 116)"/>
        <ellipse cx="26" cy="95" rx="5" ry="11" transform="rotate(-15 26 95)"/>
        <ellipse cx="29" cy="73" rx="5" ry="11" transform="rotate(10 29 73)"/>
        <ellipse cx="38" cy="54" rx="4.5" ry="10" transform="rotate(30 38 54)"/>
        <ellipse cx="47" cy="136" rx="5" ry="11" transform="rotate(-55 47 136)"/>
        <ellipse cx="68" cy="152" rx="5" ry="11" transform="rotate(-72 68 152)"/>
    </g>
    <g fill="#F2D624">
        <path d="M104 168 C138 162, 166 138, 174 102 C178 82, 172 60, 158 46 C162 64, 162 86, 154 108 C146 130, 126 150, 98 162 Z"/>
        <ellipse cx="168" cy="116" rx="5" ry="11" transform="rotate(35 168 116)"/>
        <ellipse cx="174" cy="95" rx="5" ry="11" transform="rotate(15 174 95)"/>
        <ellipse cx="171" cy="73" rx="5" ry="11" transform="rotate(-10 171 73)"/>
        <ellipse cx="162" cy="54" rx="4.5" ry="10" transform="rotate(-30 162 54)"/>
        <ellipse cx="153" cy="136" rx="5" ry="11" transform="rotate(55 153 136)"/>
        <ellipse cx="132" cy="152" rx="5" ry="11" transform="rotate(72 132 152)"/>
    </g>
    <circle cx="100" cy="94" r="62" fill="#146B3A" stroke="#F2D624" stroke-width="3.5"/>
    <circle cx="100" cy="94" r="41" fill="#FFFFFF" stroke="#F2D624" stroke-width="2.5"/>
    <defs>
        <path id="crestTopArc" d="M 52,94 A 48,48 0 1,1 148,94"/>
        <path id="crestBottomArc" d="M 46,96 A 54,54 0 0,0 154,96"/>
    </defs>
    <text fill="#FFFFFF" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="13.5" letter-spacing="2.2">
        <textPath href="#crestTopArc" startOffset="50%" text-anchor="middle">FUTSAL</textPath>
    </text>
    <text fill="#FFFFFF" font-family="'Plus Jakarta Sans', sans-serif" font-weight="700" font-size="10.2" letter-spacing="1.2">
        <textPath href="#crestBottomArc" startOffset="50%" text-anchor="middle">UIN RADEN INTAN</textPath>
    </text>
    <g fill="#F2D624">
        <polygon points="51,78 53,82 57,82 54,85 55,89 51,87 47,89 48,85 45,82 49,82"/>
        <polygon points="48,92 50,96 54,96 51,99 52,103 48,101 44,103 45,99 42,96 46,96"/>
        <polygon points="52,106 54,110 58,110 55,113 56,117 52,115 48,117 49,113 46,110 50,110"/>
        <polygon points="149,78 151,82 155,82 152,85 153,89 149,87 145,89 146,85 143,82 147,82"/>
        <polygon points="152,92 154,96 158,96 155,99 156,103 152,101 148,103 149,99 146,96 150,96"/>
        <polygon points="148,106 150,110 154,110 151,113 152,117 148,115 144,117 145,113 142,110 146,110"/>
    </g>
    <g transform="translate(100, 94)">
        <circle cx="0" cy="0" r="37" fill="#FFFFFF" stroke="#0B0F0D" stroke-width="2"/>
        <polygon points="0,-13 12,-4 8,10 -8,10 -12,-4" fill="#0B0F0D"/>
        <polygon points="0,-37 9,-27 -9,-27" fill="#0B0F0D"/>
        <polygon points="34,-12 22,-16 26,-3 36,2" fill="#0B0F0D"/>
        <polygon points="-34,-12 -22,-16 -26,-3 -36,2" fill="#0B0F0D"/>
        <polygon points="22,29 12,22 23,15 30,21" fill="#0B0F0D"/>
        <polygon points="-22,29 -12,22 -23,15 -30,21" fill="#0B0F0D"/>
        <line x1="0" y1="-13" x2="0" y2="-27" stroke="#0B0F0D" stroke-width="2"/>
        <line x1="12" y1="-4" x2="22" y2="-11" stroke="#0B0F0D" stroke-width="2"/>
        <line x1="-12" y1="-4" x2="-22" y2="-11" stroke="#0B0F0D" stroke-width="2"/>
        <line x1="8" y1="10" x2="16" y2="20" stroke="#0B0F0D" stroke-width="2"/>
        <line x1="-8" y1="10" x2="-16" y2="20" stroke="#0B0F0D" stroke-width="2"/>
    </g>
</svg>
SVG;
}
