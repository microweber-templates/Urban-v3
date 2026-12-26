<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {!! meta_tags_head() !!}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="{{ template_asset('css/urban.css') }}?v=2">
</head>
<body class="Urban">

    <header class="urban-header edit" rel="global" field="urban_header">
        <div class="container">
            <nav class="navbar navbar-expand-lg urban-navbar">
                <a class="navbar-brand urban-logo" href="{{ site_url() }}">
                    <module type="logo" id="urban-header-logo"/>
                </a>
                <button class="navbar-toggler urban-nav-toggle" type="button" aria-controls="urbanNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse urban-nav-collapse" id="urbanNav">
                    <module type="menu" name="header_menu" id="urban-header-menu" template="navbar"/>
                    <a class="btn urban-btn ms-lg-3" href="{{ site_url('contact') }}">Get in touch</a>
                </div>
            </nav>
        </div>
    </header>

    <main class="urban-main">
        <div class="edit main-content" data-layout-container rel="content" field="content">
            <module type="layouts" template="header/skin-1"/>
            <module type="layouts" template="features/skin-4"/>
            <module type="layouts" template="content/skin-2"/>
            <module type="layouts" template="blog/skin-1"/>
            <module type="layouts" template="content/skin-4"/>
            <module type="layouts" template="text-block/skin-4"/>
        </div>
    </main>

    <footer class="urban-footer footer_skin edit" rel="global" field="urban_footer">
        <div class="container">
            <div class="row urban-footer-cols">
                <div class="col-12 col-md-4 urban-footer-brand">
                    <module type="logo" id="urban-footer-logo"/>
                    <p class="urban-footer-desc">{{ get_option('website_description', 'website') ?: app()->ui->brand_name() }}</p>
                    <module type="social_links" id="urban-footer-social"/>
                </div>
                <div class="col-6 col-md-4">
                    <h5 class="urban-footer-title">Menu</h5>
                    <module type="menu" template="simple" name="footer_menu" id="urban-footer-menu"/>
                </div>
                <div class="col-6 col-md-4">
                    <h5 class="urban-footer-title">Explore</h5>
                    <module type="menu" template="simple" name="footer_menu" id="urban-footer-menu-2"/>
                </div>
            </div>
            <div class="urban-footer-bottom">
                <small>&copy; {{ date('Y') }} {{ app()->ui->brand_name() }}. All Rights Reserved.</small>
            </div>
        </div>
    </footer>

    <script>
    (function () {
        var toggle = document.querySelector('.urban-nav-toggle');
        var nav = document.getElementById('urbanNav');
        if (!toggle || !nav) { return; }
        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('show');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        nav.addEventListener('click', function (event) {
            if (event.target.closest('a')) { nav.classList.remove('show'); }
        });
    })();
    </script>

</body>
</html>
