<meta charset="utf-8" />
<meta name="viewport" content="width=device-width" />
<title>WooZlecenia.pl</title>
<meta name="description"
  content="WooZlecenia.pl – intuicyjna platforma zleceń dla freelancerów i firm. Znajdź zlecenia, zaproponuj swoją ofertę, współpracuj bezpośrednio i rozwijaj swój biznes online." />
<meta property="og:title" content="WooZlecenia" />
<meta property="og:description" content="Oferty dla devów" />
<meta property="og:image" content="https://woozlecenia.pl/images/zlecenia_image.jpg" />
<meta property="og:url" content="https://woozlecenia.pl" />
<meta name="twitter:card" content="summary_large_image" />

<link rel="preconnect" href="https://rsms.me/" />
<link rel="stylesheet" href="https://rsms.me/inter/inter.css" />

<link rel="icon" href="https://woozlecenia.pl/images/favicon-32x32.png" type="image/x-icon">


<style>
:root {
  font-family: Inter, sans-serif;
  font-feature-settings: "liga"1, "calt"1;
}

@supports (font-variation-settings: normal) {
  :root {
    font-family: InterVariable, sans-serif;
  }
}
</style>

<link rel="stylesheet" href="style.css" />
<link rel="stylesheet" href="https://unpkg.com/franken-ui@internal/dist/css/core.min.css" />
<link rel="stylesheet" href="https://unpkg.com/franken-ui@internal/dist/css/utilities.min.css" />
<link href="src/output.css" rel="stylesheet" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nothing+You+Could+Do&family=Short+Stack&display=swap"
  rel="stylesheet">
<style>
.logo-font {
  font-family: "Nothing You Could Do", cursive
}
</style>

<script>
const htmlElement = document.documentElement;

const __FRANKEN__ = JSON.parse(
  localStorage.getItem("__FRANKEN__") || "{}",
);

if (
  __FRANKEN__.mode === "dark" ||
  (!__FRANKEN__.mode &&
    window.matchMedia("(prefers-color-scheme: dark)").matches)
) {
  htmlElement.classList.add("dark");
  htmlElement.dataset.theme = "github-dark";
} else {
  htmlElement.classList.remove("dark");
  htmlElement.dataset.theme = "github-light";
}

htmlElement.classList.add(__FRANKEN__.theme || "uk-theme-zinc");
htmlElement.classList.add(__FRANKEN__.radii || "uk-radii-md");
htmlElement.classList.add(__FRANKEN__.shadows || "uk-shadows-sm");
htmlElement.classList.add(__FRANKEN__.font || "uk-font-sm");
htmlElement.classList.add(__FRANKEN__.chart || "uk-chart-default");
</script>

<script type="module" src="https://unpkg.com/franken-ui@internal/dist/js/core.iife.js"></script>
<script type="module" src="https://unpkg.com/franken-ui@internal/dist/js/icon.iife.js"></script>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-KS7YDXH0T8"></script>
<script>
window.dataLayer = window.dataLayer || [];

function gtag() {
  dataLayer.push(arguments);
}
gtag('js', new Date());

gtag('config', 'G-KS7YDXH0T8');
</script>

<!-- Google Tag Manager -->
<script>
(function(w, d, s, l, i) {
  w[l] = w[l] || [];
  w[l].push({
    'gtm.start': new Date().getTime(),
    event: 'gtm.js'
  });
  var f = d.getElementsByTagName(s)[0],
    j = d.createElement(s),
    dl = l != 'dataLayer' ? '&l=' + l : '';
  j.async = true;
  j.src =
    'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
  f.parentNode.insertBefore(j, f);
})(window, document, 'script', 'dataLayer', 'GTM-5V8QQ7PR');
</script>
<!-- End Google Tag Manager -->