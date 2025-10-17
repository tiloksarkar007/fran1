<?php
$casinos = array (
        array( // ----------- #1 --------------
            "name"       => "Cresus",
            "link"       => "https://fgvbu.rdtk.io/click/1",
            "logo"       => "cresus",
            "logo-2"     => "cresus-2",
            "offer-type" => "Bonus de bienvenue",
            "offer-text" => "150% jusqu'à 300 €",
            "show"      => 1
	),
        array( // ----------- #2 --------------
            "name"       => "Lucky8",
            "link"       => "https://fgvbu.rdtk.io/click/2",
            "logo"       => "lucky-8",
            "logo-2"     => "lucky-8-2",
            "offer-type" => "Bonus de bienvenue",
            "offer-text" => "150% jusqu'à 300 €",
            "show"      => 1
	),
        array( // ----------- #3 --------------
            "name"       => "Winoui",
            "link"       => "https://fgvbu.rdtk.io/click/3",
            "logo"       => "winoui",
            "logo-2"     => "winoui",
            "offer-type" => "Bonus de bienvenue",
            "offer-text" => "Jusqu'à 1000 €<br>+300 tours gratuits",
            "show"      => 1
	),
        array( // ----------- #4 --------------
            "name"       => "WildSultan",
            "link"       => "https://fgvbu.rdtk.io/click/4",
            "logo"       => "wild-sultan",
            "logo-2"     => "wild-sultan-2",
            "offer-type" => "Bonus de bienvenue",
            "offer-text" => "100 % jusqu'à 500 €<br>+ 20 tours gratuits",
            "show"      => 1
	),
        array( // ----------- #5 --------------
            "name"       => "Bruno",
            "link"       => "https://fgvbu.rdtk.io/click/5",
            "logo"       => "bruno",
            "logo-2"     => "bruno-2",
            "offer-type" => "Bonus de bienvenue",
            "offer-text" => "100% jusqu'à 100 €<br>+ 200 tours gratuits",
            "show"      => 1
	),
        array( // ----------- #6 --------------
            "name"       => "PlayRegal",
            "link"       => "https://fgvbu.rdtk.io/click/6",
            "logo"       => "play-regal",
            "logo-2"     => "play-regal-2",
            "offer-type" => "Bonus de bienvenue",
            "offer-text" => "100% jusqu'à 1000 €<br>+ 100 tours gratuits",
            "show"      => 1
	)		
);

$positions = array (
        0 => array (
            "score"     => "9.9",
            "votes"      => 5482,
            "badge"    => "Choix de l'éditeur",
            "5star"    => "#star",
        ),
        1 => array (
            "score"     => "9.8",
            "votes"      => 5150,
            "badge"    => "Le plus populaire",
            "5star"    => "#star",
        ),
        2 => array (
            "score"     => "9.7",
            "votes"      => 4791,
            "badge"    => "Tendance",
            "5star"    => "#star",
        ),
        3 => array (
            "score"     => "9.6",
            "votes"      => 4487,
            "badge"    => "Paiements rapides",
            "5star"    => "#star",
        ),
        4 => array (
            "score"     => "9.5",
            "votes"      => 4105,
            "badge"    => "",
            "5star"    => "#star",
        ),
        5 => array (
            "score"     => "9.4",
            "votes"      => 3917,
            "badge"    => "",
            "5star"    => "#star",
        ),
        6 => array (
            "score"     => "9.3",
            "votes"      => 3681,
            "badge"    => "",
            "5star"    => "#star-half",
        ),
        7 => array (
            "score"     => "9.2",
            "votes"      => 3396,
            "badge"    => "",
            "5star"    => "#star-half",
        ),
        8 => array (
            "score"     => "9.1",
            "votes"      => 3106,
            "badge"    => "",
            "5star"    => "#star-half",
        ),
        9 => array (
            "score"     => "9.0",
            "votes"      => 2981,
            "badge"    => "",
            "5star"    => "#star-empty",
        ),
        10 => array (
            "score"     => "8.9",
            "votes"      => 2737,
            "badge"    => "",
            "5star"    => "#star-empty",
        ),
        11 => array (
            "score"     => "8.8",
            "votes"      => 2577,
            "badge"    => "",
            "5star"    => "#star-empty",
        )

);

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

setlocale(LC_TIME, 'fr_FR');
date_default_timezone_set('Europe/Paris');

$path = "/francep/";
$months = array(1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril', 5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'aout', 9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre');
?>

<!DOCTYPE html>
<html lang="fr-FR">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
  :root {
    --brand-ribbon: #368ebf;
  }
  /* latin-ext */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(<?php echo $path; ?>KFOmCnqEu92Fr1Mu7GxKKTU1Kvnz.woff2) format('woff2');
  unicode-range: U+0100-024F, U+0259, U+1E00-1EFF, U+2020, U+20A0-20AB, U+20AD-20CF, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 400;
  font-display: swap;
  src: url(<?php echo $path; ?>KFOmCnqEu92Fr1Mu4mxKKTU1Kg.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
/* latin-ext */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: url(<?php echo $path; ?>KFOlCnqEu92Fr1MmWUlfChc4AMP6lbBP.woff2) format('woff2');
  unicode-range: U+0100-024F, U+0259, U+1E00-1EFF, U+2020, U+20A0-20AB, U+20AD-20CF, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Roboto';
  font-style: normal;
  font-weight: 700;
  font-display: swap;
  src: url(<?php echo $path; ?>KFOlCnqEu92Fr1MmWUlfBBc4AMP6lQ.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
  body, button, input, optgroup, select, textarea {
    font-family: "Roboto", BlinkMacSystemFont, -apple-system, "Segoe UI", "Roboto", "Oxygen", "Ubuntu", "Cantarell", "Fira Sans", "Droid Sans", "Helvetica Neue", "Helvetica", "Arial", sans-serif;
  }
  body {
    background-color: #000000;
  }
      .navbar-body {
      background-color: rgba(0,0,0,0.55);
          }
          @media (max-width: 768px) {
        .navbar-body {
          background-color: transparent;
        }
      }
        .nav-menu .menu-item a {
    color: #ffffff;
  }
  .nav-menu .menu-item a svg {
    fill: #ffffff;
  }
  .hamburger-inner, .hamburger-inner:after, .hamburger-inner:before {
    background-color: #ffffff;
  }
  .hamburger.is-active .hamburger-inner, .hamburger.is-active .hamburger-inner:after, .hamburger.is-active .hamburger-inner:before {
    background-color: #ffffff;
  }
  .navbar-body.is-active .navbar-nav {
    background-color: rgba(0,0,0,0.95);
  }
  .footer-menu .menu-item a {
    color: #ffffff;
  }
  /*  button styles  */
  .button {
    background: #169700;
        color: #ffffff;
    border-radius: 12px;
          }
  .button:hover {
          background: #fbc42c;
      }
  .button__icon {
    fill: #ffffff;
  }
  .brand-ribbon {
    background: var(--brand-ribbon);
    color: #ffffff;
  }
  .brand-ribbon.sharp::after {
    border-top: 11px solid var(--brand-ribbon);
    border-bottom: 11px solid var(--brand-ribbon);
    border-right: 10px solid transparent;
    border-left: 5px solid var(--brand-ribbon);
  }
  .brand-ribbon-ppc.sharp::before {
      border-top: 11px solid var(--brand-ribbon);
      border-bottom: 11px solid var(--brand-ribbon);
      border-left: 10px solid transparent;
      border-right: 5px solid var(--brand-ribbon);
  }
  .last-update-time span {
    color: #368ebf;
  }
    .th {
    background-color: rgba(0,0,0,0.7);
    color: #ffffff;
  }
  .th__tooltip {
    fill: #ffffff;
  }
  .single-modal-brand:first-child, .age-modal-wrapper {
    border-color: #169700;
  }
</style>
<title>MEILLEURS SITES DE CASINO EN LIGNE FR</title>
<meta name='robots' content='noindex, nofollow' />
<link rel='dns-prefetch' href='https://casinosclassement.com/' />
<link rel='dns-prefetch' href='http://s.w.org/' />
<link rel='stylesheet' id='main-css' href='<?php echo $path; ?>main.bundle.css?ver=1665146383' type='text/css' media='all' />
<link rel="icon" href="<?php echo $path; ?>cropped-favi48px-32x32.png" sizes="32x32" />
<link rel="icon" href="<?php echo $path; ?>cropped-favi48px-192x192.png" sizes="192x192" />
<link rel="apple-touch-icon" href="<?php echo $path; ?>cropped-favi48px-180x180.png" />
<meta name="msapplication-TileImage" content="<?php echo $path; ?>cropped-favi48px-270x270.png" />
<style type="text/css" id="wp-custom-css">
			
img.navbar-img.small-logo {
  width: 370px;
} 
.table-cell--score .score {
  color: #000;
}
@media (max-width: 768px) {
	.table-cell--score .score {
  color: #fff;
}
	img.navbar-img.small-logo {
  height: 30px;
}
	.navbar-logo {
  margin: 0 auto!important;
}
  .navbar {
    border-bottom: unset;
  }

	.table-cell.table-cell--tcs {
  color: #aeaeae !important;
}
}
.close-cross-wrapper {
  position: absolute;
  display: block;
  right: 0;
}	
</style>
<script type="text/javascript" src="//fgvbu.rdtk.io/track.js?rtkcmpid=63c7316bbef10d0001eebfa2"></script>
</head>
<body class="page-template-default page page-id-68">
<div class="main">
<nav class="navbar">
<div class="container">
<div class="navbar-body logo-is-left">
<div class="navbar-logo">
<img class="navbar-img small-logo" src="<?php echo $path; ?>logo.png">
</div>
<div class="nav-burger">
<button class="hamburger hamburger--squeeze" type="button">
<span class="hamburger-box">
<span class="hamburger-inner"></span>
</span>
</button>
</div>
</div>
</div>
</nav>

<div class="sections">
<section class="section section--hero big-headings mobile-text-center transparent-nav transparent-nav-mobile" style="">
<div class="container">
<div class="section-inner section-padded" style="color: #ffffff; background-color: rgba(0,0,0,0.55);">
<picture>
<source srcset="<?php echo $path; ?>mobile-new.webp" type="image/webp">
<img class="hero-bg-image hero-bg-image--mobile-only" src="<?php echo $path; ?>mobile-new.jpg" alt="">
</picture>
<div class="section-inner__content">
<div class="h-content-mobile"><h1>MEILLEURS <span style="color: #f8cd4f">SITES DE CASINO EN LIGNE </span>FR</h1>
<h2>MIS À JOUR POUR LE <?php echo date("j ") . strtoupper($months[intval(date("m"))]) . date(" Y"); ?></h2>
</div>
<div class="h-content-desktop"><h1>MEILLEURS <span style="color: #f8cd4f">SITES DE CASINO EN LIGNE </span>FR</h1>
<h2>MIS À JOUR POUR LE <?php echo date("j ") . strtoupper($months[intval(date("m"))]) . date(" Y"); ?></h2>
<p>Ici, à casinosclassement, nous avons trié sur le volet les meilleures offres de casino en ligne en France. Rejoignez les MILLIERS de joueurs français qui profitent de ces offres chaque mois et inscrivez-vous avant qu'il ne soit trop tard.</p>
</div>
</div>
<div class="hero-features">
<div class="hero-feature">
<svg viewBox="0 0 418.88 482.48" xmlns="http://www.w3.org/2000/svg"><path d="m209.44 0-209.44 46.08v210.92c0 60.4 34.48 117.76 92.32 153.44l117.12 72 117.12-72c57.84-35.68 92.32-93 92.32-153.44v-211zm177.44 257c0 49.2-28.8 96-77.2 126.24l-100.24 61.96-100.24-61.92c-48-29.84-77.2-77.04-77.2-126.28v-185l177.44-39.6 177.44 39.6z" /><path d="m115.2 211.52-22.64 22.64 79 79 154.76-154.76-22.64-22.64-132.16 132.16z" /></svg><span>100% Légal</span>
</div>
<div class="hero-feature">
<svg enable-background="new 0 0 512 512" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><circle style="fill:#F0F0F0;" cx="256" cy="256" r="256"/><path style="fill:#D80027;" d="M512,256c0-110.071-69.472-203.906-166.957-240.077v480.155C442.528,459.906,512,366.071,512,256z"/><path style="fill:#0052B4;" d="M0,256c0,110.071,69.473,203.906,166.957,240.077V15.923C69.473,52.094,0,145.929,0,256z"/></svg><span>Régulé en France</span>
</div>
<div class="hero-feature">
<svg enable-background="new 0 0 512 512" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="m275.989 435.862v-163.013h-39.978v162.238l-53.828-53.828-28.268 28.268 102.473 102.473 102.474-102.473-28.268-28.268z" /><path d="m68.104 175.902h263.854v39.978h-263.854z" /><path d="m451.891 0h-391.782c-33.066 0-59.967 26.901-59.967 59.967v255.858c0 33.066 26.901 59.967 59.967 59.967h53.97v-39.978h-53.97c-11.022 0-19.989-8.967-19.989-19.989v-169.906h431.76v169.906c0 11.022-8.967 19.989-19.989 19.989h-52.971v39.978h52.971c33.066 0 59.967-26.901 59.967-59.967v-255.858c0-33.066-26.901-59.967-59.967-59.967zm19.989 85.952h-431.76v-25.985c0-11.022 8.967-19.989 19.989-19.989h391.783c11.022 0 19.989 8.967 19.989 19.989v25.985z" /></svg><span>Retraits Rapides</span>
</div>
</div>
</div>
</div>
</section>
<section class="section section--table dark-mode dark-mode--mobile-only">
<div class="container">
<div class="section-inner">
<div class="table" data-table="{&quot;table_id&quot;:&quot;1246&quot;,&quot;table_name&quot;:&quot;BUOCS &amp;#8211; Online Casino EX &amp;#8211; Desk&quot;,&quot;click_source&quot;:&quot;table&quot;,&quot;ab_test&quot;:false}" data-is-ab="false" data-tr="Merci!">
<div class="table-body brands-body">
<div class="table-row ranked has-ribbon">
<div class="rating-compliance mobile">
<img src="<?php echo $path; ?>info.svg"></img>
<p class="comp-text"> Les classements par étoiles sont basés sur notre opinion personnelle des casinos avec lesquels nous travaillons. Nous tenons également compte des commentaires des clients dans nos classements.</p>
</div>


<?php
    $ind = 0;
    foreach ($casinos as &$value):
        if($ind >= count($positions))break;
	if($value["show"] == 0)continue;
?>

<div class="table-cell table-cell--logo">
<?php if($positions[$ind]["badge"] != "")echo'<div style="" class="brand-ribbon rounded">' . $positions[$ind]["badge"] . '</div>'; ?>
<picture>
<source data-srcset="<?php echo $path . $value["logo"]; ?>.webp" type="image/webp">
<source data-srcset="<?php echo $path . $value["logo"]; ?>.png" type="image/png">
<img class="lazy brand-logo has-dark-mode-alt" src="<?php echo $path . $value["logo"]; ?>.png">
</picture>
<picture>
<source data-srcset="<?php echo $path . $value["logo-2"]; ?>.webp" type="image/webp">
<source data-srcset="<?php echo $path . $value["logo-2"]; ?>.png" type="image/png">
<img class="lazy brand-logo brand-logo--dark-mode" src="<?php echo $path . $value["logo-2"]; ?>.png">
</picture>
</div>
<div class="table-cell table-cell--offer">
<div class="welcome-bonus welcome-bonus--regular"><?php echo $value["offer-type"]; ?></div>
<div class="welcome-bonus welcome-bonus--brand-name-ph"><?php echo $value["name"]; ?></div>
<div class="table-brand-offer">
<?php echo $value["offer-text"]; ?></div>
</div>
<div class="table-cell table-cell--rating">
<div class="rating-label">
<span class="rating-label--desktop">Évaluez-le!</span>
<span class="rating-label--mobile">Votes</span>
(<?php echo $positions[$ind]["votes"]; ?>)
</div>
<div class="star-rating interactive" data-star-selected="0">
<div class="td-star" data-star="1">
<svg class="icon">
<use xlink:href="#star"></use>
</svg>
</div>
<div class="td-star" data-star="2">
<svg class="icon">
<use xlink:href="#star"></use>
</svg>
</div>
<div class="td-star" data-star="3">
<svg class="icon">
<use xlink:href="#star"></use>
</svg>
</div>
<div class="td-star" data-star="4">
<svg class="icon">
<use xlink:href="#star"></use>
</svg>
</div>
<div class="td-star" data-star="5">
<svg class="icon">
<use xlink:href="<?php echo $positions[$ind]["5star"]; ?>"></use>
</svg>
</div>
<div class="rating-compliance dt">
<img src="<?php echo $path; ?>info.svg"></img>
<p class="comp-text">Les classements par étoiles sont basés sur notre opinion personnelle des casinos avec lesquels nous travaillons. Nous tenons également compte des commentaires des clients dans nos classements.</p>
</div>
</div>
</div>
<div class="table-cell table-cell--score">
<div class="score"><?php echo $positions[$ind]["score"]; ?></div>
<div class="score-label-mobile">Notre note</div>
</div>
<div class="table-cell table-cell--visit">
<a class="button button-claim js-claim gtm-claim" data-block="true" data-tlimit="false" target="_blank" rel="noindex nofollow noopener noreferrer" href="<?php echo $value["link"]; ?>" target="_blank">
Obtenez votre bonus </a>
<a class="visit-site js-claim gtm-claim" data-block="<true" data-tlimit="false" href="<?php echo $value["link"]; ?>" target="_blank">Visitez <?php echo $value["name"]; ?></a>
</div>
</div>
<div class="table-row ranked has-ribbon">
<div class="rating-compliance mobile">
<img src="<?php echo $path; ?>info.svg"></img>
<p class="comp-text"> Les classements par étoiles sont basés sur notre opinion personnelle des casinos avec lesquels nous travaillons. Nous tenons également compte des commentaires des clients dans nos classements.</p>
</div>

<?php  
    $ind++;
    endforeach;
    unset($value);
?>
</div>
</div>
</div>
</div>
</div>
</section>

<section class="section section--content">
<div class="container">
<div class="section-inner section-padded" style="color: #ffffff; background-color: rgba(0,0,0,0.7);">
<div class="section-inner__content content">
<h2>La 1er Ressource Internet pour les casinos en ligne</h2>
<p>Que vous soyez nouveau dans le monde fascinant des jeux d'argent en ligne ou un vétéran chevronné à la recherche d'un tout nouveau casino en ligne auquel vous inscrire, vous êtes au bon endroit !</p>
<p>Tous les casinos en ligne présentés sur ce site sont entièrement autorisés et réglementés par l'ANJ, France. Nous avons compilé une liste des meilleures offres à durée limitée disponibles pour la France. Nous ne présentons sur notre site que des opérateurs sous licence afin de garantir la sécurité de tous nos clients.</p>
<p>Le premier indice d'un bon casino en ligne est son bonus de bienvenue. Voici les meilleurs bonus de bienvenue que vous pouvez trouver. Profitez-en avant qu'ils n'expirent.</p>
</div>
</div>
</div>
</section>
</div>
<div class="footer">
<div class="container">
<div class="footer-body" style="background-color: #000000; color: #ffffff;">
<style>.footer-body a{color:#ffffff; }</style>
<div class="footer-logo">
<img class="lazy" src="<?php echo $path; ?>logo.png">
</div>
<div class="copyright">
Copyright &copy;<?php echo date("Y"); ?> casinosclassement.com, TOUS DROITS RÉSERVÉS
</div>
</div>
</div>
</div>
</div>
<picture>
<source media="(min-width: 769px)" srcset="<?php echo $path; ?>casino-background.webp" type="image/webp">
<source media="(max-width: 768px)" srcset="<?php echo $path; ?>casino-background-opt-768x432.webp" type="image/webp">
<source media="(min-width: 769px)" srcset="<?php echo $path; ?>casino-background-opt.jpg" type="image/jpeg">
<source media="(max-width: 768px)" srcset="<?php echo $path; ?>casino-background-opt-768x432.jpg" type="image/jpeg">
<img class="body-bg" src="<?php echo $path; ?>casino-background-opt.jpg" alt="">
</picture>
<svg style="display: none;">
<symbol xmlns="http://www.w3.org/2000/svg" viewBox="0 0 475.075 475.075" id="star">
<path d="M475.075 186.573c0-7.043-5.328-11.42-15.992-13.135L315.766 152.6 251.529 22.694c-3.614-7.804-8.281-11.704-13.99-11.704-5.708 0-10.372 3.9-13.989 11.704L159.31 152.6 15.986 173.438C5.33 175.153 0 179.53 0 186.573c0 3.999 2.38 8.567 7.139 13.706l103.924 101.068L86.51 444.096c-.381 2.666-.57 4.575-.57 5.712 0 3.997.998 7.374 2.996 10.136 1.997 2.766 4.993 4.142 8.992 4.142 3.428 0 7.233-1.137 11.42-3.423l128.188-67.386 128.197 67.386c4.004 2.286 7.81 3.423 11.416 3.423 3.819 0 6.715-1.376 8.713-4.142 1.992-2.758 2.991-6.139 2.991-10.136 0-2.471-.096-4.374-.287-5.712l-24.555-142.749 103.637-101.068c4.956-4.949 7.427-9.519 7.427-13.706z"></path>
</symbol>
</svg>
<svg style="display: none;">
<symbol xmlns="http://www.w3.org/2000/svg" viewBox="0 0 475.044 475.044" id="star-half">
<path d="M474.487 183.276c-1.711-5.236-6.852-8.52-15.41-9.851l-143.323-20.839L251.52 22.681c-4-7.804-8.661-11.704-13.989-11.704-5.519 0-10.183 3.9-13.988 11.704l-64.241 129.905-143.324 20.839c-8.564 1.332-13.704 4.615-15.415 9.851-1.709 5.236.478 10.898 6.567 16.989l103.924 101.068-24.553 142.749c-.95 6.286-.381 11.173 1.715 14.702 2.092 3.524 5.33 5.283 9.707 5.283 3.237 0 7.043-1.14 11.42-3.433l128.194-67.382 128.19 67.382c4.377 2.286 8.186 3.433 11.423 3.433 4.381 0 7.622-1.759 9.709-5.283 2.088-3.529 2.659-8.416 1.708-14.702l-24.551-142.749 103.63-101.068c6.284-6.091 8.566-11.753 6.841-16.989zm-135.89 91.789l-13.99 13.421 3.43 18.843 17.128 101.357-90.786-47.965-16.848-8.856V76.927l45.395 91.933 8.559 17.128 18.85 2.856 101.642 14.844z"></path>
</symbol>
</svg>
<svg style="display: none;">
<symbol xmlns="http://www.w3.org/2000/svg" viewBox="0 0 475.075 475.075" id="star-empty">
<path d="M475.075 186.573c0-7.043-5.328-11.42-15.992-13.135L315.766 152.6 251.529 22.694c-3.614-7.804-8.281-11.704-13.99-11.704-5.708 0-10.372 3.9-13.989 11.704L159.31 152.6 15.986 173.438C5.33 175.153 0 179.53 0 186.573c0 3.999 2.38 8.567 7.139 13.706l103.924 101.068L86.51 444.096c-.381 2.666-.57 4.575-.57 5.712 0 3.997.998 7.374 2.996 10.136 1.997 2.766 4.993 4.142 8.992 4.142 3.428 0 7.233-1.137 11.42-3.423l128.188-67.386 128.194 67.379c4 2.286 7.806 3.43 11.416 3.43 7.812 0 11.714-4.75 11.714-14.271 0-2.471-.096-4.374-.287-5.716l-24.551-142.744 103.634-101.069c4.948-4.956 7.419-9.526 7.419-13.713zM324.619 288.5l20.551 120.2-107.634-56.821L129.614 408.7l20.843-120.2-87.365-84.799 120.484-17.7 53.959-109.064 53.957 109.064 120.494 17.7z"></path>
</symbol>
</svg>
<svg style="display: none;">
<symbol id="arrow-icon" viewBox="0 0 464 354.04" xmlns="http://www.w3.org/2000/svg">
<path d="m36 213.14h305.12l-78.56 78.56a36 36 0 1 0 49.08 52.67c.62-.57 1.22-1.17 1.8-1.79l139.76-139.76a35.46 35.46 0 0 0 10.8-25.68 35.84 35.84 0 0 0 -10.56-25.68l-140-140a36 36 0 0 0 -52.68 49.08q.87.93 1.8 1.8l78.56 78.8h-305.12a36 36 0 0 0 0 72z" />
</symbol>
</svg>
<svg style="height: 0; width: 0; position: absolute">
<clipPath id="star-full-cp" clipPathUnits="objectBoundingBox"><path d="M1,0.412 c0,-0.016,-0.011,-0.025,-0.034,-0.029 L0.665,0.337,0.529,0.05 c-0.008,-0.017,-0.017,-0.026,-0.029,-0.026 c-0.012,0,-0.022,0.009,-0.029,0.026 L0.335,0.337,0.034,0.383 C0.011,0.387,0,0.396,0,0.412 c0,0.009,0.005,0.019,0.015,0.03 l0.219,0.223 L0.182,0.98 c-0.001,0.006,-0.001,0.01,-0.001,0.013 c0,0.009,0.002,0.016,0.006,0.022 c0.004,0.006,0.011,0.009,0.019,0.009 c0.007,0,0.015,-0.003,0.024,-0.008 l0.27,-0.149,0.27,0.149 c0.008,0.005,0.016,0.008,0.024,0.008 c0.008,0,0.014,-0.003,0.018,-0.009 c0.004,-0.006,0.006,-0.014,0.006,-0.022 c0,-0.005,0,-0.01,-0.001,-0.013 l-0.052,-0.315,0.218,-0.223 c0.01,-0.011,0.016,-0.021,0.016,-0.03"></path></clipPath>
</svg>

<style>.dtpcnt{opacity: 0;}</style>
<script>
    (function(b,c,l,q,r,e,t,y,d,m,u,z,a,n,g,f,p,v,h,w){function x(){for(var a=c.querySelectorAll(".dtpcnt"),b=0,d=a.length;b<d;b++)a[b][t]=a[b][t].replace(/(^|\s+)dtpcnt($|\s+)/g,"")}w="https:"===b.location.protocol?"secure; ":"";b[d]||(b[d]=function(){(b[d].q=b[d].q||[]).push(arguments)},g=c[q],c[q]=function(){g&&g.apply(this,arguments);if(b[d]&&!b[d].hasOwnProperty("params")&&/loaded|interactive|complete/.test(c.readyState))for(;a=c[r][m++];)/\/?click\/?($|(\/[0-9]+)?$)/.test(a.pathname)&&(a[e]="javascrip"+
b.postMessage.toString().slice(4,5)+":"+d+'.l="'+a[e]+'",void 0')},setTimeout(function(){(p=/[?&]cpid(=([^&#]*)|&|#|$)/.exec(b.location.href))&&p[2]&&(f=p[2],v=c.cookie.match(new RegExp("(^| )vl-"+f+"=([^;]+)")));var d=c.cookie.match(/(^| )vl-cep=([^;]+)/),k=location[e];if("savedCep"===z&&d&&(!f||"undefined"===typeof f)&&0>k.indexOf("cep=")){var g=-1<k.indexOf("?")?"&":"?";k+=g+d.pop()}a=c.createElement("script");n=c.scripts[0];a.defer=1;a.src=u+(-1===u.indexOf("?")?"?":"&")+"lpref="+l(c.referrer)+
"&lpurl="+l(k)+"&lpt="+l(c.title)+"&vtm="+(new Date).getTime()+(v?"&uw=no":"");a[y]=function(){for(m=0;a=c[r][m++];)/dtpCallback\.l/.test(a[e])&&(a[e]=decodeURIComponent(a[e]).match(/dtpCallback\.l="([^"]+)/)[1]);x()};n.parentNode.insertBefore(a,n);f&&(h=new Date,h.setTime(h.getTime()+864E5),c.cookie="vl-"+f+"=1; "+w+"samesite=Strict; expires="+h.toGMTString()+"; path=/")},0),setTimeout(x,7E3))})(window,document,encodeURIComponent,"onreadystatechange","links","href","className","onerror","dtpCallback",
0,"https://railerdevershed.com/d/86d2944a-6ac8-41c1-b5ec-2170e9008ea9.js","savedCep");
</script>
<noscript><link href="https://railerdevershed.com/d/86d2944a-6ac8-41c1-b5ec-2170e9008ea9.js?noscript=true&lpurl=" rel="stylesheet"/></noscript>

</body>
</html>
