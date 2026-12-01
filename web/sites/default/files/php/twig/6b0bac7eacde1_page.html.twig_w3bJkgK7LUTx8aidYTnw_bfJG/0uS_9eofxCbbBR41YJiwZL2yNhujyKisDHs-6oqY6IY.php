<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* themes/custom/portal_budaya/templates/layout/page.html.twig */
class __TwigTemplate_4a475c93bb8fa9ef875db4facce6886a extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        $this->sandbox = $env->getExtension(SandboxExtension::class)->getChecker();
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<header class=\"site-header\">
  <div class=\"container header-inner\">

    <a class=\"site-brand\" href=\"";
        // line 4
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
        yield "\">
      <span class=\"brand-name\">Portal Budaya</span>
      <span class=\"brand-subtitle\">Surakarta</span>
    </a>

    <button
      class=\"mobile-menu-toggle\"
      type=\"button\"
      aria-label=\"Buka menu navigasi\"
      aria-expanded=\"false\"
      data-menu-toggle>
      ☰
    </button>

    <nav class=\"main-navigation\" aria-label=\"Navigasi utama\" data-main-navigation>
      ";
        // line 19
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "primary_menu", [], "any", false, false, true, 19), "html", null, true);
        yield "
    </nav>

  </div>
</header>


<main id=\"main-content\" class=\"site-main\">
    <a href=\"#main-content\" class=\"visually-hidden-focusable\">Lewati ke konten utama</a>
 
    ";
        // line 29
        if ((($tmp = ($context["is_front"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 30
            yield "    <section class=\"hero-section\">
    <div class=\"container hero-inner\">

        <div class=\"hero-content\">
        <h1>Surakarta, Kota Dua Keraton, Batik, dan Wayang</h1>

        <p>
            Telusuri tradisi, seni pertunjukan, istilah, cerita rakyat, artefak, tempat 
            bersejarah, peristiwa sejarah, tokoh, koleksi digital, artikel, dan arsip dari Solo.
        </p>

        <div class=\"hero-search\">
            ";
            // line 42
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "hero_search", [], "any", false, false, true, 42), "html", null, true);
            yield "
        </div>

        <div class=\"search-suggestions\">
            <span>Coba cari:</span>
            <a href=\"/search/node?keys=keraton\">keraton</a>
            <a href=\"/search/node?keys=batik\">batik</a>
            <a href=\"/search/node?keys=wayang\">wayang</a>
            <a href=\"/search/node?keys=sekaten\">sekaten</a>
        </div>
        </div>

        <div class=\"hero-logo\">
        <img
            src=\"";
            // line 56
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["directory"] ?? null), "html", null, true);
            yield "/images/logo-surakarta.png\"
            alt=\"Lambang Kota Surakarta\"
        >
        <span>Lambang Kota Surakarta</span>
        </div>

    </div>
    </section>
    ";
        }
        // line 65
        yield "

    ";
        // line 67
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "highlighted", [], "any", false, false, true, 67), "html", null, true);
        yield "

    ";
        // line 69
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 69)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 70
            yield "        <aside class=\"sidebar sidebar-first\">";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 70), "html", null, true);
            yield "</aside>
    ";
        }
        // line 72
        yield "
  
    <div class=\"main-content\">
        ";
        // line 76
        yield "    ";
        $context["current_path"] = Twig\Extension\CoreExtension::trim($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<current>"), "/");
        // line 77
        yield "
    ";
        // line 78
        if ((($context["current_path"] ?? null) == "ekspresi-budaya")) {
            // line 79
            yield "    <section class=\"category-landing\">
        <div class=\"container\">
            <nav class=\"landing-breadcrumb\" aria-label=\"Breadcrumb\">
                <a href=\"";
            // line 82
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
            yield "\">Beranda</a><span>/</span><span aria-current=\"page\">Ekspresi Budaya</span>
            </nav>
            <div class=\"landing-heading\">
                <span class=\"landing-eyebrow\">JELAJAHI PORTAL</span>
                <h1>Ekspresi Budaya</h1>
                <p>Praktik, pengetahuan, dan ekspresi budaya yang hidup serta diwariskan dalam masyarakat Surakarta.</p>
            </div>
            <div class=\"landing-card-grid\">
                <a href=\"/katalog-tradisi\" class=\"landing-card\"><span class=\"landing-number\">01</span><h2>Tradisi</h2><p>Adat, ritual, dan kebiasaan yang diwariskan antargenerasi.</p><span class=\"landing-link\">Jelajahi <span>→</span></span></a>
                <a href=\"/katalog-seni-pertunjukan\" class=\"landing-card\"><span class=\"landing-number\">02</span><h2>Seni Pertunjukan</h2><p>Kesenian yang ditampilkan melalui gerak, musik, dan pertunjukan.</p><span class=\"landing-link\">Jelajahi <span>→</span></span></a>
                <a href=\"/katalog-bahasa-dan-istilah\" class=\"landing-card\"><span class=\"landing-number\">03</span><h2>Bahasa dan Istilah</h2><p>Bahasa, kosakata, dan istilah lokal beserta maknanya.</p><span class=\"landing-link\">Jelajahi <span>→</span></span></a>
                <a href=\"/katalog-cerita-rakyat\" class=\"landing-card\"><span class=\"landing-number\">04</span><h2>Cerita Rakyat</h2><p>Kisah dan legenda yang tumbuh dalam kehidupan masyarakat.</p><span class=\"landing-link\">Jelajahi <span>→</span></span></a>
            </div>
        </div>
    </section>

    ";
        } elseif ((        // line 98
($context["current_path"] ?? null) == "benda-dan-tempat")) {
            // line 99
            yield "    <section class=\"category-landing\">
        <div class=\"container\">
            <nav class=\"landing-breadcrumb\" aria-label=\"Breadcrumb\"><a href=\"";
            // line 101
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
            yield "\">Beranda</a><span>/</span><span aria-current=\"page\">Benda &amp; Tempat</span></nav>
            <div class=\"landing-heading\"><span class=\"landing-eyebrow\">JELAJAHI PORTAL</span><h1>Benda &amp; Tempat</h1><p>Kenali peninggalan, benda budaya, dan tempat bersejarah yang menjadi bagian dari identitas Surakarta.</p></div>
            <div class=\"landing-card-grid\">
                <a href=\"/katalog-artefak\" class=\"landing-card\"><span class=\"landing-number\">01</span><h2>Artefak</h2><p>Benda peninggalan sejarah dan budaya yang memiliki nilai penting.</p><span class=\"landing-link\">Jelajahi <span>→</span></span></a>
                <a href=\"/katalog-tempat-bersejarah\" class=\"landing-card\"><span class=\"landing-number\">02</span><h2>Tempat Bersejarah</h2><p>Bangunan dan lokasi yang menyimpan nilai sejarah dan budaya.</p><span class=\"landing-link\">Jelajahi <span>→</span></span></a>
            </div>
        </div>
    </section>

    ";
        } elseif ((        // line 110
($context["current_path"] ?? null) == "sejarah-dan-tokoh")) {
            // line 111
            yield "    <section class=\"category-landing\">
        <div class=\"container\">
            <nav class=\"landing-breadcrumb\" aria-label=\"Breadcrumb\"><a href=\"";
            // line 113
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
            yield "\">Beranda</a><span>/</span><span aria-current=\"page\">Sejarah &amp; Tokoh</span></nav>
            <div class=\"landing-heading\"><span class=\"landing-eyebrow\">JELAJAHI PORTAL</span><h1>Sejarah &amp; Tokoh</h1><p>Telusuri perjalanan sejarah Surakarta serta tokoh-tokoh yang berperan dalam perkembangan budaya dan masyarakatnya.</p></div>
            <div class=\"landing-card-grid\">
                <a href=\"/katalog-sejarah\" class=\"landing-card\"><span class=\"landing-number\">01</span><h2>Sejarah</h2><p>Peristiwa penting yang membentuk perjalanan Surakarta.</p><span class=\"landing-link\">Jelajahi <span>→</span></span></a>
                <a href=\"/katalog-tokoh\" class=\"landing-card\"><span class=\"landing-number\">02</span><h2>Tokoh</h2><p>Profil tokoh yang berkontribusi dalam sejarah dan budaya.</p><span class=\"landing-link\">Jelajahi <span>→</span></span></a>
            </div>
        </div>
    </section>

    ";
        } elseif ((        // line 122
($context["current_path"] ?? null) == "dokumentasi")) {
            // line 123
            yield "    <section class=\"category-landing\">
        <div class=\"container\">
            <nav class=\"landing-breadcrumb\" aria-label=\"Breadcrumb\"><a href=\"";
            // line 125
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
            yield "\">Beranda</a><span>/</span><span aria-current=\"page\">Dokumentasi</span></nav>
            <div class=\"landing-heading\"><span class=\"landing-eyebrow\">JELAJAHI PORTAL</span><h1>Dokumentasi</h1><p>Temukan dokumentasi visual dan arsip yang merekam keberadaan serta perjalanan budaya Surakarta.</p></div>
            <div class=\"landing-card-grid\">
                <a href=\"/katalog-foto\" class=\"landing-card\"><span class=\"landing-number\">01</span><h2>Foto</h2><p>Dokumentasi visual objek, tempat, dan kegiatan budaya.</p><span class=\"landing-link\">Jelajahi <span>→</span></span></a>
                <a href=\"/katalog-video\" class=\"landing-card\"><span class=\"landing-number\">02</span><h2>Video</h2><p>Rekaman audiovisual tradisi, pertunjukan, dan kegiatan budaya.</p><span class=\"landing-link\">Jelajahi <span>→</span></span></a>
                <a href=\"/katalog-dokumen-arsip\" class=\"landing-card\"><span class=\"landing-number\">03</span><h2>Dokumen Arsip</h2><p>Dokumen tertulis yang menjadi sumber informasi sejarah.</p><span class=\"landing-link\">Jelajahi <span>→</span></span></a>
            </div>
        </div>
    </section>

    ";
        } elseif ((        // line 135
($context["current_path"] ?? null) == "publikasi")) {
            // line 136
            yield "    <section class=\"category-landing\">
        <div class=\"container\">
            <nav class=\"landing-breadcrumb\" aria-label=\"Breadcrumb\"><a href=\"";
            // line 138
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
            yield "\">Beranda</a><span>/</span><span aria-current=\"page\">Publikasi</span></nav>
            <div class=\"landing-heading\"><span class=\"landing-eyebrow\">JELAJAHI PORTAL</span><h1>Publikasi</h1><p>Baca berbagai tulisan dan jelajahi koleksi pilihan yang menyajikan pengetahuan mengenai budaya Surakarta.</p></div>
            <div class=\"landing-card-grid\">
                <a href=\"/katalog-koleksi-digital\" class=\"landing-card\"><span class=\"landing-number\">01</span><h2>Koleksi Digital</h2><p>Kumpulan koleksi pilihan yang disusun berdasarkan tema tertentu.</p><span class=\"landing-link\">Jelajahi <span>→</span></span></a>
                <a href=\"/katalog-artikel\" class=\"landing-card\"><span class=\"landing-number\">02</span><h2>Artikel</h2><p>Artikel dan tulisan informatif seputar sejarah serta budaya.</p><span class=\"landing-link\">Jelajahi <span>→</span></span></a>
            </div>
        </div>
    </section>

    ";
        } elseif ((        // line 147
($context["current_path"] ?? null) == "katalog-tradisi")) {
            // line 148
            yield "
    <section class=\"tradisi-catalog-page\">
        <div class=\"container\">

            <nav class=\"tradisi-breadcrumb\" aria-label=\"Breadcrumb\">
                <a href=\"";
            // line 153
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
            yield "\">Beranda</a>
                <span>/</span>
                <a href=\"/ekspresi-budaya\">Ekspresi Budaya</a>
                <span>/</span>
                <span aria-current=\"page\">Tradisi</span>
            </nav>

            <div class=\"tradisi-heading\">
                <span class=\"tradisi-eyebrow\">JELAJAHI EKSPRESI BUDAYA</span>

                <h1>Tradisi</h1>

                <p>
                    Telusuri berbagai tradisi, adat istiadat, dan praktik budaya
                    yang diwariskan dari generasi ke generasi di Surakarta.
                </p>
            </div>

            <div class=\"tradisi-view-container\">
                ";
            // line 172
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 172), "html", null, true);
            yield "
            </div>

        </div>
    </section>

    ";
        } elseif ((        // line 178
($context["current_path"] ?? null) == "katalog-seni-pertunjukan")) {
            // line 179
            yield "
    <section class=\"tradisi-catalog-page\">
        <div class=\"container\">

            <nav class=\"tradisi-breadcrumb\" aria-label=\"Breadcrumb\">
                <a href=\"";
            // line 184
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
            yield "\">Beranda</a>
                <span>/</span>
                <a href=\"/ekspresi-budaya\">Ekspresi Budaya</a>
                <span>/</span>
                <span aria-current=\"page\">Seni Pertunjukan</span>
            </nav>

            <div class=\"tradisi-heading\">
                <span class=\"tradisi-eyebrow\">JELAJAHI EKSPRESI BUDAYA</span>

                <h1>Seni Pertunjukan</h1>

                <p>
                    Jelajahi kekayaan seni pertunjukan Surakarta, tarian tradisional, 
                    musik, dan pertunjukan yang mencerminkan identitas budaya masyarakat.
                </p>
            </div>

            <div class=\"tradisi-view-container\">
                ";
            // line 203
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 203), "html", null, true);
            yield "
            </div>

        </div>
    </section>

    ";
        } elseif ((        // line 209
($context["current_path"] ?? null) == "katalog-bahasa-dan-istilah")) {
            // line 210
            yield "
    <section class=\"tradisi-catalog-page\">
        <div class=\"container\">

            <nav class=\"tradisi-breadcrumb\" aria-label=\"Breadcrumb\">
                <a href=\"";
            // line 215
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
            yield "\">Beranda</a>
                <span>/</span>
                <a href=\"/ekspresi-budaya\">Ekspresi Budaya</a>
                <span>/</span>
                <span aria-current=\"page\">Bahasa & Istilah</span>
            </nav>

            <div class=\"tradisi-heading\">
                <span class=\"tradisi-eyebrow\">JELAJAHI EKSPRESI BUDAYA</span>

                <h1>Bahasa & Istilah</h1>

                <p>
                    Kenali kekayaan bahasa dan istilah khas Surakarta, dari kosakata,
                    ungkapan, hingga ragam bahasa yang menjadi identitas budaya masyarakat.
                </p>
            </div>

            <div class=\"tradisi-view-container\">
                ";
            // line 234
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 234), "html", null, true);
            yield "
            </div>

        </div>
    </section>

    ";
        } elseif ((        // line 240
($context["current_path"] ?? null) == "katalog-cerita-rakyat")) {
            // line 241
            yield "
    <section class=\"tradisi-catalog-page\">
        <div class=\"container\">

            <nav class=\"tradisi-breadcrumb\" aria-label=\"Breadcrumb\">
                <a href=\"";
            // line 246
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
            yield "\">Beranda</a>
                <span>/</span>
                <a href=\"/ekspresi-budaya\">Ekspresi Budaya</a>
                <span>/</span>
                <span aria-current=\"page\">Cerita Rakyat</span>
            </nav>

            <div class=\"tradisi-heading\">
                <span class=\"tradisi-eyebrow\">JELAJAHI EKSPRESI BUDAYA</span>

                <h1>Cerita Rakyat</h1>

                <p>
                    Temukan berbagai cerita rakyat, legenda, dan kisah turun-temurun 
                    yang menyimpan nilai moral, sejarah, dan kearifan masyarakat Surakarta.
                </p>
            </div>

            <div class=\"tradisi-view-container\">
                ";
            // line 265
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 265), "html", null, true);
            yield "
            </div>

        </div>
    </section>

    ";
        } elseif ((        // line 271
($context["current_path"] ?? null) == "katalog-artefak")) {
            // line 272
            yield "
    <section class=\"tradisi-catalog-page\">
        <div class=\"container\">

            <nav class=\"tradisi-breadcrumb\" aria-label=\"Breadcrumb\">
                <a href=\"";
            // line 277
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
            yield "\">Beranda</a>
                <span>/</span>
                <a href=\"/benda-dan-tempat\">Benda & Tempat</a>
                <span>/</span>
                <span aria-current=\"page\">Artefak</span>
            </nav>

            <div class=\"tradisi-heading\">
                <span class=\"tradisi-eyebrow\">JELAJAHI BENDA DAN TEMPAT</span>

                <h1>Artefak</h1>

                <p>
                    Jelajahi beragam artefak dan benda peninggalan bersejarah yang 
                    merekam perjalanan budaya, kehidupan, dan perkembangan masyarakat Surakarta.
                </p>
            </div>

            <div class=\"tradisi-view-container\">
                ";
            // line 296
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 296), "html", null, true);
            yield "
            </div>

        </div>
    </section>

    ";
        } elseif ((        // line 302
($context["current_path"] ?? null) == "katalog-tempat-bersejarah")) {
            // line 303
            yield "
    <section class=\"tradisi-catalog-page\">
        <div class=\"container\">

            <nav class=\"tradisi-breadcrumb\" aria-label=\"Breadcrumb\">
                <a href=\"";
            // line 308
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
            yield "\">Beranda</a>
                <span>/</span>
                <a href=\"/benda-dan-tempat\">Benda & Tempat</a>
                <span>/</span>
                <span aria-current=\"page\">Tempat Bersejarah</span>
            </nav>

            <div class=\"tradisi-heading\">
                <span class=\"tradisi-eyebrow\">JELAJAHI BENDA DAN TEMPAT</span>

                <h1>Tempat Bersejarah</h1>

                <p>
                    Kunjungi berbagai tempat bersejarah di Surakarta yang menyimpan 
                    jejak masa lalu, nilai budaya, dan kisah penting dalam perjalanan kota.
                </p>
            </div>

            <div class=\"tradisi-view-container\">
                ";
            // line 327
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 327), "html", null, true);
            yield "
            </div>

        </div>
    </section>

    ";
        } elseif ((        // line 333
($context["current_path"] ?? null) == "katalog-sejarah")) {
            // line 334
            yield "
    <section class=\"tradisi-catalog-page\">
        <div class=\"container\">

            <nav class=\"tradisi-breadcrumb\" aria-label=\"Breadcrumb\">
                <a href=\"";
            // line 339
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
            yield "\">Beranda</a>
                <span>/</span>
                <a href=\"/sejarah-dan-tokoh\">Sejarah & Tokoh</a>
                <span>/</span>
                <span aria-current=\"page\">Sejarah</span>
            </nav>

            <div class=\"tradisi-heading\">
                <span class=\"tradisi-eyebrow\">JELAJAHI SEJARAH DAN TOKOH</span>

                <h1>Sejarah</h1>

                <p>
                    Telusuri perjalanan sejarah Surakarta melalui berbagai peristiwa penting 
                    yang membentuk perkembangan kota, masyarakat, dan warisan budayanya.
                </p>
            </div>

            <div class=\"tradisi-view-container\">
                ";
            // line 358
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 358), "html", null, true);
            yield "
            </div>

        </div>
    </section>

    ";
        } elseif ((        // line 364
($context["current_path"] ?? null) == "katalog-tokoh")) {
            // line 365
            yield "
    <section class=\"tradisi-catalog-page\">
        <div class=\"container\">

            <nav class=\"tradisi-breadcrumb\" aria-label=\"Breadcrumb\">
                <a href=\"";
            // line 370
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
            yield "\">Beranda</a>
                <span>/</span>
                <a href=\"/sejarah-dan-tokoh\">Sejarah & Tokoh</a>
                <span>/</span>
                <span aria-current=\"page\">Tokoh</span>
            </nav>

            <div class=\"tradisi-heading\">
                <span class=\"tradisi-eyebrow\">JELAJAHI SEJARAH DAN TOKOH</span>

                <h1>Tokoh</h1>

                <p>
                    Kenali tokoh-tokoh berpengaruh dalam sejarah dan kebudayaan Surakarta, 
                    beserta kisah hidup, perjuangan, serta kontribusi mereka bagi masyarakat.
                </p>
            </div>

            <div class=\"tradisi-view-container\">
                ";
            // line 389
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 389), "html", null, true);
            yield "
            </div>

        </div>
    </section>

    ";
        } elseif ((        // line 395
($context["current_path"] ?? null) == "katalog-foto")) {
            // line 396
            yield "
    <section class=\"tradisi-catalog-page\">
        <div class=\"container\">

            <nav class=\"tradisi-breadcrumb\" aria-label=\"Breadcrumb\">
                <a href=\"";
            // line 401
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
            yield "\">Beranda</a>
                <span>/</span>
                <a href=\"/dokumentasi\">Dokumentasi</a>
                <span>/</span>
                <span aria-current=\"page\">Foto</span>
            </nav>

            <div class=\"tradisi-heading\">
                <span class=\"tradisi-eyebrow\">JELAJAHI DOKUMENTASI</span>

                <h1>Foto</h1>

                <p>
                    Jelajahi berbagai foto yang mengabadikan keindahan, sejarah, tradisi, 
                    dan kehidupan budaya Surakarta sebagai dokumentasi visual warisan budaya.
                </p>
            </div>

            <div class=\"tradisi-view-container\">
                ";
            // line 420
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 420), "html", null, true);
            yield "
            </div>

        </div>
    </section>

    ";
        } elseif ((        // line 426
($context["current_path"] ?? null) == "katalog-video")) {
            // line 427
            yield "
    <section class=\"tradisi-catalog-page\">
        <div class=\"container\">

            <nav class=\"tradisi-breadcrumb\" aria-label=\"Breadcrumb\">
                <a href=\"";
            // line 432
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
            yield "\">Beranda</a>
                <span>/</span>
                <a href=\"/dokumentasi\">Dokumentasi</a>
                <span>/</span>
                <span aria-current=\"page\">Video</span>
            </nav>

            <div class=\"tradisi-heading\">
                <span class=\"tradisi-eyebrow\">JELAJAHI DOKUMENTASI</span>

                <h1>Video</h1>

                <p>
                    Saksikan berbagai video kekayaan budaya Surakarta, dari tradisi, seni 
                    pertunjukan, hingga kehidupan masyarakat yang dari generasi ke generasi.
                </p>
            </div>

            <div class=\"tradisi-view-container\">
                ";
            // line 451
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 451), "html", null, true);
            yield "
            </div>

        </div>
    </section>

    ";
        } elseif ((        // line 457
($context["current_path"] ?? null) == "katalog-dokumen-arsip")) {
            // line 458
            yield "
    <section class=\"tradisi-catalog-page\">
        <div class=\"container\">

            <nav class=\"tradisi-breadcrumb\" aria-label=\"Breadcrumb\">
                <a href=\"";
            // line 463
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
            yield "\">Beranda</a>
                <span>/</span>
                <a href=\"/dokumentasi\">Dokumentasi</a>
                <span>/</span>
                <span aria-current=\"page\">Dokumen Arsip</span>
            </nav>

            <div class=\"tradisi-heading\">
                <span class=\"tradisi-eyebrow\">JELAJAHI DOKUMENTASI</span>

                <h1>Dokumen Arsip</h1>

                <p>
                    Telusuri berbagai dokumen arsip yang merekam perjalanan sejarah dan kebudayaan 
                    Surakarta, dokumen penting yang menjadi sumber informasi dan pengetahuan.
                </p>
            </div>

            <div class=\"tradisi-view-container\">
                ";
            // line 482
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 482), "html", null, true);
            yield "
            </div>

        </div>
    </section>

    ";
        } elseif ((        // line 488
($context["current_path"] ?? null) == "katalog-koleksi-digital")) {
            // line 489
            yield "
    <section class=\"tradisi-catalog-page\">
        <div class=\"container\">

            <nav class=\"tradisi-breadcrumb\" aria-label=\"Breadcrumb\">
                <a href=\"";
            // line 494
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
            yield "\">Beranda</a>
                <span>/</span>
                <a href=\"/publikasi\">Publikasi</a>
                <span>/</span>
                <span aria-current=\"page\">Koleksi Digital</span>
            </nav>

            <div class=\"tradisi-heading\">
                <span class=\"tradisi-eyebrow\">JELAJAHI PUBLIKASI</span>

                <h1>Koleksi Digital</h1>

                <p>
                    Jelajahi berbagai koleksi dokumentasi digital tentang kekayaan budaya 
                    Surakarta melalui foto, video, dokumen, dan sumber informasi lainnya.
                </p>
            </div>

            <div class=\"tradisi-view-container\">
                ";
            // line 513
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 513), "html", null, true);
            yield "
            </div>

        </div>
    </section>

    ";
        } elseif ((        // line 519
($context["current_path"] ?? null) == "katalog-artikel")) {
            // line 520
            yield "
    <section class=\"tradisi-catalog-page\">
        <div class=\"container\">

            <nav class=\"tradisi-breadcrumb\" aria-label=\"Breadcrumb\">
                <a href=\"";
            // line 525
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
            yield "\">Beranda</a>
                <span>/</span>
                <a href=\"/publikasi\">Publikasi</a>
                <span>/</span>
                <span aria-current=\"page\">Artikel</span>
            </nav>

            <div class=\"tradisi-heading\">
                <span class=\"tradisi-eyebrow\">JELAJAHI PUBLIKASI</span>

                <h1>Artikel</h1>

                <p>
                    Baca berbagai artikel informatif yang mengulas sejarah, tradisi, seni, 
                    dan kekayaan budaya Surakarta untuk memperluas wawasan dan pengetahuan.
                </p>
            </div>

            <div class=\"tradisi-view-container\">
                ";
            // line 544
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 544), "html", null, true);
            yield "
            </div>

        </div>
    </section>

    ";
        } else {
            // line 551
            yield "        ";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 551), "html", null, true);
            yield "
    ";
        }
        // line 553
        yield "
    
    ";
        // line 555
        if ((($tmp = ($context["is_front"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 556
            yield "        <section class=\"about-surakarta\">
        <div class=\"container about-grid\">

            <div class=\"about-map\">
            <img
                src=\"";
            // line 561
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["directory"] ?? null), "html", null, true);
            yield "/images/peta-surakarta.png\"
                alt=\"Ilustrasi peta Pulau Jawa dengan penanda lokasi Surakarta\"
            >
            <p class=\"map-caption\">
                Letak Surakarta di Pulau Jawa. Sketsa tidak berskala;
                sekitar 60 km di timur laut Yogyakarta.
            </p>
            </div>

            <div class=\"about-content\">
            <h2>Mengenal Surakarta</h2>

            <p class=\"about-description\">
                Surakarta, atau Solo, tumbuh dari desa Sala di tepi Bengawan
                Solo. Pada 1745 Pakubuwono II memindahkan keraton ke sini,
                dan sejak Perjanjian Salatiga (1757) kota ini memiliki dua
                istana: Kasunanan dan Mangkunegaran.
            </p>

            <div class=\"about-information\">

                <div class=\"about-row\">
                <strong>Dua istana</strong>
                <span>
                <a href=\"/node/57\">Keraton Surakarta</a>, <a href=\"/node/58\">Pura Mangkunegaran</a>
                </span>
                </div>

                <div class=\"about-row\">
                <strong>Batik</strong>
                <span>
                <a href=\"/node/59\">Kampung Batik Laweyan</a>, <a href=\"/node/44\">Batik Sogan</a>
                </span>
                </div>

                <div class=\"about-row\">
                <strong>Wayang</strong>
                <span>
                <a href=\"/node/17\">Wayang Orang Sriwedari</a>, <a href=\"/node/16\">Wayang Kulit Purwa</a>
                </span>
                </div>

                <div class=\"about-row\">
                <strong>Nama Sala dan Solo</strong>
                <span>
                <a href=\"/node/30\">Asal Mula Nama Sala dan Solo</a>
                </span>
                </div>

                <div class=\"about-row\">
                <strong>Sejarah kota</strong>
                <span>
                <a href=\"/node/50\">Perjanjian Salatiga</a>, <a href=\"/node/36\">Pakubuwono II</a>
                </span>
                </div>

            </div>

            <p class=\"about-footnote\">
                Lima kecamatan: Banjarsari, Jebres, Laweyan,
                Pasar Kliwon, dan Serengan.
            </p>
        </div>

    </div>
    </section>

    
    <section class=\"featured-section\">
    <div class=\"container\">

        <div class=\"featured-heading\">
        <h2>Singgah dulu ke sini</h2>
        <p>Enam tempat dan tradisi untuk mengawali perkenalan dengan Surakarta.</p>
        </div>

        <div class=\"featured-grid\">

        <article class=\"featured-card\">
            <img src=\"";
            // line 640
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["directory"] ?? null), "html", null, true);
            yield "/images/keraton-surakarta-hadiningrat.jpg\"
                alt=\"Keraton Surakarta Hadiningrat\">
            <div class=\"featured-card-content\">
            <h3>Keraton Surakarta Hadiningrat</h3>
            <p>Mulai dari sini: istana Kasunanan yang ditempati sejak 1745, di kawasan Baluwarti.</p>
            <span class=\"featured-tag\">Tempat Bersejarah · Pasar Kliwon</span>
            <a href=\"https://www.google.com/maps/search/?api=1&query=Keraton+Surakarta+Hadiningrat\"
                target=\"_blank\" rel=\"noopener noreferrer\">Lihat di peta ↗</a>
            </div>
        </article>

        <article class=\"featured-card\">
            <img src=\"";
            // line 652
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["directory"] ?? null), "html", null, true);
            yield "/images/puro-mangkunegaran.jpg\"
                alt=\"Pura Mangkunegaran\">
            <div class=\"featured-card-content\">
            <h3>Pura Mangkunegaran</h3>
            <p>Istana kedua kota ini, dikenal lewat pendapa agungnya.</p>
            <span class=\"featured-tag\">Tempat Bersejarah · Banjarsari</span>
            <a href=\"https://www.google.com/maps/search/?api=1&query=Pura+Mangkunegaran\"
                target=\"_blank\" rel=\"noopener noreferrer\">Lihat di peta ↗</a>
            </div>
        </article>

        <article class=\"featured-card\">
            <img src=\"";
            // line 664
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["directory"] ?? null), "html", null, true);
            yield "/images/museum-radya-pustaka.jpg\"
                alt=\"Museum Radya Pustaka\">
            <div class=\"featured-card-content\">
            <h3>Museum Radya Pustaka</h3>
            <p>Naskah dan benda kuno dalam satu gedung bersejarah.</p>
            <span class=\"featured-tag\">Tempat Bersejarah · Banjarsari</span>
            <a href=\"https://www.google.com/maps/search/?api=1&query=Museum+Radya+Pustaka\"
                target=\"_blank\" rel=\"noopener noreferrer\">Lihat di peta ↗</a>
            </div>
        </article>

        <article class=\"featured-card\">
            <img src=\"";
            // line 676
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["directory"] ?? null), "html", null, true);
            yield "/images/kampung-batik-laweyan.jpg\"
                alt=\"Kampung Batik Laweyan\">
            <div class=\"featured-card-content\">
            <h3>Kampung Batik Laweyan</h3>
            <p>Rumah juragan batik lama dan perajin yang masih bekerja.</p>
            <span class=\"featured-tag\">Tempat Bersejarah · Laweyan</span>
            <a href=\"https://www.google.com/maps/search/?api=1&query=Kampung+Batik+Laweyan\"
                target=\"_blank\" rel=\"noopener noreferrer\">Lihat di peta ↗</a>
            </div>
        </article>

        <article class=\"featured-card\">
            <img src=\"";
            // line 688
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["directory"] ?? null), "html", null, true);
            yield "/images/wayang-orang-sriwedari.jpg\"
                alt=\"Wayang Orang Sriwedari\">
            <div class=\"featured-card-content\">
            <h3>Wayang Orang Sriwedari</h3>
            <p>Pentas wayang yang dimainkan manusia, rutin di Taman Sriwedari.</p>
            <span class=\"featured-tag\">Seni Pertunjukan · Laweyan</span>
            <a href=\"https://www.google.com/maps/search/?api=1&query=Wayang+Orang+Sriwedari\"
                target=\"_blank\" rel=\"noopener noreferrer\">Lihat di peta ↗</a>
            </div>
        </article>

        <article class=\"featured-card\">
            <img src=\"";
            // line 700
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["directory"] ?? null), "html", null, true);
            yield "/images/kirab-pusaka-1-suro.jpg\"
                alt=\"Kirab Pusaka 1 Suro\">
            <div class=\"featured-card-content\">
            <h3>Kirab Pusaka 1 Suro</h3>
            <p>Arak-arakan pusaka keraton saat malam pergantian tahun Jawa.</p>
            <span class=\"featured-tag\">Tradisi · Pasar Kliwon</span>
            <a href=\"https://www.google.com/maps/search/?api=1&query=Keraton+Surakarta\"
                target=\"_blank\" rel=\"noopener noreferrer\">Lihat di peta ↗</a>
            </div>
        </article>

        </div>
    </div>
    </section>

    <section class=\"explore-section\">
        <div class=\"container\">
            <div class=\"section-heading\">
                <h2 style=\"margin-top: 50px\">Ekspresi Budaya</h2>
                <p>
                Praktik dan ekspresi budaya yang hidup di komunitas.
                </p>
            </div>

            <div class=\"category-grid\">
                <a href=\"/katalog-tradisi\" class=\"category-card\">
                <span class=\"category-number\">01</span>
                <h3>Tradisi</h3>
                <p>Praktik budaya yang diwariskan dan dijalankan komunitas.</p>
                <span class=\"category-link\">Jelajahi →</span>
                </a>

                <a href=\"/katalog-seni-pertunjukan\" class=\"category-card\">
                <span class=\"category-number\">02</span>
                <h3>Seni Pertunjukan</h3>
                <p>Kesenian yang dipentaskan di hadapan penonton.</p>
                <span class=\"category-link\">Jelajahi →</span>
                </a>

                <a href=\"/katalog-bahasa-dan-istilah\" class=\"category-card\">
                <span class=\"category-number\">03</span>
                <h3>Bahasa dan Istilah</h3>
                <p>Kata atau istilah daerah beserta artinya.</p>
                <span class=\"category-link\">Jelajahi →</span>
                </a>

                <a href=\"/katalog-cerita-rakyat\" class=\"category-card\">
                <span class=\"category-number\">04</span>
                <h3>Cerita Rakyat</h3>
                <p>Cerita turun-temurun dari suatu daerah.</p>
                <span class=\"category-link\">Jelajahi →</span>
                </a>
            </div>
        </div>
    </section>

    <section class=\"explore-section\">
        <div class=\"container\">
            <div class=\"section-heading\">
                <h2>Benda & Tempat</h2>
                <p>
                Objek dan lokasi nyata yang bisa ditunjuk.
                </p>
            </div>

            <div class=\"category-grid\">
                <a href=\"/katalog-artefak\" class=\"category-card\">
                <span class=\"category-number\">01</span>
                <h3>Artefak</h3>
                <p>Benda bersejarah atau budaya yang bisa ditunjuk.</p>
                <span class=\"category-link\">Jelajahi →</span>
                </a>

                <a href=\"/katalog-tempat-bersejarah\" class=\"category-card\">
                <span class=\"category-number\">02</span>
                <h3>Tempat Bersejarah</h3>
                <p>Lokasi nyata yang bernilai sejarah atau budaya.</p>
                <span class=\"category-link\">Jelajahi →</span>
                </a>
            </div>
        </div>
    </section>

    <section class=\"explore-section\">
        <div class=\"container\">
            <div class=\"section-heading\">
                <h2>Sejarah & Tokoh</h2>
                <p>
                Peristiwa dan pelakunya, berurutan menurut waktu.
                </p>
            </div>

            <div class=\"category-grid\">
                <a href=\"/katalog-sejarah\" class=\"category-card\">
                <span class=\"category-number\">01</span>
                <h3>Sejarah</h3>
                <p>Narasi peristiwa menurut waktu.</p>
                <span class=\"category-link\">Jelajahi →</span>
                </a>

                <a href=\"/katalog-tokoh\" class=\"category-card\">
                <span class=\"category-number\">02</span>
                <h3>Tokoh</h3>
                <p>Orang yang berperan dalam sejarah atau budaya.</p>
                <span class=\"category-link\">Jelajahi →</span>
                </a>
            </div>
        </div>
    </section>

    <section class=\"explore-section\">
        <div class=\"container\">
            <div class=\"section-heading\">
                <h2>Dokumentasi</h2>
                <p>
                Foto, video, dan dokumen arsip sebagai bukti.
                </p>
            </div>

            <div class=\"category-grid\">
                <a href=\"/katalog-foto\" class=\"category-card\">
                <span class=\"category-number\">01</span>
                <h3>Foto</h3>
                <p>Dokumentasi visual objek atau kegiatan budaya.</p>
                <span class=\"category-link\">Jelajahi →</span>
                </a>

                <a href=\"/katalog-video\" class=\"category-card\">
                <span class=\"category-number\">02</span>
                <h3>Video</h3>
                <p>Dokumentasi audiovisual objek atau kegiatan budaya.</p>
                <span class=\"category-link\">Jelajahi →</span>
                </a>

                <a href=\"/katalog-dokumen-arsip\" class=\"category-card\">
                <span class=\"category-number\">03</span>
                <h3>Dokumen Arsip</h3>
                <p>Dokumen tertulis dari arsip sebagai sumber primer.</p>
                <span class=\"category-link\">Jelajahi →</span>
                </a>
            </div>
        </div>
    </section>

    <section class=\"explore-section\">
        <div class=\"container\">
            <div class=\"section-heading\">
                <h2>Publikasi</h2>
                <p>
                Konten yang disusun dan ditafsirkan kurator atau editor.
                </p>
            </div>

            <div class=\"category-grid\">
                <a href=\"/katalog-koleksi-digital\" class=\"category-card\">
                <span class=\"category-number\">01</span>
                <h3>Koleksi Digital</h3>
                <p>Kumpulan item pilihan kurator dalam satu tema.</p>
                <span class=\"category-link\">Jelajahi →</span>
                </a>

                <a href=\"/katalog-artikel\" class=\"category-card\">
                <span class=\"category-number\">02</span>
                <h3>Artikel</h3>
                <p>Tulisan yang menjelaskan atau menafsirkan konten budaya.</p>
                <span class=\"category-link\">Jelajahi →</span>
                </a>
            </div>
        </div>
    </section>
    ";
        }
        // line 871
        yield "    </div>


    ";
        // line 874
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 874)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 875
            yield "        <aside class=\"sidebar sidebar-second\">";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 875), "html", null, true);
            yield "</aside>
    ";
        }
        // line 877
        yield "</main>

<footer class=\"site-footer\">
  <div class=\"container footer-grid\">

    <!-- Kolom 1: Identitas Surakarta -->
    <div class=\"footer-brand\">
      <img class=\"footer-logo\" src=\"";
        // line 884
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, (($context["base_path"] ?? null) . ($context["directory"] ?? null)), "html", null, true);
        yield "/images/logo-surakarta.png\" alt=\"Lambang Kota Surakarta\">

      <h2>Surakarta</h2>

      <p>
        Solo, Jawa Tengah. Kota di antara 2 keraton,
        tempat batik & wayang.
      </p>
    </div>

    <!-- Kolom 2: Tempat Wisata -->
    <div class=\"footer-column\">
      <h3>Singgah di Surakarta</h3>

      <ul>
        <li>
          <a href=\"https://www.google.com/maps/search/?api=1&query=Keraton+Surakarta\">
            Keraton Surakarta
          </a>
          <a class=\"footer-map-link\" href=\"https://www.google.com/maps/search/?api=1&query=Keraton+Surakarta\">Peta</a>
        </li>
        <li>
          <a href=\"https://www.google.com/maps/search/?api=1&query=Pura+Mangkunegaran\">
            Pura Mangkunegaran
          </a>
          <a class=\"footer-map-link\" href=\"https://www.google.com/maps/search/?api=1&query=Pura+Mangkunegaran\">Peta</a>
        </li>
        <li>
          <a href=\"https://www.google.com/maps/search/?api=1&query=Museum+Radya+Pustaka\">
            Museum Radya Pustaka
          </a>
          <a class=\"footer-map-link\" href=\"https://www.google.com/maps/search/?api=1&query=Museum+Radya+Pustaka\">Peta</a>
        </li>
        <li>
          <a href=\"https://www.google.com/maps/search/?api=1&query=Kampung+Batik+Laweyan\">
            Kampung Batik Laweyan
          </a>
          <a class=\"footer-map-link\" href=\"https://www.google.com/maps/search/?api=1&query=Kampung+Batik+Laweyan\">Peta</a>
        </li>
        <li>
          <a href=\"https://www.google.com/maps/search/?api=1&query=Pasar+Gede+Hardjonagoro\">
            Pasar Gede Hardjonagoro
          </a>
          <a class=\"footer-map-link\" href=\"https://www.google.com/maps/search/?api=1&query=Pasar+Gede+Hardjonagoro\">Peta</a>
        </li>
      </ul>
    </div>

    <!-- Kolom 3: Agenda dan Kesenian -->
    <div class=\"footer-column\">
      <h3>Agenda dan kesenian</h3>

      <ul>
        <li><a href=\"/node/9\">Sekaten dan Grebeg Maulud</a></li>
        <li><a href=\"/node/10\">Kirab Pusaka Malam 1 Suro</a></li>
        <li>
          <a href=\"/node/17\">Wayang Orang Sriwedari Surakarta</a>
        </li>
        <li>
          <a href=\"/node/42\">Keris Pusaka Gaya Surakarta</a>
        </li>
        <li>
          <a href=\"/node/19\">Seni Teater Ketoprak Balekambang</a>
        </li>
      </ul>
    </div>

    <!-- Kolom 4: Referensi -->
    <div class=\"footer-column\">
      <h3>Sumber di luar portal</h3>

      <ul>
        <li>
          <a href=\"https://surakarta.go.id/\" target=\"_blank\" rel=\"noopener noreferrer\">
            Pemerintah Kota Surakarta ↗
          </a>
        </li>
        <li>
          <a href=\"https://id.wikipedia.org/wiki/Kota_Surakarta\" target=\"_blank\" rel=\"noopener noreferrer\">
            Surakarta di Wikipedia ↗
          </a>
        </li>
        <li>
          <a href=\"https://www.indonesia.travel/\" target=\"_blank\" rel=\"noopener noreferrer\">
            Indonesia Travel ↗
          </a>
        </li>
        <li>
          <a href=\"https://www.isi-ska.ac.id/\" target=\"_blank\" rel=\"noopener noreferrer\">
            Institut Seni Indonesia Surakarta ↗
          </a>
        </li>
      </ul>
    </div>

  </div>
</footer>";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["page", "is_front", "directory", "base_path"]);        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "themes/custom/portal_budaya/templates/layout/page.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  1146 => 884,  1137 => 877,  1131 => 875,  1129 => 874,  1124 => 871,  950 => 700,  935 => 688,  920 => 676,  905 => 664,  890 => 652,  875 => 640,  793 => 561,  786 => 556,  784 => 555,  780 => 553,  774 => 551,  764 => 544,  742 => 525,  735 => 520,  733 => 519,  724 => 513,  702 => 494,  695 => 489,  693 => 488,  684 => 482,  662 => 463,  655 => 458,  653 => 457,  644 => 451,  622 => 432,  615 => 427,  613 => 426,  604 => 420,  582 => 401,  575 => 396,  573 => 395,  564 => 389,  542 => 370,  535 => 365,  533 => 364,  524 => 358,  502 => 339,  495 => 334,  493 => 333,  484 => 327,  462 => 308,  455 => 303,  453 => 302,  444 => 296,  422 => 277,  415 => 272,  413 => 271,  404 => 265,  382 => 246,  375 => 241,  373 => 240,  364 => 234,  342 => 215,  335 => 210,  333 => 209,  324 => 203,  302 => 184,  295 => 179,  293 => 178,  284 => 172,  262 => 153,  255 => 148,  253 => 147,  241 => 138,  237 => 136,  235 => 135,  222 => 125,  218 => 123,  216 => 122,  204 => 113,  200 => 111,  198 => 110,  186 => 101,  182 => 99,  180 => 98,  161 => 82,  156 => 79,  154 => 78,  151 => 77,  148 => 76,  143 => 72,  137 => 70,  135 => 69,  130 => 67,  126 => 65,  114 => 56,  97 => 42,  83 => 30,  81 => 29,  68 => 19,  50 => 4,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "themes/custom/portal_budaya/templates/layout/page.html.twig", "/var/www/html/web/themes/custom/portal_budaya/templates/layout/page.html.twig");
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["if" => 29, "set" => 76];
        static $filters = ["escape" => 19, "trim" => 76];
        static $functions = ["path" => 4];
        static $tests = [];

        try {
            $this->sandbox->checkSecurity(
                [0 => "if", 1 => "set"],
                [0 => "escape", 1 => "trim"],
                [0 => "path"],
                [],
                $this->source
            );
        } catch (SecurityError $e) {
            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            } elseif ($e instanceof SecurityNotAllowedTestError && isset($tests[$e->getTestName()])) {
                $e->setTemplateLine($tests[$e->getTestName()]);
            }

            throw $e;
        }

    }
}
