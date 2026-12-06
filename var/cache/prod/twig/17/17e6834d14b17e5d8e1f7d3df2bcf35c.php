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

/* admin/category_recipe/edit.html.twig */
class __TwigTemplate_2f4e7d1aee9781afed306951d83357b8 extends Template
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
        yield "Modifier ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["category"] ?? null), "name", [], "any", false, false, false, 5), "html", null, true);
        yield " - HMA Market";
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
   ANIMATIONS
   ============================================ */
.slide-in-left {
    animation: slideInLeft 0.5s ease-out;
}
@keyframes slideInLeft {
    from { transform: translateX(-20px); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}
.float-up {
    animation: floatUp 3s ease-in-out infinite;
}
@keyframes floatUp {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}
.btn-hover-scale {
    transition: all 0.2s ease;
}
.btn-hover-scale:hover {
    transform: scale(1.05);
}
.breadcrumb {
    background-color: transparent;
    padding-left: 0;
}
.breadcrumb-item a {
    color: #667eea;
    transition: color 0.2s ease;
}
.breadcrumb-item a:hover {
    color: #0463f1;
    text-decoration: underline;
}
.breadcrumb-item.active {
    color: #6c757d;
}

/* ============================================
   CARTES
   ============================================ */
.card-hover {
    transition: all 0.3s ease;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid #eef0f3;
}
.card-hover:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.10) !important;
}
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #0463f1 100%) !important;
}

/* ============================================
   CHAMPS FORM
   ============================================ */
.form-floating > label {
    padding-left: 2.5rem;
    font-size: 0.85rem;
}
.form-floating > .form-control,
.form-floating > .form-select {
    height: calc(3.2rem + 2px);
    line-height: 1.25;
    padding: 0.8rem 0.75rem 0.4rem 2.5rem;
    font-size: 0.9rem;
    border-radius: 10px;
    border: 2px solid #e6e9ef;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.form-floating > .form-control:focus,
.form-floating > .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
}
.form-floating > .form-control:focus ~ label,
.form-floating > .form-control:not(:placeholder-shown) ~ label,
.form-floating > .form-select:focus ~ label,
.form-floating > .form-select:not([value=\"\"]):not(:placeholder-shown) ~ label {
    transform: scale(.85) translateY(-0.7rem) translateX(0.15rem);
    color: #667eea;
    font-size: 0.75rem;
}

/* ============================================
   SELECT2
   ============================================ */
.select2-container--bootstrap-5 .select2-selection {
    border: 2px solid #e6e9ef;
    border-radius: 10px !important;
    min-height: calc(3.2rem + 2px);
    padding: 0.8rem 0.75rem 0.4rem 2.5rem;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
    line-height: 1.5;
    padding-left: 0;
    font-size: 0.9rem;
}
.select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
    height: 100% !important;
}

/* ============================================
   SWITCHES
   ============================================ */
.form-switch .form-check-input {
    width: 2.8em;
    height: 1.5em;
    cursor: pointer;
    margin-top: 0.2rem;
}
.form-check-input:checked {
    background-color: #198754;
    border-color: #198754;
}

/* ============================================
   BOUTONS
   ============================================ */
.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #0463f1 100%);
    border: none;
    transition: all 0.3s ease;
}
.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}
.btn-info {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
    border: none;
    transition: all 0.3s ease;
}
.btn-info:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(23, 162, 184, 0.4);
}
.profile-preview {
    transition: all 0.3s ease;
}
.profile-preview:hover {
    transform: scale(1.03);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

/* ============================================
   FOOTER D'ACTIONS
   ============================================ */
.form-actions-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
    background: #f8f9fa;
    border-top: 1px solid #eef0f3;
    padding: 1rem 1.5rem;
    border-radius: 0 0 14px 14px;
}
.form-actions-footer .actions-left,
.form-actions-footer .actions-right {
    display: flex;
    gap: 0.5rem;
    align-items: center;
    flex-wrap: wrap;
}
.form-actions-footer .actions-right {
    margin-left: auto;
}
.form-actions-footer .btn {
    padding: 0.5rem 1.1rem;
    font-size: 0.875rem;
    border-radius: 10px;
    font-weight: 500;
    transition: all 0.2s ease;
}

/* ============================================
   RESPONSIVE TABLETTE
   ============================================ */
@media (min-width: 577px) and (max-width: 991.98px) {
    .card-body { padding: 1.25rem !important; }
    .profile-preview,
    .category-placeholder {
        width: 140px !important;
        height: 140px !important;
    }
}

/* ============================================
   RESPONSIVE MOBILE
   ============================================ */
@media (max-width: 768px) {
    .container-fluid {
        padding-left: 0.5rem !important;
        padding-right: 0.5rem !important;
    }
    .card-body { padding: 0.85rem !important; }
    .card-header { padding: 0.6rem 0.85rem !important; }

    .form-floating > .form-control,
    .form-floating > .form-select {
        height: calc(3rem + 2px);
        padding: 0.6rem 0.5rem 0.3rem 2rem;
        font-size: 0.85rem;
    }
    .form-floating > label {
        padding-left: 2rem;
        font-size: 0.8rem;
    }
    .select2-container--bootstrap-5 .select2-selection {
        min-height: calc(3rem + 2px);
        padding: 0.6rem 0.5rem 0.3rem 2rem;
    }
    .profile-preview,
    .category-placeholder {
        width: 110px !important;
        height: 110px !important;
    }
    .category-placeholder i { font-size: 2.5rem !important; }

    /* Boutons superposés */
    .form-actions-footer {
        flex-direction: column;
        align-items: stretch;
        gap: 0.5rem;
        padding: 0.85rem;
    }
    .form-actions-footer .actions-left,
    .form-actions-footer .actions-right {
        width: 100%;
        margin-left: 0;
        gap: 0.5rem;
    }
    .form-actions-footer .btn {
        flex: 1 1 100%;
        width: 100%;
        padding: 0.55rem 0.75rem;
        font-size: 0.85rem;
    }

    h1.h3 { font-size: 1.15rem !important; }
    .breadcrumb { font-size: 0.75rem; }

    .card-hover:hover,
    .btn-primary:hover,
    .btn-info:hover,
    .profile-preview:hover {
        transform: none !important;
        box-shadow: inherit !important;
    }
}

@media (max-width: 480px) {
    .container-fluid {
        padding-left: 0.25rem !important;
        padding-right: 0.25rem !important;
    }
    .card-body { padding: 0.65rem !important; }
    .card-header { padding: 0.5rem 0.65rem !important; font-size: 0.85rem; }
    .profile-preview,
    .category-placeholder {
        width: 90px !important;
        height: 90px !important;
    }
    .category-placeholder i { font-size: 2rem !important; }
    .form-actions-footer .btn { font-size: 0.8rem; padding: 0.5rem 0.6rem; }
}
</style>
";
        yield from [];
    }

    // line 287
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 288
        yield "<div class=\"container-fluid px-4\">
    <!-- ============================================
         EN-TÊTE
         ============================================ -->
    <div class=\"d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2\">
        <div>
            <nav aria-label=\"breadcrumb\">
                <ol class=\"breadcrumb\">
                    <li class=\"breadcrumb-item\">
                        <a href=\"";
        // line 297
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_recipe_index");
        yield "\" class=\"text-decoration-none\">
                            <i class=\"fas fa-list-alt me-1\"></i> Sections menu
                        </a>
                    </li>
                    <li class=\"breadcrumb-item\">
                        <a href=\"";
        // line 302
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_recipe_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["category"] ?? null), "id", [], "any", false, false, false, 302)]), "html", null, true);
        yield "\" class=\"text-decoration-none\">
                            ";
        // line 303
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Twig\Extra\String\StringExtension']->createUnicodeString(CoreExtension::getAttribute($this->env, $this->source, ($context["category"] ?? null), "name", [], "any", false, false, false, 303)), "truncate", [20, "..."], "method", false, false, false, 303), "html", null, true);
        yield "
                        </a>
                    </li>
                    <li class=\"breadcrumb-item active\">Modifier</li>
                </ol>
            </nav>
            <div class=\"d-flex align-items-center flex-wrap gap-2\">
                <a href=\"";
        // line 310
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_recipe_index");
        yield "\" class=\"btn btn-outline-secondary btn-hover-scale\">
                    <i class=\"fas fa-arrow-left me-1\"></i> Retour
                </a>
                <h1 class=\"h3 mb-0 text-gray-800 slide-in-left\">
                    <i class=\"fas fa-edit me-2\"></i> Modifier la catégorie de plats
                </h1>
            </div>
            <p class=\"text-muted mt-2\">Mettez à jour les informations de la catégorie</p>
        </div>
        <div class=\"float-up d-none d-md-block\">
            <i class=\"fas fa-utensils fa-3x text-primary opacity-75\"></i>
        </div>
    </div>

    <!-- ============================================
         ALERTES FLASH
         ============================================ -->
    ";
        // line 327
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "flashes", ["success"], "method", false, false, false, 327));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 328
            yield "        <div class=\"alert alert-success alert-dismissible fade show\" role=\"alert\">
            <i class=\"fas fa-check-circle me-2\"></i> ";
            // line 329
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "
            <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>
        </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 333
        yield "    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "flashes", ["error"], "method", false, false, false, 333));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 334
            yield "        <div class=\"alert alert-danger alert-dismissible fade show\" role=\"alert\">
            <i class=\"fas fa-exclamation-circle me-2\"></i> ";
            // line 335
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "
            <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>
        </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 339
        yield "
    <!-- ============================================
         FORMULAIRE (partial)
         ============================================ -->
    ";
        // line 343
        yield Twig\Extension\CoreExtension::include($this->env, $context, "admin/category_recipe/_form.html.twig", ["form" =>         // line 344
($context["form"] ?? null), "category" =>         // line 345
($context["category"] ?? null), "button_label" => "Mettre à jour"]);
        // line 347
        yield "
</div>
";
        yield from [];
    }

    // line 351
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 352
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
<script src=\"https://code.jquery.com/jquery-3.6.0.min.js\"></script>
<script src=\"https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js\"></script>
<script src=\"https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/i18n/fr.js\"></script>
<script>
function previewCategoryImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        const preview = document.querySelector('.profile-preview') || 
                       document.querySelector('.category-placeholder');
        
        reader.onload = function(e) {
            if (preview && preview.classList.contains('category-placeholder')) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'img-fluid rounded shadow-lg profile-preview';
                img.style = 'width: 150px; height: 150px; object-fit: cover; border: 4px solid #f8f9fa;';
                preview.parentNode.replaceChild(img, preview);
            } else if (preview) {
                preview.src = e.target.result;
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // ========== Select2 pour catégorie parente ==========
    const categorySelect = document.getElementById('category_recipe_parent_select');
    if (categorySelect && typeof \$ !== 'undefined') {
        if (\$(categorySelect).data('select2')) {
            \$(categorySelect).select2('destroy');
        }
        \$(categorySelect).select2({
            theme: 'bootstrap-5',
            language: 'fr',
            width: '100%',
            placeholder: 'Rechercher une catégorie parente...',
            allowClear: true,
            minimumInputLength: 0,
            dropdownAutoWidth: true,
            dropdownParent: \$('.card-body')
        });
    }

    // ========== Switch statut ==========
    const activeSwitch = document.getElementById('";
        // line 398
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "is_active", [], "any", false, false, false, 398), "vars", [], "any", false, false, false, 398), "id", [], "any", false, false, false, 398), "html", null, true);
        yield "');
    const statusLabel = activeSwitch?.nextElementSibling;
    const statusBadge = activeSwitch?.parentElement?.parentElement?.querySelector('.badge');
    if (activeSwitch && statusLabel && statusBadge) {
        activeSwitch.addEventListener('change', function() {
            const isActive = this.checked;
            statusLabel.textContent = isActive ? 'Catégorie active' : 'Catégorie inactive';
            statusBadge.textContent = isActive ? 'ACTIVE' : 'INACTIVE';
            statusBadge.className = isActive ? 'badge bg-success' : 'badge bg-danger';
        });
    }

    // ========== Validation Bootstrap ==========
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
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
        return "admin/category_recipe/edit.html.twig";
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
        return array (  525 => 398,  476 => 352,  469 => 351,  462 => 347,  460 => 345,  459 => 344,  458 => 343,  452 => 339,  442 => 335,  439 => 334,  434 => 333,  424 => 329,  421 => 328,  417 => 327,  397 => 310,  387 => 303,  383 => 302,  375 => 297,  364 => 288,  357 => 287,  74 => 8,  67 => 7,  54 => 5,  43 => 3,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/category_recipe/edit.html.twig", "C:\\wamp64\\www\\Mes projets en Symfony\\hma_market\\templates\\admin\\category_recipe\\edit.html.twig");
    }
}
