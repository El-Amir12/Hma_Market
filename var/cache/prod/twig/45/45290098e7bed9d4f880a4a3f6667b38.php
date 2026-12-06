<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* admin/category/index.html.twig */
class __TwigTemplate_81550aa881a69985df6e4232f5c25c1c extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 3
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("base.html.twig", 3);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Catégories de produits - HMA Market";
        yield from [];
    }

    // line 7
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 8
        yield from $this->yieldParentBlock("stylesheets", $context, $blocks);
        yield "
<link href=\"https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css\" rel=\"stylesheet\" />
<link href=\"https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css\" rel=\"stylesheet\" />
<style>
/* ============================================
   CARTES CATÉGORIES
   ============================================ */
.category-card {
    transition: transform 0.2s, box-shadow 0.2s;
    border: 1px solid transparent;
    border-radius: 12px;
    overflow: hidden;
}
.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
    border-color: #dee2e6;
}
.category-image-container {
    position: relative;
    height: 160px;
    overflow: hidden;
    border-radius: 8px 8px 0 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}
.category-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}
.category-card:hover .category-image {
    transform: scale(1.05);
}
.category-image-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

/* ============================================
   STATISTIQUES
   ============================================ */
.stat-item {
    transition: transform 0.2s;
}
.stat-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

/* ============================================
   BADGES
   ============================================ */
.category-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    margin-bottom: 0.5rem;
}
.category-badges .badge {
    font-size: 9px;
    padding: 3px 6px;
}

/* ============================================
   SELECT2
   ============================================ */
.select2-container--bootstrap-5 .select2-selection {
    height: 38px !important;
    border-radius: 8px !important;
    background-color: #fff !important;
    border-color: #dee2e6 !important;
}
.select2-container--bootstrap-5 .select2-selection--single {
    height: 38px !important;
    display: flex !important;
    align-items: center !important;
}
.select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
    line-height: 36px !important;
    padding-left: 12px !important;
    color: #212529 !important;
}
.select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
    height: 36px !important;
}
.select2-container--bootstrap-5 .select2-dropdown {
    border-color: #e9ecef !important;
    border-radius: 8px !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
}
.select2-container--bootstrap-5 .select2-results__option--selected {
    background-color: #0463f1 !important;
    color: white !important;
}
.select2-container--bootstrap-5 .select2-results__option--highlighted {
    background-color: #e9ecef !important;
    color: #0463f1 !important;
}

/* ============================================
   BOUTONS ACTIONS
   ============================================ */
.action-buttons-row {
    display: flex;
    gap: 0.25rem;
    margin-top: auto;
    flex-wrap: wrap;
}
.action-buttons-row .btn {
    flex: 1 1 calc(50% - 0.125rem);
    font-size: 0.7rem;
    padding: 0.25rem 0.4rem;
}

/* ============================================
   RESPONSIVE
   ============================================ */
@media (max-width: 992px) {
    .container-fluid {
        padding-left: 0.75rem !important;
        padding-right: 0.75rem !important;
    }
    
    .stat-item .h3 {
        font-size: 1.5rem !important;
    }
}

@media (max-width: 768px) {
    .container-fluid {
        padding-left: 0.5rem !important;
        padding-right: 0.5rem !important;
    }
    
    /* En-tête */
    .page-header {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 0.75rem !important;
        width: 100%;
    }
    
    .page-header .header-actions {
        width: 100%;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .page-header .header-actions .btn,
    .page-header .header-actions .card {
        width: 100%;
    }
    
    h1.h3 {
        font-size: 1.1rem !important;
    }
    
    .breadcrumb {
        font-size: 0.7rem;
    }
    
    /* Statistiques : 2 par ligne */
    .row.g-2.mb-2 > .col-6,
    .row.g-2 > .col-6 {
        flex: 0 0 50%;
        max-width: 50%;
        padding-left: 0.25rem;
        padding-right: 0.25rem;
        margin-bottom: 0.5rem;
    }
    
    .stat-item .h3 {
        font-size: 1.1rem !important;
    }
    .stat-item .text-uppercase {
        font-size: 0.55rem !important;
    }
    .stat-item .fa-2x {
        font-size: 1.3rem !important;
    }
    .stat-item .p-3 {
        padding: 0.5rem !important;
    }
    
    /* Filtres en colonne */
    .row.g-2.g-sm-3 > [class*=\"col-\"] {
        flex: 0 0 100%;
        max-width: 100%;
        margin-bottom: 0.5rem;
    }
    
    /* ✅ 2 CARTES PAR LIGNE SUR MOBILE */
    .row.g-2.g-sm-3 > .col-6 {
        flex: 0 0 50%;
        max-width: 50%;
        padding-left: 0.25rem;
        padding-right: 0.25rem;
    }
    
    .category-card .card-title {
        font-size: 0.8rem;
    }
    .category-card .card-title small {
        font-size: 0.65rem;
    }
    
    .category-image-container {
        height: 120px;
    }
    
    .category-card .card-body {
        padding: 0.5rem !important;
    }
    
    .category-card .btn-sm {
        font-size: 0.6rem;
        padding: 0.15rem 0.3rem;
    }
    
    .category-badges .badge {
        font-size: 7px;
        padding: 2px 4px;
    }
    .category-badges .badge i {
        display: none;
    }
    
    .action-buttons-row {
        gap: 0.15rem;
    }
    .action-buttons-row .btn {
        flex: 1 1 100%;
        font-size: 0.6rem;
        padding: 0.2rem 0.3rem;
    }
    
    .dropdown-menu {
        font-size: 0.85rem;
    }
    
    /* ✅ AMÉLIORER VISIBILITÉ BOUTON SUPPRIMER DANS LE MENU BURGER */
    .dropdown-menu .delete-category-btn {
        color: #dc3545 !important;
        font-weight: 600;
        padding: 0.6rem 1rem;
        border-radius: 0.25rem;
        margin: 0.125rem 0.5rem 0.25rem;
        background-color: #fff5f5;
    }
    .dropdown-menu .delete-category-btn:hover {
        background-color: #dc3545 !important;
        color: white !important;
    }
    .dropdown-menu .delete-category-btn i {
        color: #dc3545;
    }
    .dropdown-menu .delete-category-btn:hover i {
        color: white;
    }
}

@media (max-width: 480px) {
    .container-fluid {
        padding-left: 0.25rem !important;
        padding-right: 0.25rem !important;
    }
    
    .stat-item .h3 {
        font-size: 0.9rem !important;
    }
    .stat-item .text-uppercase {
        font-size: 0.45rem !important;
    }
    .stat-item .fa-2x {
        font-size: 1rem !important;
    }
    .stat-item .p-3 {
        padding: 0.35rem !important;
    }
    
    /* 2 CARTES PAR LIGNE */
    .row.g-2.g-sm-3 > .col-6 {
        flex: 0 0 50%;
        max-width: 50%;
        padding-left: 0.15rem;
        padding-right: 0.15rem;
        margin-bottom: 0.35rem;
    }
    
    .category-image-container {
        height: 90px;
    }
    
    .category-card .card-title {
        font-size: 0.7rem;
        line-height: 1.2;
    }
    .category-card .card-title small {
        font-size: 0.55rem;
    }
    
    .category-card .card-body {
        padding: 0.35rem !important;
    }
    
    .category-card .text-muted.small {
        font-size: 0.5rem !important;
    }
    
    .category-badges .badge {
        font-size: 5px;
        padding: 1px 3px;
        border-radius: 2px;
    }
    
    .action-buttons-row .btn {
        flex: 1 1 100%;
        font-size: 0.5rem;
        padding: 0.15rem 0.2rem;
    }
    
    .category-card .dropdown .btn-sm {
        font-size: 0.55rem;
        padding: 0.1rem 0.2rem;
    }
    
    .pagination .page-link {
        font-size: 0.65rem;
        padding: 0.25rem 0.5rem;
    }
}

/* ============================================
   AMÉLIORATION BOUTON SUPPRIMER (TOUS ÉCRANS)
   ============================================ */
.delete-category-btn {
    color: #dc3545 !important;
    font-weight: 500;
}
.delete-category-btn:hover,
.delete-category-btn:focus {
    background-color: #dc3545 !important;
    color: white !important;
}
.delete-category-btn i {
    color: inherit;
}

/* Désactiver hover sur mobile */
@media (max-width: 768px) {
    .category-card:hover {
        transform: none !important;
    }
    .stat-item:hover {
        transform: none !important;
    }
}
</style>
";
        yield from [];
    }

    // line 373
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 374
        yield "<div class=\"container-fluid px-4\">
    <!-- ============================================
         EN-TÊTE
         ============================================ -->
    <div class=\"page-header d-flex justify-content-between align-items-center mb-4 flex-wrap\">
        <div>
            <h1 class=\"h3 mb-1 text-gray-800 fw-bold\">
                <i class=\"fas fa-tags me-2\"></i>
                <span class=\"d-none d-sm-inline\">Gestion des catégories</span>
                <span class=\"d-inline d-sm-none\">Catégories</span>
            </h1>
            <p class=\"text-muted mb-0 d-none d-sm-block\">Organisez vos produits par catégories et sous-catégories</p>
        </div>

        <div class=\"header-actions d-flex align-items-center gap-3 flex-wrap\">
            <!-- Quota -->
            <div class=\"card bg-light p-2 p-sm-3\">
                <div class=\"d-flex align-items-center\">
                    <div class=\"me-2 me-sm-3\">
                        <span class=\"badge bg-primary p-2\">
                            <i class=\"fas fa-chart-line\"></i>
                        </span>
                    </div>
                    <div>
                        <small class=\"text-muted d-none d-sm-block\">Catégories dans quota</small>
                        <h5 class=\"mb-0 ";
        // line 399
        yield (((($tmp = ($context["quotaReached"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("text-danger") : ("text-success"));
        yield "\" style=\"font-size: 0.9rem;\">
                            ";
        // line 400
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["activeCount"] ?? null), "html", null, true);
        yield " / ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["quota"] ?? null), "html", null, true);
        yield "
                            ";
        // line 401
        if ((($context["quota"] ?? null) == "Illimité")) {
            // line 402
            yield "                                <i class=\"fas fa-infinity text-info ms-1\"></i>
                            ";
        }
        // line 404
        yield "                        </h5>
                    </div>
                </div>
            </div>

            <!-- Bouton Nouvelle -->
            <a href=\"#\" id=\"newCategoryBtn\" class=\"btn btn-primary btn-sm\">
                <i class=\"fas fa-plus-circle me-1\"></i>
                <span class=\"d-none d-sm-inline\">Nouvelle Catégorie</span>
                <span class=\"d-inline d-sm-none\">Nouvelle</span>
            </a>
        </div>
    </div>

    ";
        // line 419
        yield "    ";
        if ((($context["quotaReached"] ?? null) && (($context["plan"] ?? null) != "premium"))) {
            // line 420
            yield "    <div class=\"alert alert-warning alert-dismissible fade show\" role=\"alert\">
        <div class=\"d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2\">
            <div>
                <i class=\"fas fa-exclamation-triangle me-2\"></i>
                <strong>Quota atteint !</strong> Vous avez utilisé vos ";
            // line 424
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["quota"] ?? null), "html", null, true);
            yield " catégories dans le quota.
            </div>
            <a href=\"";
            // line 426
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_subscription_plans");
            yield "\" class=\"btn btn-warning btn-sm w-100 w-sm-auto\">
                <i class=\"fas fa-arrow-up me-1\"></i> Voir les offres
            </a>
        </div>
        <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>
    </div>
    ";
        }
        // line 433
        yield "
    ";
        // line 435
        yield "    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "flashes", ["success"], "method", false, false, false, 435));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 436
            yield "        <div class=\"alert alert-success alert-dismissible fade show\" role=\"alert\">
            <i class=\"fas fa-check-circle me-2\"></i> ";
            // line 437
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "
            <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>
        </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 441
        yield "    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "flashes", ["error"], "method", false, false, false, 441));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 442
            yield "        <div class=\"alert alert-danger alert-dismissible fade show\" role=\"alert\">
            <i class=\"fas fa-exclamation-circle me-2\"></i> ";
            // line 443
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "
            <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>
        </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 447
        yield "
    <!-- ============================================
         STATISTIQUES
         ============================================ -->
    <div class=\"card border-0 shadow-sm mb-4\">
        <div class=\"card-header bg-white py-2 py-sm-3\">
            <h5 class=\"mb-0 small\">
                <i class=\"fas fa-chart-pie me-2 text-primary\"></i>
                <span class=\"d-none d-sm-inline\">Statistiques selon les filtres</span>
            </h5>
        </div>
        <div class=\"card-body p-2 p-sm-3\">
            <div class=\"row g-2 mb-2\">
                <div class=\"col-6 col-md-3\">
                    <div class=\"stat-item p-2 p-sm-3 bg-light rounded h-100\">
                        <div class=\"d-flex justify-content-between align-items-center\">
                            <div>
                                <span class=\"text-primary text-uppercase small fw-bold d-block\">Total</span>
                                <h3 class=\"mb-0\">";
        // line 465
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["totalFiltered"] ?? null), "html", null, true);
        yield "</h3>
                            </div>
                            <i class=\"fas fa-folder fa-2x text-primary opacity-50\"></i>
                        </div>
                    </div>
                </div>
                <div class=\"col-6 col-md-3\">
                    <div class=\"stat-item p-2 p-sm-3 bg-light rounded h-100\">
                        <div class=\"d-flex justify-content-between align-items-center\">
                            <div>
                                <span class=\"text-success text-uppercase small fw-bold d-block\">Actives</span>
                                <h3 class=\"mb-0 text-success\">";
        // line 476
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["activeFiltered"] ?? null), "html", null, true);
        yield "</h3>
                            </div>
                            <i class=\"fas fa-check-circle fa-2x text-success opacity-50\"></i>
                        </div>
                    </div>
                </div>
                <div class=\"col-6 col-md-3\">
                    <div class=\"stat-item p-2 p-sm-3 bg-light rounded h-100\">
                        <div class=\"d-flex justify-content-between align-items-center\">
                            <div>
                                <span class=\"text-danger text-uppercase small fw-bold d-block\">Inactives</span>
                                <h3 class=\"mb-0 text-danger\">";
        // line 487
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["inactiveFiltered"] ?? null), "html", null, true);
        yield "</h3>
                            </div>
                            <i class=\"fas fa-pause-circle fa-2x text-danger opacity-50\"></i>
                        </div>
                    </div>
                </div>
                <div class=\"col-6 col-md-3\">
                    <div class=\"stat-item p-2 p-sm-3 bg-light rounded h-100\">
                        <div class=\"d-flex justify-content-between align-items-center\">
                            <div>
                                <span class=\"text-info text-uppercase small fw-bold d-block\">Principales</span>
                                <h3 class=\"mb-0 text-info\">";
        // line 498
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["mainFiltered"] ?? null), "html", null, true);
        yield "</h3>
                            </div>
                            <i class=\"fas fa-sitemap fa-2x text-info opacity-50\"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class=\"row g-2\">
                <div class=\"col-6 col-md-4\">
                    <div class=\"stat-item p-2 p-sm-3 bg-light rounded h-100\">
                        <div class=\"d-flex justify-content-between align-items-center\">
                            <div>
                                <span class=\"text-warning text-uppercase small fw-bold d-block\">Sous-catég.</span>
                                <h3 class=\"mb-0 text-warning\">";
        // line 512
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["subFiltered"] ?? null), "html", null, true);
        yield "</h3>
                            </div>
                            <i class=\"fas fa-folder-tree fa-2x text-warning opacity-50\"></i>
                        </div>
                    </div>
                </div>
                <div class=\"col-6 col-md-4\">
                    <div class=\"stat-item p-2 p-sm-3 bg-light rounded h-100\">
                        <div class=\"d-flex justify-content-between align-items-center\">
                            <div>
                                <span class=\"text-info text-uppercase small fw-bold d-block\">Abon. actif</span>
                                <h3 class=\"mb-0 text-info\">";
        // line 523
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["subscriptionActiveFiltered"] ?? null), "html", null, true);
        yield "</h3>
                            </div>
                            <i class=\"fas fa-database fa-2x text-info opacity-50\"></i>
                        </div>
                    </div>
                </div>
                <div class=\"col-12 col-md-4\">
                    <div class=\"stat-item p-2 p-sm-3 bg-light rounded h-100\">
                        <div class=\"d-flex justify-content-between align-items-center\">
                            <div>
                                <span class=\"text-secondary text-uppercase small fw-bold d-block\">Abon. inactif</span>
                                <h3 class=\"mb-0 text-secondary\">";
        // line 534
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["subscriptionInactiveFiltered"] ?? null), "html", null, true);
        yield "</h3>
                            </div>
                            <i class=\"fas fa-clock fa-2x text-secondary opacity-50\"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            ";
        // line 542
        if ((($context["companyType"] ?? null) == "pharmacy")) {
            // line 543
            yield "            <div class=\"row g-2 mt-2 pt-2 border-top\">
                <div class=\"col-6\">
                    <div class=\"stat-item p-2 p-sm-3 bg-light rounded h-100\">
                        <div class=\"d-flex justify-content-between align-items-center\">
                            <div>
                                <span class=\"text-success text-uppercase small fw-bold d-block\">Visibles</span>
                                <h3 class=\"mb-0 text-success\">";
            // line 549
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["visibleFiltered"] ?? null), "html", null, true);
            yield "</h3>
                            </div>
                            <i class=\"fas fa-eye fa-2x text-success opacity-50\"></i>
                        </div>
                    </div>
                </div>
                <div class=\"col-6\">
                    <div class=\"stat-item p-2 p-sm-3 bg-light rounded h-100\">
                        <div class=\"d-flex justify-content-between align-items-center\">
                            <div>
                                <span class=\"text-secondary text-uppercase small fw-bold d-block\">Masquées</span>
                                <h3 class=\"mb-0 text-secondary\">";
            // line 560
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["hiddenFiltered"] ?? null), "html", null, true);
            yield "</h3>
                            </div>
                            <i class=\"fas fa-eye-slash fa-2x text-secondary opacity-50\"></i>
                        </div>
                    </div>
                </div>
            </div>
            ";
        }
        // line 568
        yield "        </div>
    </div>

    <!-- ============================================
         FILTRES
         ============================================ -->
    <div class=\"card border-0 shadow-sm mb-4\">
        <div class=\"card-header bg-white py-2 py-sm-3 d-flex justify-content-between align-items-center flex-wrap gap-2\">
            <h5 class=\"mb-0 small\">
                <i class=\"fas fa-filter me-2 text-primary\"></i>
                <span class=\"d-none d-sm-inline\">Filtres</span>
            </h5>
            ";
        // line 581
        yield "            <div class=\"d-flex gap-1 gap-sm-2 flex-wrap\">
                <a href=\"";
        // line 582
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_index");
        yield "\" class=\"btn btn-outline-secondary btn-sm\">
                    <i class=\"fas fa-undo me-1\"></i>
                    <span class=\"d-none d-sm-inline\">Effacer</span>
                </a>
                <button type=\"submit\" form=\"filter-form\" class=\"btn btn-primary btn-sm\">
                    <i class=\"fas fa-search me-1\"></i>
                    <span class=\"d-none d-sm-inline\">Filtrer</span>
                </button>
            </div>
        </div>
        <div class=\"card-body bg-white p-2 p-sm-3\">
            <form method=\"get\" id=\"filter-form\">
                ";
        // line 595
        yield "                ";
        if ((($context["companyType"] ?? null) == "restaurant")) {
            // line 596
            yield "                <div class=\"row g-2 g-sm-3\">
                    <div class=\"col-12 col-sm-6 col-lg-3\">
                        <label for=\"search_restaurant\" class=\"form-label fw-semibold small mb-1\">
                            <i class=\"fas fa-search text-primary me-1\"></i>Rechercher
                        </label>
                        <input type=\"text\" name=\"search\" id=\"search_restaurant\" value=\"";
            // line 601
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["search"] ?? null), "html", null, true);
            yield "\" 
                            class=\"form-control form-control-sm\" placeholder=\"Nom, description...\">
                    </div>
                    <div class=\"col-6 col-sm-6 col-lg-3\">
                        <label for=\"status_restaurant\" class=\"form-label fw-semibold small mb-1\">
                            <i class=\"fas fa-toggle-on text-success me-1\"></i>Statut
                        </label>
                        <select name=\"status\" id=\"status_restaurant\" class=\"form-select form-select-sm\">
                            <option value=\"all\" ";
            // line 609
            yield (((($context["status"] ?? null) == "all")) ? ("selected") : (""));
            yield ">Tous</option>
                            <option value=\"active\" ";
            // line 610
            yield (((($context["status"] ?? null) == "active")) ? ("selected") : (""));
            yield ">Actives</option>
                            <option value=\"inactive\" ";
            // line 611
            yield (((($context["status"] ?? null) == "inactive")) ? ("selected") : (""));
            yield ">Inactives</option>
                        </select>
                    </div>
                    <div class=\"col-6 col-sm-6 col-lg-3\">
                        <label for=\"type_restaurant\" class=\"form-label fw-semibold small mb-1\">
                            <i class=\"fas fa-sitemap text-info me-1\"></i>Type
                        </label>
                        <select name=\"type\" id=\"type_restaurant\" class=\"form-select form-select-sm\">
                            <option value=\"all\" ";
            // line 619
            yield (((($context["type"] ?? null) == "all")) ? ("selected") : (""));
            yield ">Toutes</option>
                            <option value=\"main\" ";
            // line 620
            yield (((($context["type"] ?? null) == "main")) ? ("selected") : (""));
            yield ">Principales</option>
                            <option value=\"sub\" ";
            // line 621
            yield (((($context["type"] ?? null) == "sub")) ? ("selected") : (""));
            yield ">Sous-catégories</option>
                        </select>
                    </div>
                    <div class=\"col-6 col-sm-6 col-lg-3\">
                        <label for=\"sub_status_restaurant\" class=\"form-label fw-semibold small mb-1\">
                            <i class=\"fas fa-credit-card text-warning me-1\"></i>Abonnement
                        </label>
                        <select name=\"sub_status\" id=\"sub_status_restaurant\" class=\"form-select form-select-sm\">
                            <option value=\"all\" ";
            // line 629
            yield (((($context["subStatus"] ?? null) == "all")) ? ("selected") : (""));
            yield ">Tous</option>
                            <option value=\"active\" ";
            // line 630
            yield (((($context["subStatus"] ?? null) == "active")) ? ("selected") : (""));
            yield ">Actif</option>
                            <option value=\"inactive\" ";
            // line 631
            yield (((($context["subStatus"] ?? null) == "inactive")) ? ("selected") : (""));
            yield ">Inactif</option>
                        </select>
                    </div>
                </div>

                ";
            // line 637
            yield "                ";
        } elseif ((($context["companyType"] ?? null) == "pharmacy")) {
            // line 638
            yield "                <div class=\"row g-2 g-sm-3\">
                    <div class=\"col-12 col-sm-6 col-lg-4\">
                        <label for=\"search_pharmacy\" class=\"form-label fw-semibold small mb-1\">
                            <i class=\"fas fa-search text-primary me-1\"></i>Rechercher
                        </label>
                        <input type=\"text\" name=\"search\" id=\"search_pharmacy\" value=\"";
            // line 643
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["search"] ?? null), "html", null, true);
            yield "\" 
                            class=\"form-control form-control-sm\" placeholder=\"Nom, description...\">
                    </div>
                    <div class=\"col-6 col-sm-6 col-lg-4\">
                        <label for=\"status_pharmacy\" class=\"form-label fw-semibold small mb-1\">
                            <i class=\"fas fa-toggle-on text-success me-1\"></i>Statut
                        </label>
                        <select name=\"status\" id=\"status_pharmacy\" class=\"form-select form-select-sm\">
                            <option value=\"all\" ";
            // line 651
            yield (((($context["status"] ?? null) == "all")) ? ("selected") : (""));
            yield ">Tous</option>
                            <option value=\"active\" ";
            // line 652
            yield (((($context["status"] ?? null) == "active")) ? ("selected") : (""));
            yield ">Actives</option>
                            <option value=\"inactive\" ";
            // line 653
            yield (((($context["status"] ?? null) == "inactive")) ? ("selected") : (""));
            yield ">Inactives</option>
                        </select>
                    </div>
                    <div class=\"col-6 col-sm-6 col-lg-4\">
                        <label for=\"type_pharmacy\" class=\"form-label fw-semibold small mb-1\">
                            <i class=\"fas fa-sitemap text-info me-1\"></i>Type
                        </label>
                        <select name=\"type\" id=\"type_pharmacy\" class=\"form-select form-select-sm\">
                            <option value=\"all\" ";
            // line 661
            yield (((($context["type"] ?? null) == "all")) ? ("selected") : (""));
            yield ">Toutes</option>
                            <option value=\"main\" ";
            // line 662
            yield (((($context["type"] ?? null) == "main")) ? ("selected") : (""));
            yield ">Principales</option>
                            <option value=\"sub\" ";
            // line 663
            yield (((($context["type"] ?? null) == "sub")) ? ("selected") : (""));
            yield ">Sous-catégories</option>
                        </select>
                    </div>
                    <div class=\"col-6 col-sm-6 col-lg-4\">
                        <label for=\"sub_status_pharmacy\" class=\"form-label fw-semibold small mb-1\">
                            <i class=\"fas fa-credit-card text-warning me-1\"></i>Abonnement
                        </label>
                        <select name=\"sub_status\" id=\"sub_status_pharmacy\" class=\"form-select form-select-sm\">
                            <option value=\"all\" ";
            // line 671
            yield (((($context["subStatus"] ?? null) == "all")) ? ("selected") : (""));
            yield ">Tous</option>
                            <option value=\"active\" ";
            // line 672
            yield (((($context["subStatus"] ?? null) == "active")) ? ("selected") : (""));
            yield ">Actif</option>
                            <option value=\"inactive\" ";
            // line 673
            yield (((($context["subStatus"] ?? null) == "inactive")) ? ("selected") : (""));
            yield ">Inactif</option>
                        </select>
                    </div>
                    <div class=\"col-6 col-sm-6 col-lg-4\">
                        <label for=\"visibility\" class=\"form-label fw-semibold small mb-1\">
                            <i class=\"fas fa-eye text-info me-1\"></i>Visibilité
                        </label>
                        <select name=\"visibility\" id=\"visibility\" class=\"form-select form-select-sm\">
                            <option value=\"all\" ";
            // line 681
            yield (((($context["visibility"] ?? null) == "all")) ? ("selected") : (""));
            yield ">Toutes</option>
                            <option value=\"visible\" ";
            // line 682
            yield (((($context["visibility"] ?? null) == "visible")) ? ("selected") : (""));
            yield ">Visibles</option>
                            <option value=\"hidden\" ";
            // line 683
            yield (((($context["visibility"] ?? null) == "hidden")) ? ("selected") : (""));
            yield ">Masquées</option>
                        </select>
                    </div>
                    <div class=\"col-12 col-sm-6 col-lg-4\">
                        <label for=\"promotion_pharmacy\" class=\"form-label fw-semibold small mb-1\">
                            <i class=\"fas fa-tags text-danger me-1\"></i>Promotion
                        </label>
                        <select name=\"promotion\" id=\"promotion_pharmacy\" class=\"form-select form-select-sm\">
                            <option value=\"0\">🎯 Toutes les promotions</option>
                            ";
            // line 692
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["promotions"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["promotion"]) {
                // line 693
                yield "                                <option value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["promotion"], "id", [], "any", false, false, false, 693), "html", null, true);
                yield "\" ";
                yield (((($context["selectedPromotion"] ?? null) == CoreExtension::getAttribute($this->env, $this->source, $context["promotion"], "id", [], "any", false, false, false, 693))) ? ("selected") : (""));
                yield ">
                                    ";
                // line 694
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["promotion"], "name", [], "any", false, false, false, 694), "html", null, true);
                yield "
                                    ";
                // line 695
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["promotion"], "discountPercentage", [], "any", false, false, false, 695)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 696
                    yield "                                        (-";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["promotion"], "discountPercentage", [], "any", false, false, false, 696), "html", null, true);
                    yield "%)
                                    ";
                } elseif ((($tmp = CoreExtension::getAttribute($this->env, $this->source,                 // line 697
$context["promotion"], "discountAmount", [], "any", false, false, false, 697)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 698
                    yield "                                        (-";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["promotion"], "discountAmount", [], "any", false, false, false, 698), 0, ",", " "), "html", null, true);
                    yield " FCFA)
                                    ";
                }
                // line 700
                yield "                                </option>
                            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['promotion'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 702
            yield "                        </select>
                    </div>
                </div>

                ";
            // line 707
            yield "                ";
        } else {
            // line 708
            yield "                <div class=\"row g-2 g-sm-3\">
                    <div class=\"col-12 col-sm-6 col-lg-3\">
                        <label for=\"search_other\" class=\"form-label fw-semibold small mb-1\">
                            <i class=\"fas fa-search text-primary me-1\"></i>Rechercher
                        </label>
                        <input type=\"text\" name=\"search\" id=\"search_other\" value=\"";
            // line 713
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["search"] ?? null), "html", null, true);
            yield "\" 
                            class=\"form-control form-control-sm\" placeholder=\"Nom, description...\">
                    </div>
                    <div class=\"col-6 col-sm-6 col-lg-2\">
                        <label for=\"status_other\" class=\"form-label fw-semibold small mb-1\">
                            <i class=\"fas fa-toggle-on text-success me-1\"></i>Statut
                        </label>
                        <select name=\"status\" id=\"status_other\" class=\"form-select form-select-sm\">
                            <option value=\"all\" ";
            // line 721
            yield (((($context["status"] ?? null) == "all")) ? ("selected") : (""));
            yield ">Tous</option>
                            <option value=\"active\" ";
            // line 722
            yield (((($context["status"] ?? null) == "active")) ? ("selected") : (""));
            yield ">Actives</option>
                            <option value=\"inactive\" ";
            // line 723
            yield (((($context["status"] ?? null) == "inactive")) ? ("selected") : (""));
            yield ">Inactives</option>
                        </select>
                    </div>
                    <div class=\"col-6 col-sm-6 col-lg-2\">
                        <label for=\"type_other\" class=\"form-label fw-semibold small mb-1\">
                            <i class=\"fas fa-sitemap text-info me-1\"></i>Type
                        </label>
                        <select name=\"type\" id=\"type_other\" class=\"form-select form-select-sm\">
                            <option value=\"all\" ";
            // line 731
            yield (((($context["type"] ?? null) == "all")) ? ("selected") : (""));
            yield ">Toutes</option>
                            <option value=\"main\" ";
            // line 732
            yield (((($context["type"] ?? null) == "main")) ? ("selected") : (""));
            yield ">Principales</option>
                            <option value=\"sub\" ";
            // line 733
            yield (((($context["type"] ?? null) == "sub")) ? ("selected") : (""));
            yield ">Sous-catégories</option>
                        </select>
                    </div>
                    <div class=\"col-6 col-sm-6 col-lg-2\">
                        <label for=\"sub_status_other\" class=\"form-label fw-semibold small mb-1\">
                            <i class=\"fas fa-credit-card text-warning me-1\"></i>Abonnement
                        </label>
                        <select name=\"sub_status\" id=\"sub_status_other\" class=\"form-select form-select-sm\">
                            <option value=\"all\" ";
            // line 741
            yield (((($context["subStatus"] ?? null) == "all")) ? ("selected") : (""));
            yield ">Tous</option>
                            <option value=\"active\" ";
            // line 742
            yield (((($context["subStatus"] ?? null) == "active")) ? ("selected") : (""));
            yield ">Actif</option>
                            <option value=\"inactive\" ";
            // line 743
            yield (((($context["subStatus"] ?? null) == "inactive")) ? ("selected") : (""));
            yield ">Inactif</option>
                        </select>
                    </div>
                    <div class=\"col-12 col-sm-6 col-lg-3\">
                        <label for=\"promotion_other\" class=\"form-label fw-semibold small mb-1\">
                            <i class=\"fas fa-tags text-danger me-1\"></i>Promotion
                        </label>
                        <select name=\"promotion\" id=\"promotion_other\" class=\"form-select form-select-sm\">
                            <option value=\"0\">🎯 Toutes les promotions</option>
                            ";
            // line 752
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["promotions"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["promotion"]) {
                // line 753
                yield "                                <option value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["promotion"], "id", [], "any", false, false, false, 753), "html", null, true);
                yield "\" ";
                yield (((($context["selectedPromotion"] ?? null) == CoreExtension::getAttribute($this->env, $this->source, $context["promotion"], "id", [], "any", false, false, false, 753))) ? ("selected") : (""));
                yield ">
                                    ";
                // line 754
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["promotion"], "name", [], "any", false, false, false, 754), "html", null, true);
                yield "
                                    ";
                // line 755
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["promotion"], "discountPercentage", [], "any", false, false, false, 755)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 756
                    yield "                                        (-";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["promotion"], "discountPercentage", [], "any", false, false, false, 756), "html", null, true);
                    yield "%)
                                    ";
                } elseif ((($tmp = CoreExtension::getAttribute($this->env, $this->source,                 // line 757
$context["promotion"], "discountAmount", [], "any", false, false, false, 757)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 758
                    yield "                                        (-";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["promotion"], "discountAmount", [], "any", false, false, false, 758), 0, ",", " "), "html", null, true);
                    yield " FCFA)
                                    ";
                }
                // line 760
                yield "                                </option>
                            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['promotion'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 762
            yield "                        </select>
                    </div>
                </div>
                ";
        }
        // line 766
        yield "            </form>
        </div>
    </div>

    ";
        // line 771
        yield "    ";
        if (((($context["subStatus"] ?? null) == "inactive") && (($context["subscriptionInactiveFiltered"] ?? null) > 0))) {
            // line 772
            yield "        <div class=\"alert alert-info mb-4 small\">
            <i class=\"fas fa-info-circle me-2\"></i>
            <strong>";
            // line 774
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["subscriptionInactiveFiltered"] ?? null), "html", null, true);
            yield " catégorie(s)</strong> désactivées par abonnement.
        </div>
    ";
        }
        // line 777
        yield "
    ";
        // line 778
        if (((($context["companyType"] ?? null) == "pharmacy") && (($context["visibility"] ?? null) != "all"))) {
            // line 779
            yield "        <div class=\"alert alert-info mb-4 small\">
            <i class=\"fas fa-info-circle me-2\"></i>
            ";
            // line 781
            if ((($context["visibility"] ?? null) == "visible")) {
                // line 782
                yield "                Affichage des catégories <strong>visibles</strong> sur le marketplace.
            ";
            } else {
                // line 784
                yield "                Affichage des catégories <strong>masquées</strong> sur le marketplace.
            ";
            }
            // line 786
            yield "        </div>
    ";
        }
        // line 788
        yield "
    <!-- ============================================
         GRILLE CATÉGORIES
         ============================================ -->
    <div class=\"row g-2 g-sm-3\">
        ";
        // line 793
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["categories"] ?? null));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
            // line 794
            yield "        <div class=\"col-6 col-md-4 col-lg-3 col-xl-3\">
            <div class=\"card category-card h-100 shadow-sm ";
            // line 795
            yield (((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["category"], "subscriptionActive", [], "any", false, false, false, 795)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("border-warning") : (""));
            yield "\">
                <!-- Image -->
                <div class=\"category-image-container\">
                    ";
            // line 798
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["category"], "image", [], "any", false, false, false, 798)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 799
                yield "                        <img src=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/categories/" . CoreExtension::getAttribute($this->env, $this->source, $context["category"], "image", [], "any", false, false, false, 799))), "html", null, true);
                yield "\" 
                            alt=\"";
                // line 800
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 800), "html", null, true);
                yield "\"
                            class=\"category-image\">
                    ";
            } else {
                // line 803
                yield "                        <div class=\"category-image-placeholder\">
                            <i class=\"fas fa-tags fa-3x text-muted\"></i>
                        </div>
                    ";
            }
            // line 807
            yield "                </div>

                <!-- Contenu -->
                <div class=\"card-body d-flex flex-column p-2 p-sm-3\">
                    <!-- Titre + Menu burger -->
                    <div class=\"d-flex justify-content-between align-items-start mb-1\">
                        <h5 class=\"card-title text-truncate mb-0 small\" title=\"";
            // line 813
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 813), "html", null, true);
            yield "\">
                            ";
            // line 814
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Twig\Extra\String\StringExtension']->createUnicodeString(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 814)), "truncate", [18], "method", false, false, false, 814), "html", null, true);
            yield "
                            ";
            // line 815
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["category"], "parent", [], "any", false, false, false, 815)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 816
                yield "                                <br><small class=\"text-muted\">
                                    <i class=\"fas fa-level-up-alt me-1\"></i>";
                // line 817
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Twig\Extra\String\StringExtension']->createUnicodeString(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["category"], "parent", [], "any", false, false, false, 817), "name", [], "any", false, false, false, 817)), "truncate", [12], "method", false, false, false, 817), "html", null, true);
                yield "
                                </small>
                            ";
            }
            // line 820
            yield "                        </h5>
                        <div class=\"dropdown ms-1 flex-shrink-0\">
                            <button class=\"btn btn-sm btn-light p-1\" type=\"button\" data-bs-toggle=\"dropdown\">
                                <i class=\"fas fa-bars\"></i>
                            </button>
                            <ul class=\"dropdown-menu dropdown-menu-end\">
                                <li>
                                    <a class=\"dropdown-item\" href=\"";
            // line 827
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["category"], "id", [], "any", false, false, false, 827)]), "html", null, true);
            yield "\">
                                        <i class=\"fas fa-eye me-2\"></i> Voir
                                    </a>
                                </li>
                                <li>
                                    <a class=\"dropdown-item\" href=\"";
            // line 832
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["category"], "id", [], "any", false, false, false, 832)]), "html", null, true);
            yield "\">
                                        <i class=\"fas fa-edit me-2\"></i> Modifier
                                    </a>
                                </li>
                                <li>
                                    ";
            // line 837
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["category"], "subscriptionActive", [], "any", false, false, false, 837)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 838
                yield "                                        <button type=\"button\" 
                                                class=\"dropdown-item toggle-category-btn\"
                                                data-category-id=\"";
                // line 840
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "id", [], "any", false, false, false, 840), "html", null, true);
                yield "\"
                                                data-category-name=\"";
                // line 841
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 841), "html", null, true);
                yield "\"
                                                data-current-status=\"";
                // line 842
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["category"], "isActive", [], "any", false, false, false, 842)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("active") : ("inactive"));
                yield "\"
                                                data-token=\"";
                // line 843
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("toggle-status" . CoreExtension::getAttribute($this->env, $this->source, $context["category"], "id", [], "any", false, false, false, 843))), "html", null, true);
                yield "\">
                                            <i class=\"fas ";
                // line 844
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["category"], "isActive", [], "any", false, false, false, 844)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("fa-toggle-on") : ("fa-toggle-off"));
                yield " me-2\"></i>
                                            ";
                // line 845
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["category"], "isActive", [], "any", false, false, false, 845)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("Désactiver") : ("Activer"));
                yield "
                                        </button>
                                    ";
            } else {
                // line 848
                yield "                                        <span class=\"dropdown-item text-muted disabled\">
                                            <i class=\"fas fa-ban me-2\"></i> Non disponible
                                        </span>
                                    ";
            }
            // line 852
            yield "                                </li>
                                <li><hr class=\"dropdown-divider\"></li>
                                <li>
                                    ";
            // line 855
            if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 856
                yield "                                        ";
                // line 857
                yield "                                        <button type=\"button\" 
                                                class=\"dropdown-item delete-category-btn\"
                                                data-category-id=\"";
                // line 859
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "id", [], "any", false, false, false, 859), "html", null, true);
                yield "\"
                                                data-category-name=\"";
                // line 860
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 860), "html", null, true);
                yield "\"
                                                data-has-products=\"";
                // line 861
                yield (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["category"], "products", [], "any", false, false, false, 861)) > 0)) ? ("true") : ("false"));
                yield "\"
                                                data-has-children=\"";
                // line 862
                yield (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["category"], "children", [], "any", false, false, false, 862)) > 0)) ? ("true") : ("false"));
                yield "\"
                                                data-token=\"";
                // line 863
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete" . CoreExtension::getAttribute($this->env, $this->source, $context["category"], "id", [], "any", false, false, false, 863))), "html", null, true);
                yield "\">
                                            <i class=\"fas fa-trash me-2\"></i> <strong>Supprimer</strong>
                                        </button>
                                    ";
            }
            // line 867
            yield "                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Description -->
                    <p class=\"text-muted small mb-2 d-none d-sm-block\">
                        ";
            // line 874
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Twig\Extra\String\StringExtension']->createUnicodeString(((CoreExtension::getAttribute($this->env, $this->source, $context["category"], "description", [], "any", true, true, false, 874)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "description", [], "any", false, false, false, 874), "Aucune description")) : ("Aucune description"))), "truncate", [60, "..."], "method", false, false, false, 874), "html", null, true);
            yield "
                    </p>
                    <p class=\"text-muted small mb-2 d-block d-sm-none\">
                        ";
            // line 877
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Twig\Extra\String\StringExtension']->createUnicodeString(((CoreExtension::getAttribute($this->env, $this->source, $context["category"], "description", [], "any", true, true, false, 877)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "description", [], "any", false, false, false, 877), "Aucune description")) : ("Aucune description"))), "truncate", [35, "..."], "method", false, false, false, 877), "html", null, true);
            yield "
                    </p>

                    <!-- Badges -->
                    <div class=\"category-badges\">
                        ";
            // line 882
            if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["category"], "subscriptionActive", [], "any", false, false, false, 882)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 883
                yield "                            <span class=\"badge bg-warning text-dark\">
                                <i class=\"fas fa-clock fa-xs me-1 d-none d-sm-inline\"></i> En attente
                            </span>
                        ";
            } elseif ((($tmp = CoreExtension::getAttribute($this->env, $this->source,             // line 886
$context["category"], "isActive", [], "any", false, false, false, 886)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 887
                yield "                            <span class=\"badge bg-success\">
                                <i class=\"fas fa-check-circle fa-xs me-1 d-none d-sm-inline\"></i> Active
                            </span>
                        ";
            } else {
                // line 891
                yield "                            <span class=\"badge bg-danger\">
                                <i class=\"fas fa-pause-circle fa-xs me-1 d-none d-sm-inline\"></i> Désactivée
                            </span>
                        ";
            }
            // line 895
            yield "                        ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["category"], "subscriptionActive", [], "any", false, false, false, 895)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 896
                yield "                            <span class=\"badge bg-info d-none d-sm-inline\">
                                <i class=\"fas fa-database fa-xs me-1\"></i> Quota
                            </span>
                        ";
            }
            // line 900
            yield "                        ";
            if ((($context["companyType"] ?? null) == "pharmacy")) {
                // line 901
                yield "                            ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["category"], "companyPublic", [], "any", false, false, false, 901)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 902
                    yield "                                <span class=\"badge bg-primary d-none d-sm-inline\">
                                    <i class=\"fas fa-eye fa-xs me-1\"></i> Visible
                                </span>
                            ";
                } else {
                    // line 906
                    yield "                                <span class=\"badge bg-secondary d-none d-sm-inline\">
                                    <i class=\"fas fa-eye-slash fa-xs me-1\"></i> Masquée
                                </span>
                            ";
                }
                // line 910
                yield "                        ";
            }
            // line 911
            yield "                    </div>

                    <!-- Compteurs -->
                    <div class=\"row g-0 mb-2\">
                        <div class=\"col-6\">
                            <small class=\"text-muted d-block\">Produits</small>
                            <span class=\"fw-bold text-primary small\">
                                <i class=\"fas fa-box me-1\"></i>";
            // line 918
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["category"], "products", [], "any", false, false, false, 918)), "html", null, true);
            yield "
                            </span>
                        </div>
                        <div class=\"col-6 text-end\">
                            <small class=\"text-muted d-block\">Sous-cat.</small>
                            <span class=\"fw-bold text-info small\">
                                <i class=\"fas fa-sitemap me-1\"></i>";
            // line 924
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["category"], "children", [], "any", false, false, false, 924)), "html", null, true);
            yield "
                            </span>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class=\"action-buttons-row\">
                        <a href=\"";
            // line 931
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_products", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["category"], "id", [], "any", false, false, false, 931)]), "html", null, true);
            yield "\" 
                           class=\"btn btn-sm btn-outline-info\" title=\"Produits\">
                            <i class=\"fas fa-list\"></i>
                            <span class=\"d-none d-sm-inline\">Produits</span>
                        </a>
                        ";
            // line 936
            if ((($context["companyType"] ?? null) != "restaurant")) {
                // line 937
                yield "                        <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_promotions", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["category"], "id", [], "any", false, false, false, 937)]), "html", null, true);
                yield "\" 
                           class=\"btn btn-sm btn-outline-warning\" title=\"Promotions\">
                            <i class=\"fas fa-percent\"></i>
                            <span class=\"d-none d-sm-inline\">Promos</span>
                        </a>
                        ";
            }
            // line 943
            yield "                    </div>
                </div>
            </div>
        </div>
        ";
            $context['_iterated'] = true;
        }
        // line 947
        if (!$context['_iterated']) {
            // line 948
            yield "        <div class=\"col-12\">
            <div class=\"card shadow\">
                <div class=\"card-body text-center py-5\">
                    <i class=\"fas fa-tags fa-4x text-muted mb-3\"></i>
                    <h4 class=\"text-muted\">Aucune catégorie trouvée</h4>
                    <a href=\"";
            // line 953
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_index");
            yield "\" class=\"btn btn-outline-primary mt-3\">
                        <i class=\"fas fa-undo me-1\"></i> Réinitialiser les filtres
                    </a>
                </div>
            </div>
        </div>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['category'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 960
        yield "    </div>

    <!-- Pagination -->
    ";
        // line 963
        if ((($context["totalPages"] ?? null) > 1)) {
            // line 964
            yield "    <nav aria-label=\"Pagination\" class=\"mt-4\">
        <ul class=\"pagination justify-content-center flex-wrap\">
            ";
            // line 966
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(range(1, ($context["totalPages"] ?? null)));
            foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                // line 967
                yield "                <li class=\"page-item ";
                yield ((($context["i"] == ($context["currentPage"] ?? null))) ? ("active") : (""));
                yield "\">
                    <a class=\"page-link\" href=\"";
                // line 968
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_index", Twig\Extension\CoreExtension::merge(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "request", [], "any", false, false, false, 968), "query", [], "any", false, false, false, 968), "all", [], "any", false, false, false, 968), ["page" => $context["i"]])), "html", null, true);
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["i"], "html", null, true);
                yield "</a>
                </li>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['i'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 971
            yield "        </ul>
    </nav>
    ";
        }
        // line 974
        yield "</div>

";
        // line 977
        yield "
";
        // line 979
        yield "<div class=\"modal fade\" id=\"quotaReachedModal\" tabindex=\"-1\" aria-hidden=\"true\">
    <div class=\"modal-dialog modal-dialog-centered\">
        <div class=\"modal-content\">
            <div class=\"modal-header bg-warning text-dark\">
                <h5 class=\"modal-title\">
                    <i class=\"fas fa-exclamation-triangle me-2\"></i> Quota atteint
                </h5>
                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"modal\"></button>
            </div>
            <div class=\"modal-body text-center py-4\">
                <i class=\"fas fa-ban fa-4x text-warning mb-3\"></i>
                <h5>Vous avez atteint votre limite de ";
        // line 990
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["quota"] ?? null), "html", null, true);
        yield " catégories dans le quota.</h5>
                <p class=\"text-muted\">Pour ajouter de nouvelles catégories, passez à un plan supérieur.</p>
            </div>
            <div class=\"modal-footer justify-content-center flex-wrap\">
                <a href=\"";
        // line 994
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_subscription_plans");
        yield "\" class=\"btn btn-warning btn-lg px-4 w-100 w-sm-auto\">
                    <i class=\"fas fa-arrow-up me-2\"></i> Voir les offres
                </a>
                <button type=\"button\" class=\"btn btn-outline-secondary w-100 w-sm-auto\" data-bs-dismiss=\"modal\">
                    Annuler
                </button>
            </div>
        </div>
    </div>
</div>

";
        // line 1006
        yield "<div class=\"modal fade\" id=\"toggleCategoryModal\" tabindex=\"-1\" aria-hidden=\"true\">
    <div class=\"modal-dialog modal-dialog-centered\">
        <div class=\"modal-content\">
            <div class=\"modal-header\">
                <h5 class=\"modal-title\" id=\"toggleModalTitle\">Confirmation</h5>
                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"modal\"></button>
            </div>
            <div class=\"modal-body text-center py-4\">
                <i class=\"fas fa-question-circle fa-4x text-primary mb-3\"></i>
                <p id=\"toggleModalMessage\">...</p>
            </div>
            <div class=\"modal-footer justify-content-center flex-wrap\">
                <form id=\"toggleCategoryForm\" method=\"post\" style=\"display: inline;\">
                    <input type=\"hidden\" name=\"_token\" id=\"toggleCategoryToken\" value=\"\">
                    <button type=\"submit\" class=\"btn btn-primary px-4 w-100 w-sm-auto\">
                        <i class=\"fas fa-check me-2\"></i> Confirmer
                    </button>
                </form>
                <button type=\"button\" class=\"btn btn-outline-secondary w-100 w-sm-auto\" data-bs-dismiss=\"modal\">
                    Annuler
                </button>
            </div>
        </div>
    </div>
</div>

";
        // line 1033
        yield "<div class=\"modal fade\" id=\"deleteCategoryModal\" tabindex=\"-1\" aria-hidden=\"true\">
    <div class=\"modal-dialog modal-dialog-centered\">
        <div class=\"modal-content\">
            <div class=\"modal-header bg-danger text-white\">
                <h5 class=\"modal-title\">
                    <i class=\"fas fa-exclamation-triangle me-2\"></i> Confirmation de suppression
                </h5>
                <button type=\"button\" class=\"btn-close btn-close-white\" data-bs-dismiss=\"modal\" aria-label=\"Close\"></button>
            </div>
            <div class=\"modal-body\">
                <div id=\"deleteCategoryModalContent\"></div>
            </div>
            <div class=\"modal-footer flex-wrap gap-2\">
                <button type=\"button\" class=\"btn btn-secondary flex-grow-1 flex-md-grow-0\" data-bs-dismiss=\"modal\">Annuler</button>
                <form id=\"deleteCategoryForm\" method=\"post\" action=\"\">
                    <input type=\"hidden\" name=\"_token\" id=\"deleteCategoryToken\" value=\"\">
                    <button type=\"submit\" class=\"btn btn-danger flex-grow-1 flex-md-grow-0\" id=\"deleteCategoryConfirmBtn\">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>
";
        yield from [];
    }

    // line 1057
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1058
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
<script src=\"https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js\"></script>
<script src=\"https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/i18n/fr.js\"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ========== Select2 ==========
    ['promotion_pharmacy', 'promotion_other'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            \$(el).select2({
                theme: 'bootstrap-5',
                language: 'fr',
                placeholder: '🎯 Sélectionnez une promotion',
                allowClear: true,
                width: '100%',
                dropdownParent: \$(el).parent()
            });
        }
    });

    // ========== Bouton Nouvelle Catégorie ==========
    const newCategoryBtn = document.getElementById('newCategoryBtn');
    if (newCategoryBtn) {
        newCategoryBtn.addEventListener('click', function(e) {
            e.preventDefault();
            ";
        // line 1083
        if ((($tmp = ($context["quotaReached"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 1084
            yield "                new bootstrap.Modal(document.getElementById('quotaReachedModal')).show();
            ";
        } else {
            // line 1086
            yield "                window.location.href = \"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_new");
            yield "\";
            ";
        }
        // line 1088
        yield "        });
    }

    // ========== Modale toggle ==========
    const toggleModal = new bootstrap.Modal(document.getElementById('toggleCategoryModal'));
    const toggleForm = document.getElementById('toggleCategoryForm');
    const toggleToken = document.getElementById('toggleCategoryToken');
    const toggleMessage = document.getElementById('toggleModalMessage');

    document.querySelectorAll('.toggle-category-btn').forEach(button => {
        button.addEventListener('click', function() {
            const categoryId = this.dataset.categoryId;
            const categoryName = this.dataset.categoryName;
            const currentStatus = this.dataset.currentStatus;
            const action = currentStatus === 'active' ? 'désactiver' : 'activer';
            
            toggleMessage.innerText = `Êtes-vous sûr de vouloir \${action} la catégorie \"\${categoryName}\" ?`;
            toggleForm.action = `/admin/category/\${categoryId}/toggle-status`;
            toggleToken.value = this.dataset.token;
            toggleModal.show();
        });
    });

    // ========== Modale suppression ==========
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteCategoryModal'));
    const deleteForm = document.getElementById('deleteCategoryForm');
    const deleteToken = document.getElementById('deleteCategoryToken');
    const deleteConfirmBtn = document.getElementById('deleteCategoryConfirmBtn');
    const deleteModalContent = document.getElementById('deleteCategoryModalContent');

    document.querySelectorAll('.delete-category-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.categoryId;
            const name = this.dataset.categoryName;
            const hasProducts = this.dataset.hasProducts === 'true';
            const hasChildren = this.dataset.hasChildren === 'true';
            const token = this.dataset.token;

            deleteForm.action = `/admin/category/\${id}`;
            deleteToken.value = token;

            if (hasProducts || hasChildren) {
                let message = '';
                if (hasProducts && hasChildren) {
                    message = `Cette catégorie contient des produits et des sous-catégories.`;
                } else if (hasProducts) {
                    message = `Cette catégorie contient des produits.`;
                } else if (hasChildren) {
                    message = `Cette catégorie contient des sous-catégories.`;
                }
                message += ` Pour confirmer la suppression, saisissez exactement le nom \"\${name}\".`;
                deleteModalContent.innerHTML = `
                    <div class=\"alert alert-warning small\">
                        <i class=\"fas fa-exclamation-triangle me-2\"></i>
                        \${message}
                    </div>
                    <div class=\"input-group mt-3\">
                        <span class=\"input-group-text\"><i class=\"fas fa-tag\"></i></span>
                        <input type=\"text\" id=\"deleteConfirmName\" class=\"form-control form-control-sm\" placeholder=\"Saisissez le nom de la catégorie\">
                    </div>
                `;
                deleteConfirmBtn.disabled = true;

                const confirmInput = document.getElementById('deleteConfirmName');
                if (confirmInput) {
                    confirmInput.addEventListener('input', function() {
                        deleteConfirmBtn.disabled = this.value.trim() !== name;
                    });
                }
            } else {
                deleteModalContent.innerHTML = `
                    <p>Êtes-vous sûr de vouloir supprimer la catégorie <strong>\"\${name}\"</strong> ?</p>
                    <p class=\"text-danger small\"><i class=\"fas fa-exclamation-circle me-1\"></i>Cette action est irréversible.</p>
                `;
                deleteConfirmBtn.disabled = false;
            }

            deleteModal.show();
        });
    });

    deleteModal._element.addEventListener('hidden.bs.modal', function() {
        deleteConfirmBtn.disabled = false;
        deleteModalContent.innerHTML = '';
    });
});
</script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/category/index.html.twig";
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
    public function getDebugInfo(): array
    {
        return array (  1632 => 1088,  1626 => 1086,  1622 => 1084,  1620 => 1083,  1592 => 1058,  1585 => 1057,  1558 => 1033,  1530 => 1006,  1516 => 994,  1509 => 990,  1496 => 979,  1493 => 977,  1489 => 974,  1484 => 971,  1473 => 968,  1468 => 967,  1464 => 966,  1460 => 964,  1458 => 963,  1453 => 960,  1440 => 953,  1433 => 948,  1431 => 947,  1423 => 943,  1413 => 937,  1411 => 936,  1403 => 931,  1393 => 924,  1384 => 918,  1375 => 911,  1372 => 910,  1366 => 906,  1360 => 902,  1357 => 901,  1354 => 900,  1348 => 896,  1345 => 895,  1339 => 891,  1333 => 887,  1331 => 886,  1326 => 883,  1324 => 882,  1316 => 877,  1310 => 874,  1301 => 867,  1294 => 863,  1290 => 862,  1286 => 861,  1282 => 860,  1278 => 859,  1274 => 857,  1272 => 856,  1270 => 855,  1265 => 852,  1259 => 848,  1253 => 845,  1249 => 844,  1245 => 843,  1241 => 842,  1237 => 841,  1233 => 840,  1229 => 838,  1227 => 837,  1219 => 832,  1211 => 827,  1202 => 820,  1196 => 817,  1193 => 816,  1191 => 815,  1187 => 814,  1183 => 813,  1175 => 807,  1169 => 803,  1163 => 800,  1158 => 799,  1156 => 798,  1150 => 795,  1147 => 794,  1142 => 793,  1135 => 788,  1131 => 786,  1127 => 784,  1123 => 782,  1121 => 781,  1117 => 779,  1115 => 778,  1112 => 777,  1106 => 774,  1102 => 772,  1099 => 771,  1093 => 766,  1087 => 762,  1080 => 760,  1074 => 758,  1072 => 757,  1067 => 756,  1065 => 755,  1061 => 754,  1054 => 753,  1050 => 752,  1038 => 743,  1034 => 742,  1030 => 741,  1019 => 733,  1015 => 732,  1011 => 731,  1000 => 723,  996 => 722,  992 => 721,  981 => 713,  974 => 708,  971 => 707,  965 => 702,  958 => 700,  952 => 698,  950 => 697,  945 => 696,  943 => 695,  939 => 694,  932 => 693,  928 => 692,  916 => 683,  912 => 682,  908 => 681,  897 => 673,  893 => 672,  889 => 671,  878 => 663,  874 => 662,  870 => 661,  859 => 653,  855 => 652,  851 => 651,  840 => 643,  833 => 638,  830 => 637,  822 => 631,  818 => 630,  814 => 629,  803 => 621,  799 => 620,  795 => 619,  784 => 611,  780 => 610,  776 => 609,  765 => 601,  758 => 596,  755 => 595,  740 => 582,  737 => 581,  723 => 568,  712 => 560,  698 => 549,  690 => 543,  688 => 542,  677 => 534,  663 => 523,  649 => 512,  632 => 498,  618 => 487,  604 => 476,  590 => 465,  570 => 447,  560 => 443,  557 => 442,  552 => 441,  542 => 437,  539 => 436,  534 => 435,  531 => 433,  521 => 426,  516 => 424,  510 => 420,  507 => 419,  491 => 404,  487 => 402,  485 => 401,  479 => 400,  475 => 399,  448 => 374,  441 => 373,  72 => 8,  65 => 7,  54 => 5,  43 => 3,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/category/index.html.twig", "C:\\wamp64\\www\\Mes projets en Symfony\\hma_market\\templates\\admin\\category\\index.html.twig");
    }
}
