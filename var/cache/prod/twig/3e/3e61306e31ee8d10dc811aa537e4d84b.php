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

/* marketplace/pharmacy/search.html.twig */
class __TwigTemplate_1834b420bacd96a77125f70e94c66b31 extends Template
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
        return "base_marketplace.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("base_marketplace.html.twig", 2);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Pharmacies - HMA Market";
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
<link href=\"https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css\" rel=\"stylesheet\" />
<link rel=\"stylesheet\" href=\"https://unpkg.com/leaflet@1.9.4/dist/leaflet.css\" />
<style>
    :root {
        --primary-color: #0463f1;
        --primary-light: #e8f0fe;
        --dark-color: #1e293b;
        --gray-500: #64748b;
        --gray-300: #cbd5e1;
        --gray-200: #e5e7eb;
        --gray-100: #f1f5f9;
        --success-color: #16a34a;
    }

    body { background: #f8fafc; }

    .page-header {
        background: linear-gradient(135deg, #0463f1 0%, #667eea 100%);
        border-radius: 20px;
        padding: 2rem 3rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 4px 20px rgba(4, 99, 241, 0.3);
    }

    .page-header h1 { font-weight: 800; font-size: 2rem; }
    .page-header p { opacity: 0.9; margin-bottom: 0; }

    .mode-tabs {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .mode-tab {
        padding: 0.7rem 2rem;
        border-radius: 50px;
        border: 2px solid #e5e7eb;
        background: white;
        color: #64748b;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        flex: 1;
        text-align: center;
    }

    .mode-tab.active {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
        box-shadow: 0 4px 15px rgba(4, 99, 241, 0.3);
    }

    .mode-tab:hover:not(.active) {
        border-color: var(--primary-color);
        color: var(--primary-color);
        transform: translateY(-2px);
    }

    .mode-tab i { margin-right: 0.5rem; }

    /* ============================================================ */
    /* SELECT2 STYLES                                                */
    /* ============================================================ */
    .select2-container { display: block !important; width: 100% !important; max-width: 100% !important; z-index: 1050 !important; }
    .select2-container--default .select2-selection--single {
        display: block !important;
        height: 48px !important;
        padding: 0 !important;
        border: 2px solid #e5e7eb !important;
        border-radius: 12px !important;
        background-color: white !important;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out !important;
    }
    .select2-container--default .select2-selection--single:hover { border-color: var(--primary-color) !important; }
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: var(--primary-color) !important;
        box-shadow: 0 0 0 3px rgba(4, 99, 241, 0.08) !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        display: block !important;
        line-height: 44px !important;
        padding-left: 1rem !important;
        padding-right: 2.5rem !important;
        color: #1e293b !important;
        font-size: 1rem !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        white-space: nowrap !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__placeholder { color: #94a3b8 !important; }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        display: block !important;
        height: 44px !important;
        width: 2.5rem !important;
        position: absolute !important;
        right: 0 !important;
        top: 0 !important;
        bottom: 0 !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        border-color: #64748b transparent transparent transparent !important;
        border-style: solid !important;
        border-width: 5px 4px 0 4px !important;
        height: 0 !important;
        left: 50% !important;
        margin-left: -4px !important;
        margin-top: -2px !important;
        position: absolute !important;
        top: 50% !important;
        width: 0 !important;
    }
    .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
        border-color: transparent transparent #64748b transparent !important;
        border-width: 0 4px 5px 4px !important;
    }
    .select2-dropdown {
        display: block !important;
        border: 2px solid #e5e7eb !important;
        border-radius: 12px !important;
        background-color: white !important;
        overflow: hidden !important;
        z-index: 1060 !important;
        margin-top: 4px !important;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1) !important;
    }
    .select2-results__option {
        display: block !important;
        padding: 0.6rem 1rem !important;
        color: #1e293b !important;
        font-size: 0.95rem !important;
        transition: background-color 0.15s ease !important;
    }
    .select2-results__option--highlighted {
        background-color: var(--primary-color) !important;
        color: white !important;
    }
    .select2-results__option[aria-selected=\"true\"] {
        background-color: var(--primary-light) !important;
        color: var(--primary-color) !important;
    }

    /* ============================================================ */
    /* FILTRES — SOURCE UNIQUE DE VÉRITÉ                             */
    /* ============================================================ */
    .filters-container {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid var(--gray-200);
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    .filters-container .filter-group {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: flex-end;
        width: 100%;
    }

    .filters-container .filter-item {
        flex: 1 1 180px;
        min-width: 0;
        max-width: 100%;
    }

    .filter-item label {
        font-weight: 600;
        font-size: 0.85rem;
        margin-bottom: 0.3rem;
        display: block;
        color: var(--dark-color);
    }

    .filter-item label i { color: var(--primary-color); }

    .filter-item .form-select,
    .filter-item .form-control {
        border-radius: 12px;
        border: 2px solid var(--gray-200);
        padding: 0.6rem 1rem;
        height: 48px;
        transition: all 0.3s ease;
        background-color: white;
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    .filter-item .form-control:focus,
    .filter-item .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(4, 99, 241, 0.08);
        outline: none;
    }

    .filter-item .form-control::placeholder {
        color: #94a3b8;
        font-size: 0.9rem;
    }

    /* ✅ Boutons placés en bas, séparés visuellement des filtres */
    .filters-container > .filter-actions {
        display: flex;
        gap: 0.75rem;
        align-items: center;
        flex-wrap: wrap;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid var(--gray-200);
        width: 100%;
    }

    /* ✅ Actions du formulaire produit — séparées visuellement */
    .product-filters-container .product-filter-actions {
        display: flex;
        gap: 0.75rem;
        align-items: center;
        flex-wrap: wrap;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid var(--gray-200);
        width: 100%;
    }

    .filter-actions .btn {
        border-radius: 12px;
        padding: 0.6rem 1.5rem;
        font-weight: 600;
        height: 48px;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        justify-content: center;
        white-space: nowrap;
    }

    .filter-actions .btn-primary {
        background: var(--primary-color);
        border: 2px solid var(--primary-color);
        color: white;
    }

    .filter-actions .btn-primary:hover {
        background: #0355d4;
        border-color: #0355d4;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(4, 99, 241, 0.3);
    }

    .filter-actions .btn-outline-secondary {
        background: white;
        border: 2px solid var(--gray-200);
        color: var(--gray-500);
    }

    .filter-actions .btn-outline-secondary:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
        transform: translateY(-2px);
    }

    .pharmacy-select-container {
        display: none;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid var(--gray-200);
        width: 100%;
    }

    .pharmacy-select-container.visible { display: block; }

    .pharmacy-select-container .filter-group {
        margin-top: 0;
        width: 100%;
    }

    .pharmacy-select-container .filter-item {
        flex: 1 1 auto;
        min-width: 0;
        width: 100%;
    }

    /* ============================================================ */
    /* EMPTY STATE                                                   */
    /* ============================================================ */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 20px;
        border: 2px dashed #e5e7eb;
    }

    .empty-state i { font-size: 4rem; color: #cbd5e1; margin-bottom: 1rem; }
    .empty-state h4 { color: var(--dark-color); font-weight: 700; }
    .empty-state .text-muted { color: var(--gray-500); }

    /* ============================================================ */
    /* GUARD BADGE                                                   */
    /* ============================================================ */
    .guard-badge {
        background: #dcfce7;
        color: #16a34a;
        padding: 0.2rem 0.8rem;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }

    .guard-badge.active { animation: pulse-guard 2s infinite; }

    .guard-badge.inactive {
        background: #fee2e2;
        color: #dc2626;
    }

    @keyframes pulse-guard {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.7; transform: scale(0.98); }
    }

    /* ============================================================ */
    /* PHARMACY GRID                                                 */
    /* ============================================================ */
    .pharmacy-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1.5rem;
    }

    .pharmacy-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid var(--gray-200);
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .pharmacy-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--success-color), #22c55e);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .pharmacy-card:hover::before { opacity: 1; }
    .pharmacy-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.08);
        border-color: var(--success-color);
    }

    .pharmacy-card .pharmacy-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        background: #dcfce7;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: var(--success-color);
        flex-shrink: 0;
    }

    .pharmacy-card .pharmacy-name {
        font-weight: 700;
        font-size: 1.1rem;
        color: var(--dark-color);
        margin-bottom: 0.25rem;
    }

    .pharmacy-card .pharmacy-address {
        font-size: 0.85rem;
        color: var(--gray-500);
        margin-bottom: 0.2rem;
    }

    .pharmacy-card .pharmacy-address i { width: 18px; color: #94a3b8; }

    .pharmacy-card .pharmacy-actions {
        margin-top: 0.75rem;
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .pharmacy-card .pharmacy-actions .btn-sm {
        border-radius: 50px;
        font-size: 0.75rem;
        padding: 0.25rem 0.8rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .section-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--dark-color);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .section-title .badge-count {
        background: #dcfce7;
        color: var(--success-color);
        font-weight: 600;
        padding: 0.2rem 0.8rem;
        border-radius: 50px;
        font-size: 0.85rem;
    }

    .section-title i { color: var(--success-color); }

    /* ============================================================ */
    /* PAGINATION                                                    */
    /* ============================================================ */
    .pagination-container {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 2rem;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .pagination-container .page-link {
        border-radius: 8px;
        padding: 0.5rem 1rem;
        border: 1px solid var(--gray-200);
        color: var(--dark-color);
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        min-width: 40px;
        justify-content: center;
    }

    .pagination-container .page-link:hover {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
        transform: translateY(-2px);
    }

    .pagination-container .page-link.active {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
        font-weight: 700;
    }

    .pagination-container .page-link.disabled {
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }

    .pagination-container .page-info {
        color: var(--gray-500);
        font-size: 0.85rem;
        padding: 0 0.5rem;
    }

    /* ============================================================ */
    /* PHARMACY DETAIL                                               */
    /* ============================================================ */
    .pharmacy-selected-info {
        background: var(--primary-light);
        border-radius: 12px;
        padding: 1rem 1.5rem;
        border-left: 4px solid var(--primary-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .pharmacy-selected-info .pharmacy-name {
        font-weight: 600;
        color: var(--dark-color);
    }

    .pharmacy-selected-info .pharmacy-name i { color: var(--primary-color); }

    /* ============================================================ */
    /* PRODUCT FILTERS                                               */
    /* ============================================================ */
    .product-filters-container {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid var(--gray-200);
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }

    .product-filters-container .filter-group {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: flex-end;
    }

    .product-filters-container .filter-item {
        flex: 1 1 180px;
        min-width: 0;
    }

    .product-filters-container .filter-item label {
        font-weight: 600;
        font-size: 0.85rem;
        margin-bottom: 0.3rem;
        display: block;
        color: var(--dark-color);
    }

    .product-filters-container .filter-item label i { color: var(--primary-color); }

    .product-filters-container .filter-item .form-select,
    .product-filters-container .filter-item .form-control {
        border-radius: 12px;
        border: 2px solid var(--gray-200);
        padding: 0.6rem 1rem;
        height: 48px;
        transition: all 0.3s ease;
        background-color: white;
        width: 100%;
        box-sizing: border-box;
    }

    .prescription-check {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding-top: 0.5rem;
        height: 48px;
    }

    .prescription-check input[type=\"checkbox\"] {
        width: 20px;
        height: 20px;
        accent-color: var(--primary-color);
        cursor: pointer;
        flex-shrink: 0;
    }

    .prescription-check label {
        cursor: pointer;
        font-weight: 500;
        margin-bottom: 0;
        color: var(--dark-color);
    }

    .product-select-container {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid var(--gray-200);
        margin-top: 1.5rem;
    }

    .product-select-container .form-label { font-size: 1rem; }
    .product-select-container .badge { font-size: 0.8rem; padding: 0.25rem 0.75rem; }

    .product-status {
        font-size: 0.85rem;
        font-weight: 600;
        padding: 0.3rem 1rem;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .product-status.in-stock { background: #dcfce7; color: #16a34a; }
    .product-status.out-of-stock { background: #fee2e2; color: #dc2626; }

    .prescription-badge {
        font-size: 0.85rem;
        font-weight: 600;
        padding: 0.3rem 1rem;
        border-radius: 50px;
        background: #fef3c7;
        color: #92400e;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .product-info {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        width: 100% !important;
        padding: 2px 0 !important;
    }

    .product-info .product-name { font-weight: 500 !important; }
    .product-info .product-price {
        color: var(--primary-color) !important;
        font-weight: 600 !important;
        font-size: 0.9rem !important;
    }

    .active-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid var(--gray-200);
    }

    .active-filters .filter-tag {
        background: var(--primary-light);
        color: var(--primary-color);
        padding: 0.2rem 0.8rem;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .active-filters .filter-tag .remove-filter {
        cursor: pointer;
        opacity: 0.7;
        transition: opacity 0.2s ease;
        text-decoration: none;
        color: inherit;
    }

    .active-filters .filter-tag .remove-filter:hover { opacity: 1; }

    .filter-status {
        margin-top: 0.5rem;
        font-size: 0.85rem;
        color: var(--gray-500);
    }

    .filter-status .applied {
        color: var(--primary-color);
        font-weight: 600;
    }

    /* ============================================================ */
    /* RESPONSIVE — TABLETTE (≤ 992px)                               */
    /* ============================================================ */
    @media (max-width: 992px) {
        .page-header { padding: 1.5rem; }
        .page-header h1 { font-size: 1.8rem; }
    }

    /* ============================================================ */
    /* RESPONSIVE — MOBILE (≤ 768px)                                 */
    /* ============================================================ */
    @media (max-width: 768px) {
        .page-header { padding: 1.25rem; }
        .page-header h1 { font-size: 1.5rem; }
        .page-header p { font-size: 0.9rem; }
        
        .mode-tabs { flex-direction: column; }
        .mode-tab { 
            padding: 0.6rem 1rem; 
            font-size: 0.85rem;
            width: 100%;
        }

        /* ✅ FILTRES — empilement vertical complet */
        .filters-container { padding: 1rem; }
        
        .filters-container .filter-group {
            flex-direction: column;
            align-items: stretch;
            gap: 0.75rem;
        }

        .filters-container .filter-item {
            flex: 1 1 auto;
            min-width: 0;
            width: 100%;
            max-width: 100%;
        }

        .filters-container .filter-item label {
            font-size: 0.8rem;
            margin-bottom: 0.2rem;
        }

        .filters-container .filter-item .form-select,
        .filters-container .filter-item .form-control {
            height: 44px;
            font-size: 0.9rem;
            padding: 0.5rem 0.75rem;
            width: 100%;
        }

        /* ✅ Select2 sur mobile */
        .select2-container { width: 100% !important; max-width: 100% !important; }
        .select2-container--default .select2-selection--single {
            height: 44px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 40px !important;
            font-size: 0.9rem !important;
            padding-left: 0.75rem !important;
            padding-right: 2rem !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px !important;
            width: 2rem !important;
        }

        /* ✅ Boutons full-width empilés en bas */
        .filters-container > .filter-actions {
            flex-direction: column;
            width: 100%;
            gap: 0.5rem;
            margin-top: 0.75rem;
            padding-top: 0.75rem;
            align-items: stretch;
        }

        .filter-actions .btn {
            width: 100%;
            justify-content: center;
            height: 44px;
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
        }

        /* ✅ Sélecteur pharmacie */
        .pharmacy-select-container {
            margin-top: 0.75rem;
            padding-top: 0.75rem;
        }

        .pharmacy-select-container .filter-group {
            flex-direction: column;
            gap: 0.75rem;
            width: 100%;
        }

        .pharmacy-select-container .filter-item {
            flex: 1 1 auto;
            min-width: 0;
            width: 100%;
            max-width: 100%;
        }

        /* ✅ Grille pharmacies : 1 colonne */
        .pharmacy-grid { 
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .pharmacy-card { padding: 1rem; }
        .pharmacy-card .pharmacy-name { font-size: 1rem; }
        .pharmacy-card .pharmacy-address { font-size: 0.8rem; }
        .pharmacy-card .pharmacy-actions { 
            flex-direction: column;
            width: 100%;
        }
        .pharmacy-card .pharmacy-actions .btn-sm { 
            width: 100%; 
            text-align: center;
            justify-content: center;
        }

        .pagination-container .page-link { 
            padding: 0.4rem 0.8rem; 
            font-size: 0.85rem;
            min-width: 35px;
        }

        /* ✅ Filtres produits */
        .product-filters-container { padding: 1rem; }
        .product-filters-container .filter-group {
            flex-direction: column;
            gap: 0.75rem;
            align-items: stretch;
        }
        .product-filters-container .filter-item {
            flex: 1 1 auto;
            min-width: 0;
            width: 100%;
        }
        .product-filters-container .filter-item .form-select,
        .product-filters-container .filter-item .form-control {
            height: 44px;
            font-size: 0.9rem;
            padding: 0.5rem 0.75rem;
            width: 100%;
        }

        .product-filters-container .product-filter-actions {
            flex-direction: column;
            align-items: stretch;
            gap: 0.5rem;
            margin-top: 0.75rem;
            padding-top: 0.75rem;
        }
        .product-filters-container .product-filter-actions .btn {
            width: 100%;
            justify-content: center;
            height: 44px;
        }

        .prescription-check {
            height: auto;
            padding-top: 0;
            padding-bottom: 0.5rem;
        }

        .prescription-check input[type=\"checkbox\"] {
            width: 18px;
            height: 18px;
        }

        .pharmacy-selected-info { 
            flex-direction: column; 
            align-items: flex-start;
            padding: 0.75rem 1rem;
            gap: 0.75rem;
        }
        .pharmacy-selected-info .d-flex {
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .pharmacy-selected-info .btn-sm {
            width: 100%;
            text-align: center;
            justify-content: center;
        }

        .product-select-container { padding: 1rem; }
        .product-select-container .form-label { font-size: 0.9rem; }

        .active-filters {
            gap: 0.3rem;
            margin-top: 0.75rem;
            padding-top: 0.75rem;
        }
        .active-filters .filter-tag {
            font-size: 0.7rem;
            padding: 0.15rem 0.6rem;
        }

        .empty-state { padding: 2rem 1rem; }
        .empty-state i { font-size: 3rem; }
        .empty-state h4 { font-size: 1.2rem; }

        .section-title { font-size: 1rem; }
        .section-title .badge-count { font-size: 0.75rem; }
    }

    /* ============================================================ */
    /* RESPONSIVE — PETIT MOBILE (≤ 480px)                           */
    /* ============================================================ */
    @media (max-width: 480px) {
        .page-header { padding: 1rem; }
        .page-header h1 { font-size: 1.2rem; }
        .page-header p { font-size: 0.8rem; }
        
        .mode-tab { 
            padding: 0.5rem 0.75rem; 
            font-size: 0.75rem;
        }

        .filters-container { padding: 0.75rem; }
        .filters-container .filter-item .form-select,
        .filters-container .filter-item .form-control {
            height: 40px;
            font-size: 0.85rem;
            padding: 0.4rem 0.6rem;
        }

        .select2-container--default .select2-selection--single {
            height: 40px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 36px !important;
            font-size: 0.85rem !important;
            padding-left: 0.6rem !important;
            padding-right: 1.8rem !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
            width: 1.8rem !important;
        }

        .filter-actions .btn {
            height: 40px;
            font-size: 0.85rem;
            padding: 0.4rem 0.75rem;
        }

        .guard-badge { font-size: 0.6rem; padding: 0.15rem 0.6rem; }
        
        .pharmacy-card .pharmacy-icon {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }
        .pharmacy-card .pharmacy-actions .btn-sm {
            font-size: 0.7rem;
            padding: 0.2rem 0.6rem;
        }

        .product-filters-container { padding: 0.75rem; }
        .product-filters-container .filter-item .form-select,
        .product-filters-container .filter-item .form-control {
            height: 40px;
            font-size: 0.85rem;
            padding: 0.4rem 0.6rem;
        }
    }
</style>
";
        yield from [];
    }

    // line 956
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 957
        yield "<div class=\"page-header\">
    <div class=\"row align-items-center\">
        <div class=\"col-md-8\">
            <h1><i class=\"fas fa-";
        // line 960
        yield (((($context["mode"] ?? null) == "pharmacy")) ? ("shield-alt") : ("box"));
        yield " me-3\"></i>
                ";
        // line 961
        yield (((($context["mode"] ?? null) == "pharmacy")) ? ("Pharmacies de garde") : ("Rechercher un produit"));
        yield "
            </h1>
            <p>";
        // line 963
        yield (((($context["mode"] ?? null) == "pharmacy")) ? ("Trouvez une pharmacie de garde près de chez vous.") : ("Recherchez un produit dans une pharmacie de garde."));
        yield "</p>
        </div>
        <div class=\"col-md-4 text-end d-none d-md-block\">
            <i class=\"fas fa-";
        // line 966
        yield (((($context["mode"] ?? null) == "pharmacy")) ? ("clock") : ("search-location"));
        yield "\" style=\"font-size: 3.5rem; opacity: 0.3;\"></i>
        </div>
    </div>
</div>

<div class=\"mode-tabs\">
    <a href=\"";
        // line 972
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("marketplace_pharmacy_search", ["mode" => "pharmacy"]);
        yield "\" 
       class=\"mode-tab ";
        // line 973
        yield (((($context["mode"] ?? null) == "pharmacy")) ? ("active") : (""));
        yield "\" 
       data-mode=\"pharmacy\">
        <i class=\"fas fa-shield-alt\"></i> Pharmacies de garde
    </a>
    <a href=\"";
        // line 977
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("marketplace_pharmacy_search", ["mode" => "product"]);
        yield "\" 
       class=\"mode-tab ";
        // line 978
        yield (((($context["mode"] ?? null) == "product")) ? ("active") : (""));
        yield "\" 
       data-mode=\"product\">
        <i class=\"fas fa-box\"></i> Rechercher un produit
    </a>
</div>

";
        // line 987
        yield from $this->load("marketplace/pharmacy/_filters.html.twig", 987)->unwrap()->yield(CoreExtension::toArray(["mode" =>         // line 988
($context["mode"] ?? null), "pharmacies" => ((        // line 989
array_key_exists("pharmacies", $context)) ? (Twig\Extension\CoreExtension::default(($context["pharmacies"] ?? null), [])) : ([])), "selectedCountry" => ((        // line 990
array_key_exists("selectedCountry", $context)) ? (Twig\Extension\CoreExtension::default(($context["selectedCountry"] ?? null), "")) : ("")), "selectedCity" => ((        // line 991
array_key_exists("selectedCity", $context)) ? (Twig\Extension\CoreExtension::default(($context["selectedCity"] ?? null), "")) : ("")), "selectedPharmacy" => ((        // line 992
array_key_exists("selectedPharmacy", $context)) ? (Twig\Extension\CoreExtension::default(($context["selectedPharmacy"] ?? null), "")) : ("")), "searchPharmacy" => ((        // line 993
array_key_exists("searchPharmacy", $context)) ? (Twig\Extension\CoreExtension::default(($context["searchPharmacy"] ?? null), "")) : (""))]));
        // line 995
        yield "
";
        // line 999
        yield "<div id=\"resultsContainer\" class=\"mt-4\">
    ";
        // line 1000
        if ((($context["mode"] ?? null) == "pharmacy")) {
            // line 1001
            yield "        ";
            if ((($tmp = ($context["selectedPharmacyData"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 1002
                yield "            ";
                yield Twig\Extension\CoreExtension::include($this->env, $context, "marketplace/pharmacy/_pharmacy_detail.html.twig", ["selectedPharmacyData" =>                 // line 1003
($context["selectedPharmacyData"] ?? null), "selectedCountry" =>                 // line 1004
($context["selectedCountry"] ?? null), "selectedCity" =>                 // line 1005
($context["selectedCity"] ?? null), "searchPharmacy" => ((                // line 1006
array_key_exists("searchPharmacy", $context)) ? (Twig\Extension\CoreExtension::default(($context["searchPharmacy"] ?? null), "")) : (""))]);
                // line 1007
                yield "
        ";
            } elseif ((            // line 1008
($context["selectedCountry"] ?? null) && ($context["selectedCity"] ?? null))) {
                // line 1009
                yield "            ";
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["pharmacies"] ?? null)) > 0)) {
                    // line 1010
                    yield "                <div class=\"section-title\">
                    <i class=\"fas fa-clock me-2\"></i>
                    Pharmacies de garde à <span class=\"text-primary\">";
                    // line 1012
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["selectedCity"] ?? null), "html", null, true);
                    yield "</span>
                    <span class=\"badge-count\">
                        <i class=\"fas fa-check-circle me-1\"></i>
                        ";
                    // line 1015
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["totalPharmacies"] ?? null), "html", null, true);
                    yield " pharmacie(s) de garde
                    </span>
                </div>

                <div class=\"pharmacy-grid\">
                    ";
                    // line 1020
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(($context["pharmacies"] ?? null));
                    foreach ($context['_seq'] as $context["_key"] => $context["pharmacy"]) {
                        // line 1021
                        yield "                        <div class=\"pharmacy-card\">
                            <div class=\"d-flex gap-3 align-items-start\">
                                <div class=\"pharmacy-icon\">
                                    <i class=\"fas fa-shield-alt\"></i>
                                </div>
                                <div class=\"flex-grow-1\">
                                    <div class=\"pharmacy-name\">";
                        // line 1027
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["pharmacy"], "name", [], "any", false, false, false, 1027), "html", null, true);
                        yield "</div>
                                    <div class=\"pharmacy-address\">
                                        <i class=\"fas fa-map-marker-alt\"></i> ";
                        // line 1029
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["pharmacy"], "address", [], "any", false, false, false, 1029), "html", null, true);
                        yield ", ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["pharmacy"], "city", [], "any", false, false, false, 1029), "html", null, true);
                        yield "
                                    </div>
                                    ";
                        // line 1031
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["pharmacy"], "phone", [], "any", false, false, false, 1031)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 1032
                            yield "                                        <div class=\"pharmacy-address\">
                                            <i class=\"fas fa-phone\"></i> ";
                            // line 1033
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["pharmacy"], "phone", [], "any", false, false, false, 1033), "html", null, true);
                            yield "
                                        </div>
                                    ";
                        }
                        // line 1036
                        yield "                                    <div class=\"mt-2\">
                                        <span class=\"guard-badge active\">
                                            <i class=\"fas fa-clock\"></i> En garde maintenant
                                        </span>
                                        ";
                        // line 1040
                        if ((CoreExtension::getAttribute($this->env, $this->source, $context["pharmacy"], "guardDays", [], "any", true, true, false, 1040) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["pharmacy"], "guardDays", [], "any", false, false, false, 1040)) > 0))) {
                            // line 1041
                            yield "                                            <span class=\"text-muted ms-2\" style=\"font-size: 0.75rem;\">
                                                ";
                            // line 1042
                            $context["daysList"] = [];
                            // line 1043
                            yield "                                                ";
                            $context['_parent'] = $context;
                            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["pharmacy"], "guardDays", [], "any", false, false, false, 1043));
                            foreach ($context['_seq'] as $context["dayKey"] => $context["dayData"]) {
                                // line 1044
                                yield "                                                    ";
                                $context["daysList"] = Twig\Extension\CoreExtension::merge(($context["daysList"] ?? null), [(((((CoreExtension::getAttribute($this->env, $this->source, $context["dayData"], "day", [], "any", false, false, false, 1044) . " (") . CoreExtension::getAttribute($this->env, $this->source, $context["dayData"], "start", [], "any", false, false, false, 1044)) . "-") . CoreExtension::getAttribute($this->env, $this->source, $context["dayData"], "end", [], "any", false, false, false, 1044)) . ")")]);
                                // line 1045
                                yield "                                                ";
                            }
                            $_parent = $context['_parent'];
                            unset($context['_seq'], $context['dayKey'], $context['dayData'], $context['_parent']);
                            $context = array_intersect_key($context, $_parent) + $_parent;
                            // line 1046
                            yield "                                                ";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::join(($context["daysList"] ?? null), ", "), "html", null, true);
                            yield "
                                            </span>
                                        ";
                        }
                        // line 1049
                        yield "                                    </div>
                                    <div class=\"pharmacy-actions\">
                                        <a href=\"";
                        // line 1051
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("marketplace_pharmacy_search", ["mode" => "pharmacy", "country" =>                         // line 1053
($context["selectedCountry"] ?? null), "city" =>                         // line 1054
($context["selectedCity"] ?? null), "pharmacy" => CoreExtension::getAttribute($this->env, $this->source,                         // line 1055
$context["pharmacy"], "id", [], "any", false, false, false, 1055), "search_pharmacy" => ((                        // line 1056
array_key_exists("searchPharmacy", $context)) ? (Twig\Extension\CoreExtension::default(($context["searchPharmacy"] ?? null), "")) : (""))]), "html", null, true);
                        // line 1057
                        yield "\" class=\"btn btn-sm btn-primary\">
                                            <i class=\"fas fa-info-circle me-1\"></i> Détails
                                        </a>
                                        <a href=\"";
                        // line 1060
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("marketplace_pharmacy_search", ["mode" => "product", "country" =>                         // line 1062
($context["selectedCountry"] ?? null), "city" =>                         // line 1063
($context["selectedCity"] ?? null), "pharmacy" => CoreExtension::getAttribute($this->env, $this->source,                         // line 1064
$context["pharmacy"], "id", [], "any", false, false, false, 1064)]), "html", null, true);
                        // line 1065
                        yield "\" class=\"btn btn-sm btn-outline-primary\">
                                            <i class=\"fas fa-box me-1\"></i> Voir produits
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['pharmacy'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 1073
                    yield "                </div>

                ";
                    // line 1075
                    if ((($context["totalPages"] ?? null) > 1)) {
                        // line 1076
                        yield "                    <div class=\"pagination-container\">
                        ";
                        // line 1077
                        if ((($context["currentPage"] ?? null) > 1)) {
                            // line 1078
                            yield "                            <a href=\"";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("marketplace_pharmacy_search", ["mode" => "pharmacy", "country" =>                             // line 1080
($context["selectedCountry"] ?? null), "city" =>                             // line 1081
($context["selectedCity"] ?? null), "page" => (                            // line 1082
($context["currentPage"] ?? null) - 1), "search_pharmacy" => ((                            // line 1083
array_key_exists("searchPharmacy", $context)) ? (Twig\Extension\CoreExtension::default(($context["searchPharmacy"] ?? null), "")) : (""))]), "html", null, true);
                            // line 1084
                            yield "\" class=\"page-link\">
                                <i class=\"fas fa-chevron-left\"></i>
                            </a>
                        ";
                        } else {
                            // line 1088
                            yield "                            <span class=\"page-link disabled\"><i class=\"fas fa-chevron-left\"></i></span>
                        ";
                        }
                        // line 1090
                        yield "
                        ";
                        // line 1091
                        $context["startPage"] = max(1, (($context["currentPage"] ?? null) - 2));
                        // line 1092
                        yield "                        ";
                        $context["endPage"] = min(($context["totalPages"] ?? null), (($context["currentPage"] ?? null) + 2));
                        // line 1093
                        yield "                        
                        ";
                        // line 1094
                        if ((($context["startPage"] ?? null) > 1)) {
                            // line 1095
                            yield "                            <a href=\"";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("marketplace_pharmacy_search", ["mode" => "pharmacy", "country" =>                             // line 1097
($context["selectedCountry"] ?? null), "city" =>                             // line 1098
($context["selectedCity"] ?? null), "page" => 1, "search_pharmacy" => ((                            // line 1100
array_key_exists("searchPharmacy", $context)) ? (Twig\Extension\CoreExtension::default(($context["searchPharmacy"] ?? null), "")) : (""))]), "html", null, true);
                            // line 1101
                            yield "\" class=\"page-link\">1</a>
                            ";
                            // line 1102
                            if ((($context["startPage"] ?? null) > 2)) {
                                // line 1103
                                yield "                                <span class=\"page-link disabled\">…</span>
                            ";
                            }
                            // line 1105
                            yield "                        ";
                        }
                        // line 1106
                        yield "
                        ";
                        // line 1107
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(range(($context["startPage"] ?? null), ($context["endPage"] ?? null)));
                        foreach ($context['_seq'] as $context["_key"] => $context["page"]) {
                            // line 1108
                            yield "                            <a href=\"";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("marketplace_pharmacy_search", ["mode" => "pharmacy", "country" =>                             // line 1110
($context["selectedCountry"] ?? null), "city" =>                             // line 1111
($context["selectedCity"] ?? null), "page" =>                             // line 1112
$context["page"], "search_pharmacy" => ((                            // line 1113
array_key_exists("searchPharmacy", $context)) ? (Twig\Extension\CoreExtension::default(($context["searchPharmacy"] ?? null), "")) : (""))]), "html", null, true);
                            // line 1114
                            yield "\" class=\"page-link ";
                            yield ((($context["page"] == ($context["currentPage"] ?? null))) ? ("active") : (""));
                            yield "\">
                                ";
                            // line 1115
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["page"], "html", null, true);
                            yield "
                            </a>
                        ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['page'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 1118
                        yield "
                        ";
                        // line 1119
                        if ((($context["endPage"] ?? null) < ($context["totalPages"] ?? null))) {
                            // line 1120
                            yield "                            ";
                            if ((($context["endPage"] ?? null) < (($context["totalPages"] ?? null) - 1))) {
                                // line 1121
                                yield "                                <span class=\"page-link disabled\">…</span>
                            ";
                            }
                            // line 1123
                            yield "                            <a href=\"";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("marketplace_pharmacy_search", ["mode" => "pharmacy", "country" =>                             // line 1125
($context["selectedCountry"] ?? null), "city" =>                             // line 1126
($context["selectedCity"] ?? null), "page" =>                             // line 1127
($context["totalPages"] ?? null), "search_pharmacy" => ((                            // line 1128
array_key_exists("searchPharmacy", $context)) ? (Twig\Extension\CoreExtension::default(($context["searchPharmacy"] ?? null), "")) : (""))]), "html", null, true);
                            // line 1129
                            yield "\" class=\"page-link\">";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["totalPages"] ?? null), "html", null, true);
                            yield "</a>
                        ";
                        }
                        // line 1131
                        yield "
                        ";
                        // line 1132
                        if ((($context["currentPage"] ?? null) < ($context["totalPages"] ?? null))) {
                            // line 1133
                            yield "                            <a href=\"";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("marketplace_pharmacy_search", ["mode" => "pharmacy", "country" =>                             // line 1135
($context["selectedCountry"] ?? null), "city" =>                             // line 1136
($context["selectedCity"] ?? null), "page" => (                            // line 1137
($context["currentPage"] ?? null) + 1), "search_pharmacy" => ((                            // line 1138
array_key_exists("searchPharmacy", $context)) ? (Twig\Extension\CoreExtension::default(($context["searchPharmacy"] ?? null), "")) : (""))]), "html", null, true);
                            // line 1139
                            yield "\" class=\"page-link\">
                                <i class=\"fas fa-chevron-right\"></i>
                            </a>
                        ";
                        } else {
                            // line 1143
                            yield "                            <span class=\"page-link disabled\"><i class=\"fas fa-chevron-right\"></i></span>
                        ";
                        }
                        // line 1145
                        yield "
                        <span class=\"page-info\">Page ";
                        // line 1146
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["currentPage"] ?? null), "html", null, true);
                        yield " sur ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["totalPages"] ?? null), "html", null, true);
                        yield "</span>
                    </div>
                ";
                    }
                    // line 1149
                    yield "
            ";
                } else {
                    // line 1151
                    yield "                <div class=\"empty-state\">
                    <i class=\"fas fa-clock\" style=\"color: #f59e0b;\"></i>
                    <h4>Aucune pharmacie de garde trouvée</h4>
                    <p class=\"text-muted\">
                        ";
                    // line 1155
                    if ((($tmp = ((array_key_exists("searchPharmacy", $context)) ? (Twig\Extension\CoreExtension::default(($context["searchPharmacy"] ?? null), "")) : (""))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 1156
                        yield "                            Aucune pharmacie de garde ne correspond à \"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["searchPharmacy"] ?? null), "html", null, true);
                        yield "\" dans cette ville.
                        ";
                    } else {
                        // line 1158
                        yield "                            Aucune pharmacie de garde disponible dans cette ville pour le moment.
                        ";
                    }
                    // line 1160
                    yield "                    </p>
                    <div class=\"mt-3\">
                        <small class=\"text-muted d-block mb-2\">
                            <i class=\"fas fa-info-circle me-1\"></i>
                            Les pharmacies de garde sont affichées automatiquement en fonction de l'heure actuelle.
                        </small>
                        ";
                    // line 1166
                    if ((($tmp = ((array_key_exists("searchPharmacy", $context)) ? (Twig\Extension\CoreExtension::default(($context["searchPharmacy"] ?? null), "")) : (""))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 1167
                        yield "                            <a href=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("marketplace_pharmacy_search", ["mode" => "pharmacy", "country" =>                         // line 1169
($context["selectedCountry"] ?? null), "city" =>                         // line 1170
($context["selectedCity"] ?? null)]), "html", null, true);
                        // line 1171
                        yield "\" class=\"btn btn-primary mt-2\">
                                <i class=\"fas fa-undo me-1\"></i> Voir toutes les pharmacies de garde
                            </a>
                        ";
                    } else {
                        // line 1175
                        yield "                            <a href=\"";
                        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("marketplace_pharmacy_search", ["mode" => "pharmacy"]);
                        yield "\" class=\"btn btn-primary mt-2\">
                                <i class=\"fas fa-undo me-1\"></i> Nouvelle recherche
                            </a>
                        ";
                    }
                    // line 1179
                    yield "                    </div>
                </div>
            ";
                }
                // line 1182
                yield "
        ";
            } else {
                // line 1184
                yield "            <div class=\"empty-state\">
                <i class=\"fas fa-search-location\"></i>
                <h4>Sélectionnez un pays et une ville</h4>
                <p class=\"text-muted\">Choisissez un pays puis une ville pour voir les pharmacies de garde disponibles.</p>
            </div>
        ";
            }
            // line 1190
            yield "
    ";
        } else {
            // line 1192
            yield "        ";
            if ((($tmp = ($context["selectedPharmacyData"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 1193
                yield "            <div class=\"pharmacy-selected-info\">
                <div class=\"d-flex align-items-center gap-3\">
                    <i class=\"fas fa-store\" style=\"font-size: 1.5rem; color: var(--primary-color);\"></i>
                    <div>
                        <span class=\"pharmacy-name\">
                            <i class=\"fas fa-hospital me-1\"></i>
                            ";
                // line 1199
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["selectedPharmacyData"] ?? null), "companyName", [], "any", false, false, false, 1199), "html", null, true);
                yield "
                        </span>
                        <span class=\"text-muted ms-2\">- ";
                // line 1201
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["selectedPharmacyData"] ?? null), "city", [], "any", false, false, false, 1201), "html", null, true);
                yield "</span>
                        
                        ";
                // line 1203
                $context["guardPeriods"] = ((CoreExtension::getAttribute($this->env, $this->source, ($context["selectedPharmacyData"] ?? null), "guardPeriods", [], "any", true, true, false, 1203)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["selectedPharmacyData"] ?? null), "guardPeriods", [], "any", false, false, false, 1203), [])) : ([]));
                // line 1204
                yield "                        ";
                if ((is_iterable(($context["guardPeriods"] ?? null)) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["guardPeriods"] ?? null)) > 0))) {
                    // line 1205
                    yield "                            ";
                    $context["isOnGuard"] = false;
                    // line 1206
                    yield "                            ";
                    $context["now"] = $this->extensions['Twig\Extension\CoreExtension']->convertDate();
                    // line 1207
                    yield "                            ";
                    $context["currentDay"] = Twig\Extension\CoreExtension::lower($this->env->getCharset(), $this->extensions['Twig\Extension\CoreExtension']->formatDate(($context["now"] ?? null), "l"));
                    // line 1208
                    yield "                            ";
                    $context["currentTime"] = $this->extensions['Twig\Extension\CoreExtension']->formatDate(($context["now"] ?? null), "H:i");
                    // line 1209
                    yield "                            ";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(($context["guardPeriods"] ?? null));
                    foreach ($context['_seq'] as $context["_key"] => $context["period"]) {
                        // line 1210
                        yield "                                ";
                        if ((((((CoreExtension::getAttribute($this->env, $this->source, $context["period"], "day", [], "any", true, true, false, 1210)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["period"], "day", [], "any", false, false, false, 1210), "")) : ("")) == ($context["currentDay"] ?? null)) && (((CoreExtension::getAttribute($this->env, $this->source, $context["period"], "start", [], "any", true, true, false, 1210)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["period"], "start", [], "any", false, false, false, 1210), "")) : ("")) <= ($context["currentTime"] ?? null))) && (((CoreExtension::getAttribute($this->env, $this->source, $context["period"], "end", [], "any", true, true, false, 1210)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["period"], "end", [], "any", false, false, false, 1210), "")) : ("")) >= ($context["currentTime"] ?? null)))) {
                            // line 1211
                            yield "                                    ";
                            $context["isOnGuard"] = true;
                            // line 1212
                            yield "                                ";
                        }
                        // line 1213
                        yield "                            ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['period'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 1214
                    yield "                            <span class=\"guard-badge ";
                    yield (((($tmp = ($context["isOnGuard"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("active") : ("inactive"));
                    yield " ms-2\" style=\"";
                    yield (((($tmp = ($context["isOnGuard"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("background:#dcfce7;color:#16a34a;") : ("background:#fee2e2;color:#dc2626;"));
                    yield "\">
                                <i class=\"fas fa-clock\"></i> 
                                ";
                    // line 1216
                    yield (((($tmp = ($context["isOnGuard"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("En garde") : ("Pas de garde"));
                    yield "
                            </span>
                        ";
                } else {
                    // line 1219
                    yield "                            <span class=\"guard-badge inactive ms-2\" style=\"background:#fee2e2;color:#dc2626;\">
                                <i class=\"fas fa-clock\"></i> 
                                Pas de garde
                            </span>
                        ";
                }
                // line 1224
                yield "                    </div>
                </div>
                <a href=\"";
                // line 1226
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("marketplace_pharmacy_search", ["mode" => "product", "country" =>                 // line 1228
($context["selectedCountry"] ?? null), "city" =>                 // line 1229
($context["selectedCity"] ?? null)]), "html", null, true);
                // line 1230
                yield "\" class=\"btn btn-sm btn-outline-primary\">
                    <i class=\"fas fa-undo\"></i> Changer de pharmacie
                </a>
            </div>

            ";
                // line 1236
                yield "            <div class=\"product-filters-container\">
                <form method=\"get\" id=\"productFilterForm\" class=\"filter-group\">
                    <input type=\"hidden\" name=\"mode\" value=\"product\">
                    <input type=\"hidden\" name=\"country\" value=\"";
                // line 1239
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["selectedCountry"] ?? null), "html", null, true);
                yield "\">
                    <input type=\"hidden\" name=\"city\" value=\"";
                // line 1240
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["selectedCity"] ?? null), "html", null, true);
                yield "\">
                    <input type=\"hidden\" name=\"pharmacy\" value=\"";
                // line 1241
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["selectedPharmacy"] ?? null), "html", null, true);
                yield "\">
                    <input type=\"hidden\" name=\"filter_applied\" value=\"1\">

                    <div class=\"filter-item\">
                        <label for=\"categorySelect\"><i class=\"fas fa-tags text-primary me-1\"></i> Catégorie</label>
                        <select name=\"category\" id=\"categorySelect\" class=\"form-select\">
                            <option value=\"\">Toutes les catégories</option>
                            ";
                // line 1248
                yield from $this->load("marketplace/pharmacy/_category_options.html.twig", 1248)->unwrap()->yield(CoreExtension::toArray(["categories" => ((                // line 1249
array_key_exists("categories", $context)) ? (Twig\Extension\CoreExtension::default(($context["categories"] ?? null), [])) : ([])), "selected" => ((                // line 1250
array_key_exists("selectedCategory", $context)) ? (Twig\Extension\CoreExtension::default(($context["selectedCategory"] ?? null), "")) : (""))]));
                // line 1252
                yield "                        </select>
                    </div>

                    <div class=\"filter-item\">
                        <label for=\"formSelect\"><i class=\"fas fa-capsules text-primary me-1\"></i> Forme</label>
                        <select name=\"form\" id=\"formSelect\" class=\"form-select\">
                            <option value=\"\">Toutes les formes</option>
                            ";
                // line 1259
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), ((array_key_exists("forms", $context)) ? (Twig\Extension\CoreExtension::default(($context["forms"] ?? null), [])) : ([]))) > 0)) {
                    // line 1260
                    yield "                                ";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(($context["forms"] ?? null));
                    foreach ($context['_seq'] as $context["_key"] => $context["form"]) {
                        // line 1261
                        yield "                                    <option value=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["form"], "html", null, true);
                        yield "\" ";
                        if ((($context["selectedForm"] ?? null) == $context["form"])) {
                            yield "selected";
                        }
                        yield ">";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["form"], "html", null, true);
                        yield "</option>
                                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['form'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 1263
                    yield "                            ";
                }
                // line 1264
                yield "                        </select>
                    </div>

                    <div class=\"filter-item\">
                        <label for=\"dosageInput\"><i class=\"fas fa-weight text-primary me-1\"></i> Dosage</label>
                        <input type=\"text\" name=\"dosage\" id=\"dosageInput\" class=\"form-control\" 
                               placeholder=\"ex: 500mg, 10ml...\" value=\"";
                // line 1270
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("selectedDosage", $context)) ? (Twig\Extension\CoreExtension::default(($context["selectedDosage"] ?? null), "")) : ("")), "html", null, true);
                yield "\">
                    </div>

                    <div class=\"filter-item\" style=\"min-width: 150px; flex: 0.5;\">
                        <div class=\"prescription-check\">
                            <input type=\"checkbox\" name=\"prescription_required\" id=\"prescriptionCheck\" 
                                   value=\"1\" ";
                // line 1276
                yield (((($context["prescriptionRequired"] ?? null) == "1")) ? ("checked") : (""));
                yield ">
                            <label for=\"prescriptionCheck\">
                                <i class=\"fas fa-prescription-bottle\"></i> Ordonnance
                            </label>
                        </div>
                    </div>
                </form>

                ";
                // line 1285
                yield "                <div class=\"filter-actions product-filter-actions\">
                    <button type=\"submit\" form=\"productFilterForm\" class=\"btn btn-primary\">
                        <i class=\"fas fa-filter\"></i> Filtrer
                    </button>
                    <a href=\"";
                // line 1289
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("marketplace_pharmacy_search", ["mode" => "product", "country" =>                 // line 1291
($context["selectedCountry"] ?? null), "city" =>                 // line 1292
($context["selectedCity"] ?? null), "pharmacy" =>                 // line 1293
($context["selectedPharmacy"] ?? null)]), "html", null, true);
                // line 1294
                yield "\" class=\"btn btn-outline-secondary\">
                        <i class=\"fas fa-eraser\"></i> Effacer
                    </a>
                </div>

                <div class=\"filter-status\">
                    ";
                // line 1300
                if ((($tmp = ((array_key_exists("filterApplied", $context)) ? (Twig\Extension\CoreExtension::default(($context["filterApplied"] ?? null), false)) : (false))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 1301
                    yield "                        <span class=\"applied\"><i class=\"fas fa-check-circle\"></i> Filtres appliqués</span>
                    ";
                } else {
                    // line 1303
                    yield "                        <span><i class=\"fas fa-info-circle\"></i> Tous les produits sont affichés</span>
                    ";
                }
                // line 1305
                yield "                </div>

                ";
                // line 1307
                $context["hasActiveFilters"] = (((($context["selectedCategory"] ?? null) || ($context["selectedForm"] ?? null)) || ($context["selectedDosage"] ?? null)) ||  !(null === ($context["prescriptionRequired"] ?? null)));
                // line 1308
                yield "                ";
                if ((($tmp = ($context["hasActiveFilters"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 1309
                    yield "                    <div class=\"active-filters\">
                        <span class=\"text-muted\" style=\"font-size: 0.85rem; font-weight: 500;\">Filtres actifs :</span>
                        ";
                    // line 1311
                    if ((($tmp = ($context["selectedCategory"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 1312
                        yield "                            ";
                        $context["categoryName"] = "";
                        // line 1313
                        yield "                            ";
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(($context["categories"] ?? null));
                        foreach ($context['_seq'] as $context["_key"] => $context["cat"]) {
                            // line 1314
                            yield "                                ";
                            if ((CoreExtension::getAttribute($this->env, $this->source, $context["cat"], "id", [], "any", false, false, false, 1314) == ($context["selectedCategory"] ?? null))) {
                                $context["categoryName"] = CoreExtension::getAttribute($this->env, $this->source, $context["cat"], "name", [], "any", false, false, false, 1314);
                            }
                            // line 1315
                            yield "                            ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['cat'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 1316
                        yield "                            <span class=\"filter-tag\">
                                <i class=\"fas fa-tag\"></i> ";
                        // line 1317
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["categoryName"] ?? null), "html", null, true);
                        yield "
                                <a href=\"";
                        // line 1318
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("marketplace_pharmacy_search", ["mode" => "product", "country" =>                         // line 1320
($context["selectedCountry"] ?? null), "city" =>                         // line 1321
($context["selectedCity"] ?? null), "pharmacy" =>                         // line 1322
($context["selectedPharmacy"] ?? null), "form" =>                         // line 1323
($context["selectedForm"] ?? null), "dosage" =>                         // line 1324
($context["selectedDosage"] ?? null), "prescription_required" =>                         // line 1325
($context["prescriptionRequired"] ?? null), "filter_applied" => 1]), "html", null, true);
                        // line 1327
                        yield "\" class=\"remove-filter\"><i class=\"fas fa-times\"></i></a>
                            </span>
                        ";
                    }
                    // line 1330
                    yield "                        ";
                    if ((($tmp = ($context["selectedForm"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 1331
                        yield "                            <span class=\"filter-tag\">
                                <i class=\"fas fa-capsules\"></i> ";
                        // line 1332
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["selectedForm"] ?? null), "html", null, true);
                        yield "
                                <a href=\"";
                        // line 1333
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("marketplace_pharmacy_search", ["mode" => "product", "country" =>                         // line 1335
($context["selectedCountry"] ?? null), "city" =>                         // line 1336
($context["selectedCity"] ?? null), "pharmacy" =>                         // line 1337
($context["selectedPharmacy"] ?? null), "category" =>                         // line 1338
($context["selectedCategory"] ?? null), "dosage" =>                         // line 1339
($context["selectedDosage"] ?? null), "prescription_required" =>                         // line 1340
($context["prescriptionRequired"] ?? null), "filter_applied" => 1]), "html", null, true);
                        // line 1342
                        yield "\" class=\"remove-filter\"><i class=\"fas fa-times\"></i></a>
                            </span>
                        ";
                    }
                    // line 1345
                    yield "                        ";
                    if ((($tmp = ($context["selectedDosage"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 1346
                        yield "                            <span class=\"filter-tag\">
                                <i class=\"fas fa-weight\"></i> ";
                        // line 1347
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["selectedDosage"] ?? null), "html", null, true);
                        yield "
                                <a href=\"";
                        // line 1348
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("marketplace_pharmacy_search", ["mode" => "product", "country" =>                         // line 1350
($context["selectedCountry"] ?? null), "city" =>                         // line 1351
($context["selectedCity"] ?? null), "pharmacy" =>                         // line 1352
($context["selectedPharmacy"] ?? null), "category" =>                         // line 1353
($context["selectedCategory"] ?? null), "form" =>                         // line 1354
($context["selectedForm"] ?? null), "prescription_required" =>                         // line 1355
($context["prescriptionRequired"] ?? null), "filter_applied" => 1]), "html", null, true);
                        // line 1357
                        yield "\" class=\"remove-filter\"><i class=\"fas fa-times\"></i></a>
                            </span>
                        ";
                    }
                    // line 1360
                    yield "                        ";
                    if ((($context["prescriptionRequired"] ?? null) == "1")) {
                        // line 1361
                        yield "                            <span class=\"filter-tag\">
                                <i class=\"fas fa-prescription-bottle\"></i> Ordonnance requise
                                <a href=\"";
                        // line 1363
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("marketplace_pharmacy_search", ["mode" => "product", "country" =>                         // line 1365
($context["selectedCountry"] ?? null), "city" =>                         // line 1366
($context["selectedCity"] ?? null), "pharmacy" =>                         // line 1367
($context["selectedPharmacy"] ?? null), "category" =>                         // line 1368
($context["selectedCategory"] ?? null), "form" =>                         // line 1369
($context["selectedForm"] ?? null), "dosage" =>                         // line 1370
($context["selectedDosage"] ?? null), "filter_applied" => 1]), "html", null, true);
                        // line 1372
                        yield "\" class=\"remove-filter\"><i class=\"fas fa-times\"></i></a>
                            </span>
                        ";
                    }
                    // line 1375
                    yield "                    </div>
                ";
                }
                // line 1377
                yield "            </div>

            <div class=\"product-select-container\">
                <label class=\"form-label fw-semibold\">
                    <i class=\"fas fa-box text-primary me-1\"></i> Produits disponibles
                    <span class=\"badge bg-primary ms-2\">";
                // line 1382
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["products"] ?? null)), "html", null, true);
                yield "</span>
                </label>
                
                ";
                // line 1385
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["products"] ?? null)) > 0)) {
                    // line 1386
                    yield "                    <select id=\"productSelect\" class=\"form-control\">
                        <option value=\"\">-- Sélectionnez un produit --</option>
                        ";
                    // line 1388
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(($context["products"] ?? null));
                    foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                        // line 1389
                        yield "                            <option value=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "id", [], "any", false, false, false, 1389), "html", null, true);
                        yield "\" 
                                    data-name=\"";
                        // line 1390
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 1390), "html", null, true);
                        yield "\"
                                    data-category=\"";
                        // line 1391
                        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["product"], "category", [], "any", false, false, false, 1391)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["product"], "category", [], "any", false, false, false, 1391), "name", [], "any", false, false, false, 1391), "html", null, true)) : ("Non catégorisé"));
                        yield "\"
                                    data-price=\"";
                        // line 1392
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "salePrice", [], "any", false, false, false, 1392), 0, ",", " "), "html", null, true);
                        yield " FCFA\"
                                    data-stock=\"";
                        // line 1393
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["product"], "stockQuantity", [], "any", true, true, false, 1393)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "stockQuantity", [], "any", false, false, false, 1393), 0)) : (0)), "html", null, true);
                        yield "\"
                                    data-prescription=\"";
                        // line 1394
                        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["product"], "prescriptionRequired", [], "any", false, false, false, 1394)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("true") : ("false"));
                        yield "\"
                                    data-form=\"";
                        // line 1395
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["product"], "form", [], "any", true, true, false, 1395)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "form", [], "any", false, false, false, 1395), "")) : ("")), "html", null, true);
                        yield "\"
                                    data-dosage=\"";
                        // line 1396
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["product"], "dosage", [], "any", true, true, false, 1396)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "dosage", [], "any", false, false, false, 1396), "")) : ("")), "html", null, true);
                        yield "\"
                                    data-unit=\"";
                        // line 1397
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["product"], "unit", [], "any", true, true, false, 1397)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "unit", [], "any", false, false, false, 1397), "")) : ("")), "html", null, true);
                        yield "\"
                                    data-description=\"";
                        // line 1398
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["product"], "description", [], "any", true, true, false, 1398)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "description", [], "any", false, false, false, 1398), "")) : ("")), "html", null, true);
                        yield "\"
                                    data-barcode=\"";
                        // line 1399
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["product"], "barcode", [], "any", true, true, false, 1399)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "barcode", [], "any", false, false, false, 1399), "")) : ("")), "html", null, true);
                        yield "\">
                                ";
                        // line 1400
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 1400), "html", null, true);
                        yield " 
                                ";
                        // line 1401
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["product"], "form", [], "any", false, false, false, 1401)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            yield " - ";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "form", [], "any", false, false, false, 1401), "html", null, true);
                        }
                        // line 1402
                        yield "                                ";
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["product"], "dosage", [], "any", false, false, false, 1402)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            yield " (";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["product"], "dosage", [], "any", false, false, false, 1402), "html", null, true);
                            yield ")";
                        }
                        // line 1403
                        yield "                            </option>
                        ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['product'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 1405
                    yield "                    </select>
                ";
                } else {
                    // line 1407
                    yield "                    <div class=\"text-center py-4\">
                        <i class=\"fas fa-box-open\" style=\"font-size: 2rem; color: var(--gray-300); display: block; margin-bottom: 0.5rem;\"></i>
                        <p class=\"text-muted\">Aucun produit disponible dans cette pharmacie.</p>
                    </div>
                ";
                }
                // line 1412
                yield "            </div>

        ";
            } elseif ((            // line 1414
($context["selectedCountry"] ?? null) && ($context["selectedCity"] ?? null))) {
                // line 1415
                yield "            <div class=\"empty-state\">
                <i class=\"fas fa-store\"></i>
                <h4>Sélectionnez une pharmacie</h4>
                <p class=\"text-muted\">Pour rechercher des produits, veuillez sélectionner une pharmacie dans la liste ci-dessus.</p>
                <a href=\"";
                // line 1419
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("marketplace_pharmacy_search", ["mode" => "product", "country" => ($context["selectedCountry"] ?? null), "city" => ($context["selectedCity"] ?? null)]), "html", null, true);
                yield "\" class=\"btn btn-primary mt-3\">
                    <i class=\"fas fa-undo me-1\"></i> Actualiser
                </a>
            </div>
        ";
            } else {
                // line 1424
                yield "            <div class=\"empty-state\">
                <i class=\"fas fa-search-location\"></i>
                <h4>Sélectionnez un pays et une ville</h4>
                <p class=\"text-muted\">Pour rechercher des produits, veuillez d'abord sélectionner un pays, une ville, puis une pharmacie.</p>
            </div>
        ";
            }
            // line 1430
            yield "    ";
        }
        // line 1431
        yield "</div>

<!-- Modal Détail Produit -->
<div class=\"modal fade\" id=\"productDetailModal\" tabindex=\"-1\" aria-hidden=\"true\">
    <div class=\"modal-dialog modal-dialog-centered modal-lg\">
        <div class=\"modal-content\">
            <div class=\"modal-header\">
                <h5 class=\"modal-title\" id=\"productDetailTitle\">Détail du produit</h5>
                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"modal\"></button>
            </div>
            <div class=\"modal-body\" id=\"productDetailBody\">
                <div class=\"text-center py-4\"><i class=\"fas fa-spinner fa-spin fa-2x text-primary\"></i></div>
            </div>
            <div class=\"modal-footer\">
                <button type=\"button\" class=\"btn btn-secondary\" data-bs-dismiss=\"modal\">Fermer</button>
            </div>
        </div>
    </div>
</div>
";
        yield from [];
    }

    // line 1452
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1453
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
<script src=\"https://code.jquery.com/jquery-3.6.0.min.js\"></script>
<script src=\"https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js\"></script>
<script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js\"></script>

<script>
\$(document).ready(function() {
    // ============================================================ //
    // ✅ VERROU PERSISTANT (survit au rechargement de page)         //
    // ============================================================ //
    const REDIRECT_LOCK_KEY = 'pharmacy_search_redirect_lock';
    const REDIRECT_LOCK_TTL = 2000;

    function acquireRedirectLock() {
        const now = Date.now();
        const last = parseInt(sessionStorage.getItem(REDIRECT_LOCK_KEY) || '0', 10);
        if (now - last < REDIRECT_LOCK_TTL) {
            console.log('⏳ Verrou actif, redirection ignorée');
            return false;
        }
        sessionStorage.setItem(REDIRECT_LOCK_KEY, String(now));
        return true;
    }

    function releaseRedirectLock() {
        sessionStorage.removeItem(REDIRECT_LOCK_KEY);
    }

    // ============================================================ //
    // VARIABLES D'ÉTAT                                              //
    // ============================================================ //
    let isInitializing = true;
    let currentMode = '";
        // line 1485
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["mode"] ?? null), "html", null, true);
        yield "';
    let selectedCountry = '";
        // line 1486
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["selectedCountry"] ?? null), "html", null, true);
        yield "';
    let selectedCity = '";
        // line 1487
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["selectedCity"] ?? null), "html", null, true);
        yield "';
    let selectedPharmacy = '";
        // line 1488
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["selectedPharmacy"] ?? null), "html", null, true);
        yield "';

    console.log('=== 🚀 INITIALISATION ===', { currentMode, selectedCountry, selectedCity, selectedPharmacy });

    // ============================================================ //
    // 1. INITIALISATION SELECT2 (sans déclencher de change natif)   //
    // ============================================================ //
    function initSelect2(selector) {
        const \$select = \$(selector);
        if (!\$select.length || typeof \$.fn.select2 === 'undefined') {
            return;
        }
        if (\$select.data('select2')) {
            \$select.select2('destroy');
        }

        const wasDisabled = \$select.prop('disabled');
        \$select.prop('disabled', true);

        \$select.select2({
            theme: 'default',
            width: '100%',
            placeholder: \$select.find('option:first').text() || '-- Sélectionnez --',
            allowClear: true,
            language: 'fr'
        });

        setTimeout(function() {
            if (!wasDisabled) {
                \$select.prop('disabled', false);
            }
            const container = \$select.next('.select2-container');
            if (container.length) {
                container.css({
                    'display': 'block',
                    'width': '100%',
                    'visibility': 'visible',
                    'opacity': '1'
                });
            }
        }, 0);

        console.log('✅ Select2 initialisé pour:', selector);
    }

    // ============================================================ //
    // 2. CHARGER LES PAYS                                          //
    // ============================================================ //
    function loadCountries() {
        console.log('🌍 Chargement des pays...');
        \$.ajax({
            url: '/marketplace/pharmacies/api/countries',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                const select = \$('#countrySelect');
                select.empty().append('<option value=\"\">-- Sélectionnez un pays --</option>');
                data.forEach(function(country) {
                    select.append(`<option value=\"\${country.code}\" \${selectedCountry === country.code ? 'selected' : ''}>\${country.name}</option>`);
                });
                initSelect2('#countrySelect');

                if (selectedCountry) {
                    select.val(selectedCountry).trigger('change.select2');
                    loadCities(selectedCountry);
                }
                console.log('✅ Pays chargés:', data.length);
            },
            error: function(xhr, status, error) {
                console.error('❌ Erreur chargement pays:', error);
            }
        });
    }

    // ============================================================ //
    // 3. CHARGER LES VILLES                                        //
    // ============================================================ //
    function loadCities(country) {
        console.log('🏙️ Chargement des villes pour:', country);
        const select = \$('#citySelect');
        select.prop('disabled', true).empty().append('<option value=\"\">Chargement...</option>');

        \$.ajax({
            url: `/marketplace/pharmacies/api/cities?country=\${encodeURIComponent(country)}`,
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                select.empty().append('<option value=\"\">-- Sélectionnez une ville --</option>');
                if (data && data.length > 0) {
                    data.forEach(function(city) {
                        select.append(`<option value=\"\${city}\" \${selectedCity === city ? 'selected' : ''}>\${city}</option>`);
                    });
                    select.prop('disabled', false);
                } else {
                    select.append('<option value=\"\">Aucune ville trouvée</option>');
                    select.prop('disabled', true);
                }
                initSelect2('#citySelect');

                if (selectedCity) {
                    select.val(selectedCity).trigger('change.select2');
                    if (currentMode === 'product') {
                        loadPharmacies(selectedCity);
                    }
                }
                console.log('✅ Villes chargées:', data ? data.length : 0);
            },
            error: function(xhr, status, error) {
                console.error('❌ Erreur chargement villes:', error);
                select.empty().append('<option value=\"\">Erreur de chargement</option>');
                select.prop('disabled', true);
                initSelect2('#citySelect');
            }
        });
    }

    // ============================================================ //
    // 4. CHARGER LES PHARMACIES (MODE PRODUIT)                     //
    // ============================================================ //
    function loadPharmacies(city) {
        console.log('🏪 Chargement des pharmacies pour:', city);
        const select = \$('#pharmacySelect');
        const container = \$('#pharmacySelector');

        if (currentMode !== 'product' || !city) {
            container.removeClass('visible').hide();
            select.empty().append('<option value=\"\">-- Sélectionnez une ville d\\'abord --</option>');
            select.prop('disabled', true);
            initSelect2('#pharmacySelect');
            return;
        }

        container.addClass('visible').show();
        select.prop('disabled', true).empty().append('<option value=\"\">Chargement des pharmacies...</option>');

        \$.ajax({
            url: `/marketplace/pharmacies/api/pharmacies?city=\${encodeURIComponent(city)}`,
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                select.empty().append('<option value=\"\">-- Sélectionnez une pharmacie --</option>');
                if (data && data.length > 0) {
                    data.forEach(function(pharmacy) {
                        const selected = selectedPharmacy == pharmacy.id ? 'selected' : '';
                        select.append(`<option value=\"\${pharmacy.id}\" \${selected}>\${pharmacy.name}</option>`);
                    });
                    select.prop('disabled', false);
                } else {
                    select.append('<option value=\"\">Aucune pharmacie trouvée</option>');
                    select.prop('disabled', true);
                }

                initSelect2('#pharmacySelect');

                if (selectedPharmacy) {
                    select.val(selectedPharmacy);
                    select.trigger('change.select2');
                }
                console.log('✅ Pharmacies chargées:', data ? data.length : 0);
            },
            error: function(xhr, status, error) {
                console.error('❌ Erreur chargement pharmacies:', error);
                select.empty().append('<option value=\"\">Erreur de chargement</option>');
                select.prop('disabled', true);
                initSelect2('#pharmacySelect');
            }
        });
    }

    // ============================================================ //
    // 5. APPLIQUER LES FILTRES (UNIQUE POINT DE REDIRECTION)       //
    // ============================================================ //
    function applyFilters() {
        if (!acquireRedirectLock()) {
            return;
        }

        const country = \$('#countrySelect').val() || '';
        const city = \$('#citySelect').val() || '';
        const pharmacy = \$('#pharmacySelect').val() || '';
        const searchPharmacy = \$('#searchPharmacyInput').val() || '';

        console.log('🔍 Application des filtres:', { country, city, pharmacy, searchPharmacy });

        const params = {
            mode: currentMode,
            country: country,
            city: city,
            pharmacy: pharmacy
        };
        if (searchPharmacy) {
            params.search_pharmacy = searchPharmacy;
        }

        redirectTo(params);
    }

    function clearFilters() {
        if (!acquireRedirectLock()) {
            return;
        }
        console.log('🧹 Effacement des filtres');
        redirectTo({ mode: currentMode, country: '', city: '', pharmacy: '' });
    }

    function redirectTo(params) {
        const url = new URL(window.location.href);
        ['mode', 'country', 'city', 'pharmacy', 'search_pharmacy', 'page', 'filter_applied'].forEach(k => {
            url.searchParams.delete(k);
        });
        Object.keys(params).forEach(key => {
            if (params[key] && params[key] !== '') {
                url.searchParams.set(key, params[key]);
            }
        });
        console.log('🔄 Redirection vers:', url.toString());
        window.location.replace(url.toString());
    }

    // ============================================================ //
    // 6. ÉVÉNEMENTS (aucun ne déclenche de redirection)             //
    // ============================================================ //
    \$('#countrySelect').on('change', function() {
        if (isInitializing) return;
        const country = this.value;
        console.log('🌍 Pays changé:', country);
        if (country) {
            loadCities(country);
        } else {
            \$('#citySelect').empty().append('<option value=\"\">-- Sélectionnez une ville --</option>').prop('disabled', true);
            \$('#pharmacySelect').empty().append('<option value=\"\">-- Sélectionnez une ville d\\'abord --</option>').prop('disabled', true);
            \$('#pharmacySelector').removeClass('visible').hide();
            initSelect2('#citySelect');
            initSelect2('#pharmacySelect');
        }
    });

    \$('#citySelect').on('change', function() {
        if (isInitializing) return;
        const city = this.value;
        console.log('🏙️ Ville changée:', city);
        if (city && currentMode === 'product') {
            loadPharmacies(city);
        } else {
            \$('#pharmacySelect').empty().append('<option value=\"\">-- Sélectionnez une ville d\\'abord --</option>').prop('disabled', true);
            \$('#pharmacySelector').removeClass('visible').hide();
            initSelect2('#pharmacySelect');
        }
    });

    // ✅ La sélection pharmacie NE FAIT RIEN
    \$('#pharmacySelect').on('select2:select', function(e) {
        console.log('🏪 Pharmacie sélectionnée (sans redirection):', e.params.data.id);
    });

    // ✅ SEUL le bouton Appliquer déclenche la redirection
    \$('#applyFiltersBtn').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        applyFilters();
    });

    \$('#clearFiltersBtn').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        clearFilters();
    });

    // Entrée dans le champ recherche = Appliquer
    \$('#searchPharmacyInput').on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            applyFilters();
        }
    });

    // ============================================================ //
    // 7. PRODUIT SELECT2 (affichage modal, aucune redirection)      //
    // ============================================================ //
    ";
        // line 1767
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["products"] ?? null)) > 0)) {
            // line 1768
            yield "    const productSelect = document.getElementById('productSelect');
    if (productSelect && typeof \$ !== 'undefined' && typeof \$.fn.select2 !== 'undefined') {
        \$(productSelect).select2({
            theme: 'default',
            width: '100%',
            placeholder: '-- Sélectionnez un produit --',
            allowClear: true,
            language: 'fr',
            templateResult: function(option) {
                if (!option.id) return option.text;
                const el = option.element;
                if (!el) return option.text;
                const name = el.getAttribute('data-name') || option.text;
                const price = el.getAttribute('data-price') || 'Prix non défini';
                const prescription = el.getAttribute('data-prescription') === 'true';
                const form = el.getAttribute('data-form') || '';
                const dosage = el.getAttribute('data-dosage') || '';
                let meta = [];
                if (form) meta.push(form);
                if (dosage) meta.push(dosage);
                return \$(`
                    <div class=\"product-info\">
                        <div>
                            <span class=\"product-name\">\${name}</span>
                            \${meta.length > 0 ? `<span class=\"product-meta\" style=\"font-size:0.75rem;color:#94a3b8;margin-left:0.5rem;\">\${meta.join(' · ')}</span>` : ''}
                            \${prescription ? `<span class=\"prescription-badge\" style=\"font-size:0.65rem;padding:0.1rem 0.5rem;border-radius:50px;background:#fef3c7;color:#92400e;margin-left:0.5rem;\"><i class=\"fas fa-prescription-bottle\"></i> Ordonnance</span>` : ''}
                        </div>
                        <span class=\"product-price\">\${price}</span>
                    </div>
                `);
            },
            templateSelection: function(option) {
                if (!option.id) return option.text;
                const el = option.element;
                if (!el) return option.text;
                const name = el.getAttribute('data-name') || option.text;
                const price = el.getAttribute('data-price') || '';
                const prescription = el.getAttribute('data-prescription') === 'true';
                return \$(`
                    <div class=\"d-flex justify-content-between align-items-center w-100\">
                        <span><i class=\"fas fa-box me-2 text-primary\"></i> \${name}\${prescription ? ' <span class=\"badge bg-warning ms-1\"><i class=\"fas fa-prescription-bottle\"></i></span>' : ''}</span>
                        <span class=\"text-primary fw-bold\">\${price}</span>
                    </div>
                `);
            }
        });

        \$(productSelect).on('select2:select', function(e) {
            const data = e.params.data;
            if (!data || !data.element) return;
            const el = data.element;
            const body = document.getElementById('productDetailBody');
            const title = document.getElementById('productDetailTitle');
            if (!body || !title) return;

            const product = {
                name: el.getAttribute('data-name') || data.text,
                category: el.getAttribute('data-category') || 'Non catégorisé',
                price: el.getAttribute('data-price') || 'Prix non défini',
                stock: parseInt(el.getAttribute('data-stock') || '0', 10),
                prescription: el.getAttribute('data-prescription') === 'true',
                form: el.getAttribute('data-form') || '',
                dosage: el.getAttribute('data-dosage') || '',
                unit: el.getAttribute('data-unit') || '',
                description: el.getAttribute('data-description') || '',
                barcode: el.getAttribute('data-barcode') || ''
            };
            title.textContent = product.name || 'Détail du produit';
            const isInStock = product.stock > 0;
            body.innerHTML = `
                <div class=\"container-fluid p-0\">
                    <div class=\"row\">
                        <div class=\"col-md-7\">
                            <div class=\"mb-3\">
                                <h6 class=\"text-muted\"><i class=\"fas fa-tag me-1\"></i> Catégorie</h6>
                                <p class=\"mb-0\">\${product.category || 'Non catégorisé'}</p>
                            </div>
                            <div class=\"row\">
                                <div class=\"col-md-6\">
                                    <div class=\"mb-3\">
                                        <h6 class=\"text-muted\"><i class=\"fas fa-capsules me-1\"></i> Forme</h6>
                                        <p class=\"mb-0\">\${product.form || 'Non spécifiée'}</p>
                                    </div>
                                </div>
                                <div class=\"col-md-6\">
                                    <div class=\"mb-3\">
                                        <h6 class=\"text-muted\"><i class=\"fas fa-weight me-1\"></i> Dosage</h6>
                                        <p class=\"mb-0\">\${product.dosage || 'Non spécifié'}</p>
                                    </div>
                                </div>
                            </div>
                            \${product.unit ? `<div class=\"mb-3\"><h6 class=\"text-muted\"><i class=\"fas fa-ruler me-1\"></i> Unité</h6><p class=\"mb-0\">\${product.unit}</p></div>` : ''}
                            \${product.description ? `<div class=\"mb-3\"><h6 class=\"text-muted\"><i class=\"fas fa-align-left me-1\"></i> Description</h6><p class=\"mb-0\">\${product.description}</p></div>` : ''}
                            \${product.barcode ? `<div class=\"mb-3\"><h6 class=\"text-muted\"><i class=\"fas fa-barcode me-1\"></i> Code-barres</h6><p class=\"mb-0\" style=\"font-family:monospace;\">\${product.barcode}</p></div>` : ''}
                        </div>
                        <div class=\"col-md-5\">
                            <div class=\"card bg-light p-3\">
                                <div class=\"mb-3\">
                                    <h6 class=\"text-muted\">Prix</h6>
                                    <p class=\"h3 text-primary mb-0\">\${product.price}</p>
                                </div>
                                <div class=\"mb-3\">
                                    <h6 class=\"text-muted\">Disponibilité</h6>
                                    <span class=\"product-status \${isInStock ? 'in-stock' : 'out-of-stock'}\">
                                        <i class=\"fas \${isInStock ? 'fa-check-circle' : 'fa-times-circle'}\"></i>
                                        \${isInStock ? `Disponible\${product.stock > 0 ? ` (\${product.stock} en stock)` : ''}` : 'Non disponible'}
                                    </span>
                                </div>
                                \${product.prescription ? `
                                    <div>
                                        <h6 class=\"text-muted\">Prescription</h6>
                                        <span class=\"prescription-badge\"><i class=\"fas fa-prescription-bottle\"></i> Ordonnance requise</span>
                                    </div>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                </div>
            `;
            new bootstrap.Modal(document.getElementById('productDetailModal')).show();
        });
    }
    ";
        }
        // line 1891
        yield "
    // ============================================================ //
    // 8. INITIALISATION                                             //
    // ============================================================ //
    initSelect2('#countrySelect');
    initSelect2('#citySelect');
    initSelect2('#pharmacySelect');
    loadCountries();

    if (currentMode === 'product' && selectedCity) {
        \$('#pharmacySelector').addClass('visible').show();
    } else {
        \$('#pharmacySelector').removeClass('visible').hide();
    }

    setTimeout(function() {
        isInitializing = false;
        releaseRedirectLock();
        console.log('✅ Événements change autorisés');
    }, 1500);

    console.log('=== ✅ INITIALISATION TERMINÉE ===');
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
        return "marketplace/pharmacy/search.html.twig";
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
        return array (  2412 => 1891,  2287 => 1768,  2285 => 1767,  2003 => 1488,  1999 => 1487,  1995 => 1486,  1991 => 1485,  1956 => 1453,  1949 => 1452,  1925 => 1431,  1922 => 1430,  1914 => 1424,  1906 => 1419,  1900 => 1415,  1898 => 1414,  1894 => 1412,  1887 => 1407,  1883 => 1405,  1876 => 1403,  1869 => 1402,  1864 => 1401,  1860 => 1400,  1856 => 1399,  1852 => 1398,  1848 => 1397,  1844 => 1396,  1840 => 1395,  1836 => 1394,  1832 => 1393,  1828 => 1392,  1824 => 1391,  1820 => 1390,  1815 => 1389,  1811 => 1388,  1807 => 1386,  1805 => 1385,  1799 => 1382,  1792 => 1377,  1788 => 1375,  1783 => 1372,  1781 => 1370,  1780 => 1369,  1779 => 1368,  1778 => 1367,  1777 => 1366,  1776 => 1365,  1775 => 1363,  1771 => 1361,  1768 => 1360,  1763 => 1357,  1761 => 1355,  1760 => 1354,  1759 => 1353,  1758 => 1352,  1757 => 1351,  1756 => 1350,  1755 => 1348,  1751 => 1347,  1748 => 1346,  1745 => 1345,  1740 => 1342,  1738 => 1340,  1737 => 1339,  1736 => 1338,  1735 => 1337,  1734 => 1336,  1733 => 1335,  1732 => 1333,  1728 => 1332,  1725 => 1331,  1722 => 1330,  1717 => 1327,  1715 => 1325,  1714 => 1324,  1713 => 1323,  1712 => 1322,  1711 => 1321,  1710 => 1320,  1709 => 1318,  1705 => 1317,  1702 => 1316,  1696 => 1315,  1691 => 1314,  1686 => 1313,  1683 => 1312,  1681 => 1311,  1677 => 1309,  1674 => 1308,  1672 => 1307,  1668 => 1305,  1664 => 1303,  1660 => 1301,  1658 => 1300,  1650 => 1294,  1648 => 1293,  1647 => 1292,  1646 => 1291,  1645 => 1289,  1639 => 1285,  1628 => 1276,  1619 => 1270,  1611 => 1264,  1608 => 1263,  1593 => 1261,  1588 => 1260,  1586 => 1259,  1577 => 1252,  1575 => 1250,  1574 => 1249,  1573 => 1248,  1563 => 1241,  1559 => 1240,  1555 => 1239,  1550 => 1236,  1543 => 1230,  1541 => 1229,  1540 => 1228,  1539 => 1226,  1535 => 1224,  1528 => 1219,  1522 => 1216,  1514 => 1214,  1508 => 1213,  1505 => 1212,  1502 => 1211,  1499 => 1210,  1494 => 1209,  1491 => 1208,  1488 => 1207,  1485 => 1206,  1482 => 1205,  1479 => 1204,  1477 => 1203,  1472 => 1201,  1467 => 1199,  1459 => 1193,  1456 => 1192,  1452 => 1190,  1444 => 1184,  1440 => 1182,  1435 => 1179,  1427 => 1175,  1421 => 1171,  1419 => 1170,  1418 => 1169,  1416 => 1167,  1414 => 1166,  1406 => 1160,  1402 => 1158,  1396 => 1156,  1394 => 1155,  1388 => 1151,  1384 => 1149,  1376 => 1146,  1373 => 1145,  1369 => 1143,  1363 => 1139,  1361 => 1138,  1360 => 1137,  1359 => 1136,  1358 => 1135,  1356 => 1133,  1354 => 1132,  1351 => 1131,  1345 => 1129,  1343 => 1128,  1342 => 1127,  1341 => 1126,  1340 => 1125,  1338 => 1123,  1334 => 1121,  1331 => 1120,  1329 => 1119,  1326 => 1118,  1317 => 1115,  1312 => 1114,  1310 => 1113,  1309 => 1112,  1308 => 1111,  1307 => 1110,  1305 => 1108,  1301 => 1107,  1298 => 1106,  1295 => 1105,  1291 => 1103,  1289 => 1102,  1286 => 1101,  1284 => 1100,  1283 => 1098,  1282 => 1097,  1280 => 1095,  1278 => 1094,  1275 => 1093,  1272 => 1092,  1270 => 1091,  1267 => 1090,  1263 => 1088,  1257 => 1084,  1255 => 1083,  1254 => 1082,  1253 => 1081,  1252 => 1080,  1250 => 1078,  1248 => 1077,  1245 => 1076,  1243 => 1075,  1239 => 1073,  1226 => 1065,  1224 => 1064,  1223 => 1063,  1222 => 1062,  1221 => 1060,  1216 => 1057,  1214 => 1056,  1213 => 1055,  1212 => 1054,  1211 => 1053,  1210 => 1051,  1206 => 1049,  1199 => 1046,  1193 => 1045,  1190 => 1044,  1185 => 1043,  1183 => 1042,  1180 => 1041,  1178 => 1040,  1172 => 1036,  1166 => 1033,  1163 => 1032,  1161 => 1031,  1154 => 1029,  1149 => 1027,  1141 => 1021,  1137 => 1020,  1129 => 1015,  1123 => 1012,  1119 => 1010,  1116 => 1009,  1114 => 1008,  1111 => 1007,  1109 => 1006,  1108 => 1005,  1107 => 1004,  1106 => 1003,  1104 => 1002,  1101 => 1001,  1099 => 1000,  1096 => 999,  1093 => 995,  1091 => 993,  1090 => 992,  1089 => 991,  1088 => 990,  1087 => 989,  1086 => 988,  1085 => 987,  1076 => 978,  1072 => 977,  1065 => 973,  1061 => 972,  1052 => 966,  1046 => 963,  1041 => 961,  1037 => 960,  1032 => 957,  1025 => 956,  72 => 7,  65 => 6,  54 => 4,  43 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "marketplace/pharmacy/search.html.twig", "C:\\wamp64\\www\\Mes projets en Symfony\\hma_market\\templates\\marketplace\\pharmacy\\search.html.twig");
    }
}
