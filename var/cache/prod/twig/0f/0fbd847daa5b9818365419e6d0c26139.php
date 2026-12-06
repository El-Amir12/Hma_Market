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

/* admin/category_recipe/index.html.twig */
class __TwigTemplate_d32cae4c0b03f24e0722d3ae551b482b extends Template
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
        yield "Gestion des Catégories de Plats - HMA Market";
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
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #eef0f3;
}
.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
    border-color: #dee2e6;
}
.category-card.border-warning {
    border: 2px solid #ffc107 !important;
}
.category-image-container {
    position: relative;
    height: 160px;
    overflow: hidden;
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
.btn.disabled {
    opacity: 0.5;
    cursor: not-allowed;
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
   ✅ BOUTON SUPPRIMER DANS LE MENU BURGER
   ============================================ */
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
    h1.h4, h1.h3 {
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
    .stat-item .p-2 {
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
    
    /* ✅ BOUTON SUPPRIMER VISIBLE EN MOBILE */
    .dropdown-menu .delete-category-btn {
        padding: 0.65rem 1rem;
        font-size: 0.9rem;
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
    .stat-item .p-2 {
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

    // line 351
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 352
        yield "<div class=\"container-fluid px-2 px-md-4 py-2 py-md-3\">
    <!-- ============================================
         EN-TÊTE
         ============================================ -->
    <div class=\"page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-3 mb-md-4 flex-wrap gap-2\">
        <div class=\"w-100 w-md-auto\">
            <h1 class=\"h4 h-md-3 mb-0 text-gray-800\">
                <i class=\"fas fa-utensils me-2\"></i>
                <span class=\"d-none d-sm-inline\">Gestion des sections de menu</span>
                <span class=\"d-inline d-sm-none\">Sections menu</span>
            </h1>
            <p class=\"text-muted mt-1 small d-none d-sm-block\">Organisez vos plats par catégories et sous-catégories</p>
        </div>

        <div class=\"header-actions d-flex align-items-center gap-2 gap-md-3 flex-wrap w-100 w-md-auto\">
            <!-- Quota -->
            <div class=\"card bg-light p-1 p-md-2 flex-grow-1 flex-md-grow-0 w-100 w-md-auto\" style=\"min-width: 100px;\">
                <div class=\"d-flex align-items-center justify-content-center justify-content-md-start\">
                    <div class=\"me-1 me-md-2\">
                        <span class=\"badge bg-primary p-1 p-md-2 rounded-circle\">
                            <i class=\"fas fa-chart-line\"></i>
                        </span>
                    </div>
                    <div>
                        <small class=\"text-muted d-block small\" style=\"font-size: 0.5rem;\">Catégories quota</small>
                        <h5 class=\"mb-0 ";
        // line 377
        yield (((($tmp = ($context["quotaReached"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("text-danger") : ("text-success"));
        yield "\" style=\"font-size: 0.8rem;\">
                            ";
        // line 378
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["activeCount"] ?? null), "html", null, true);
        yield " / ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["quota"] ?? null), "html", null, true);
        yield "
                            ";
        // line 379
        if ((($context["quota"] ?? null) == "Illimité")) {
            // line 380
            yield "                                <i class=\"fas fa-infinity text-info ms-1\"></i>
                            ";
        }
        // line 382
        yield "                        </h5>
                    </div>
                </div>
            </div>

            ";
        // line 388
        yield "            ";
        if ((($context["subscriptionInactiveCount"] ?? null) > 0)) {
            // line 389
            yield "            <div class=\"card bg-light p-1 p-md-2 flex-grow-1 flex-md-grow-0 w-100 w-md-auto\" style=\"min-width: 80px;\">
                <div class=\"d-flex align-items-center justify-content-center justify-content-md-start\">
                    <div class=\"me-1 me-md-2\">
                        <span class=\"badge bg-warning p-1 p-md-2 rounded-circle\">
                            <i class=\"fas fa-clock\"></i>
                        </span>
                    </div>
                    <div>
                        <small class=\"text-muted d-block small\" style=\"font-size: 0.5rem;\">En attente</small>
                        <h5 class=\"mb-0\" style=\"font-size: 0.8rem;\">";
            // line 398
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["subscriptionInactiveCount"] ?? null), "html", null, true);
            yield "</h5>
                    </div>
                </div>
            </div>
            ";
        }
        // line 403
        yield "
            ";
        // line 405
        yield "            <a href=\"#\" id=\"newCategoryBtn\" class=\"btn btn-primary btn-sm flex-grow-1 flex-md-grow-0 w-100 w-md-auto\">
                <i class=\"fas fa-plus-circle me-1\"></i>
                <span class=\"d-none d-sm-inline\">Nouvelle</span>
            </a>
        </div>
    </div>

    ";
        // line 413
        yield "    ";
        if ((($context["quotaReached"] ?? null) && (($context["plan"] ?? null) != "premium"))) {
            // line 414
            yield "    <div class=\"alert alert-warning alert-dismissible fade show\" role=\"alert\">
        <div class=\"d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2\">
            <div>
                <i class=\"fas fa-exclamation-triangle me-2\"></i>
                <strong>Quota atteint !</strong> Vous avez utilisé vos ";
            // line 418
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["quota"] ?? null), "html", null, true);
            yield " catégories de plats dans le quota.
            </div>
            <a href=\"";
            // line 420
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_subscription_plans");
            yield "\" class=\"btn btn-warning btn-sm w-100 w-sm-auto\">
                <i class=\"fas fa-arrow-up me-1\"></i> Voir les offres
            </a>
        </div>
        <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>
    </div>
    ";
        }
        // line 427
        yield "
    ";
        // line 429
        yield "    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "flashes", ["success"], "method", false, false, false, 429));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 430
            yield "        <div class=\"alert alert-success alert-dismissible fade show\" role=\"alert\">
            <i class=\"fas fa-check-circle me-2\"></i> ";
            // line 431
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "
            <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>
        </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 435
        yield "    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "flashes", ["error"], "method", false, false, false, 435));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 436
            yield "        <div class=\"alert alert-danger alert-dismissible fade show\" role=\"alert\">
            <i class=\"fas fa-exclamation-circle me-2\"></i> ";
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
        yield "
    <!-- ============================================
         STATISTIQUES
         ============================================ -->
    <div class=\"card border-0 shadow-sm mb-3 mb-md-4\">
        <div class=\"card-header bg-white py-2 py-md-3\">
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
        // line 459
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
        // line 470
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
        // line 481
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
        // line 492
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
        // line 505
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
        // line 516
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
        // line 527
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["subscriptionInactiveFiltered"] ?? null), "html", null, true);
        yield "</h3>
                            </div>
                            <i class=\"fas fa-clock fa-2x text-secondary opacity-50\"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================
         FILTRES
         ============================================ -->
    <div class=\"card border-0 shadow-sm mb-3 mb-md-4\">
        <div class=\"card-header bg-white py-2 py-md-3 d-flex justify-content-between align-items-center flex-wrap gap-2\">
            <h5 class=\"mb-0 small\">
                <i class=\"fas fa-filter me-2 text-primary\"></i>
                <span class=\"d-none d-sm-inline\">Filtres</span>
            </h5>
            ";
        // line 547
        yield "            <div class=\"d-flex gap-1 gap-sm-2 flex-wrap ms-auto\">
                <a href=\"";
        // line 548
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_recipe_index");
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
            <form method=\"get\" id=\"filter-form\" class=\"row g-2 g-sm-3\">
                <div class=\"col-12 col-sm-6 col-lg-3\">
                    <label for=\"search\" class=\"form-label fw-semibold small mb-1\">
                        <i class=\"fas fa-search text-primary me-1\"></i>Rechercher
                    </label>
                    <input type=\"text\" name=\"search\" id=\"search\" value=\"";
        // line 564
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["search"] ?? null), "html", null, true);
        yield "\" 
                        class=\"form-control form-control-sm\" placeholder=\"Nom, description...\">
                </div>

                <div class=\"col-6 col-sm-6 col-lg-2\">
                    <label for=\"status\" class=\"form-label fw-semibold small mb-1\">
                        <i class=\"fas fa-toggle-on text-success me-1\"></i>Statut
                    </label>
                    <select name=\"status\" id=\"status\" class=\"form-select form-select-sm\">
                        <option value=\"all\" ";
        // line 573
        yield (((($context["status"] ?? null) == "all")) ? ("selected") : (""));
        yield ">Tous</option>
                        <option value=\"active\" ";
        // line 574
        yield (((($context["status"] ?? null) == "active")) ? ("selected") : (""));
        yield ">Actives</option>
                        <option value=\"inactive\" ";
        // line 575
        yield (((($context["status"] ?? null) == "inactive")) ? ("selected") : (""));
        yield ">Inactives</option>
                    </select>
                </div>

                <div class=\"col-6 col-sm-6 col-lg-2\">
                    <label for=\"type\" class=\"form-label fw-semibold small mb-1\">
                        <i class=\"fas fa-sitemap text-info me-1\"></i>Type
                    </label>
                    <select name=\"type\" id=\"type\" class=\"form-select form-select-sm\">
                        <option value=\"all\" ";
        // line 584
        yield (((($context["type"] ?? null) == "all")) ? ("selected") : (""));
        yield ">Tous</option>
                        <option value=\"main\" ";
        // line 585
        yield (((($context["type"] ?? null) == "main")) ? ("selected") : (""));
        yield ">Principales</option>
                        <option value=\"sub\" ";
        // line 586
        yield (((($context["type"] ?? null) == "sub")) ? ("selected") : (""));
        yield ">Sous-catégories</option>
                    </select>
                </div>

                <div class=\"col-6 col-sm-6 col-lg-2\">
                    <label for=\"sub_status\" class=\"form-label fw-semibold small mb-1\">
                        <i class=\"fas fa-credit-card text-warning me-1\"></i>Abonnement
                    </label>
                    <select name=\"sub_status\" id=\"sub_status\" class=\"form-select form-select-sm\">
                        <option value=\"all\" ";
        // line 595
        yield (((($context["subStatus"] ?? null) == "all")) ? ("selected") : (""));
        yield ">Tous</option>
                        <option value=\"active\" ";
        // line 596
        yield (((($context["subStatus"] ?? null) == "active")) ? ("selected") : (""));
        yield ">Actif</option>
                        <option value=\"inactive\" ";
        // line 597
        yield (((($context["subStatus"] ?? null) == "inactive")) ? ("selected") : (""));
        yield ">Inactif</option>
                    </select>
                </div>

                <div class=\"col-6 col-sm-6 col-lg-3\">
                    <label for=\"promotion\" class=\"form-label fw-semibold small mb-1\">
                        <i class=\"fas fa-tags text-danger me-1\"></i>Promotion
                    </label>
                    <select name=\"promotion\" id=\"promotion\" class=\"form-select form-select-sm\">
                        <option value=\"\">🎯 Toutes</option>
                        ";
        // line 607
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["promotions"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["promotion"]) {
            // line 608
            yield "                            <option value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["promotion"], "id", [], "any", false, false, false, 608), "html", null, true);
            yield "\" ";
            yield (((($context["selectedPromotion"] ?? null) == CoreExtension::getAttribute($this->env, $this->source, $context["promotion"], "id", [], "any", false, false, false, 608))) ? ("selected") : (""));
            yield ">
                                ";
            // line 609
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["promotion"], "name", [], "any", false, false, false, 609), "html", null, true);
            yield "
                                ";
            // line 610
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["promotion"], "discountPercentage", [], "any", false, false, false, 610)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 611
                yield "                                    (-";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["promotion"], "discountPercentage", [], "any", false, false, false, 611), "html", null, true);
                yield "%)
                                ";
            } elseif ((($tmp = CoreExtension::getAttribute($this->env, $this->source,             // line 612
$context["promotion"], "discountAmount", [], "any", false, false, false, 612)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 613
                yield "                                    (-";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["promotion"], "discountAmount", [], "any", false, false, false, 613), 0, ",", " "), "html", null, true);
                yield " FCFA)
                                ";
            }
            // line 615
            yield "                            </option>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['promotion'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 617
        yield "                    </select>
                </div>
            </form>
        </div>
    </div>

    ";
        // line 624
        yield "    ";
        if (((($context["subStatus"] ?? null) == "inactive") && (($context["subscriptionInactiveFiltered"] ?? null) > 0))) {
            // line 625
            yield "        <div class=\"alert alert-info mb-3 mb-md-4 small\">
            <i class=\"fas fa-info-circle me-2\"></i>
            <strong>";
            // line 627
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["subscriptionInactiveFiltered"] ?? null), "html", null, true);
            yield " catégorie(s)</strong> désactivées par abonnement.
        </div>
    ";
        }
        // line 630
        yield "
    <!-- ============================================
         GRILLE CATÉGORIES
         ============================================ -->
    <div class=\"row g-2 g-sm-3\">
        ";
        // line 635
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["categories"] ?? null));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
            // line 636
            yield "        <div class=\"col-6 col-md-4 col-lg-3 col-xl-3\">
            <div class=\"card category-card h-100 shadow-sm ";
            // line 637
            yield (((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["category"], "subscriptionActive", [], "any", false, false, false, 637)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("border-warning") : (""));
            yield "\">
                <!-- Image -->
                <div class=\"category-image-container\">
                    ";
            // line 640
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["category"], "image", [], "any", false, false, false, 640)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 641
                yield "                        <img src=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/categories_plats/" . CoreExtension::getAttribute($this->env, $this->source, $context["category"], "image", [], "any", false, false, false, 641))), "html", null, true);
                yield "\" 
                            alt=\"";
                // line 642
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 642), "html", null, true);
                yield "\"
                            class=\"category-image\">
                    ";
            } else {
                // line 645
                yield "                        <div class=\"category-image-placeholder\">
                            <i class=\"fas fa-utensils fa-3x text-muted\"></i>
                        </div>
                    ";
            }
            // line 649
            yield "                </div>

                <!-- Contenu -->
                <div class=\"card-body d-flex flex-column p-2 p-sm-3\">
                    <!-- Titre + burger -->
                    <div class=\"d-flex justify-content-between align-items-start mb-1\">
                        <h5 class=\"card-title text-truncate mb-0 small\" title=\"";
            // line 655
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 655), "html", null, true);
            yield "\">
                            ";
            // line 656
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Twig\Extra\String\StringExtension']->createUnicodeString(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 656)), "truncate", [18], "method", false, false, false, 656), "html", null, true);
            yield "
                            ";
            // line 657
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["category"], "parent", [], "any", false, false, false, 657)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 658
                yield "                                <br><small class=\"text-muted\">
                                    <i class=\"fas fa-level-up-alt me-1\"></i>";
                // line 659
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Twig\Extra\String\StringExtension']->createUnicodeString(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["category"], "parent", [], "any", false, false, false, 659), "name", [], "any", false, false, false, 659)), "truncate", [12], "method", false, false, false, 659), "html", null, true);
                yield "
                                </small>
                            ";
            }
            // line 662
            yield "                        </h5>
                        <div class=\"dropdown ms-1 flex-shrink-0\">
                            <button class=\"btn btn-sm btn-light p-1\" type=\"button\" data-bs-toggle=\"dropdown\">
                                <i class=\"fas fa-bars\"></i>
                            </button>
                            <ul class=\"dropdown-menu dropdown-menu-end\">
                                <li>
                                    <a class=\"dropdown-item\" href=\"";
            // line 669
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_recipe_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["category"], "id", [], "any", false, false, false, 669)]), "html", null, true);
            yield "\">
                                        <i class=\"fas fa-eye me-2\"></i> Voir
                                    </a>
                                </li>
                                <li>
                                    <a class=\"dropdown-item\" href=\"";
            // line 674
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_recipe_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["category"], "id", [], "any", false, false, false, 674)]), "html", null, true);
            yield "\">
                                        <i class=\"fas fa-edit me-2\"></i> Modifier
                                    </a>
                                </li>
                                <li>
                                    ";
            // line 679
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["category"], "subscriptionActive", [], "any", false, false, false, 679)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 680
                yield "                                        <button type=\"button\" 
                                                class=\"dropdown-item toggle-category-btn\"
                                                data-category-id=\"";
                // line 682
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "id", [], "any", false, false, false, 682), "html", null, true);
                yield "\"
                                                data-category-name=\"";
                // line 683
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 683), "html", null, true);
                yield "\"
                                                data-current-status=\"";
                // line 684
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["category"], "isActive", [], "any", false, false, false, 684)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("active") : ("inactive"));
                yield "\"
                                                data-token=\"";
                // line 685
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("toggle-status" . CoreExtension::getAttribute($this->env, $this->source, $context["category"], "id", [], "any", false, false, false, 685))), "html", null, true);
                yield "\">
                                            <i class=\"fas ";
                // line 686
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["category"], "isActive", [], "any", false, false, false, 686)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("fa-toggle-on") : ("fa-toggle-off"));
                yield " me-2\"></i>
                                            ";
                // line 687
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["category"], "isActive", [], "any", false, false, false, 687)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("Désactiver") : ("Activer"));
                yield "
                                        </button>
                                    ";
            } else {
                // line 690
                yield "                                        <span class=\"dropdown-item text-muted disabled\">
                                            <i class=\"fas fa-ban me-2\"></i> Non disponible
                                        </span>
                                    ";
            }
            // line 694
            yield "                                </li>
                                <li><hr class=\"dropdown-divider\"></li>
                                <li>
                                    ";
            // line 697
            if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 698
                yield "                                        ";
                // line 699
                yield "                                        <button type=\"button\" 
                                                class=\"dropdown-item delete-category-btn\"
                                                data-category-id=\"";
                // line 701
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "id", [], "any", false, false, false, 701), "html", null, true);
                yield "\"
                                                data-category-name=\"";
                // line 702
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 702), "html", null, true);
                yield "\"
                                                data-has-recipes=\"";
                // line 703
                yield (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["category"], "recipes", [], "any", false, false, false, 703)) > 0)) ? ("true") : ("false"));
                yield "\"
                                                data-has-children=\"";
                // line 704
                yield (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["category"], "children", [], "any", false, false, false, 704)) > 0)) ? ("true") : ("false"));
                yield "\"
                                                data-token=\"";
                // line 705
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete" . CoreExtension::getAttribute($this->env, $this->source, $context["category"], "id", [], "any", false, false, false, 705))), "html", null, true);
                yield "\">
                                            <i class=\"fas fa-trash me-2\"></i> <strong>Supprimer</strong>
                                        </button>
                                    ";
            }
            // line 709
            yield "                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Description -->
                    <p class=\"text-muted small mb-2 d-none d-sm-block\">
                        ";
            // line 716
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Twig\Extra\String\StringExtension']->createUnicodeString(((CoreExtension::getAttribute($this->env, $this->source, $context["category"], "description", [], "any", true, true, false, 716)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "description", [], "any", false, false, false, 716), "Aucune description")) : ("Aucune description"))), "truncate", [60, "..."], "method", false, false, false, 716), "html", null, true);
            yield "
                    </p>
                    <p class=\"text-muted small mb-2 d-block d-sm-none\">
                        ";
            // line 719
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Twig\Extra\String\StringExtension']->createUnicodeString(((CoreExtension::getAttribute($this->env, $this->source, $context["category"], "description", [], "any", true, true, false, 719)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "description", [], "any", false, false, false, 719), "Aucune description")) : ("Aucune description"))), "truncate", [35, "..."], "method", false, false, false, 719), "html", null, true);
            yield "
                    </p>

                    <!-- Badges -->
                    <div class=\"category-badges\">
                        ";
            // line 724
            if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["category"], "subscriptionActive", [], "any", false, false, false, 724)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 725
                yield "                            <span class=\"badge bg-warning text-dark\">
                                <i class=\"fas fa-clock fa-xs me-1 d-none d-sm-inline\"></i> En attente
                            </span>
                        ";
            } elseif ((($tmp = CoreExtension::getAttribute($this->env, $this->source,             // line 728
$context["category"], "isActive", [], "any", false, false, false, 728)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 729
                yield "                            <span class=\"badge bg-success\">
                                <i class=\"fas fa-check-circle fa-xs me-1 d-none d-sm-inline\"></i> Active
                            </span>
                        ";
            } else {
                // line 733
                yield "                            <span class=\"badge bg-danger\">
                                <i class=\"fas fa-pause-circle fa-xs me-1 d-none d-sm-inline\"></i> Désactivée
                            </span>
                        ";
            }
            // line 737
            yield "                        ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["category"], "subscriptionActive", [], "any", false, false, false, 737)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 738
                yield "                            <span class=\"badge bg-info d-none d-sm-inline\">
                                <i class=\"fas fa-database fa-xs me-1\"></i> Quota
                            </span>
                        ";
            }
            // line 742
            yield "                    </div>

                    <!-- Compteurs -->
                    <div class=\"row g-0 mb-2\">
                        <div class=\"col-6\">
                            <small class=\"text-muted d-block\">Articles</small>
                            <span class=\"fw-bold text-primary small\">
                                <i class=\"fas fa-utensils me-1\"></i>";
            // line 749
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["category"], "recipes", [], "any", false, false, false, 749)), "html", null, true);
            yield "
                            </span>
                        </div>
                        <div class=\"col-6 text-end\">
                            <small class=\"text-muted d-block\">Sous-cat.</small>
                            <span class=\"fw-bold text-info small\">
                                <i class=\"fas fa-sitemap me-1\"></i>";
            // line 755
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["category"], "children", [], "any", false, false, false, 755)), "html", null, true);
            yield "
                            </span>
                        </div>
                    </div>

                    <!-- Actions secondaires -->
                    <div class=\"action-buttons-row\">
                        <a href=\"";
            // line 762
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_recipe_recipes", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["category"], "id", [], "any", false, false, false, 762)]), "html", null, true);
            yield "\" 
                           class=\"btn btn-sm btn-outline-info\">
                            <i class=\"fas fa-list\"></i>
                            <span class=\"d-none d-sm-inline\">Articles</span>
                        </a>
                        <a href=\"";
            // line 767
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_recipe_promotions", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["category"], "id", [], "any", false, false, false, 767)]), "html", null, true);
            yield "\" 
                           class=\"btn btn-sm btn-outline-warning\">
                            <i class=\"fas fa-percent\"></i>
                            <span class=\"d-none d-sm-inline\">Promos</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        ";
            $context['_iterated'] = true;
        }
        // line 776
        if (!$context['_iterated']) {
            // line 777
            yield "        <div class=\"col-12\">
            <div class=\"card shadow\">
                <div class=\"card-body text-center py-4 py-md-5\">
                    <i class=\"fas fa-utensils fa-3x fa-md-4 text-muted mb-3\"></i>
                    <h4 class=\"text-muted fs-5 fs-md-4\">Aucune catégorie de plats trouvée</h4>
                    <a href=\"";
            // line 782
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_recipe_index");
            yield "\" class=\"btn btn-outline-primary btn-sm mt-2\">
                        <i class=\"fas fa-undo me-1\"></i> Réinitialiser
                    </a>
                </div>
            </div>
        </div>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['category'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 789
        yield "    </div>

    <!-- Pagination -->
    ";
        // line 792
        if ((($context["totalPages"] ?? null) > 1)) {
            // line 793
            yield "    <nav aria-label=\"Pagination\" class=\"mt-3 mt-md-4\">
        <ul class=\"pagination pagination-sm justify-content-center flex-wrap\">
            ";
            // line 795
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(range(1, ($context["totalPages"] ?? null)));
            foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                // line 796
                yield "                <li class=\"page-item ";
                yield ((($context["i"] == ($context["currentPage"] ?? null))) ? ("active") : (""));
                yield "\">
                    <a class=\"page-link\" href=\"";
                // line 797
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_recipe_index", Twig\Extension\CoreExtension::merge(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "request", [], "any", false, false, false, 797), "query", [], "any", false, false, false, 797), "all", [], "any", false, false, false, 797), ["page" => $context["i"]])), "html", null, true);
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["i"], "html", null, true);
                yield "</a>
                </li>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['i'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 800
            yield "        </ul>
    </nav>
    ";
        }
        // line 803
        yield "</div>

";
        // line 806
        yield "
";
        // line 808
        yield "<div class=\"modal fade\" id=\"quotaReachedModal\" tabindex=\"-1\" aria-hidden=\"true\">
    <div class=\"modal-dialog modal-dialog-centered modal-sm\">
        <div class=\"modal-content\">
            <div class=\"modal-header bg-warning text-dark\">
                <h5 class=\"modal-title fs-6\">
                    <i class=\"fas fa-exclamation-triangle me-2\"></i> Quota atteint
                </h5>
                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"modal\"></button>
            </div>
            <div class=\"modal-body text-center py-3 py-md-4\">
                <i class=\"fas fa-ban fa-3x text-warning mb-3\"></i>
                <h5 class=\"fs-6\">Limite de ";
        // line 819
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["quota"] ?? null), "html", null, true);
        yield " catégories atteinte</h5>
                <p class=\"text-muted small\">Pour ajouter de nouvelles catégories, passez à un plan supérieur.</p>
            </div>
            <div class=\"modal-footer justify-content-center flex-wrap py-2 py-md-3\">
                <a href=\"";
        // line 823
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_subscription_plans");
        yield "\" class=\"btn btn-warning btn-sm px-3 w-100 w-sm-auto\">
                    <i class=\"fas fa-arrow-up me-2\"></i> Voir les offres
                </a>
                <button type=\"button\" class=\"btn btn-outline-secondary btn-sm w-100 w-sm-auto\" data-bs-dismiss=\"modal\">
                    Annuler
                </button>
            </div>
        </div>
    </div>
</div>

";
        // line 835
        yield "<div class=\"modal fade\" id=\"toggleCategoryModal\" tabindex=\"-1\" aria-hidden=\"true\">
    <div class=\"modal-dialog modal-dialog-centered modal-sm\">
        <div class=\"modal-content\">
            <div class=\"modal-header\">
                <h5 class=\"modal-title fs-6\" id=\"toggleModalTitle\">Confirmation</h5>
                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"modal\"></button>
            </div>
            <div class=\"modal-body text-center py-3 py-md-4\">
                <i class=\"fas fa-question-circle fa-3x text-primary mb-3\"></i>
                <p id=\"toggleModalMessage\" class=\"small\"></p>
            </div>
            <div class=\"modal-footer justify-content-center flex-wrap py-2 py-md-3\">
                <form id=\"toggleCategoryForm\" method=\"post\" style=\"display: inline;\">
                    <input type=\"hidden\" name=\"_token\" id=\"toggleCategoryToken\" value=\"\">
                    <button type=\"submit\" class=\"btn btn-primary btn-sm px-3 w-100 w-sm-auto\">
                        <i class=\"fas fa-check me-2\"></i> Confirmer
                    </button>
                </form>
                <button type=\"button\" class=\"btn btn-outline-secondary btn-sm w-100 w-sm-auto\" data-bs-dismiss=\"modal\">
                    Annuler
                </button>
            </div>
        </div>
    </div>
</div>

";
        // line 862
        yield "<div class=\"modal fade\" id=\"deleteCategoryModal\" tabindex=\"-1\" aria-hidden=\"true\">
    <div class=\"modal-dialog modal-dialog-centered modal-sm\">
        <div class=\"modal-content\">
            <div class=\"modal-header bg-danger text-white\">
                <h5 class=\"modal-title fs-6\">
                    <i class=\"fas fa-exclamation-triangle me-2\"></i> Confirmation de suppression
                </h5>
                <button type=\"button\" class=\"btn-close btn-close-white\" data-bs-dismiss=\"modal\" aria-label=\"Close\"></button>
            </div>
            <div class=\"modal-body\">
                <div id=\"deleteCategoryModalContent\"></div>
            </div>
            <div class=\"modal-footer flex-wrap gap-2 py-2 py-md-3\">
                <button type=\"button\" class=\"btn btn-secondary btn-sm flex-grow-1 flex-md-grow-0\" data-bs-dismiss=\"modal\">Annuler</button>
                <form id=\"deleteCategoryForm\" method=\"post\" action=\"\" class=\"flex-grow-1 flex-md-grow-0\">
                    <input type=\"hidden\" name=\"_token\" id=\"deleteCategoryToken\" value=\"\">
                    <button type=\"submit\" class=\"btn btn-danger btn-sm w-100\" id=\"deleteCategoryConfirmBtn\">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>
";
        yield from [];
    }

    // line 886
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 887
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
<script src=\"https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js\"></script>
<script src=\"https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/i18n/fr.js\"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Select2 promotion
    const promotionEl = document.getElementById('promotion');
    if (promotionEl && typeof \$ !== 'undefined') {
        \$(promotionEl).select2({
            theme: 'bootstrap-5',
            language: 'fr',
            placeholder: '🎯 Sélectionnez une promotion',
            allowClear: true,
            width: '100%',
            dropdownAutoWidth: true,
            dropdownParent: \$(promotionEl).parent()
        });
    }

    // Bouton Nouvelle
    const newCategoryBtn = document.getElementById('newCategoryBtn');
    if (newCategoryBtn) {
        newCategoryBtn.addEventListener('click', function(e) {
            e.preventDefault();
            ";
        // line 911
        if ((($tmp = ($context["quotaReached"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 912
            yield "                new bootstrap.Modal(document.getElementById('quotaReachedModal')).show();
            ";
        } else {
            // line 914
            yield "                window.location.href = \"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_recipe_new");
            yield "\";
            ";
        }
        // line 916
        yield "        });
    }

    // Modale toggle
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
            toggleForm.action = `/admin/category-recipe/\${categoryId}/toggle-status`;
            toggleToken.value = this.dataset.token;
            toggleModal.show();
        });
    });

    // Modale suppression
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteCategoryModal'));
    const deleteForm = document.getElementById('deleteCategoryForm');
    const deleteToken = document.getElementById('deleteCategoryToken');
    const deleteConfirmBtn = document.getElementById('deleteCategoryConfirmBtn');
    const deleteModalContent = document.getElementById('deleteCategoryModalContent');

    document.querySelectorAll('.delete-category-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.categoryId;
            const name = this.dataset.categoryName;
            const hasRecipes = this.dataset.hasRecipes === 'true';
            const hasChildren = this.dataset.hasChildren === 'true';
            const token = this.dataset.token;

            deleteForm.action = `/admin/category-recipe/\${id}`;
            deleteToken.value = token;

            if (hasRecipes || hasChildren) {
                let message = '';
                if (hasRecipes && hasChildren) {
                    message = `Cette catégorie contient des plats et des sous-catégories.`;
                } else if (hasRecipes) {
                    message = `Cette catégorie contient des plats.`;
                } else if (hasChildren) {
                    message = `Cette catégorie contient des sous-catégories.`;
                }
                message += ` Pour confirmer la suppression, saisissez exactement le nom \"\${name}\".`;
                deleteModalContent.innerHTML = `
                    <div class=\"alert alert-warning small p-2\">
                        <i class=\"fas fa-exclamation-triangle me-2\"></i>
                        \${message}
                    </div>
                    <div class=\"input-group mt-2\">
                        <span class=\"input-group-text\"><i class=\"fas fa-tag\"></i></span>
                        <input type=\"text\" id=\"deleteConfirmName\" class=\"form-control form-control-sm\" placeholder=\"Saisissez le nom\">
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
        return "admin/category_recipe/index.html.twig";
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
        return array (  1323 => 916,  1317 => 914,  1313 => 912,  1311 => 911,  1284 => 887,  1277 => 886,  1250 => 862,  1222 => 835,  1208 => 823,  1201 => 819,  1188 => 808,  1185 => 806,  1181 => 803,  1176 => 800,  1165 => 797,  1160 => 796,  1156 => 795,  1152 => 793,  1150 => 792,  1145 => 789,  1132 => 782,  1125 => 777,  1123 => 776,  1109 => 767,  1101 => 762,  1091 => 755,  1082 => 749,  1073 => 742,  1067 => 738,  1064 => 737,  1058 => 733,  1052 => 729,  1050 => 728,  1045 => 725,  1043 => 724,  1035 => 719,  1029 => 716,  1020 => 709,  1013 => 705,  1009 => 704,  1005 => 703,  1001 => 702,  997 => 701,  993 => 699,  991 => 698,  989 => 697,  984 => 694,  978 => 690,  972 => 687,  968 => 686,  964 => 685,  960 => 684,  956 => 683,  952 => 682,  948 => 680,  946 => 679,  938 => 674,  930 => 669,  921 => 662,  915 => 659,  912 => 658,  910 => 657,  906 => 656,  902 => 655,  894 => 649,  888 => 645,  882 => 642,  877 => 641,  875 => 640,  869 => 637,  866 => 636,  861 => 635,  854 => 630,  848 => 627,  844 => 625,  841 => 624,  833 => 617,  826 => 615,  820 => 613,  818 => 612,  813 => 611,  811 => 610,  807 => 609,  800 => 608,  796 => 607,  783 => 597,  779 => 596,  775 => 595,  763 => 586,  759 => 585,  755 => 584,  743 => 575,  739 => 574,  735 => 573,  723 => 564,  704 => 548,  701 => 547,  679 => 527,  665 => 516,  651 => 505,  635 => 492,  621 => 481,  607 => 470,  593 => 459,  573 => 441,  563 => 437,  560 => 436,  555 => 435,  545 => 431,  542 => 430,  537 => 429,  534 => 427,  524 => 420,  519 => 418,  513 => 414,  510 => 413,  501 => 405,  498 => 403,  490 => 398,  479 => 389,  476 => 388,  469 => 382,  465 => 380,  463 => 379,  457 => 378,  453 => 377,  426 => 352,  419 => 351,  72 => 8,  65 => 7,  54 => 5,  43 => 3,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/category_recipe/index.html.twig", "C:\\wamp64\\www\\Mes projets en Symfony\\hma_market\\templates\\admin\\category_recipe\\index.html.twig");
    }
}
