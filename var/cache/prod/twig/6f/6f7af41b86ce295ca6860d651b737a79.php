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

/* dashboard/index.html.twig */
class __TwigTemplate_0702dc0f3937821ec97a1271a1273d6f extends Template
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
        // line 2
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("base.html.twig", 2);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Tableau de bord - HMA Market";
        yield from [];
    }

    // line 6
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 7
        yield from $this->yieldParentBlock("stylesheets", $context, $blocks);
        yield "
<style>
    /* ============================================
       LAYOUT DE BASE
       ============================================ */
    .row {
        margin-bottom: 1rem;
    }
    
    .mb-4 {
        margin-bottom: 1rem !important;
    }

    /* ============================================
       WELCOME CARD MODERNE
       ============================================ */
    .welcome-card-modern {
        background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary-color) 100%);
        border-radius: 16px;
        padding: 2rem;
        color: white;
        box-shadow: 0 10px 25px rgba(52, 152, 219, 0.3);
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .welcome-card-modern::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.08);
        border-radius: 50%;
    }

    .welcome-content {
        max-width: 800px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    .welcome-greeting {
        font-size: 2rem;
        font-weight: 600;
        margin-bottom: 1rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .welcome-details {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 1rem;
        margin-top: 1rem;
    }

    .detail-item {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(5px);
        padding: 0.5rem 1.2rem;
        border-radius: 30px;
        font-size: 1rem;
        display: inline-flex;
        align-items: center;
        border: 1px solid rgba(255,255,255,0.2);
        max-width: 100%;
        word-break: break-word;
    }

    .detail-item i {
        font-size: 1.1rem;
        margin-right: 0.5rem;
        flex-shrink: 0;
    }

    /* ============================================
       DASHBOARD CARDS
       ============================================ */
    .dashboard-card {
        border: none;
        border-radius: var(--border-radius-lg, 16px);
        box-shadow: var(--card-shadow, 0 4px 20px rgba(0,0,0,0.06));
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
        overflow: hidden;
        background: white;
        display: flex;
        flex-direction: column;
    }
    
    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }
    
    .dashboard-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--card-color, var(--primary-color));
    }
    
    .dashboard-card.primary-card::before { background: var(--primary-color); }
    .dashboard-card.success-card::before { background: var(--success-color, #10b981); }
    .dashboard-card.info-card::before { background: var(--info-color, #3b82f6); }
    .dashboard-card.warning-card::before { background: var(--warning-color, #f59e0b); }
    .dashboard-card.danger-card::before { background: var(--danger-color, #ef4444); }
    .dashboard-card.secondary-card::before { background: var(--secondary-color, #8b5cf6); }
    .dashboard-card.dark-card::before { background: var(--dark-color, #1f2937); }
    
    .dashboard-card .card-body {
        padding: 1.5rem;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    
    .dashboard-card .card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
        padding: 0;
        background: transparent;
        border: none;
    }
    
    .dashboard-card .card-title {
        color: var(--dark-color, #1f2937);
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 0;
        opacity: 0.8;
        font-weight: 600;
    }
    
    .dashboard-card .stat-number {
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--dark-color, #1f2937);
        margin-bottom: 0.5rem;
        line-height: 1;
        word-break: break-word;
    }
    
    .dashboard-card .stat-subtitle {
        color: var(--secondary-color, #8b5cf6);
        font-size: 0.9rem;
        margin-bottom: 1rem;
    }
    
    .dashboard-card .card-footer {
        margin-top: auto;
        padding-top: 1rem;
        border-top: 1px solid #ecf0f1;
        background: transparent;
    }
    
    /* Icon Styling */
    .stat-icon-wrapper {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(52, 152, 219, 0.1);
        color: var(--primary-color);
        font-size: 1.5rem;
        flex-shrink: 0;
    }
    
    .success-card .stat-icon-wrapper {
        background: rgba(46, 204, 113, 0.1);
        color: var(--success-color);
    }
    
    .info-card .stat-icon-wrapper {
        background: rgba(52, 152, 219, 0.1);
        color: var(--info-color);
    }
    
    .warning-card .stat-icon-wrapper {
        background: rgba(243, 156, 18, 0.1);
        color: var(--warning-color);
    }
    
    .danger-card .stat-icon-wrapper {
        background: rgba(231, 76, 60, 0.1);
        color: var(--danger-color);
    }
    
    .secondary-card .stat-icon-wrapper {
        background: rgba(149, 165, 166, 0.1);
        color: var(--secondary-color);
    }
    
    .dark-card .stat-icon-wrapper {
        background: rgba(44, 62, 80, 0.1);
        color: var(--dark-color);
    }

    /* ============================================
       STATS GRID ADAPTATIF
       Remplit automatiquement les lignes selon le nombre de cartes
       ============================================ */
    .stats-grid {
        display: grid;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    /* 4 cartes → 4 colonnes sur desktop */
    .stats-grid.cols-4 {
        grid-template-columns: repeat(4, 1fr);
    }

    /* 3 cartes → 3 colonnes sur desktop */
    .stats-grid.cols-3 {
        grid-template-columns: repeat(3, 1fr);
    }

    /* 2 cartes → 2 colonnes sur desktop */
    .stats-grid.cols-2 {
        grid-template-columns: repeat(2, 1fr);
    }

    /* 5 cartes → 3 + 2 (avec la dernière qui prend 2 colonnes) */
    .stats-grid.cols-5 {
        grid-template-columns: repeat(6, 1fr);
    }
    .stats-grid.cols-5 > * {
        grid-column: span 2;
    }
    .stats-grid.cols-5 > *:nth-child(4),
    .stats-grid.cols-5 > *:nth-child(5) {
        grid-column: span 3;
    }

    /* 6 cartes → 3 + 3 */
    .stats-grid.cols-6 {
        grid-template-columns: repeat(3, 1fr);
    }

    /* 1 carte → pleine largeur */
    .stats-grid.cols-1 {
        grid-template-columns: 1fr;
    }

    /* ============================================
       STOCK MOVEMENTS
       ============================================ */
    .stock-movements-card {
        height: 100%;
    }
    
    .movement-item {
        padding: 1rem;
        border-bottom: 1px solid #ecf0f1;
        transition: background 0.3s ease;
    }
    
    .movement-item:hover {
        background-color: #f8f9fa;
    }
    
    .movement-item:last-child {
        border-bottom: none;
    }
    
    .movement-type {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
    }
    
    .movement-type.purchase_in {
        background-color: rgba(46, 204, 113, 0.1);
        color: var(--success-color);
    }
    
    .movement-type.sale_out {
        background-color: rgba(231, 76, 60, 0.1);
        color: var(--danger-color);
    }
    
    .movement-type.adjustment_in {
        background-color: rgba(52, 152, 219, 0.1);
        color: var(--info-color);
    }
    
    .movement-type.adjustment_out {
        background-color: rgba(243, 156, 18, 0.1);
        color: var(--warning-color);
    }
    
    .movement-type.return_in {
        background-color: rgba(102, 126, 234, 0.1);
        color: #667eea;
    }
    
    .movement-type.return_out {
        background-color: rgba(149, 165, 166, 0.1);
        color: var(--secondary-color);
    }
    
    .product-name {
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 0.25rem;
        word-break: break-word;
    }
    
    .movement-date {
        font-size: 0.85rem;
        color: var(--secondary-color);
    }
    
    .movement-quantity {
        font-weight: 700;
        font-size: 1.1rem;
    }
    
    /* ============================================
       COMPANY INFO
       4 colonnes sur desktop → 12 éléments = 3 lignes
       ============================================ */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
    }
    
    .info-item {
        background: #f8f9fa;
        padding: 1.25rem;
        border-radius: 8px;
        border-left: 4px solid var(--primary-color);
        transition: all 0.3s ease;
        min-width: 0;
    }
    
    .info-item:hover {
        background: #edf2f7;
        transform: translateY(-2px);
    }
    
    .info-label {
        font-size: 0.85rem;
        color: var(--secondary-color);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }
    
    .info-value {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--dark-color);
        margin: 0;
        word-break: break-word;
    }
    
    /* ============================================
       QUICK ACTIONS
       ============================================ */
    .quick-action-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 1.5rem 0.5rem;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        background: white;
        color: var(--dark-color);
        transition: all 0.3s ease;
        text-decoration: none;
        height: 100%;
        min-height: 120px;
        cursor: pointer;
    }
    
    .quick-action-btn:hover {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.2);
        text-decoration: none;
    }
    
    .quick-action-btn i {
        font-size: 2rem;
        margin-bottom: 0.75rem;
    }
    
    /* ============================================
       EMPTY STATES
       ============================================ */
    .empty-state {
        text-align: center;
        padding: 2rem;
        color: var(--secondary-color);
    }
    
    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.3;
    }
    
    /* ============================================
       ANIMATIONS
       ============================================ */
    .fade-in {
        animation: fadeIn 0.5s ease-out forwards;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* ============================================
       BADGES
       ============================================ */
    .badge-status {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
        display: inline-block;
    }
    
    .badge-active {
        background-color: rgba(46, 204, 113, 0.1);
        color: var(--success-color);
    }
    
    .badge-trial {
        background-color: rgba(243, 156, 18, 0.1);
        color: var(--warning-color);
    }
    
    .badge-expired {
        background-color: rgba(231, 76, 60, 0.1);
        color: var(--danger-color);
    }

    /* ============================================
       RESPONSIVE - TABLETTE (max 991px)
       ============================================ */
    @media (max-width: 991.98px) {
        /* 4 cartes → 2 colonnes */
        .stats-grid.cols-4 {
            grid-template-columns: repeat(2, 1fr);
        }
        /* 3 cartes → 2 colonnes */
        .stats-grid.cols-3 {
            grid-template-columns: repeat(2, 1fr);
        }
        /* 5 cartes → 2 colonnes */
        .stats-grid.cols-5 {
            grid-template-columns: repeat(2, 1fr);
        }
        .stats-grid.cols-5 > *,
        .stats-grid.cols-5 > *:nth-child(4),
        .stats-grid.cols-5 > *:nth-child(5) {
            grid-column: span 1;
        }
        /* 6 cartes → 2 colonnes */
        .stats-grid.cols-6 {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .welcome-greeting {
            font-size: 1.6rem;
        }

        /* Info grid → 2 colonnes sur tablette */
        .info-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    /* ============================================
       RESPONSIVE - MOBILE (max 768px)
       ============================================ */
    @media (max-width: 767.98px) {
        .container-fluid {
            padding-left: 0.75rem !important;
            padding-right: 0.75rem !important;
        }

        /* Toutes les grilles → 1 colonne sur mobile */
        .stats-grid.cols-4,
        .stats-grid.cols-3,
        .stats-grid.cols-2,
        .stats-grid.cols-5,
        .stats-grid.cols-6,
        .stats-grid.cols-1 {
            grid-template-columns: 1fr;
        }
        .stats-grid.cols-5 > *,
        .stats-grid.cols-5 > *:nth-child(4),
        .stats-grid.cols-5 > *:nth-child(5) {
            grid-column: span 1;
        }

        /* Welcome card */
        .welcome-card-modern {
            padding: 1.25rem 1rem;
            border-radius: 12px;
        }
        .welcome-greeting {
            font-size: 1.4rem;
            margin-bottom: 0.5rem;
        }
        .welcome-details {
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
        }
        .detail-item {
            font-size: 0.85rem;
            padding: 0.4rem 0.9rem;
            width: 100%;
            justify-content: center;
        }

        /* Dashboard cards */
        .dashboard-card .card-body {
            padding: 1rem;
        }
        .dashboard-card .stat-number {
            font-size: 1.5rem;
        }
        .dashboard-card .stat-subtitle {
            font-size: 0.8rem;
            margin-bottom: 0.5rem;
        }
        .dashboard-card .card-title {
            font-size: 0.8rem;
        }
        .stat-icon-wrapper {
            width: 42px;
            height: 42px;
            font-size: 1.15rem;
        }

        /* Info grid → 1 colonne sur mobile */
        .info-grid {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }
        .info-item {
            padding: 0.85rem;
        }
        .info-value {
            font-size: 0.95rem;
        }
        .info-label {
            font-size: 0.75rem;
        }

        /* Movements */
        .movement-item {
            padding: 0.75rem 0.5rem;
        }
        .movement-type {
            font-size: 0.75rem;
            padding: 0.2rem 0.6rem;
        }
        .product-name {
            font-size: 0.9rem;
        }
        .movement-date {
            font-size: 0.75rem;
        }
        .movement-quantity {
            font-size: 1rem;
        }

        /* Quick actions */
        .quick-action-btn {
            min-height: 90px;
            padding: 1rem 0.5rem;
        }
        .quick-action-btn i {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        /* Page title */
        .page-title {
            font-size: 1.2rem;
        }
        .breadcrumb {
            font-size: 0.8rem;
        }

        /* Empty state */
        .empty-state {
            padding: 1.5rem 1rem;
        }
        .empty-state i {
            font-size: 2rem;
        }

        /* Modals */
        .modal-dialog {
            margin: 0.5rem;
        }
        .guard-period-row {
            flex-wrap: wrap;
            gap: 0.5rem !important;
        }
        .guard-period-row select {
            flex: 1 1 100% !important;
        }
        .guard-period-row input[type=\"time\"] {
            width: calc(50% - 1.5rem) !important;
        }
        .guard-period-row .btn-danger {
            width: 100%;
        }
    }

    /* ============================================
       RESPONSIVE - TRÈS PETITS MOBILES (max 375px)
       ============================================ */
    @media (max-width: 375.98px) {
        .welcome-greeting {
            font-size: 1.2rem;
        }
        .detail-item {
            font-size: 0.75rem;
        }
        .dashboard-card .stat-number {
            font-size: 1.3rem;
        }
        .stat-icon-wrapper {
            width: 36px;
            height: 36px;
            font-size: 1rem;
        }
        .quick-action-btn i {
            font-size: 1.3rem;
        }
    }
</style>
";
        yield from [];
    }

    // line 674
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 678
        $context["hasCashierAccess"] = (($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_CASHIER") || $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN")) || $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_MANAGER"));
        // line 679
        $context["hasStockAccess"] = (($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_STOCK_MANAGER") || $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN")) || $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_MANAGER"));
        // line 680
        $context["hasAdminAccess"] = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN");
        // line 681
        yield "
";
        // line 683
        $context["cardCount"] = 0;
        // line 684
        if ((($tmp = ($context["hasCashierAccess"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            $context["cardCount"] = (($context["cardCount"] ?? null) + 1);
        }
        // line 685
        if ((($tmp = ($context["hasStockAccess"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            $context["cardCount"] = (($context["cardCount"] ?? null) + 1);
        }
        // line 686
        if ((($tmp = ($context["hasAdminAccess"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            $context["cardCount"] = (($context["cardCount"] ?? null) + 1);
        }
        // line 688
        $context["cardCount"] = (($context["cardCount"] ?? null) + 1);
        // line 689
        yield "
";
        // line 691
        $context["mainCardCount"] = 4;
        // line 692
        yield "
<div id=\"layout-wrapper\">
    <div class=\"main-content\">
        <div class=\"page-content\">
            <div class=\"container-fluid\">

                <!-- Breadcrumb -->
                <div class=\"row mb-3\">
                    <div class=\"col-12\">
                        <div class=\"page-title-box d-flex justify-content-between align-items-center flex-wrap gap-2\">
                            <h4 class=\"page-title mb-0\">Tableau de Bord</h4>
                            <ol class=\"breadcrumb m-0\">
                                <li class=\"breadcrumb-item\"><a href=\"";
        // line 704
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\">Accueil</a></li>
                                <li class=\"breadcrumb-item active\">Dashboard</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!-- Welcome Card -->
                <div class=\"row mb-3\">
                    <div class=\"col-12\">
                        <div class=\"welcome-card-modern fade-in\">
                            <div class=\"welcome-content\">
                                <h2 class=\"welcome-greeting\">
                                    ";
        // line 717
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, true, false, 717), "fullName", [], "any", true, true, false, 717)) {
            // line 718
            yield "                                        Bonjour, ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 718), "fullName", [], "any", false, false, false, 718), "html", null, true);
            yield " 👋
                                    ";
        } elseif (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 719
($context["app"] ?? null), "user", [], "any", false, true, false, 719), "companyName", [], "any", true, true, false, 719)) {
            // line 720
            yield "                                        Bonjour, ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 720), "companyName", [], "any", false, false, false, 720), "html", null, true);
            yield " 👋
                                    ";
        } else {
            // line 722
            yield "                                        Bonjour ! 👋
                                    ";
        }
        // line 724
        yield "                                </h2>
                                <div class=\"welcome-details\">
                                    <div class=\"detail-item\">
                                        <i class=\"bi bi-envelope me-2\"></i>
                                        <span>";
        // line 728
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 728), "email", [], "any", false, false, false, 728), "html", null, true);
        yield "</span>
                                    </div>
                                    ";
        // line 730
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, true, false, 730), "employmentDate", [], "any", true, true, false, 730) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 730), "employmentDate", [], "any", false, false, false, 730))) {
            // line 731
            yield "                                        <div class=\"detail-item\">
                                            <i class=\"bi bi-calendar-check me-2\"></i>
                                            <span>Embauché le ";
            // line 733
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 733), "employmentDate", [], "any", false, false, false, 733), "d/m/Y"), "html", null, true);
            yield "</span>
                                        </div>
                                    ";
        }
        // line 736
        yield "                                    ";
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, true, false, 736), "loginAt", [], "any", true, true, false, 736) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 736), "loginAt", [], "any", false, false, false, 736))) {
            // line 737
            yield "                                        ";
            $context["loginDiff"] = CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Twig\Extension\CoreExtension']->convertDate(), "diff", [CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 737), "loginAt", [], "any", false, false, false, 737)], "method", false, false, false, 737);
            // line 738
            yield "                                        ";
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["loginDiff"] ?? null), "d", [], "any", false, false, false, 738) > 0)) {
                // line 739
                yield "                                            ";
                $context["lastLoginText"] = ((("Il y a " . CoreExtension::getAttribute($this->env, $this->source, ($context["loginDiff"] ?? null), "d", [], "any", false, false, false, 739)) . " jour") . (((CoreExtension::getAttribute($this->env, $this->source, ($context["loginDiff"] ?? null), "d", [], "any", false, false, false, 739) > 1)) ? ("s") : ("")));
                // line 740
                yield "                                        ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source, ($context["loginDiff"] ?? null), "h", [], "any", false, false, false, 740) > 0)) {
                // line 741
                yield "                                            ";
                $context["lastLoginText"] = ((("Il y a " . CoreExtension::getAttribute($this->env, $this->source, ($context["loginDiff"] ?? null), "h", [], "any", false, false, false, 741)) . " heure") . (((CoreExtension::getAttribute($this->env, $this->source, ($context["loginDiff"] ?? null), "h", [], "any", false, false, false, 741) > 1)) ? ("s") : ("")));
                // line 742
                yield "                                        ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source, ($context["loginDiff"] ?? null), "i", [], "any", false, false, false, 742) > 0)) {
                // line 743
                yield "                                            ";
                $context["lastLoginText"] = ((("Il y a " . CoreExtension::getAttribute($this->env, $this->source, ($context["loginDiff"] ?? null), "i", [], "any", false, false, false, 743)) . " minute") . (((CoreExtension::getAttribute($this->env, $this->source, ($context["loginDiff"] ?? null), "i", [], "any", false, false, false, 743) > 1)) ? ("s") : ("")));
                // line 744
                yield "                                        ";
            } else {
                // line 745
                yield "                                            ";
                $context["lastLoginText"] = "À l'instant";
                // line 746
                yield "                                        ";
            }
            // line 747
            yield "                                        <div class=\"detail-item\">
                                            <i class=\"bi bi-box-arrow-in-right me-2\"></i>
                                            <span>Dernière connexion : ";
            // line 749
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["lastLoginText"] ?? null), "html", null, true);
            yield "</span>
                                        </div>
                                    ";
        }
        // line 752
        yield "                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Subscription Widget -->
                <div class=\"subscription-widget-container fade-in mb-3\" style=\"animation-delay: 0.2s\">
                    ";
        // line 760
        yield Twig\Extension\CoreExtension::include($this->env, $context, "components/_subscription_widget.html.twig");
        yield "
                </div>

                <!-- ============================================
                     STATS PRINCIPALES (TOUJOURS 4 CARTES)
                     ============================================ -->
                <div class=\"stats-grid cols-4\">
                    <!-- Produits Totaux -->
                    <div class=\"dashboard-card primary-card fade-in\" style=\"animation-delay: 0.1s\">
                        <div class=\"card-body\">
                            <div class=\"card-header\">
                                <div>
                                    <h6 class=\"card-title\">Produits Totaux</h6>
                                    <div class=\"stat-number\">";
        // line 773
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(((CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "total_products", [], "any", true, true, false, 773)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "total_products", [], "any", false, false, false, 773), 0)) : (0)), 0, ",", " "), "html", null, true);
        yield "</div>
                                    <div class=\"stat-subtitle\">Articles en catalogue</div>
                                </div>
                                <div class=\"stat-icon-wrapper\">
                                    <i class=\"bi bi-box-seam\"></i>
                                </div>
                            </div>
                            <div class=\"card-footer\">
                                <a href=\"";
        // line 781
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_product_index");
        yield "\" class=\"text-primary text-decoration-none small\">
                                    <i class=\"bi bi-arrow-right me-1\"></i>
                                    Voir le catalogue
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Ventes Totales -->
                    <div class=\"dashboard-card success-card fade-in\" style=\"animation-delay: 0.2s\">
                        <div class=\"card-body\">
                            <div class=\"card-header\">
                                <div>
                                    <h6 class=\"card-title\">Ventes Totales</h6>
                                    <div class=\"stat-number\">";
        // line 795
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(((CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "total_orders", [], "any", true, true, false, 795)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "total_orders", [], "any", false, false, false, 795), 0)) : (0)), 0, ",", " "), "html", null, true);
        yield "</div>
                                    <div class=\"stat-subtitle\">Transactions complétées</div>
                                </div>
                                <div class=\"stat-icon-wrapper\">
                                    <i class=\"bi bi-cart-check\"></i>
                                </div>
                            </div>
                            <div class=\"card-footer\">
                                <a href=\"";
        // line 803
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_orders_index");
        yield "\" class=\"text-success text-decoration-none small\">
                                    <i class=\"bi bi-arrow-right me-1\"></i>
                                    Voir les ventes
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Chiffre d'Affaires -->
                    <div class=\"dashboard-card info-card fade-in\" style=\"animation-delay: 0.3s\">
                        <div class=\"card-body\">
                            <div class=\"card-header\">
                                <div>
                                    <h6 class=\"card-title\">Chiffre d'Affaires</h6>
                                    <div class=\"stat-number\">";
        // line 817
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(((CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "total_revenue", [], "any", true, true, false, 817)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "total_revenue", [], "any", false, false, false, 817), 0)) : (0)), 0, ",", " "), "html", null, true);
        yield "</div>
                                    <div class=\"stat-subtitle\">FCFA générés</div>
                                </div>
                                <div class=\"stat-icon-wrapper\">
                                    <i class=\"bi bi-currency-exchange\"></i>
                                </div>
                            </div>
                            <div class=\"card-footer\">
                                <a href=\"";
        // line 825
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_financial_report_index");
        yield "\" class=\"text-info text-decoration-none small\">
                                    <i class=\"bi bi-arrow-right me-1\"></i>
                                    Voir rapports
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Clients -->
                    <div class=\"dashboard-card warning-card fade-in\" style=\"animation-delay: 0.4s\">
                        <div class=\"card-body\">
                            <div class=\"card-header\">
                                <div>
                                    <h6 class=\"card-title\">Clients</h6>
                                    <div class=\"stat-number\">";
        // line 839
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(((CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "total_customers", [], "any", true, true, false, 839)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "total_customers", [], "any", false, false, false, 839), 0)) : (0)), 0, ",", " "), "html", null, true);
        yield "</div>
                                    <div class=\"stat-subtitle\">Clients uniques</div>
                                </div>
                                <div class=\"stat-icon-wrapper\">
                                    <i class=\"bi bi-people\"></i>
                                </div>
                            </div>
                            <div class=\"card-footer\">
                                <a href=\"#\" class=\"text-warning text-decoration-none small\">
                                    <i class=\"bi bi-arrow-right me-1\"></i>
                                    Gérer clients
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================
                     STATS CONDITIONNELLES
                     Grille adaptative selon le nombre de cartes visibles
                     ============================================ -->
                ";
        // line 860
        if ((($context["cardCount"] ?? null) > 0)) {
            // line 861
            yield "                <div class=\"stats-grid cols-";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["cardCount"] ?? null), "html", null, true);
            yield "\">
                    
                    ";
            // line 863
            if ((($tmp = ($context["hasCashierAccess"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 864
                yield "                    <!-- Ventes Aujourd'hui -->
                    <div class=\"dashboard-card dark-card fade-in\" style=\"animation-delay: 0.2s\">
                        <div class=\"card-body\">
                            <div class=\"card-header\">
                                <div>
                                    <h6 class=\"card-title\">Ventes Aujourd'hui</h6>
                                    <div class=\"stat-number\">";
                // line 870
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(((CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "today_orders", [], "any", true, true, false, 870)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "today_orders", [], "any", false, false, false, 870), 0)) : (0)), 0, ",", " "), "html", null, true);
                yield "</div>
                                    <div class=\"stat-subtitle\">";
                // line 871
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(((CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "today_revenue", [], "any", true, true, false, 871)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "today_revenue", [], "any", false, false, false, 871), 0)) : (0)), 0, ",", " "), "html", null, true);
                yield " FCFA</div>
                                </div>
                                <div class=\"stat-icon-wrapper\">
                                    <i class=\"bi bi-cash-stack\"></i>
                                </div>
                            </div>
                            <div class=\"card-footer\">
                                <span class=\"badge bg-light text-dark\">En attente: ";
                // line 878
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "pending_orders", [], "any", true, true, false, 878)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "pending_orders", [], "any", false, false, false, 878), 0)) : (0)), "html", null, true);
                yield "</span>
                            </div>
                        </div>
                    </div>
                    ";
            }
            // line 883
            yield "
                    ";
            // line 884
            if ((($tmp = ($context["hasStockAccess"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 885
                yield "                    <!-- Stock Faible -->
                    <div class=\"dashboard-card danger-card fade-in\" style=\"animation-delay: 0.3s\">
                        <div class=\"card-body\">
                            <div class=\"card-header\">
                                <div>
                                    <h6 class=\"card-title\">Stock Faible</h6>
                                    <div class=\"stat-number\">";
                // line 891
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(((CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "low_stock", [], "any", true, true, false, 891)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "low_stock", [], "any", false, false, false, 891), 0)) : (0)), 0, ",", " "), "html", null, true);
                yield "</div>
                                    <div class=\"stat-subtitle\">Produits à réapprovisionner</div>
                                </div>
                                <div class=\"stat-icon-wrapper\">
                                    <i class=\"bi bi-exclamation-triangle\"></i>
                                </div>
                            </div>
                            <div class=\"card-footer\">
                                <a href=\"";
                // line 899
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_stock_report_index");
                yield "\" class=\"text-danger text-decoration-none small\">
                                    <i class=\"bi bi-arrow-right me-1\"></i>
                                    Réapprovisionner
                                </a>
                            </div>
                        </div>
                    </div>
                    ";
            }
            // line 907
            yield "
                    ";
            // line 908
            if ((($tmp = ($context["hasAdminAccess"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 909
                yield "                    <!-- Utilisateurs -->
                    <div class=\"dashboard-card secondary-card fade-in\" style=\"animation-delay: 0.4s\">
                        <div class=\"card-body\">
                            <div class=\"card-header\">
                                <div>
                                    <h6 class=\"card-title\">Utilisateurs</h6>
                                    <div class=\"stat-number\">";
                // line 915
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(((CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "total_users", [], "any", true, true, false, 915)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "total_users", [], "any", false, false, false, 915), 0)) : (0)), 0, ",", " "), "html", null, true);
                yield "</div>
                                    <div class=\"stat-subtitle\">Comptes actifs</div>
                                </div>
                                <div class=\"stat-icon-wrapper\">
                                    <i class=\"bi bi-person-plus\"></i>
                                </div>
                            </div>
                            <div class=\"card-footer\">
                                <a href=\"";
                // line 923
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_user_index");
                yield "\" class=\"text-secondary text-decoration-none small\">
                                    <i class=\"bi bi-arrow-right me-1\"></i>
                                    Gérer utilisateurs
                                </a>
                            </div>
                        </div>
                    </div>
                    ";
            }
            // line 931
            yield "
                    <!-- En Attente (TOUJOURS VISIBLE) -->
                    <div class=\"dashboard-card primary-card fade-in\" style=\"animation-delay: 0.5s\">
                        <div class=\"card-body\">
                            <div class=\"card-header\">
                                <div>
                                    <h6 class=\"card-title\">En Attente</h6>
                                    <div class=\"stat-number\">";
            // line 938
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(((CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "pending_orders", [], "any", true, true, false, 938)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "pending_orders", [], "any", false, false, false, 938), 0)) : (0)), 0, ",", " "), "html", null, true);
            yield "</div>
                                    <div class=\"stat-subtitle\">Commandes à traiter</div>
                                </div>
                                <div class=\"stat-icon-wrapper\">
                                    <i class=\"bi bi-clock-history\"></i>
                                </div>
                            </div>
                            <div class=\"card-footer\">
                                <a href=\"";
            // line 946
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_orders_index");
            yield "\" class=\"text-primary text-decoration-none small\">
                                    <i class=\"bi bi-arrow-right me-1\"></i>
                                    Traiter maintenant
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
                ";
        }
        // line 956
        yield "
                <!-- ============================================
                     STOCK MOVEMENTS & QUICK ACTIONS
                     ============================================ -->
                <div class=\"row g-3\">
                    <!-- Stock Movements -->
                    <div class=\"col-lg-8\">
                        <div class=\"dashboard-card stock-movements-card h-100\">
                            <div class=\"card-body\">
                                <div class=\"d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2\">
                                    <h5 class=\"card-title mb-0\">
                                        <i class=\"bi bi-arrow-left-right text-primary me-2\"></i>
                                        Derniers Mouvements de Stock
                                    </h5>
                                    <a href=\"";
        // line 970
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_stock_movement_index");
        yield "\" class=\"text-primary text-decoration-none small\">
                                        Voir tout <i class=\"bi bi-arrow-right ms-1\"></i>
                                    </a>
                                </div>
                                
                                <div id=\"stockMovements\">
                                    ";
        // line 976
        if (Twig\Extension\CoreExtension::testEmpty(($context["recentMovements"] ?? null))) {
            // line 977
            yield "                                        <div class=\"empty-state\">
                                            <i class=\"bi bi-arrow-left-right\"></i>
                                            <p class=\"mb-0\">Aucun mouvement de stock récent</p>
                                            <small class=\"text-muted\">Les mouvements apparaîtront ici</small>
                                        </div>
                                    ";
        } else {
            // line 983
            yield "                                        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["recentMovements"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["movement"]) {
                // line 984
                yield "                                            <div class=\"movement-item\">
                                                <div class=\"d-flex justify-content-between align-items-start gap-2\">
                                                    <div class=\"flex-grow-1 min-w-0\">
                                                        <div class=\"d-flex align-items-center mb-1 flex-wrap gap-1\">
                                                            ";
                // line 988
                $context["isInMovement"] = CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, $context["movement"], "movementType", [], "any", false, false, false, 988), ["purchase_in", "adjustment_in", "return_in", "transfer_in"]);
                // line 989
                yield "                                                            <span class=\"movement-type ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["movement"], "movementType", [], "any", false, false, false, 989), "html", null, true);
                yield "\">
                                                                <i class=\"bi bi-";
                // line 990
                yield (((($tmp = ($context["isInMovement"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("arrow-down-left") : ("arrow-up-right"));
                yield " me-1\"></i>
                                                                ";
                // line 991
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["movement"], "movementTypeLabel", [], "any", false, false, false, 991), "html", null, true);
                yield "
                                                            </span>
                                                        </div>
                                                        <div class=\"product-name\">";
                // line 994
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["movement"], "product", [], "any", false, false, false, 994), "name", [], "any", false, false, false, 994), "html", null, true);
                yield "</div>
                                                        <div class=\"movement-date\">
                                                            <i class=\"bi bi-calendar me-1\"></i>
                                                            ";
                // line 997
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["movement"], "createdAt", [], "any", false, false, false, 997), "d/m/Y H:i"), "html", null, true);
                yield "
                                                        </div>
                                                    </div>
                                                    <div class=\"text-end flex-shrink-0\">
                                                        ";
                // line 1001
                $context["isPositive"] = CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, $context["movement"], "movementType", [], "any", false, false, false, 1001), ["purchase_in", "adjustment_in", "return_in", "transfer_in"]);
                // line 1002
                yield "                                                        <div class=\"movement-quantity ";
                yield (((($tmp = ($context["isPositive"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("text-success") : ("text-danger"));
                yield "\">
                                                            ";
                // line 1003
                yield (((($tmp = ($context["isPositive"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("+") : ("-"));
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["movement"], "quantity", [], "any", false, false, false, 1003), 0, ",", " "), "html", null, true);
                yield "
                                                        </div>
                                                        <small class=\"text-muted\">";
                // line 1005
                yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["movement"], "product", [], "any", false, true, false, 1005), "unit", [], "any", true, true, false, 1005) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["movement"], "product", [], "any", false, false, false, 1005), "unit", [], "any", false, false, false, 1005)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["movement"], "product", [], "any", false, false, false, 1005), "unit", [], "any", false, false, false, 1005), "html", null, true)) : ("unités"));
                yield "</small>
                                                    </div>
                                                </div>
                                            </div>
                                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['movement'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 1010
            yield "                                    ";
        }
        // line 1011
        yield "                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class=\"col-lg-4\">
                        <div class=\"dashboard-card h-100\">
                            <div class=\"card-body\">
                                <h5 class=\"card-title mb-3\">
                                    <i class=\"bi bi-lightning text-warning me-2\"></i>
                                    Actions Rapides
                                </h5>
                                
                                <div class=\"row g-2\">
                                    ";
        // line 1026
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_CASHIER")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 1027
            yield "                                    <div class=\"col-12\">
                                        <a href=\"";
            // line 1028
            yield (((($tmp = ($context["isRestaurant"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("restaurant_sale_index")) : ($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("retail_sale_index")));
            yield "\" class=\"quick-action-btn w-100 text-decoration-none\">
                                            <i class=\"bi bi-cart-plus text-primary\"></i>
                                            <span class=\"fw-medium\">Nouvelle Vente</span>
                                        </a>
                                    </div>
                                    ";
        }
        // line 1034
        yield "                                    
                                    ";
        // line 1035
        if (($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_MANAGER") || $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN"))) {
            // line 1036
            yield "                                    <div class=\"col-12\">
                                        <a href=\"";
            // line 1037
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_product_new");
            yield "\" class=\"quick-action-btn w-100 text-decoration-none\">
                                            <i class=\"bi bi-plus-circle text-success\"></i>
                                            <span class=\"fw-medium\">Ajouter Produit</span>
                                        </a>
                                    </div>
                                    ";
        }
        // line 1043
        yield "                                    
                                    ";
        // line 1044
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_STOCK_MANAGER")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 1045
            yield "                                    <div class=\"col-12\">
                                        <a href=\"";
            // line 1046
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_stock_adjustment_index");
            yield "\" class=\"quick-action-btn w-100 text-decoration-none\">
                                            <i class=\"bi bi-boxes text-warning\"></i>
                                            <span class=\"fw-medium\">Gérer Stock</span>
                                        </a>
                                    </div>
                                    ";
        }
        // line 1052
        yield "                                    
                                    ";
        // line 1053
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 1054
            yield "                                    <div class=\"col-12\">
                                        <a href=\"";
            // line 1055
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_user_new");
            yield "\" class=\"quick-action-btn w-100 text-decoration-none\">
                                            <i class=\"bi bi-person-plus text-info\"></i>
                                            <span class=\"fw-medium\">Nouvel Utilisateur</span>
                                        </a>
                                    </div>
                                    ";
        }
        // line 1061
        yield "                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================
                     COMPANY INFORMATION (OWNER UNIQUEMENT)
                     Grille de 4 colonnes → 12 éléments = 3 lignes
                     ============================================ -->
                ";
        // line 1071
        if (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, true, false, 1071), "isHmaOwner", [], "any", true, true, false, 1071) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 1071), "isHmaOwner", [], "any", false, false, false, 1071)) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 1071), "hmaServiceId", [], "any", false, false, false, 1071)))) {
            // line 1072
            yield "                <div class=\"row mt-3\">
                    <div class=\"col-12\">
                        <div class=\"dashboard-card\">
                            <div class=\"card-body\">
                                <h5 class=\"card-title mb-4\">
                                    <i class=\"bi bi-building text-primary me-2\"></i>
                                    Informations de l'Entreprise
                                </h5>

                                ";
            // line 1081
            $context["hmaService"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 1081), "hmaServiceId", [], "any", false, false, false, 1081);
            // line 1082
            yield "                                ";
            $context["now"] = $this->extensions['Twig\Extension\CoreExtension']->convertDate();
            // line 1083
            yield "
                                ";
            // line 1087
            yield "                                ";
            $context["isInTrial"] = ( !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "trialEndsAt", [], "any", false, false, false, 1087)) && (CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "trialEndsAt", [], "any", false, false, false, 1087) > ($context["now"] ?? null)));
            // line 1088
            yield "                                ";
            $context["trialDaysRemaining"] = 0;
            // line 1089
            yield "                                ";
            if ((($tmp =  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "trialEndsAt", [], "any", false, false, false, 1089))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 1090
                yield "                                    ";
                $context["trialDaysRemaining"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["now"] ?? null), "diff", [CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "trialEndsAt", [], "any", false, false, false, 1090)], "method", false, false, false, 1090), "days", [], "any", false, false, false, 1090);
                // line 1091
                yield "                                    ";
                if ((CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "trialEndsAt", [], "any", false, false, false, 1091) < ($context["now"] ?? null))) {
                    // line 1092
                    yield "                                        ";
                    $context["trialDaysRemaining"] = 0;
                    // line 1093
                    yield "                                    ";
                }
                // line 1094
                yield "                                ";
            }
            // line 1095
            yield "
                                <div class=\"info-grid\">
                                    ";
            // line 1098
            yield "                                    <div class=\"info-item\">
                                        <div class=\"info-label\">Nom de l'entreprise</div>
                                        <p class=\"info-value\">";
            // line 1100
            yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "companyName", [], "any", true, true, false, 1100) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "companyName", [], "any", false, false, false, 1100)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "companyName", [], "any", false, false, false, 1100), "html", null, true)) : ("Non spécifié"));
            yield "</p>
                                    </div>

                                    <div class=\"info-item\">
                                        <div class=\"info-label\">Email de contact</div>
                                        <p class=\"info-value\">";
            // line 1105
            yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "email", [], "any", true, true, false, 1105) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "email", [], "any", false, false, false, 1105)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "email", [], "any", false, false, false, 1105), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 1105), "email", [], "any", false, false, false, 1105), "html", null, true)));
            yield "</p>
                                    </div>

                                    <div class=\"info-item\">
                                        <div class=\"info-label\">Téléphone</div>
                                        <p class=\"info-value\">";
            // line 1110
            yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "phone", [], "any", true, true, false, 1110) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "phone", [], "any", false, false, false, 1110)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "phone", [], "any", false, false, false, 1110), "html", null, true)) : ("Non spécifié"));
            yield "</p>
                                    </div>

                                    <div class=\"info-item\">
                                        <div class=\"info-label\">Numéro d'abonnement</div>
                                        <p class=\"info-value\">";
            // line 1115
            yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "subscriptionNumber", [], "any", true, true, false, 1115) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "subscriptionNumber", [], "any", false, false, false, 1115)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "subscriptionNumber", [], "any", false, false, false, 1115), "html", null, true)) : ("N/A"));
            yield "</p>
                                    </div>

                                    ";
            // line 1119
            yield "                                    <div class=\"info-item\">
                                        <div class=\"info-label\">Adresse</div>
                                        <p class=\"info-value\">";
            // line 1121
            yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "address", [], "any", true, true, false, 1121) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "address", [], "any", false, false, false, 1121)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "address", [], "any", false, false, false, 1121), "html", null, true)) : ("Non spécifiée"));
            yield "</p>
                                    </div>

                                    <div class=\"info-item\">
                                        <div class=\"info-label\">Ville</div>
                                        <p class=\"info-value\">";
            // line 1126
            yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "city", [], "any", true, true, false, 1126) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "city", [], "any", false, false, false, 1126)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "city", [], "any", false, false, false, 1126), "html", null, true)) : ("Non spécifiée"));
            yield "</p>
                                    </div>

                                    <div class=\"info-item\">
                                        <div class=\"info-label\">Pays</div>
                                        <p class=\"info-value\">";
            // line 1131
            yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "country", [], "any", true, true, false, 1131) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "country", [], "any", false, false, false, 1131)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "country", [], "any", false, false, false, 1131), "html", null, true)) : ("Non spécifié"));
            yield "</p>
                                    </div>

                                    <div class=\"info-item\">
                                        <div class=\"info-label\">📍 Coordonnées GPS</div>
                                        <p class=\"info-value\">
                                            ";
            // line 1137
            if (( !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "longitude", [], "any", false, false, false, 1137)) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "latitude", [], "any", false, false, false, 1137)))) {
                // line 1138
                yield "                                                <span class=\"d-block\">
                                                    <i class=\"bi bi-geo-alt me-1\"></i>
                                                    Lat: ";
                // line 1140
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "latitude", [], "any", false, false, false, 1140), 6, ",", " "), "html", null, true);
                yield "
                                                </span>
                                                <span class=\"d-block\">
                                                    <i class=\"bi bi-geo-alt me-1\"></i>
                                                    Lng: ";
                // line 1144
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "longitude", [], "any", false, false, false, 1144), 6, ",", " "), "html", null, true);
                yield "
                                                </span>
                                            ";
            } else {
                // line 1147
                yield "                                                <span class=\"text-muted\">Non spécifiées</span>
                                            ";
            }
            // line 1149
            yield "                                        </p>
                                    </div>

                                    ";
            // line 1153
            yield "                                    <div class=\"info-item\">
                                        <div class=\"info-label\">Période d'essai</div>
                                        <p class=\"info-value\">
                                            ";
            // line 1156
            if ((null === CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "trialEndsAt", [], "any", false, false, false, 1156))) {
                // line 1157
                yield "                                                ";
                // line 1158
                yield "                                                <span class=\"badge-status badge-active\">
                                                    <i class=\"bi bi-check-circle me-1\"></i>
                                                    Actif
                                                </span>
                                            ";
            } elseif ((($tmp =             // line 1162
($context["isInTrial"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 1163
                yield "                                                ";
                // line 1164
                yield "                                                <span class=\"badge-status badge-trial\">
                                                    <i class=\"bi bi-clock me-1\"></i>
                                                    ";
                // line 1166
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["trialDaysRemaining"] ?? null), "html", null, true);
                yield " jour";
                yield (((($context["trialDaysRemaining"] ?? null) > 1)) ? ("s") : (""));
                yield " restant";
                yield (((($context["trialDaysRemaining"] ?? null) > 1)) ? ("s") : (""));
                yield "
                                                </span>
                                                <small class=\"d-block text-muted mt-1\">
                                                    Fin le ";
                // line 1169
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "trialEndsAt", [], "any", false, false, false, 1169), "d/m/Y"), "html", null, true);
                yield "
                                                </small>
                                            ";
            } else {
                // line 1172
                yield "                                                ";
                // line 1173
                yield "                                                <span class=\"badge-status badge-expired\">
                                                    <i class=\"bi bi-x-circle me-1\"></i>
                                                    Terminée
                                                </span>
                                                <small class=\"d-block text-muted mt-1\">
                                                    Le ";
                // line 1178
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "trialEndsAt", [], "any", false, false, false, 1178), "d/m/Y"), "html", null, true);
                yield "
                                                </small>
                                            ";
            }
            // line 1181
            yield "                                        </p>
                                    </div>

                                    <div class=\"info-item\">
                                        <div class=\"info-label\">Statut</div>
                                        <p class=\"info-value\">
                                            ";
            // line 1187
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "isActive", [], "any", false, false, false, 1187)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 1188
                yield "                                                <span class=\"badge-status badge-active\">
                                                    <i class=\"bi bi-check-circle me-1\"></i>
                                                    Actif
                                                </span>
                                            ";
            } else {
                // line 1193
                yield "                                                <span class=\"badge-status badge-expired\">
                                                    <i class=\"bi bi-x-circle me-1\"></i>
                                                    Inactif
                                                </span>
                                            ";
            }
            // line 1198
            yield "                                        </p>
                                    </div>

                                    <div class=\"info-item\">
                                        <div class=\"info-label\">Plan actuel</div>
                                        <p class=\"info-value\">
                                            ";
            // line 1204
            $context["currentPlan"] = CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "getCurrentPlan", [], "method", false, false, false, 1204);
            // line 1205
            yield "                                            ";
            if ((($context["currentPlan"] ?? null) == "trial")) {
                // line 1206
                yield "                                                <span class=\"badge-status badge-trial\">
                                                    <i class=\"bi bi-hourglass-split me-1\"></i>
                                                    ";
                // line 1208
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "getCurrentPlanLabel", [], "method", false, false, false, 1208), "html", null, true);
                yield "
                                                </span>
                                            ";
            } elseif ((            // line 1210
($context["currentPlan"] ?? null) == "premium")) {
                // line 1211
                yield "                                                <span class=\"badge-status badge-active\">
                                                    <i class=\"bi bi-stars me-1\"></i>
                                                    ";
                // line 1213
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "getCurrentPlanLabel", [], "method", false, false, false, 1213), "html", null, true);
                yield "
                                                </span>
                                            ";
            } elseif ((            // line 1215
($context["currentPlan"] ?? null) == "basic")) {
                // line 1216
                yield "                                                <span class=\"badge-status badge-trial\">
                                                    <i class=\"bi bi-rocket me-1\"></i>
                                                    ";
                // line 1218
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "getCurrentPlanLabel", [], "method", false, false, false, 1218), "html", null, true);
                yield "
                                                </span>
                                            ";
            } else {
                // line 1221
                yield "                                                <span class=\"badge-status\">
                                                    <i class=\"bi bi-gift me-1\"></i>
                                                    ";
                // line 1223
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "getCurrentPlanLabel", [], "method", false, false, false, 1223), "html", null, true);
                yield "
                                                </span>
                                            ";
            }
            // line 1226
            yield "                                        </p>
                                    </div>

                                    <div class=\"info-item\">
                                        <div class=\"info-label\">Date de création</div>
                                        <p class=\"info-value\">
                                            ";
            // line 1232
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "createdAt", [], "any", false, false, false, 1232)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 1233
                yield "                                                ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["hmaService"] ?? null), "createdAt", [], "any", false, false, false, 1233), "d/m/Y"), "html", null, true);
                yield "
                                            ";
            } else {
                // line 1235
                yield "                                                N/A
                                            ";
            }
            // line 1237
            yield "                                        </p>
                                    </div>
                                </div>

                                <div class=\"mt-4 pt-3 border-top d-flex flex-wrap gap-2\">
                                    <a href=\"";
            // line 1242
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_dashboard_hmaservice_edit");
            yield "\" class=\"btn btn-outline-primary btn-sm\">
                                        <i class=\"bi bi-pencil me-1\"></i>
                                        Modifier
                                    </a>
                                    <a href=\"";
            // line 1246
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_dashboard_hmaservice_details");
            yield "\" class=\"btn btn-outline-info btn-sm\">
                                        <i class=\"bi bi-eye me-1\"></i>
                                        Voir les détails
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                ";
        }
        // line 1256
        yield "
            </div>
        </div>
    </div>
</div>

<!-- ============================================
     MODALS
     ============================================ -->

<!-- Modal Visibilité -->
<div class=\"modal fade\" id=\"visibilityConfirmModal\" tabindex=\"-1\" aria-hidden=\"true\">
    <div class=\"modal-dialog modal-dialog-centered modal-dialog-scrollable\">
        <div class=\"modal-content\">
            <div class=\"modal-header ";
        // line 1270
        if ((($context["company"] ?? null) && CoreExtension::getAttribute($this->env, $this->source, ($context["company"] ?? null), "companyPublic", [], "any", false, false, false, 1270))) {
            yield "bg-warning";
        } else {
            yield "bg-success";
        }
        yield " text-white\">
                <h5 class=\"modal-title\">
                    <i class=\"bi bi-shop me-2\"></i>
                    ";
        // line 1273
        if ((($context["company"] ?? null) && CoreExtension::getAttribute($this->env, $this->source, ($context["company"] ?? null), "companyPublic", [], "any", false, false, false, 1273))) {
            // line 1274
            yield "                        Masquer votre boutique
                    ";
        } else {
            // line 1276
            yield "                        Rendre votre boutique visible
                    ";
        }
        // line 1278
        yield "                </h5>
                <button type=\"button\" class=\"btn-close btn-close-white\" data-bs-dismiss=\"modal\"></button>
            </div>
            <div class=\"modal-body text-center py-4\">
                ";
        // line 1282
        if ((($context["company"] ?? null) && CoreExtension::getAttribute($this->env, $this->source, ($context["company"] ?? null), "companyPublic", [], "any", false, false, false, 1282))) {
            // line 1283
            yield "                    <i class=\"bi bi-eye-slash text-warning\" style=\"font-size: 4rem;\"></i>
                    <h4 class=\"mt-3\">Masquer votre boutique ?</h4>
                    <p class=\"text-muted\">
                        Votre boutique ne sera plus visible sur le marketplace.
                    </p>
                ";
        } else {
            // line 1289
            yield "                    <i class=\"bi bi-eye text-success\" style=\"font-size: 4rem;\"></i>
                    <h4 class=\"mt-3\">Rendre votre boutique visible ?</h4>
                    <p class=\"text-muted\">
                        Votre boutique sera visible sur le marketplace.
                    </p>
                ";
        }
        // line 1295
        yield "            </div>
            <div class=\"modal-footer justify-content-center flex-column flex-sm-row gap-2\">
                <button type=\"button\" class=\"btn btn-secondary w-100 w-sm-auto\" data-bs-dismiss=\"modal\">Annuler</button>
                <form method=\"post\" action=\"";
        // line 1298
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_dashboard_toggle_visibility");
        yield "\" class=\"w-100 w-sm-auto\">
                    <input type=\"hidden\" name=\"_token\" value=\"";
        // line 1299
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("toggle_visibility"), "html", null, true);
        yield "\">
                    <input type=\"hidden\" name=\"action\" value=\"";
        // line 1300
        yield (((($context["company"] ?? null) && CoreExtension::getAttribute($this->env, $this->source, ($context["company"] ?? null), "companyPublic", [], "any", false, false, false, 1300))) ? ("hide") : ("show"));
        yield "\">
                    <button type=\"submit\" class=\"btn ";
        // line 1301
        if ((($context["company"] ?? null) && CoreExtension::getAttribute($this->env, $this->source, ($context["company"] ?? null), "companyPublic", [], "any", false, false, false, 1301))) {
            yield "btn-warning";
        } else {
            yield "btn-success";
        }
        yield " w-100\">
                        <i class=\"bi ";
        // line 1302
        if ((($context["company"] ?? null) && CoreExtension::getAttribute($this->env, $this->source, ($context["company"] ?? null), "companyPublic", [], "any", false, false, false, 1302))) {
            yield "bi-eye-slash";
        } else {
            yield "bi-eye";
        }
        yield " me-2\"></i>
                        Confirmer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Périodes de garde -->
<div class=\"modal fade\" id=\"guardPeriodsModal\" tabindex=\"-1\" aria-hidden=\"true\">
    <div class=\"modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable\">
        <div class=\"modal-content\">
            <div class=\"modal-header\" style=\"background: var(--primary-color); color: white;\">
                <h5 class=\"modal-title\">
                    <i class=\"bi bi-clock-history me-2\"></i>
                    Modifier les périodes de garde
                </h5>
                <button type=\"button\" class=\"btn-close btn-close-white\" data-bs-dismiss=\"modal\"></button>
            </div>
            <form method=\"post\" action=\"";
        // line 1322
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_dashboard_guard_periods");
        yield "\">
                <div class=\"modal-body\">
                    <input type=\"hidden\" name=\"_token\" value=\"";
        // line 1324
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("guard_periods"), "html", null, true);
        yield "\">
                    
                    <p class=\"text-muted mb-3\">
                        <i class=\"bi bi-info-circle me-1\"></i>
                        Définissez les jours et horaires de garde.
                    </p>
                    
                    <div id=\"guardPeriodsContainer\">
                        ";
        // line 1332
        $context["guardPeriods"] = (((($tmp = ($context["company"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (((CoreExtension::getAttribute($this->env, $this->source, ($context["company"] ?? null), "guardPeriods", [], "any", true, true, false, 1332)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["company"] ?? null), "guardPeriods", [], "any", false, false, false, 1332), [])) : ([]))) : ([]));
        // line 1333
        yield "                        
                        ";
        // line 1334
        if (Twig\Extension\CoreExtension::testEmpty(($context["guardPeriods"] ?? null))) {
            // line 1335
            yield "                            <div class=\"guard-period-row d-flex gap-2 align-items-center mb-2 flex-wrap\">
                                <select name=\"guard_periods[0][day]\" class=\"form-select\" style=\"flex: 1; min-width: 150px;\">
                                    <option value=\"\">Choisir un jour</option>
                                    <option value=\"monday\">Lundi</option>
                                    <option value=\"tuesday\">Mardi</option>
                                    <option value=\"wednesday\">Mercredi</option>
                                    <option value=\"thursday\">Jeudi</option>
                                    <option value=\"friday\">Vendredi</option>
                                    <option value=\"saturday\">Samedi</option>
                                    <option value=\"sunday\">Dimanche</option>
                                </select>
                                <input type=\"time\" name=\"guard_periods[0][start]\" class=\"form-control\" style=\"width: 120px;\">
                                <input type=\"time\" name=\"guard_periods[0][end]\" class=\"form-control\" style=\"width: 120px;\">
                                <button type=\"button\" class=\"btn btn-danger remove-guard-period\" disabled>
                                    <i class=\"bi bi-trash\"></i>
                                </button>
                            </div>
                        ";
        } else {
            // line 1353
            yield "                            ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["guardPeriods"] ?? null));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["period"]) {
                // line 1354
                yield "                                <div class=\"guard-period-row d-flex gap-2 align-items-center mb-2 flex-wrap\">
                                    <select name=\"guard_periods[";
                // line 1355
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index0", [], "any", false, false, false, 1355), "html", null, true);
                yield "][day]\" class=\"form-select\" style=\"flex: 1; min-width: 150px;\">
                                        <option value=\"\">Choisir un jour</option>
                                        <option value=\"monday\" ";
                // line 1357
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["period"], "day", [], "any", false, false, false, 1357) == "monday")) {
                    yield "selected";
                }
                yield ">Lundi</option>
                                        <option value=\"tuesday\" ";
                // line 1358
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["period"], "day", [], "any", false, false, false, 1358) == "tuesday")) {
                    yield "selected";
                }
                yield ">Mardi</option>
                                        <option value=\"wednesday\" ";
                // line 1359
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["period"], "day", [], "any", false, false, false, 1359) == "wednesday")) {
                    yield "selected";
                }
                yield ">Mercredi</option>
                                        <option value=\"thursday\" ";
                // line 1360
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["period"], "day", [], "any", false, false, false, 1360) == "thursday")) {
                    yield "selected";
                }
                yield ">Jeudi</option>
                                        <option value=\"friday\" ";
                // line 1361
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["period"], "day", [], "any", false, false, false, 1361) == "friday")) {
                    yield "selected";
                }
                yield ">Vendredi</option>
                                        <option value=\"saturday\" ";
                // line 1362
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["period"], "day", [], "any", false, false, false, 1362) == "saturday")) {
                    yield "selected";
                }
                yield ">Samedi</option>
                                        <option value=\"sunday\" ";
                // line 1363
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["period"], "day", [], "any", false, false, false, 1363) == "sunday")) {
                    yield "selected";
                }
                yield ">Dimanche</option>
                                    </select>
                                    <input type=\"time\" name=\"guard_periods[";
                // line 1365
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index0", [], "any", false, false, false, 1365), "html", null, true);
                yield "][start]\" class=\"form-control\" style=\"width: 120px;\" value=\"";
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["period"], "start", [], "any", true, true, false, 1365) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["period"], "start", [], "any", false, false, false, 1365)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["period"], "start", [], "any", false, false, false, 1365), "html", null, true)) : (""));
                yield "\">
                                    <input type=\"time\" name=\"guard_periods[";
                // line 1366
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index0", [], "any", false, false, false, 1366), "html", null, true);
                yield "][end]\" class=\"form-control\" style=\"width: 120px;\" value=\"";
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["period"], "end", [], "any", true, true, false, 1366) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["period"], "end", [], "any", false, false, false, 1366)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["period"], "end", [], "any", false, false, false, 1366), "html", null, true)) : (""));
                yield "\">
                                    <button type=\"button\" class=\"btn btn-danger remove-guard-period\">
                                        <i class=\"bi bi-trash\"></i>
                                    </button>
                                </div>
                            ";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['period'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 1372
            yield "                        ";
        }
        // line 1373
        yield "                    </div>
                    
                    <button type=\"button\" class=\"btn btn-outline-primary btn-sm mt-2\" id=\"addGuardPeriod\">
                        <i class=\"bi bi-plus-circle me-1\"></i>
                        Ajouter une période
                    </button>
                </div>
                <div class=\"modal-footer flex-column flex-sm-row gap-2\">
                    <button type=\"button\" class=\"btn btn-secondary w-100 w-sm-auto\" data-bs-dismiss=\"modal\">Annuler</button>
                    <button type=\"submit\" class=\"btn w-100 w-sm-auto\" style=\"background: var(--primary-color); color: white;\">
                        <i class=\"bi bi-save me-2\"></i>
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

";
        yield from [];
    }

    // line 1394
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1395
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ============================================
    // 1. GESTION DES PÉRIODES DE GARDE
    // ============================================
    const container = document.getElementById('guardPeriodsContainer');
    const addBtn = document.getElementById('addGuardPeriod');
    
    if (container && addBtn) {
        let periodIndex = container.querySelectorAll('.guard-period-row').length || 0;

        function resetRow(row) {
            row.querySelectorAll('select, input').forEach(el => el.value = '');
        }

        function createRow(index) {
            const row = document.createElement('div');
            row.className = 'guard-period-row d-flex gap-2 align-items-center mb-2 flex-wrap';
            row.innerHTML = `
                <select name=\"guard_periods[\${index}][day]\" class=\"form-select\" style=\"flex: 1; min-width: 150px;\">
                    <option value=\"\">Choisir un jour</option>
                    <option value=\"monday\">Lundi</option>
                    <option value=\"tuesday\">Mardi</option>
                    <option value=\"wednesday\">Mercredi</option>
                    <option value=\"thursday\">Jeudi</option>
                    <option value=\"friday\">Vendredi</option>
                    <option value=\"saturday\">Samedi</option>
                    <option value=\"sunday\">Dimanche</option>
                </select>
                <input type=\"time\" name=\"guard_periods[\${index}][start]\" class=\"form-control\" style=\"width: 120px;\">
                <input type=\"time\" name=\"guard_periods[\${index}][end]\" class=\"form-control\" style=\"width: 120px;\">
                <button type=\"button\" class=\"btn btn-danger remove-guard-period\">
                    <i class=\"bi bi-trash\"></i>
                </button>
            `;
            return row;
        }

        addBtn.addEventListener('click', function() {
            const row = createRow(periodIndex);
            container.appendChild(row);
            
            const removeBtn = row.querySelector('.remove-guard-period');
            removeBtn.addEventListener('click', function() {
                const rows = container.querySelectorAll('.guard-period-row');
                if (rows.length > 1) {
                    row.remove();
                } else {
                    resetRow(row);
                }
            });
            
            periodIndex++;
        });

        container.addEventListener('click', function(e) {
            const removeBtn = e.target.closest('.remove-guard-period');
            if (removeBtn && !removeBtn.disabled) {
                const row = removeBtn.closest('.guard-period-row');
                const rows = container.querySelectorAll('.guard-period-row');
                if (rows.length > 1) {
                    row.remove();
                } else {
                    resetRow(row);
                }
            }
        });
    }

    // ============================================
    // 2. COUNTER ANIMATIONS
    // ============================================
    const counters = document.querySelectorAll('.stat-number');
    if (counters.length > 0) {
        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px 0px -100px 0px'
        };

        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    const target = parseInt(element.textContent.replace(/\\s/g, '')) || 0;
                    if (target > 0) {
                        animateCounter(element, target);
                    }
                    counterObserver.unobserve(element);
                }
            });
        }, observerOptions);

        counters.forEach(counter => {
            const value = parseInt(counter.textContent.replace(/\\s/g, ''));
            if (value > 0) {
                counterObserver.observe(counter);
            }
        });

        function animateCounter(element, target) {
            let current = 0;
            const increment = Math.ceil(target / 60);
            const duration = 1500;
            const interval = Math.min(50, duration / 60);
            
            const timer = setInterval(() => {
                current = Math.min(current + increment, target);
                element.textContent = current.toLocaleString('fr-FR');
                
                if (current >= target) {
                    element.textContent = target.toLocaleString('fr-FR');
                    clearInterval(timer);
                }
            }, interval);
        }
    }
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
        return "dashboard/index.html.twig";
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
        return array (  1975 => 1395,  1968 => 1394,  1944 => 1373,  1941 => 1372,  1919 => 1366,  1913 => 1365,  1906 => 1363,  1900 => 1362,  1894 => 1361,  1888 => 1360,  1882 => 1359,  1876 => 1358,  1870 => 1357,  1865 => 1355,  1862 => 1354,  1844 => 1353,  1824 => 1335,  1822 => 1334,  1819 => 1333,  1817 => 1332,  1806 => 1324,  1801 => 1322,  1774 => 1302,  1766 => 1301,  1762 => 1300,  1758 => 1299,  1754 => 1298,  1749 => 1295,  1741 => 1289,  1733 => 1283,  1731 => 1282,  1725 => 1278,  1721 => 1276,  1717 => 1274,  1715 => 1273,  1705 => 1270,  1689 => 1256,  1676 => 1246,  1669 => 1242,  1662 => 1237,  1658 => 1235,  1652 => 1233,  1650 => 1232,  1642 => 1226,  1636 => 1223,  1632 => 1221,  1626 => 1218,  1622 => 1216,  1620 => 1215,  1615 => 1213,  1611 => 1211,  1609 => 1210,  1604 => 1208,  1600 => 1206,  1597 => 1205,  1595 => 1204,  1587 => 1198,  1580 => 1193,  1573 => 1188,  1571 => 1187,  1563 => 1181,  1557 => 1178,  1550 => 1173,  1548 => 1172,  1542 => 1169,  1532 => 1166,  1528 => 1164,  1526 => 1163,  1524 => 1162,  1518 => 1158,  1516 => 1157,  1514 => 1156,  1509 => 1153,  1504 => 1149,  1500 => 1147,  1494 => 1144,  1487 => 1140,  1483 => 1138,  1481 => 1137,  1472 => 1131,  1464 => 1126,  1456 => 1121,  1452 => 1119,  1446 => 1115,  1438 => 1110,  1430 => 1105,  1422 => 1100,  1418 => 1098,  1414 => 1095,  1411 => 1094,  1408 => 1093,  1405 => 1092,  1402 => 1091,  1399 => 1090,  1396 => 1089,  1393 => 1088,  1390 => 1087,  1387 => 1083,  1384 => 1082,  1382 => 1081,  1371 => 1072,  1369 => 1071,  1357 => 1061,  1348 => 1055,  1345 => 1054,  1343 => 1053,  1340 => 1052,  1331 => 1046,  1328 => 1045,  1326 => 1044,  1323 => 1043,  1314 => 1037,  1311 => 1036,  1309 => 1035,  1306 => 1034,  1297 => 1028,  1294 => 1027,  1292 => 1026,  1275 => 1011,  1272 => 1010,  1261 => 1005,  1255 => 1003,  1250 => 1002,  1248 => 1001,  1241 => 997,  1235 => 994,  1229 => 991,  1225 => 990,  1220 => 989,  1218 => 988,  1212 => 984,  1207 => 983,  1199 => 977,  1197 => 976,  1188 => 970,  1172 => 956,  1159 => 946,  1148 => 938,  1139 => 931,  1128 => 923,  1117 => 915,  1109 => 909,  1107 => 908,  1104 => 907,  1093 => 899,  1082 => 891,  1074 => 885,  1072 => 884,  1069 => 883,  1061 => 878,  1051 => 871,  1047 => 870,  1039 => 864,  1037 => 863,  1031 => 861,  1029 => 860,  1005 => 839,  988 => 825,  977 => 817,  960 => 803,  949 => 795,  932 => 781,  921 => 773,  905 => 760,  895 => 752,  889 => 749,  885 => 747,  882 => 746,  879 => 745,  876 => 744,  873 => 743,  870 => 742,  867 => 741,  864 => 740,  861 => 739,  858 => 738,  855 => 737,  852 => 736,  846 => 733,  842 => 731,  840 => 730,  835 => 728,  829 => 724,  825 => 722,  819 => 720,  817 => 719,  812 => 718,  810 => 717,  794 => 704,  780 => 692,  778 => 691,  775 => 689,  773 => 688,  769 => 686,  765 => 685,  761 => 684,  759 => 683,  756 => 681,  754 => 680,  752 => 679,  750 => 678,  743 => 674,  72 => 7,  65 => 6,  54 => 4,  43 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "dashboard/index.html.twig", "C:\\wamp64\\www\\Mes projets en Symfony\\hma_market\\templates\\dashboard\\index.html.twig");
    }
}
