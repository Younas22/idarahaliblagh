<?php /* A madrasa seen through an arch: the sky, sun, moon and lamps follow the time in Sadiqabad. */ ?>
<svg class="art" viewBox="0 0 520 600" aria-hidden="true">
  <defs>
    <linearGradient id="hgSky" x1="0" y1="0" x2="0" y2="1"><stop offset="0" style="stop-color:var(--w1)"/><stop offset=".62" style="stop-color:var(--w2)"/><stop offset="1" style="stop-color:var(--w3)"/></linearGradient>
    <linearGradient id="hgGold" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#f3cf9d"/><stop offset=".5" stop-color="#c98d4c"/><stop offset="1" stop-color="#986128"/></linearGradient>
    <linearGradient id="hgPage" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#fffdf7"/><stop offset="1" stop-color="#dfe9e4"/></linearGradient>
    <radialGradient id="hgLamp"><stop offset="0" stop-color="#ffe2a6" stop-opacity=".85"/><stop offset="1" stop-color="#ffe2a6" stop-opacity="0"/></radialGradient>
    <linearGradient id="hgRay" x1="0" y1="1" x2="0" y2="0"><stop offset="0" stop-color="#fff3d1" stop-opacity=".55"/><stop offset="1" stop-color="#fff3d1" stop-opacity="0"/></linearGradient>
    <pattern id="hgStar" width="34" height="34" patternUnits="userSpaceOnUse"><g fill="none" stroke="#f0cd9c" stroke-opacity=".6" stroke-width="1.1"><rect x="8" y="8" width="18" height="18"/><rect x="8" y="8" width="18" height="18" transform="rotate(45 17 17)"/><path d="M17 0v4.300M17 29.700V34M0 17h4.300M29.7 17H34"/></g></pattern>
    <clipPath id="hgIn"><path d="M100 600V276C100 184 174 128 260 72c86 56 160 112 160 204v324z"/></clipPath>
    <g id="hgDome"><path d="M-62 0c-14-46 22-72 62-108C40-72 76-46 62 0z"/><path d="M-2-106v-26h4v26z"/><circle cy="-128" r="5"/><path d="M4.5-148a9 9 0 1 1-9-6 7 7 0 1 0 9 6z"/></g>
    <g id="hgTower"><path d="M-13 0v-170h26V0zM-18-170h36v9h-36zM-10-170v-34h20v34zM-14-204h28v6h-28z"/><path d="M-11-204c-2-16 5-22 11-34 6 12 13 18 11 34z"/><path d="M-1.5-236v-16h3v16z"/><circle cy="-254" r="3.5"/></g>
  </defs>

  <g class="art-frame">
    <path d="M52 600V268C52 150 150 86 260 14c110 72 208 136 208 254v332z" fill="#0c484e"/>
    <path d="M52 600V268C52 150 150 86 260 14c110 72 208 136 208 254v332z" fill="url(#hgStar)"/>
    <path d="M52 600V268C52 150 150 86 260 14c110 72 208 136 208 254v332" fill="none" stroke="url(#hgGold)" stroke-width="5"/>
  </g>

  <g clip-path="url(#hgIn)">
    <rect x="90" y="60" width="340" height="540" fill="url(#hgSky)"/>
    <g class="art-stars" fill="#fff"><circle cx="150" cy="250" r="1.6"/><circle cx="190" cy="190" r="1.2"/><circle cx="238" cy="150" r="1.7"/><circle cx="300" cy="176" r="1.2"/><circle cx="345" cy="228" r="1.7"/><circle cx="388" cy="282" r="1.2"/><circle cx="214" cy="244" r="1.1"/><circle cx="126" cy="318" r="1.3"/></g>
    <g class="art-orb"><circle class="glow" r="74"/><circle class="sun" r="34"/><path class="moon" d="M12-28A30 30 0 1 0 28 14 24 24 0 0 1 12-28z"/></g>
    <g class="art-far"><use href="#hgDome" transform="translate(150 446) scale(.62)"/><use href="#hgDome" transform="translate(370 446) scale(.62)"/><path d="M90 444h340v160H90z"/></g>
    <g class="art-near">
      <use href="#hgTower" transform="translate(150 480)"/><use href="#hgTower" transform="translate(370 480)"/>
      <use href="#hgDome" transform="translate(260 398) scale(1.08)"/>
      <path d="M186 396h148v14H186zM176 410h168v90H176zM90 474h340v130H90z"/>
    </g>
    <g class="art-lit"><path d="M242 474v-30c0-10 8-16 18-23 10 7 18 13 18 23v30zM196 470v-24c0-7 5-11 12-16 7 5 12 9 12 16v24zM300 470v-24c0-7 5-11 12-16 7 5 12 9 12 16v24zM146 380v-12c0-3 2-5 4-7 2 2 4 4 4 7v12zM366 380v-12c0-3 2-5 4-7 2 2 4 4 4 7v12z"/></g>
    <path class="art-rays" d="M200 520 130 250h260l-70 270z" fill="url(#hgRay)"/>
  </g>
  <path d="M100 600V276C100 184 174 128 260 72c86 56 160 112 160 204v324" fill="none" stroke="url(#hgGold)" stroke-width="3"/>

  <?php foreach ([[172, 142, 96], [348, 142, 62]] as $i => [$x, $y, $len]): ?>
  <g transform="translate(<?= "$x $y" ?>)"><g class="art-lamp" style="--i:<?= $i ?>">
    <path d="M0 0v<?= $len ?>" stroke="#e0ae78" stroke-width="1.5"/>
    <g transform="translate(0 <?= $len ?>)"><circle class="lampglow" cy="26" r="48" fill="url(#hgLamp)"/><path d="M-5 0h10l9 13h-28z" fill="url(#hgGold)"/><path d="M-13 13h26l4 24-9 13H-8l-9-13z" fill="#ffe9bd"/><path d="M-13 13h26l4 24-9 13H-8l-9-13zM0 13v37M-17 37h34" fill="none" stroke="#b47a3b" stroke-width="2"/><path d="M-9 50H9l-9 12z" fill="url(#hgGold)"/></g>
  </g></g>
  <?php endforeach ?>

  <g class="art-book">
    <path d="M176 534 322 600h34L200 526zM344 534 198 600h-34l156-74z" fill="url(#hgGold)"/>
    <path d="M260 548c-32-20-78-24-118-12v-46c42-12 88-8 118 10 30-18 76-22 118-10v46c-40-12-86-8-118 12z" fill="#7d4e1e"/>
    <path d="M260 538c-30-18-70-22-108-12v-46c38-10 78-6 108 12z" fill="url(#hgPage)"/>
    <path d="M260 538c30-18 70-22 108-12v-46c-38-10-78-6-108 12z" fill="#fffdf7"/>
    <path d="M168 490c28-5 54-2 78 8M168 501c28-5 54-2 78 8M168 512c28-5 54-2 78 8M352 490c-28-5-54-2-78 8M352 501c-28-5-54-2-78 8M352 512c-28-5-54-2-78 8" fill="none" stroke="#13767b" stroke-opacity=".55" stroke-width="2.2" stroke-linecap="round"/>
  </g>
</svg>
