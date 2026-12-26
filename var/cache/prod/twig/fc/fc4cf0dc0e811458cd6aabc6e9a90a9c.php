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

/* marketplace/pharmacy/_filters.html.twig */
class __TwigTemplate_33dedef081d0c858ad0a18ad779352fe extends Template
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

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 3
        yield "
<div class=\"filters-container\">
    <form method=\"get\" id=\"filterForm\" class=\"filter-group\" onsubmit=\"return false;\">
        <input type=\"hidden\" name=\"mode\" value=\"";
        // line 6
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["mode"] ?? null), "html", null, true);
        yield "\">
        
        <div class=\"filter-item\">
            <label for=\"countrySelect\">
                <i class=\"fas fa-globe text-primary me-1\"></i> Pays
            </label>
            <select id=\"countrySelect\" class=\"form-select select2\">
                <option value=\"\">-- Sélectionnez un pays --</option>
            </select>
        </div>
        
        <div class=\"filter-item\">
            <label for=\"citySelect\">
                <i class=\"fas fa-city text-primary me-1\"></i> Ville
            </label>
            <select id=\"citySelect\" class=\"form-select select2\" disabled>
                <option value=\"\">-- Sélectionnez une ville --</option>
            </select>
        </div>

        ";
        // line 26
        if ((($context["mode"] ?? null) == "pharmacy")) {
            // line 27
            yield "        <div class=\"filter-item\">
            <label for=\"searchPharmacyInput\">
                <i class=\"fas fa-search text-primary me-1\"></i> Rechercher
            </label>
            <input type=\"text\" id=\"searchPharmacyInput\" class=\"form-control\" 
                   placeholder=\"Nom de la pharmacie...\" 
                   value=\"";
            // line 33
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("searchPharmacy", $context)) ? (Twig\Extension\CoreExtension::default(($context["searchPharmacy"] ?? null), "")) : ("")), "html", null, true);
            yield "\">
        </div>
        ";
        }
        // line 36
        yield "    </form>

    ";
        // line 39
        yield "    <div id=\"pharmacySelector\" class=\"pharmacy-select-container ";
        if (((($context["mode"] ?? null) == "product") && ($context["selectedCity"] ?? null))) {
            yield "visible";
        }
        yield "\">
        <div class=\"filter-group\" style=\"margin-top: 0;\">
            <div class=\"filter-item\">
                <label for=\"pharmacySelect\">
                    <i class=\"fas fa-store text-primary me-1\"></i> Pharmacie
                </label>
                <select id=\"pharmacySelect\" class=\"form-select select2\" ";
        // line 45
        if ((($tmp =  !($context["selectedCity"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "disabled";
        }
        yield ">
                    <option value=\"\">-- Sélectionnez une pharmacie --</option>
                    ";
        // line 47
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["pharmacies"] ?? null)) > 0)) {
            // line 48
            yield "                        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["pharmacies"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["pharmacy"]) {
                // line 49
                yield "                            <option value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["pharmacy"], "id", [], "any", false, false, false, 49), "html", null, true);
                yield "\" ";
                if ((($context["selectedPharmacy"] ?? null) == CoreExtension::getAttribute($this->env, $this->source, $context["pharmacy"], "id", [], "any", false, false, false, 49))) {
                    yield "selected";
                }
                yield ">
                                ";
                // line 50
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["pharmacy"], "name", [], "any", false, false, false, 50), "html", null, true);
                yield "
                            </option>
                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['pharmacy'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 53
            yield "                    ";
        }
        // line 54
        yield "                </select>
            </div>
        </div>
    </div>

    ";
        // line 60
        yield "    <div class=\"filter-actions\">
        <button type=\"button\" id=\"applyFiltersBtn\" class=\"btn btn-primary\">
            <i class=\"fas fa-check\"></i> Appliquer
        </button>
        <button type=\"button\" id=\"clearFiltersBtn\" class=\"btn btn-outline-secondary\">
            <i class=\"fas fa-eraser\"></i> Effacer
        </button>
    </div>
</div>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "marketplace/pharmacy/_filters.html.twig";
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
        return array (  144 => 60,  137 => 54,  134 => 53,  125 => 50,  116 => 49,  111 => 48,  109 => 47,  102 => 45,  90 => 39,  86 => 36,  80 => 33,  72 => 27,  70 => 26,  47 => 6,  42 => 3,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "marketplace/pharmacy/_filters.html.twig", "C:\\wamp64\\www\\Mes projets en Symfony\\hma_market\\templates\\marketplace\\pharmacy\\_filters.html.twig");
    }
}
