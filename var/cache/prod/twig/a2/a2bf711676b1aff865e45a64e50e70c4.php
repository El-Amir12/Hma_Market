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

/* purchase/show.html.twig */
class __TwigTemplate_35a7358c0f05477571258ca90f155e7b extends Template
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
        yield "Commande ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "purchaseNumber", [], "any", false, false, false, 4), "html", null, true);
        yield " - HMA Market";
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
       VARIABLES GLOBALES
       ============================================ */
    :root {
        --purchase-primary: #0463f1;
        --purchase-primary-dark: #0346b8;
        --purchase-success: #10b981;
        --purchase-warning: #f59e0b;
        --purchase-danger: #ef4444;
        --purchase-info: #3b82f6;
        --purchase-gray-50: #f9fafb;
        --purchase-gray-100: #f3f4f6;
        --purchase-gray-200: #e5e7eb;
        --purchase-gray-500: #6b7280;
        --purchase-gray-700: #374151;
        --purchase-gray-900: #111827;
        --purchase-radius: 1rem;
        --purchase-radius-sm: 0.5rem;
    }

    /* ============================================
       CARTES STATISTIQUES
       ============================================ */
    .stat-card {
        border-radius: var(--purchase-radius);
        transition: all 0.3s ease;
        border: none;
        overflow: hidden;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
    }

    /* ============================================
       TIMELINE HISTORIQUE
       ============================================ */
    .timeline {
        position: relative;
        padding: 1rem 0;
    }
    .timeline-item {
        position: relative;
        padding-left: 3.5rem;
        padding-bottom: 1.75rem;
        border-left: 2px solid var(--purchase-gray-200);
        margin-left: 1.25rem;
    }
    .timeline-item:last-child {
        border-left-color: transparent;
        padding-bottom: 0;
    }
    .timeline-icon {
        position: absolute;
        left: -1.3rem;
        top: 0;
        width: 2.6rem;
        height: 2.6rem;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        z-index: 1;
        transition: all 0.3s ease;
    }
    .timeline-icon i {
        font-size: 1.1rem;
    }
    .timeline-item:hover .timeline-icon {
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    .timeline-content {
        padding-top: 0.25rem;
    }

    /* ============================================
       BADGES ET BOUTONS
       ============================================ */
    .badge-status {
        font-size: 0.85rem;
        padding: 0.4rem 1rem;
        border-radius: 2rem;
        font-weight: 500;
        white-space: nowrap;
    }
    .btn-pdf {
        padding: 0.4rem 1rem;
        font-size: 0.85rem;
        border-radius: var(--purchase-radius-sm);
        white-space: nowrap;
    }
    .badge-issue {
        background-color: #fef3c7;
        color: #92400e;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        white-space: nowrap;
    }
    .badge-issue.status-recovered,
    .badge-issue.status-resolved {
        background-color: #d1fae5;
        color: #065f46;
    }
    .badge-issue.status-pending {
        background-color: #fef3c7;
        color: #92400e;
    }
    .badge-issue.status-rejected {
        background-color: #fee2e2;
        color: #991b1b;
    }
    .btn-view-issue {
        padding: 0.2rem 0.5rem;
        font-size: 0.7rem;
        border-radius: 0.375rem;
        white-space: nowrap;
    }

    /* ============================================
       AVATAR UTILISATEUR
       ============================================ */
    .user-avatar-lg {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        object-fit: cover;
        background: linear-gradient(135deg, #667eea 0%, #0463f1 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden;
        border: 3px solid #fff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    .user-avatar-lg img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .user-avatar-lg i {
        color: white;
    }

    /* ============================================
       LIGNES D'INFORMATION
       ============================================ */
    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.6rem 0;
        border-bottom: 1px solid var(--purchase-gray-100);
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    .info-row:last-child {
        border-bottom: none;
    }
    .info-label {
        color: var(--purchase-gray-500);
        font-size: 0.85rem;
        font-weight: 500;
    }
    .info-value {
        font-weight: 600;
        color: var(--purchase-gray-900);
        text-align: right;
        word-break: break-word;
    }

    /* ============================================
       IMAGE PRODUIT
       ============================================ */
    .table-product-img {
        width: 45px;
        height: 45px;
        object-fit: cover;
        border-radius: var(--purchase-radius-sm);
        flex-shrink: 0;
    }

    /* ============================================
       EMAIL CLIQUABLE
       ============================================ */
    .email-link {
        color: var(--purchase-primary);
        text-decoration: none;
        transition: all 0.2s ease;
        word-break: break-all;
    }
    .email-link:hover {
        color: var(--purchase-primary-dark);
        text-decoration: underline;
    }
    .email-link i {
        font-size: 0.85em;
        margin-left: 0.25rem;
        opacity: 0.6;
    }

    /* ============================================
       CARTES PRODUITS MOBILE (remplace le tableau)
       ============================================ */
    .product-card-mobile {
        border: 1px solid var(--purchase-gray-200);
        border-radius: var(--purchase-radius-sm);
        padding: 0.85rem;
        margin-bottom: 0.75rem;
        background: white;
        transition: all 0.2s ease;
    }
    .product-card-mobile:last-child {
        margin-bottom: 0;
    }
    .product-card-mobile:hover {
        border-color: var(--purchase-primary);
        box-shadow: 0 4px 12px rgba(4, 99, 241, 0.08);
    }
    .product-card-mobile .product-header {
        display: flex;
        gap: 0.75rem;
        align-items: flex-start;
        margin-bottom: 0.75rem;
    }
    .product-card-mobile .product-info {
        flex: 1;
        min-width: 0;
    }
    .product-card-mobile .product-name {
        font-weight: 600;
        color: var(--purchase-gray-900);
        font-size: 0.95rem;
        word-break: break-word;
        line-height: 1.3;
    }
    .product-card-mobile .product-meta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.5rem 1rem;
        padding-top: 0.75rem;
        border-top: 1px dashed var(--purchase-gray-200);
        font-size: 0.85rem;
    }
    .product-card-mobile .meta-item {
        display: flex;
        flex-direction: column;
        gap: 0.15rem;
    }
    .product-card-mobile .meta-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: var(--purchase-gray-500);
        font-weight: 500;
    }
    .product-card-mobile .meta-value {
        font-weight: 600;
        color: var(--purchase-gray-900);
        word-break: break-word;
    }
    .product-card-mobile .meta-value.total {
        color: var(--purchase-primary);
    }
    .product-card-mobile .product-footer {
        margin-top: 0.75rem;
        padding-top: 0.75rem;
        border-top: 1px solid var(--purchase-gray-100);
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        align-items: center;
        justify-content: space-between;
    }

    /* ============================================
       EN-TÊTE ACTIONS MOBILE
       ============================================ */
    .action-buttons-desktop {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    .action-buttons-mobile {
        display: none;
        gap: 0.5rem;
        flex-wrap: wrap;
        width: 100%;
    }
    .action-buttons-mobile .btn {
        flex: 1 1 calc(50% - 0.25rem);
        min-width: 0;
        padding: 0.5rem 0.75rem;
        font-size: 0.8rem;
    }

    /* ============================================
       TABS MOBILE POUR LES CARTES
       ============================================ */
    .mobile-card-tabs {
        display: none;
        border-bottom: 1px solid var(--purchase-gray-200);
        margin-bottom: 1rem;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }
    .mobile-card-tabs::-webkit-scrollbar {
        display: none;
    }
    .mobile-card-tabs .tab-btn {
        padding: 0.65rem 1rem;
        border: none;
        background: transparent;
        color: var(--purchase-gray-500);
        font-weight: 500;
        font-size: 0.85rem;
        white-space: nowrap;
        cursor: pointer;
        border-bottom: 2px solid transparent;
        transition: all 0.2s ease;
    }
    .mobile-card-tabs .tab-btn.active {
        color: var(--purchase-primary);
        border-bottom-color: var(--purchase-primary);
    }

    /* ============================================
       RESPONSIVE MOBILE
       ============================================ */
    @media (max-width: 991.98px) {
        .table-responsive {
            display: none;
        }
        .products-mobile-container {
            display: block !important;
        }
    }

    @media (max-width: 768px) {
        /* Timeline */
        .timeline-item {
            padding-left: 2.75rem;
            margin-left: 0.75rem;
            padding-bottom: 1.5rem;
        }
        .timeline-icon {
            width: 2.2rem;
            height: 2.2rem;
            left: -1.1rem;
        }
        .timeline-icon i {
            font-size: 0.9rem;
        }
        .timeline-content .fs-6 {
            font-size: 0.9rem !important;
        }

        /* Avatars */
        .user-avatar-lg {
            width: 55px;
            height: 55px;
        }

        /* Boutons */
        .btn-pdf {
            padding: 0.35rem 0.75rem;
            font-size: 0.78rem;
        }

        /* Info rows */
        .info-row {
            flex-direction: column;
            align-items: flex-start;
            padding: 0.5rem 0;
        }
        .info-value {
            text-align: left;
            width: 100%;
        }

        /* Titres */
        h1.h2 {
            font-size: 1.15rem;
            line-height: 1.3;
        }
        .fs-2 {
            font-size: 1.3rem !important;
        }

        /* En-tête actions : passer en mode mobile */
        .action-buttons-desktop {
            display: none;
        }
        .action-buttons-mobile {
            display: flex;
        }

        /* Cartes statistiques : masquer l'onglet actif */
        .mobile-card-tabs {
            display: flex;
        }

        /* Container cartes : afficher une seule carte à la fois */
        .cards-stack-mobile .col-12 {
            display: none;
        }
        .cards-stack-mobile .col-12.active {
            display: block;
            animation: fadeInUp 0.3s ease-out both;
        }

        /* Cartes statistiques */
        .stat-card:hover {
            transform: none;
        }

        /* BREADCRUMB */
        .breadcrumb {
            font-size: 0.78rem;
            flex-wrap: wrap;
        }
        .breadcrumb-item {
            word-break: break-word;
        }
    }

    @media (max-width: 480px) {
        .container-fluid {
            padding-left: 0.65rem;
            padding-right: 0.65rem;
        }
        .timeline-item {
            padding-left: 2.5rem;
            margin-left: 0.5rem;
        }
        .timeline-icon {
            width: 2rem;
            height: 2rem;
            left: -1rem;
        }
        .timeline-icon i {
            font-size: 0.8rem;
        }
        .user-avatar-lg {
            width: 48px;
            height: 48px;
        }
        .user-avatar-lg i {
            font-size: 1.2rem !important;
        }
        .product-card-mobile .product-meta {
            grid-template-columns: 1fr;
        }
        .badge-status {
            font-size: 0.75rem;
            padding: 0.35rem 0.75rem;
        }
        h1.h2 {
            font-size: 1rem;
        }
        .btn-pdf {
            font-size: 0.72rem;
            padding: 0.3rem 0.6rem;
        }
        .timeline-content .d-flex {
            flex-direction: column;
            align-items: flex-start !important;
        }
    }

    /* ============================================
       ANIMATIONS
       ============================================ */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animated-card {
        animation: fadeInUp 0.4s ease-out both;
    }
</style>
";
        yield from [];
    }

    // line 501
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 502
        yield "<div class=\"container-fluid py-4\">
    <div class=\"animated-card\">
        <!-- ==============================
             EN-TÊTE
             ============================== -->
        <div class=\"d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3\">
            <div class=\"w-100\">
                <nav aria-label=\"breadcrumb\">
                    <ol class=\"breadcrumb mb-2\">
                        <li class=\"breadcrumb-item\">
                            <a href=\"";
        // line 512
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_dashboard");
        yield "\" class=\"text-decoration-none\">
                                <i class=\"fas fa-tachometer-alt me-1\"></i>
                                <span class=\"d-none d-sm-inline\">Tableau de bord</span>
                                <span class=\"d-inline d-sm-none\">Accueil</span>
                            </a>
                        </li>
                        <li class=\"breadcrumb-item\">
                            <a href=\"";
        // line 519
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("purchase_index");
        yield "\" class=\"text-decoration-none\">
                                <i class=\"fas fa-shopping-cart me-1\"></i> Commandes
                            </a>
                        </li>
                        <li class=\"breadcrumb-item active\">";
        // line 523
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "purchaseNumber", [], "any", false, false, false, 523), "html", null, true);
        yield "</li>
                    </ol>
                </nav>
                <h1 class=\"h2 mb-0 fw-bold\">
                    <i class=\"fas fa-receipt text-primary me-2\"></i>
                    <span class=\"d-none d-sm-inline\">Commande</span>
                    <span class=\"d-inline d-sm-none\">Cmd</span>
                    ";
        // line 530
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "purchaseNumber", [], "any", false, false, false, 530), "html", null, true);
        yield "
                </h1>
                <p class=\"text-muted mt-1 mb-0\">
                    <i class=\"fas fa-calendar-alt me-1\"></i>
                    Créée le ";
        // line 534
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "createdAt", [], "any", false, false, false, 534), "d/m/Y à H:i"), "html", null, true);
        yield "
                </p>
            </div>

            ";
        // line 539
        yield "            <div class=\"action-buttons-desktop\">
                ";
        // line 540
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "bonCommande", [], "any", false, false, false, 540)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 541
            yield "                    <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/bons-commande/" . CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "bonCommande", [], "any", false, false, false, 541))), "html", null, true);
            yield "\" target=\"_blank\" class=\"btn btn-outline-primary btn-pdf\">
                        <i class=\"fas fa-file-pdf me-1\"></i> Bon de commande
                    </a>
                ";
        }
        // line 545
        yield "                ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "recuAchat", [], "any", false, false, false, 545)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 546
            yield "                    <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/recus-achat/" . CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "recuAchat", [], "any", false, false, false, 546))), "html", null, true);
            yield "\" target=\"_blank\" class=\"btn btn-outline-success btn-pdf\">
                        <i class=\"fas fa-file-pdf me-1\"></i> Reçu d'achat
                    </a>
                ";
        }
        // line 550
        yield "                <a href=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("purchase_print", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "id", [], "any", false, false, false, 550)]), "html", null, true);
        yield "\" class=\"btn btn-outline-secondary btn-pdf\" target=\"_blank\">
                    <i class=\"fas fa-print me-1\"></i> Imprimer
                </a>
                ";
        // line 553
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "status", [], "any", false, false, false, 553) == "confirmed")) {
            // line 554
            yield "                    <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("purchase_receive", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "id", [], "any", false, false, false, 554)]), "html", null, true);
            yield "\" class=\"btn btn-success btn-pdf\">
                        <i class=\"fas fa-box-open me-1\"></i> Réceptionner
                    </a>
                    <button type=\"button\" class=\"btn btn-outline-danger btn-pdf\" data-bs-toggle=\"modal\" data-bs-target=\"#cancelModal\">
                        <i class=\"fas fa-ban me-1\"></i> Annuler
                    </button>
                ";
        }
        // line 561
        yield "                <a href=\"";
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("purchase_index");
        yield "\" class=\"btn btn-outline-secondary btn-pdf\">
                    <i class=\"fas fa-arrow-left me-1\"></i> Retour
                </a>
            </div>

            ";
        // line 567
        yield "            <div class=\"action-buttons-mobile\">
                ";
        // line 568
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "bonCommande", [], "any", false, false, false, 568)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 569
            yield "                    <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/bons-commande/" . CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "bonCommande", [], "any", false, false, false, 569))), "html", null, true);
            yield "\" target=\"_blank\" class=\"btn btn-outline-primary btn-pdf\">
                        <i class=\"fas fa-file-pdf me-1\"></i> Bon
                    </a>
                ";
        }
        // line 573
        yield "                ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "recuAchat", [], "any", false, false, false, 573)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 574
            yield "                    <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/recus-achat/" . CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "recuAchat", [], "any", false, false, false, 574))), "html", null, true);
            yield "\" target=\"_blank\" class=\"btn btn-outline-success btn-pdf\">
                        <i class=\"fas fa-file-pdf me-1\"></i> Reçu
                    </a>
                ";
        }
        // line 578
        yield "                <a href=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("purchase_print", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "id", [], "any", false, false, false, 578)]), "html", null, true);
        yield "\" class=\"btn btn-outline-secondary btn-pdf\" target=\"_blank\">
                    <i class=\"fas fa-print me-1\"></i> Imprimer
                </a>
                ";
        // line 581
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "status", [], "any", false, false, false, 581) == "confirmed")) {
            // line 582
            yield "                    <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("purchase_receive", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "id", [], "any", false, false, false, 582)]), "html", null, true);
            yield "\" class=\"btn btn-success btn-pdf\">
                        <i class=\"fas fa-box-open me-1\"></i> Réception
                    </a>
                    <button type=\"button\" class=\"btn btn-outline-danger btn-pdf\" data-bs-toggle=\"modal\" data-bs-target=\"#cancelModal\">
                        <i class=\"fas fa-ban me-1\"></i> Annuler
                    </button>
                ";
        }
        // line 589
        yield "                <a href=\"";
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("purchase_index");
        yield "\" class=\"btn btn-outline-secondary btn-pdf\">
                    <i class=\"fas fa-arrow-left me-1\"></i> Retour
                </a>
            </div>
        </div>

        <!-- ==============================
             TABS MOBILE (navigation entre les 3 cartes)
             ============================== -->
        <div class=\"mobile-card-tabs\">
            <button type=\"button\" class=\"tab-btn active\" data-tab=\"general\">
                <i class=\"fas fa-info-circle me-1\"></i> Général
            </button>
            <button type=\"button\" class=\"tab-btn\" data-tab=\"supplier\">
                <i class=\"fas fa-truck me-1\"></i> Fournisseur
            </button>
            <button type=\"button\" class=\"tab-btn\" data-tab=\"creator\">
                <i class=\"fas fa-user-circle me-1\"></i> Créateur
            </button>
        </div>

        <!-- ==============================
             CARTES PRINCIPALES
             ============================== -->
        <div class=\"row g-4 mb-4 cards-stack-mobile\">
            <!-- Informations générales -->
            <div class=\"col-12 col-md-6 col-lg-4 active\" data-card=\"general\">
                <div class=\"card stat-card shadow-sm h-100\">
                    <div class=\"card-header bg-white py-3 border-0\">
                        <h5 class=\"mb-0 fw-semibold\">
                            <i class=\"fas fa-info-circle text-primary me-2\"></i>Informations générales
                        </h5>
                    </div>
                    <div class=\"card-body pt-0\">
                        <div class=\"d-flex justify-content-between align-items-center mb-3\">
                            <span class=\"badge ";
        // line 624
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "statusBadgeClass", [], "any", false, false, false, 624), "html", null, true);
        yield " badge-status\">
                                <i class=\"fas ";
        // line 625
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "statusIcon", [], "any", false, false, false, 625), "html", null, true);
        yield " me-1\"></i>
                                ";
        // line 626
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "statusLabel", [], "any", false, false, false, 626), "html", null, true);
        yield "
                            </span>
                        </div>
                        <div class=\"info-row\">
                            <span class=\"info-label\">N° commande</span>
                            <span class=\"info-value\">";
        // line 631
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "purchaseNumber", [], "any", false, false, false, 631), "html", null, true);
        yield "</span>
                        </div>
                        <div class=\"info-row\">
                            <span class=\"info-label\">Date création</span>
                            <span class=\"info-value\">";
        // line 635
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "createdAt", [], "any", false, false, false, 635), "d/m/Y H:i"), "html", null, true);
        yield "</span>
                        </div>
                        ";
        // line 637
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "confirmedAt", [], "any", false, false, false, 637)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 638
            yield "                        <div class=\"info-row\">
                            <span class=\"info-label\">Date confirmation</span>
                            <span class=\"info-value text-success\">";
            // line 640
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "confirmedAt", [], "any", false, false, false, 640), "d/m/Y H:i"), "html", null, true);
            yield "</span>
                        </div>
                        ";
        }
        // line 643
        yield "                        ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "receivedAt", [], "any", false, false, false, 643)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 644
            yield "                        <div class=\"info-row\">
                            <span class=\"info-label\">Date réception</span>
                            <span class=\"info-value text-info\">";
            // line 646
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "receivedAt", [], "any", false, false, false, 646), "d/m/Y H:i"), "html", null, true);
            yield "</span>
                        </div>
                        ";
        }
        // line 649
        yield "                        ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "cancelledAt", [], "any", false, false, false, 649)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 650
            yield "                        <div class=\"info-row\">
                            <span class=\"info-label\">Date annulation</span>
                            <span class=\"info-value text-danger\">";
            // line 652
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "cancelledAt", [], "any", false, false, false, 652), "d/m/Y H:i"), "html", null, true);
            yield "</span>
                        </div>
                        <div class=\"info-row\">
                            <span class=\"info-label\">Motif annulation</span>
                            <span class=\"info-value text-danger\">";
            // line 656
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "cancellationReason", [], "any", false, false, false, 656), "html", null, true);
            yield "</span>
                        </div>
                        ";
        }
        // line 659
        yield "                    </div>
                </div>
            </div>

            <!-- Fournisseur (optionnel) -->
            <div class=\"col-12 col-md-6 col-lg-4\" data-card=\"supplier\">
                <div class=\"card stat-card shadow-sm h-100\">
                    <div class=\"card-header bg-white py-3 border-0\">
                        <h5 class=\"mb-0 fw-semibold\">
                            <i class=\"fas fa-truck text-primary me-2\"></i>Fournisseur
                        </h5>
                    </div>
                    <div class=\"card-body pt-0\">
                        ";
        // line 672
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "supplier", [], "any", false, false, false, 672)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 673
            yield "                            <h6 class=\"fw-bold mb-2\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "supplier", [], "any", false, false, false, 673), "name", [], "any", false, false, false, 673), "html", null, true);
            yield "</h6>
                            ";
            // line 674
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "supplier", [], "any", false, false, false, 674), "contactPerson", [], "any", false, false, false, 674)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 675
                yield "                                <p class=\"text-muted small mb-2\">
                                    <i class=\"fas fa-user me-1\"></i> ";
                // line 676
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "supplier", [], "any", false, false, false, 676), "contactPerson", [], "any", false, false, false, 676), "html", null, true);
                yield "
                                </p>
                            ";
            }
            // line 679
            yield "                            <div class=\"info-row\">
                                <span class=\"info-label\">Téléphone</span>
                                <span class=\"info-value\">
                                    ";
            // line 682
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "supplier", [], "any", false, false, false, 682), "phone", [], "any", false, false, false, 682)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 683
                yield "                                        <a href=\"tel:";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "supplier", [], "any", false, false, false, 683), "phone", [], "any", false, false, false, 683), "html", null, true);
                yield "\" class=\"email-link\">
                                            ";
                // line 684
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "supplier", [], "any", false, false, false, 684), "phone", [], "any", false, false, false, 684), "html", null, true);
                yield "
                                        </a>
                                    ";
            } else {
                // line 687
                yield "                                        —
                                    ";
            }
            // line 689
            yield "                                </span>
                            </div>
                            <div class=\"info-row\">
                                <span class=\"info-label\">Email</span>
                                <span class=\"info-value small\">
                                    ";
            // line 694
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "supplier", [], "any", false, false, false, 694), "email", [], "any", false, false, false, 694)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 695
                yield "                                        <a href=\"mailto:";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "supplier", [], "any", false, false, false, 695), "email", [], "any", false, false, false, 695), "html", null, true);
                yield "\" class=\"email-link\">
                                            ";
                // line 696
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "supplier", [], "any", false, false, false, 696), "email", [], "any", false, false, false, 696), "html", null, true);
                yield "
                                            <i class=\"fas fa-external-link-alt\"></i>
                                        </a>
                                    ";
            } else {
                // line 700
                yield "                                        —
                                    ";
            }
            // line 702
            yield "                                </span>
                            </div>
                            <div class=\"info-row\">
                                <span class=\"info-label\">Adresse</span>
                                <span class=\"info-value small\">";
            // line 706
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "supplier", [], "any", false, true, false, 706), "adress", [], "any", true, true, false, 706)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "supplier", [], "any", false, false, false, 706), "adress", [], "any", false, false, false, 706), "—")) : ("—")), "html", null, true);
            yield "</span>
                            </div>
                        ";
        } else {
            // line 709
            yield "                            <div class=\"text-center text-muted py-4\">
                                <i class=\"fas fa-building fa-3x mb-3 opacity-50\"></i>
                                <h6 class=\"mb-1\">Achat interne</h6>
                                <p class=\"small mb-0\">Aucun fournisseur associé à cette commande</p>
                            </div>
                        ";
        }
        // line 715
        yield "                    </div>
                </div>
            </div>

            <!-- Créateur -->
            <div class=\"col-12 col-md-12 col-lg-4\" data-card=\"creator\">
                <div class=\"card stat-card shadow-sm h-100\">
                    <div class=\"card-header bg-white py-3 border-0\">
                        <h5 class=\"mb-0 fw-semibold\">
                            <i class=\"fas fa-user-circle text-primary me-2\"></i>Créateur
                        </h5>
                    </div>
                    <div class=\"card-body pt-0\">
                        <div class=\"d-flex align-items-center mb-3\">
                            <div class=\"user-avatar-lg me-3\">
                                ";
        // line 730
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "user", [], "any", false, false, false, 730), "photo", [], "any", false, false, false, 730)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 731
            yield "                                    <img src=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/users/" . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "user", [], "any", false, false, false, 731), "photo", [], "any", false, false, false, 731))), "html", null, true);
            yield "\" 
                                         alt=\"";
            // line 732
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "user", [], "any", false, false, false, 732), "fullName", [], "any", false, false, false, 732), "html", null, true);
            yield "\"
                                         onerror=\"this.style.display='none'; this.parentElement.innerHTML='<i class=&quot;fas fa-user fa-2x&quot;></i>';\">
                                ";
        } else {
            // line 735
            yield "                                    <i class=\"fas fa-user fa-2x\"></i>
                                ";
        }
        // line 737
        yield "                            </div>
                            <div class=\"flex-grow-1\" style=\"min-width: 0;\">
                                <div class=\"fw-bold fs-5 text-truncate\">";
        // line 739
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "user", [], "any", false, false, false, 739), "fullName", [], "any", false, false, false, 739), "html", null, true);
        yield "</div>
                                ";
        // line 740
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "user", [], "any", false, false, false, 740), "email", [], "any", false, false, false, 740)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 741
            yield "                                    <div class=\"small text-muted text-truncate\">
                                        <i class=\"fas fa-envelope me-1\"></i>
                                        <a href=\"mailto:";
            // line 743
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "user", [], "any", false, false, false, 743), "email", [], "any", false, false, false, 743), "html", null, true);
            yield "?subject=À propos de la commande ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "purchaseNumber", [], "any", false, false, false, 743), "html", null, true);
            yield "\" 
                                           class=\"email-link\"
                                           title=\"Envoyer un email à ";
            // line 745
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "user", [], "any", false, false, false, 745), "fullName", [], "any", false, false, false, 745), "html", null, true);
            yield "\">
                                            ";
            // line 746
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "user", [], "any", false, false, false, 746), "email", [], "any", false, false, false, 746), "html", null, true);
            yield "
                                            <i class=\"fas fa-external-link-alt\"></i>
                                        </a>
                                    </div>
                                ";
        }
        // line 751
        yield "                                ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "user", [], "any", false, false, false, 751), "phone", [], "any", false, false, false, 751)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 752
            yield "                                    <div class=\"small text-muted\">
                                        <i class=\"fas fa-phone me-1\"></i>
                                        <a href=\"tel:";
            // line 754
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "user", [], "any", false, false, false, 754), "phone", [], "any", false, false, false, 754), "html", null, true);
            yield "\" class=\"email-link\">
                                            ";
            // line 755
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "user", [], "any", false, false, false, 755), "phone", [], "any", false, false, false, 755), "html", null, true);
            yield "
                                        </a>
                                    </div>
                                ";
        }
        // line 759
        yield "                            </div>
                        </div>
                        <hr>
                        <div class=\"d-flex justify-content-between align-items-center flex-wrap gap-2\">
                            <span class=\"text-muted\">Total commande</span>
                            <span class=\"fs-2 fw-bold text-primary\">";
        // line 764
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "totalAmount", [], "any", false, false, false, 764), 0, ",", " "), "html", null, true);
        yield " FCFA</span>
                        </div>
                        <div class=\"text-muted small mt-1\">
                            <i class=\"fas fa-box me-1\"></i>
                            ";
        // line 768
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "purchaseItems", [], "any", false, false, false, 768)), "html", null, true);
        yield " produit(s) commandé(s)
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==============================
             HISTORIQUE DES STATUTS
             ============================== -->
        <div class=\"card shadow-sm border-0 mb-4\">
            <div class=\"card-header bg-white py-3\">
                <h5 class=\"mb-0 fw-semibold\">
                    <i class=\"fas fa-history me-2 text-primary\"></i>Historique des statuts
                </h5>
            </div>
            <div class=\"card-body\">
                <div class=\"timeline\">
                    ";
        // line 786
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "statusHistory", [], "any", false, false, false, 786));
        foreach ($context['_seq'] as $context["_key"] => $context["event"]) {
            // line 787
            yield "                        ";
            $context["statusColor"] = (((CoreExtension::getAttribute($this->env, $this->source, $context["event"], "status", [], "any", false, false, false, 787) == "Création")) ? ("primary") : ((((CoreExtension::getAttribute($this->env, $this->source, $context["event"], "status", [], "any", false, false, false, 787) == "Confirmation")) ? ("success") : ((((CoreExtension::getAttribute($this->env, $this->source, $context["event"], "status", [], "any", false, false, false, 787) == "Réception")) ? ("info") : ((((CoreExtension::getAttribute($this->env, $this->source, $context["event"], "status", [], "any", false, false, false, 787) == "Annulation")) ? ("danger") : ("secondary"))))))));
            // line 788
            yield "                        <div class=\"timeline-item\">
                            <div class=\"timeline-icon bg-white border border-";
            // line 789
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["statusColor"] ?? null), "html", null, true);
            yield " shadow-sm\">
                                <i class=\"fas ";
            // line 790
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["event"], "status", [], "any", false, false, false, 790) == "Création")) ? ("fa-plus-circle") : ((((CoreExtension::getAttribute($this->env, $this->source, $context["event"], "status", [], "any", false, false, false, 790) == "Confirmation")) ? ("fa-check-circle") : ((((CoreExtension::getAttribute($this->env, $this->source, $context["event"], "status", [], "any", false, false, false, 790) == "Réception")) ? ("fa-box-open") : ((((CoreExtension::getAttribute($this->env, $this->source, $context["event"], "status", [], "any", false, false, false, 790) == "Annulation")) ? ("fa-ban") : ("fa-edit"))))))));
            yield " text-";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["statusColor"] ?? null), "html", null, true);
            yield "\"></i>
                            </div>
                            <div class=\"timeline-content\">
                                <div class=\"d-flex flex-wrap justify-content-between align-items-start gap-2\">
                                    <strong class=\"fs-6\">";
            // line 794
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["event"], "status", [], "any", false, false, false, 794), "html", null, true);
            yield "</strong>
                                    <small class=\"text-muted\">
                                        <i class=\"far fa-clock me-1\"></i>
                                        ";
            // line 797
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["event"], "date", [], "any", false, false, false, 797), "d/m/Y H:i"), "html", null, true);
            yield "
                                    </small>
                                </div>

                                <div class=\"d-flex align-items-center gap-2 mt-2 flex-wrap\">
                                    ";
            // line 802
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["event"], "by", [], "any", false, false, false, 802)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 803
                yield "                                        <div class=\"user-avatar-sm\" style=\"width: 32px; height: 32px; border-radius: 50%; overflow: hidden; flex-shrink: 0; border: 2px solid #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.1);\">
                                            ";
                // line 804
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["event"], "by", [], "any", false, false, false, 804), "photo", [], "any", false, false, false, 804)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 805
                    yield "                                                <img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/users/" . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["event"], "by", [], "any", false, false, false, 805), "photo", [], "any", false, false, false, 805))), "html", null, true);
                    yield "\" 
                                                     alt=\"";
                    // line 806
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["event"], "by", [], "any", false, false, false, 806), "fullName", [], "any", false, false, false, 806), "html", null, true);
                    yield "\"
                                                     style=\"width: 100%; height: 100%; object-fit: cover;\"
                                                     onerror=\"this.style.display='none'; this.parentElement.innerHTML='<div style=&quot;width:100%;height:100%;background:linear-gradient(135deg, #667eea 0%, #0463f1 100%);display:flex;align-items:center;justify-content:center;color:white;font-size:0.8rem;&quot;><i class=&quot;fas fa-user&quot;></i></div>';\">
                                            ";
                } else {
                    // line 810
                    yield "                                                <div style=\"width: 100%; height: 100%; background: linear-gradient(135deg, #667eea 0%, #0463f1 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 0.8rem;\">
                                                    <i class=\"fas fa-user\"></i>
                                                </div>
                                            ";
                }
                // line 814
                yield "                                        </div>
                                        <div class=\"small text-muted\">
                                            <span class=\"fw-medium\">";
                // line 816
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["event"], "by", [], "any", false, false, false, 816), "fullName", [], "any", false, false, false, 816), "html", null, true);
                yield "</span>
                                            ";
                // line 817
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["event"], "by", [], "any", false, false, false, 817), "email", [], "any", false, false, false, 817)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 818
                    yield "                                                <span class=\"text-muted mx-1\">•</span>
                                                <a href=\"mailto:";
                    // line 819
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["event"], "by", [], "any", false, false, false, 819), "email", [], "any", false, false, false, 819), "html", null, true);
                    yield "?subject=À propos de la commande ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "purchaseNumber", [], "any", false, false, false, 819), "html", null, true);
                    yield "\" 
                                                   class=\"email-link small\"
                                                   title=\"Envoyer un email à ";
                    // line 821
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["event"], "by", [], "any", false, false, false, 821), "fullName", [], "any", false, false, false, 821), "html", null, true);
                    yield "\">
                                                    <i class=\"fas fa-envelope me-1\"></i><span class=\"d-none d-sm-inline\">";
                    // line 822
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["event"], "by", [], "any", false, false, false, 822), "email", [], "any", false, false, false, 822), "html", null, true);
                    yield "</span>
                                                </a>
                                            ";
                }
                // line 825
                yield "                                        </div>
                                    ";
            } else {
                // line 827
                yield "                                        <div class=\"small text-muted\">
                                            <i class=\"fas fa-robot me-1\"></i> Système
                                        </div>
                                    ";
            }
            // line 831
            yield "                                </div>

                                ";
            // line 833
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["event"], "reason", [], "any", true, true, false, 833) && CoreExtension::getAttribute($this->env, $this->source, $context["event"], "reason", [], "any", false, false, false, 833))) {
                // line 834
                yield "                                    <div class=\"small text-danger mt-2 p-2\" style=\"background: #fef2f2; border-radius: 6px;\">
                                        <i class=\"fas fa-comment me-1\"></i> <strong>Motif :</strong> ";
                // line 835
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["event"], "reason", [], "any", false, false, false, 835), "html", null, true);
                yield "
                                    </div>
                                ";
            }
            // line 838
            yield "                            </div>
                        </div>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['event'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 841
        yield "                </div>
            </div>
        </div>

        <!-- ==============================
             PRODUITS COMMANDÉS
             ============================== -->
        <div class=\"card shadow-sm border-0\">
            <div class=\"card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2\">
                <h5 class=\"mb-0 fw-semibold\">
                    <i class=\"fas fa-boxes me-2 text-primary\"></i>Produits commandés
                </h5>
                <span class=\"badge bg-primary\">";
        // line 853
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "purchaseItems", [], "any", false, false, false, 853)), "html", null, true);
        yield " article(s)</span>
            </div>

            ";
        // line 857
        yield "            <div class=\"table-responsive\">
                <table class=\"table table-hover mb-0 align-middle\">
                    <thead class=\"table-light\">
                        <tr>
                            <th style=\"width: 30%\">Produit</th>
                            <th style=\"width: 12%\" class=\"d-none d-md-table-cell\">Code-barres</th>
                            <th style=\"width: 8%\" class=\"text-center\">Qté</th>
                            <th style=\"width: 12%\" class=\"text-end\">P.U.</th>
                            <th style=\"width: 12%\" class=\"text-end\">Total</th>
                            <th style=\"width: 13%\" class=\"d-none d-lg-table-cell\">Lot</th>
                            <th style=\"width: 13%\">Problème</th>
                        </tr>
                    </thead>
                    <tbody>
                        ";
        // line 871
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "purchaseItems", [], "any", false, false, false, 871));
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            // line 872
            yield "                            ";
            $context["creditNote"] = (((CoreExtension::getAttribute($this->env, $this->source, ($context["creditNotesByItemId"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 872), [], "array", true, true, false, 872) &&  !(null === (($_v0 = ($context["creditNotesByItemId"] ?? null)) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0[CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 872)] ?? null) : null)))) ? ((($_v1 = ($context["creditNotesByItemId"] ?? null)) && is_array($_v1) || $_v1 instanceof ArrayAccess ? ($_v1[CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 872)] ?? null) : null)) : (null));
            // line 873
            yield "                            <tr>
                                <td>
                                    <div class=\"d-flex align-items-center\">
                                        ";
            // line 876
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "product", [], "any", false, false, false, 876), "image", [], "any", false, false, false, 876) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "product", [], "any", false, false, false, 876), "image", [], "any", false, false, false, 876) != "default-product.png"))) {
                // line 877
                yield "                                            <img src=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/products/" . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "product", [], "any", false, false, false, 877), "image", [], "any", false, false, false, 877))), "html", null, true);
                yield "\" 
                                                 alt=\"";
                // line 878
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "product", [], "any", false, false, false, 878), "name", [], "any", false, false, false, 878), "html", null, true);
                yield "\"
                                                 class=\"table-product-img me-2\">
                                        ";
            } else {
                // line 881
                yield "                                            <div class=\"table-product-img bg-light d-flex align-items-center justify-content-center me-2\">
                                                <i class=\"fas fa-box text-secondary\"></i>
                                            </div>
                                        ";
            }
            // line 885
            yield "                                        <div>
                                            <div class=\"fw-semibold\">";
            // line 886
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "product", [], "any", false, false, false, 886), "name", [], "any", false, false, false, 886), "html", null, true);
            yield "</div>
                                            ";
            // line 887
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "product", [], "any", false, false, false, 887), "hasExpiryDate", [], "any", false, false, false, 887)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 888
                yield "                                                <span class=\"badge bg-warning text-dark mt-1\">
                                                    <i class=\"fas fa-calendar-alt me-1\"></i>Périssable
                                                </span>
                                            ";
            }
            // line 892
            yield "                                        </div>
                                    </div>
                                </td>
                                <td class=\"d-none d-md-table-cell\">
                                    <code class=\"small\">";
            // line 896
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "product", [], "any", false, false, false, 896), "barcode", [], "any", false, false, false, 896), "html", null, true);
            yield "</code>
                                </td>
                                <td class=\"text-center\">";
            // line 898
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 898), "html", null, true);
            yield "</td>
                                <td class=\"text-end\">";
            // line 899
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "unitPrice", [], "any", false, false, false, 899), 0, ",", " "), "html", null, true);
            yield " FCFA</td>
                                <td class=\"text-end fw-bold text-primary\">";
            // line 900
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "totalPrice", [], "any", false, false, false, 900), 0, ",", " "), "html", null, true);
            yield " FCFA</td>
                                <td class=\"d-none d-lg-table-cell\">
                                    ";
            // line 902
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "batchNumber", [], "any", false, false, false, 902)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 903
                yield "                                        <span class=\"badge bg-secondary\">
                                            <i class=\"fas fa-tag me-1\"></i>";
                // line 904
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "batchNumber", [], "any", false, false, false, 904), "html", null, true);
                yield "
                                        </span>
                                    ";
            } else {
                // line 907
                yield "                                        <span class=\"text-muted\">—</span>
                                    ";
            }
            // line 909
            yield "                                </td>
                                <td>
                                    ";
            // line 911
            if ((($tmp = ($context["creditNote"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 912
                yield "                                        ";
                $context["statusClass"] = ("status-" . Twig\Extension\CoreExtension::lower($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["creditNote"] ?? null), "status", [], "any", false, false, false, 912)));
                // line 913
                yield "                                        <div class=\"d-flex align-items-center gap-2 flex-wrap\">
                                            <span class=\"badge-issue ";
                // line 914
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["statusClass"] ?? null), "html", null, true);
                yield "\">
                                                ";
                // line 915
                if (CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, ($context["creditNote"] ?? null), "status", [], "any", false, false, false, 915), ["recovered", "resolved"])) {
                    // line 916
                    yield "                                                    <i class=\"fas fa-check-circle\"></i>
                                                ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 917
($context["creditNote"] ?? null), "status", [], "any", false, false, false, 917) == "pending")) {
                    // line 918
                    yield "                                                    <i class=\"fas fa-clock\"></i>
                                                ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 919
($context["creditNote"] ?? null), "status", [], "any", false, false, false, 919) == "rejected")) {
                    // line 920
                    yield "                                                    <i class=\"fas fa-times-circle\"></i>
                                                ";
                } else {
                    // line 922
                    yield "                                                    <i class=\"fas fa-exclamation-triangle\"></i>
                                                ";
                }
                // line 924
                yield "                                                ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, ($context["creditNote"] ?? null), "status", [], "any", false, false, false, 924), ["_" => " "])), "html", null, true);
                yield "
                                            </span>
                                            <a href=\"";
                // line 926
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_supplier_credit_note_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["creditNote"] ?? null), "id", [], "any", false, false, false, 926)]), "html", null, true);
                yield "\" 
                                               class=\"btn btn-sm btn-outline-danger btn-view-issue\"
                                               target=\"_blank\">
                                                <i class=\"fas fa-eye me-1\"></i> Voir
                                            </a>
                                        </div>
                                    ";
            } else {
                // line 933
                yield "                                        <span class=\"text-muted small\">
                                            <i class=\"fas fa-check-circle text-success me-1\"></i>Aucun problème
                                        </span>
                                    ";
            }
            // line 937
            yield "                                </td>
                            </tr>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 940
        yield "                    </tbody>
                    <tfoot class=\"table-light\">
                        <tr>
                            <td colspan=\"5\" class=\"text-end fw-bold fs-6\">Total général</td>
                            <td colspan=\"2\" class=\"text-end\">
                                <span class=\"fs-4 fw-bold text-primary\">";
        // line 945
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "totalAmount", [], "any", false, false, false, 945), 0, ",", " "), "html", null, true);
        yield " FCFA</span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            ";
        // line 953
        yield "            <div class=\"products-mobile-container p-3\" style=\"display: none;\">
                ";
        // line 954
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "purchaseItems", [], "any", false, false, false, 954));
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            // line 955
            yield "                    ";
            $context["creditNote"] = (((CoreExtension::getAttribute($this->env, $this->source, ($context["creditNotesByItemId"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 955), [], "array", true, true, false, 955) &&  !(null === (($_v2 = ($context["creditNotesByItemId"] ?? null)) && is_array($_v2) || $_v2 instanceof ArrayAccess ? ($_v2[CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 955)] ?? null) : null)))) ? ((($_v3 = ($context["creditNotesByItemId"] ?? null)) && is_array($_v3) || $_v3 instanceof ArrayAccess ? ($_v3[CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 955)] ?? null) : null)) : (null));
            // line 956
            yield "                    <div class=\"product-card-mobile\">
                        <div class=\"product-header\">
                            ";
            // line 958
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "product", [], "any", false, false, false, 958), "image", [], "any", false, false, false, 958) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "product", [], "any", false, false, false, 958), "image", [], "any", false, false, false, 958) != "default-product.png"))) {
                // line 959
                yield "                                <img src=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/products/" . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "product", [], "any", false, false, false, 959), "image", [], "any", false, false, false, 959))), "html", null, true);
                yield "\" 
                                     alt=\"";
                // line 960
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "product", [], "any", false, false, false, 960), "name", [], "any", false, false, false, 960), "html", null, true);
                yield "\"
                                     class=\"table-product-img\">
                            ";
            } else {
                // line 963
                yield "                                <div class=\"table-product-img bg-light d-flex align-items-center justify-content-center\">
                                    <i class=\"fas fa-box text-secondary\"></i>
                                </div>
                            ";
            }
            // line 967
            yield "                            <div class=\"product-info\">
                                <div class=\"product-name\">";
            // line 968
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "product", [], "any", false, false, false, 968), "name", [], "any", false, false, false, 968), "html", null, true);
            yield "</div>
                                <div class=\"mt-1 d-flex flex-wrap gap-1\">
                                    ";
            // line 970
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "product", [], "any", false, false, false, 970), "barcode", [], "any", false, false, false, 970)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 971
                yield "                                        <code class=\"small\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "product", [], "any", false, false, false, 971), "barcode", [], "any", false, false, false, 971), "html", null, true);
                yield "</code>
                                    ";
            }
            // line 973
            yield "                                    ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "product", [], "any", false, false, false, 973), "hasExpiryDate", [], "any", false, false, false, 973)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 974
                yield "                                        <span class=\"badge bg-warning text-dark\">
                                            <i class=\"fas fa-calendar-alt me-1\"></i>Périssable
                                        </span>
                                    ";
            }
            // line 978
            yield "                                </div>
                            </div>
                        </div>

                        <div class=\"product-meta\">
                            <div class=\"meta-item\">
                                <span class=\"meta-label\">Quantité</span>
                                <span class=\"meta-value\">";
            // line 985
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 985), "html", null, true);
            yield "</span>
                            </div>
                            <div class=\"meta-item\">
                                <span class=\"meta-label\">Prix unitaire</span>
                                <span class=\"meta-value\">";
            // line 989
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "unitPrice", [], "any", false, false, false, 989), 0, ",", " "), "html", null, true);
            yield " FCFA</span>
                            </div>
                            <div class=\"meta-item\">
                                <span class=\"meta-label\">Total ligne</span>
                                <span class=\"meta-value total\">";
            // line 993
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "totalPrice", [], "any", false, false, false, 993), 0, ",", " "), "html", null, true);
            yield " FCFA</span>
                            </div>
                            <div class=\"meta-item\">
                                <span class=\"meta-label\">Lot</span>
                                <span class=\"meta-value\">
                                    ";
            // line 998
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "batchNumber", [], "any", false, false, false, 998)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 999
                yield "                                        <span class=\"badge bg-secondary\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "batchNumber", [], "any", false, false, false, 999), "html", null, true);
                yield "</span>
                                    ";
            } else {
                // line 1001
                yield "                                        —
                                    ";
            }
            // line 1003
            yield "                                </span>
                            </div>
                        </div>

                        <div class=\"product-footer\">
                            ";
            // line 1008
            if ((($tmp = ($context["creditNote"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 1009
                yield "                                ";
                $context["statusClass"] = ("status-" . Twig\Extension\CoreExtension::lower($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["creditNote"] ?? null), "status", [], "any", false, false, false, 1009)));
                // line 1010
                yield "                                <span class=\"badge-issue ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["statusClass"] ?? null), "html", null, true);
                yield "\">
                                    ";
                // line 1011
                if (CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, ($context["creditNote"] ?? null), "status", [], "any", false, false, false, 1011), ["recovered", "resolved"])) {
                    // line 1012
                    yield "                                        <i class=\"fas fa-check-circle\"></i>
                                    ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 1013
($context["creditNote"] ?? null), "status", [], "any", false, false, false, 1013) == "pending")) {
                    // line 1014
                    yield "                                        <i class=\"fas fa-clock\"></i>
                                    ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 1015
($context["creditNote"] ?? null), "status", [], "any", false, false, false, 1015) == "rejected")) {
                    // line 1016
                    yield "                                        <i class=\"fas fa-times-circle\"></i>
                                    ";
                } else {
                    // line 1018
                    yield "                                        <i class=\"fas fa-exclamation-triangle\"></i>
                                    ";
                }
                // line 1020
                yield "                                    ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, ($context["creditNote"] ?? null), "status", [], "any", false, false, false, 1020), ["_" => " "])), "html", null, true);
                yield "
                                </span>
                                <a href=\"";
                // line 1022
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_supplier_credit_note_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["creditNote"] ?? null), "id", [], "any", false, false, false, 1022)]), "html", null, true);
                yield "\" 
                                   class=\"btn btn-sm btn-outline-danger btn-view-issue\"
                                   target=\"_blank\">
                                    <i class=\"fas fa-eye me-1\"></i> Voir l'avoir
                                </a>
                            ";
            } else {
                // line 1028
                yield "                                <span class=\"text-muted small\">
                                    <i class=\"fas fa-check-circle text-success me-1\"></i>Aucun problème
                                </span>
                            ";
            }
            // line 1032
            yield "                        </div>
                    </div>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 1035
        yield "
                <div class=\"mt-3 p-3 rounded\" style=\"background: var(--purchase-gray-50); border: 1px solid var(--purchase-gray-200);\">
                    <div class=\"d-flex justify-content-between align-items-center\">
                        <span class=\"fw-bold\">Total général</span>
                        <span class=\"fs-4 fw-bold text-primary\">";
        // line 1039
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "totalAmount", [], "any", false, false, false, 1039), 0, ",", " "), "html", null, true);
        yield " FCFA</span>
                    </div>
                </div>
            </div>
        </div>

        ";
        // line 1045
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "notes", [], "any", false, false, false, 1045)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 1046
            yield "        <div class=\"card shadow-sm border-0 mt-4\">
            <div class=\"card-header bg-white py-3\">
                <h5 class=\"mb-0 fw-semibold\">
                    <i class=\"fas fa-sticky-note me-2 text-primary\"></i>Notes
                </h5>
            </div>
            <div class=\"card-body bg-light\">
                <p class=\"mb-0\">";
            // line 1053
            yield Twig\Extension\CoreExtension::nl2br($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "notes", [], "any", false, false, false, 1053), "html", null, true));
            yield "</p>
            </div>
        </div>
        ";
        }
        // line 1057
        yield "    </div>
</div>

<!-- ==============================
     MODAL ANNULATION
     ============================== -->
<div class=\"modal fade\" id=\"cancelModal\" tabindex=\"-1\">
    <div class=\"modal-dialog modal-dialog-centered\">
        <div class=\"modal-content\">
            <div class=\"modal-header bg-danger text-white\">
                <h5 class=\"modal-title\">
                    <i class=\"fas fa-ban me-2\"></i> Annuler la commande
                </h5>
                <button type=\"button\" class=\"btn-close btn-close-white\" data-bs-dismiss=\"modal\"></button>
            </div>
            <form action=\"";
        // line 1072
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("purchase_cancel", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "id", [], "any", false, false, false, 1072)]), "html", null, true);
        yield "\" method=\"POST\">
                <div class=\"modal-body\">
                    <div class=\"alert alert-warning mb-3\">
                        <i class=\"fas fa-exclamation-triangle me-2\"></i>
                        ";
        // line 1076
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "supplier", [], "any", false, false, false, 1076)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 1077
            yield "                            L'annulation enverra une notification au fournisseur.
                        ";
        } else {
            // line 1079
            yield "                            Confirmez-vous l'annulation de cet achat interne ?
                        ";
        }
        // line 1081
        yield "                    </div>
                    <div class=\"mb-3\">
                        <label for=\"cancelReason\" class=\"form-label fw-bold\">
                            Motif d'annulation <span class=\"text-danger\">*</span>
                        </label>
                        <textarea class=\"form-control\" id=\"cancelReason\" name=\"reason\" rows=\"4\" 
                                  placeholder=\"Veuillez expliquer le motif de l'annulation...\"
                                  required></textarea>
                        <div class=\"form-text\">
                            <i class=\"fas fa-info-circle me-1\"></i>
                            ";
        // line 1091
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "supplier", [], "any", false, false, false, 1091)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 1092
            yield "                                Ce motif sera visible par le fournisseur.
                            ";
        } else {
            // line 1094
            yield "                                Ce motif sera enregistré dans l'historique.
                            ";
        }
        // line 1096
        yield "                        </div>
                    </div>
                </div>
                <div class=\"modal-footer\">
                    <button type=\"button\" class=\"btn btn-secondary\" data-bs-dismiss=\"modal\">Fermer</button>
                    <button type=\"submit\" class=\"btn btn-danger\">Confirmer l'annulation</button>
                </div>
            </form>
        </div>
    </div>
</div>
";
        yield from [];
    }

    // line 1109
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1110
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ============================================
        // 1. ANIMATION DES CARTES
        // ============================================
        const cards = document.querySelectorAll('.stat-card');
        cards.forEach((card, index) => {
            card.style.animationDelay = (index * 0.1) + 's';
            card.classList.add('animated-card');
        });

        // ============================================
        // 2. TABS MOBILE POUR LES CARTES
        // ============================================
        const tabButtons = document.querySelectorAll('.mobile-card-tabs .tab-btn');
        const cardColumns = document.querySelectorAll('.cards-stack-mobile > [data-card]');

        tabButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const targetTab = this.dataset.tab;

                // Mettre à jour l'état actif des boutons
                tabButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                // Afficher la carte correspondante
                cardColumns.forEach(col => {
                    if (col.dataset.card === targetTab) {
                        col.classList.add('active');
                    } else {
                        col.classList.remove('active');
                    }
                });

                // Scroll doux vers le haut des cartes (utile sur mobile)
                if (window.innerWidth <= 768) {
                    const cardsRow = document.querySelector('.cards-stack-mobile');
                    if (cardsRow) {
                        const yOffset = cardsRow.getBoundingClientRect().top + window.pageYOffset - 80;
                        window.scrollTo({ top: yOffset, behavior: 'smooth' });
                    }
                }
            });
        });

        // ============================================
        // 3. GESTION RESPONSIVE : forcer une carte active au chargement
        // ============================================
        function setResponsiveCardDisplay() {
            const isMobile = window.innerWidth <= 768;
            const cardsRow = document.querySelector('.cards-stack-mobile');
            const tabs = document.querySelector('.mobile-card-tabs');

            if (isMobile) {
                // En mobile : afficher uniquement la carte active
                if (tabs) tabs.style.display = 'flex';
                let hasActive = false;
                cardColumns.forEach(col => {
                    if (col.classList.contains('active')) hasActive = true;
                });
                // Si aucune carte n'est active, activer la première
                if (!hasActive && cardColumns.length > 0) {
                    cardColumns[0].classList.add('active');
                    if (tabButtons.length > 0) tabButtons[0].classList.add('active');
                }
            } else {
                // En desktop : toutes les cartes sont visibles
                if (tabs) tabs.style.display = 'none';
                cardColumns.forEach(col => col.classList.remove('active'));
            }
        }

        setResponsiveCardDisplay();

        // Réagir au redimensionnement (debounce léger)
        let resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(setResponsiveCardDisplay, 200);
        });

        // ============================================
        // 4. FOCUS AUTOMATIQUE SUR LE TEXTAREA D'ANNULATION
        // ============================================
        const cancelModal = document.getElementById('cancelModal');
        if (cancelModal) {
            cancelModal.addEventListener('shown.bs.modal', function() {
                const textarea = document.getElementById('cancelReason');
                if (textarea) textarea.focus();
            });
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
        return "purchase/show.html.twig";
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
        return array (  1669 => 1110,  1662 => 1109,  1646 => 1096,  1642 => 1094,  1638 => 1092,  1636 => 1091,  1624 => 1081,  1620 => 1079,  1616 => 1077,  1614 => 1076,  1607 => 1072,  1590 => 1057,  1583 => 1053,  1574 => 1046,  1572 => 1045,  1563 => 1039,  1557 => 1035,  1549 => 1032,  1543 => 1028,  1534 => 1022,  1528 => 1020,  1524 => 1018,  1520 => 1016,  1518 => 1015,  1515 => 1014,  1513 => 1013,  1510 => 1012,  1508 => 1011,  1503 => 1010,  1500 => 1009,  1498 => 1008,  1491 => 1003,  1487 => 1001,  1481 => 999,  1479 => 998,  1471 => 993,  1464 => 989,  1457 => 985,  1448 => 978,  1442 => 974,  1439 => 973,  1433 => 971,  1431 => 970,  1426 => 968,  1423 => 967,  1417 => 963,  1411 => 960,  1406 => 959,  1404 => 958,  1400 => 956,  1397 => 955,  1393 => 954,  1390 => 953,  1380 => 945,  1373 => 940,  1365 => 937,  1359 => 933,  1349 => 926,  1343 => 924,  1339 => 922,  1335 => 920,  1333 => 919,  1330 => 918,  1328 => 917,  1325 => 916,  1323 => 915,  1319 => 914,  1316 => 913,  1313 => 912,  1311 => 911,  1307 => 909,  1303 => 907,  1297 => 904,  1294 => 903,  1292 => 902,  1287 => 900,  1283 => 899,  1279 => 898,  1274 => 896,  1268 => 892,  1262 => 888,  1260 => 887,  1256 => 886,  1253 => 885,  1247 => 881,  1241 => 878,  1236 => 877,  1234 => 876,  1229 => 873,  1226 => 872,  1222 => 871,  1206 => 857,  1200 => 853,  1186 => 841,  1178 => 838,  1172 => 835,  1169 => 834,  1167 => 833,  1163 => 831,  1157 => 827,  1153 => 825,  1147 => 822,  1143 => 821,  1136 => 819,  1133 => 818,  1131 => 817,  1127 => 816,  1123 => 814,  1117 => 810,  1110 => 806,  1105 => 805,  1103 => 804,  1100 => 803,  1098 => 802,  1090 => 797,  1084 => 794,  1075 => 790,  1071 => 789,  1068 => 788,  1065 => 787,  1061 => 786,  1040 => 768,  1033 => 764,  1026 => 759,  1019 => 755,  1015 => 754,  1011 => 752,  1008 => 751,  1000 => 746,  996 => 745,  989 => 743,  985 => 741,  983 => 740,  979 => 739,  975 => 737,  971 => 735,  965 => 732,  960 => 731,  958 => 730,  941 => 715,  933 => 709,  927 => 706,  921 => 702,  917 => 700,  910 => 696,  905 => 695,  903 => 694,  896 => 689,  892 => 687,  886 => 684,  881 => 683,  879 => 682,  874 => 679,  868 => 676,  865 => 675,  863 => 674,  858 => 673,  856 => 672,  841 => 659,  835 => 656,  828 => 652,  824 => 650,  821 => 649,  815 => 646,  811 => 644,  808 => 643,  802 => 640,  798 => 638,  796 => 637,  791 => 635,  784 => 631,  776 => 626,  772 => 625,  768 => 624,  729 => 589,  718 => 582,  716 => 581,  709 => 578,  701 => 574,  698 => 573,  690 => 569,  688 => 568,  685 => 567,  676 => 561,  665 => 554,  663 => 553,  656 => 550,  648 => 546,  645 => 545,  637 => 541,  635 => 540,  632 => 539,  625 => 534,  618 => 530,  608 => 523,  601 => 519,  591 => 512,  579 => 502,  572 => 501,  74 => 7,  67 => 6,  54 => 4,  43 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "purchase/show.html.twig", "C:\\wamp64\\www\\Mes projets en Symfony\\hma_market\\templates\\purchase\\show.html.twig");
    }
}
