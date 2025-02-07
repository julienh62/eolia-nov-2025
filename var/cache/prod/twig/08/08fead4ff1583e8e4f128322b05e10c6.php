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

/* calendarFilter/index.html.twig */
class __TwigTemplate_73b82961ab469100babee4d8f59a9682 extends Template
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
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("base.html.twig", "calendarFilter/index.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "calendar index";
        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 6
        yield "
      ";
        // line 7
        if (($context["fullName"] ?? null)) {
            // line 8
            yield "         <h1>Bienvenue, ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["fullName"] ?? null), "html", null, true);
            yield " !</h1>
      ";
        }
        // line 10
        yield "
 

   <section class=\"titre-accueil\">

 

      <div class=\"presentationactivities\">
             ";
        // line 18
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["titles"] ?? null));
        foreach ($context['_seq'] as $context["key"] => $context["title"]) {
            // line 19
            yield "                <div class=\"presentationimgettitle\"> 
                    <img class=\"imgsite\" src=\"";
            // line 20
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/images/" . (($_v0 = ($context["images"] ?? null)) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0[$context["key"]] ?? null) : null))), "html", null, true);
            yield "\" alt=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["title"], "html", null, true);
            yield " Image\">
                    <h2 class=\"titreh2\"><a href=\"";
            // line 21
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_agenda_by_category", ["categoryTitle" => $context["title"]]), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["title"], "html", null, true);
            yield "</a></h2>
               </div>        
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['key'], $context['title'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 24
        yield "           
      </div>
        
   </section>

    <h1>Les séances</h1>

    <div id=\"search\">
        <form id=\"searchForm\">
            <div id=\"formsearch\">
                <div>
                    <label for=\"valeurMin\">Nombre de place recherché minimum:</label>
                    <input type=\"number\" id=\"min-price\" name=\"min\" min=\"0\" value=\"1\" max=\"100\" step=\"1\">
                    <label for=\"calendar-select\">Choisir une activité:</label>
                    <select name=\"category\" id=\"calendar-select\">
                        <option value=\"all\" selected>Toutes les activités</option>
                        ";
        // line 40
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["categories"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["categorie"]) {
            // line 41
            yield "                            ";
            if (CoreExtension::getAttribute($this->env, $this->source, $context["categorie"], "activity", [], "any", false, false, false, 41)) {
                // line 42
                yield "                                <option value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["categorie"], "titleCategory", [], "any", false, false, false, 42), "html", null, true);
                yield "\">
                                    ";
                // line 43
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["categorie"], "titleCategory", [], "any", false, false, false, 43), "html", null, true);
                yield "
                                </option>
                            ";
            }
            // line 46
            yield "                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['categorie'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 47
        yield "                    </select>    
                </div>
                <div>
                    <label for=\"begin\">Date début recherche</label>
                    <input type=\"date\" id=\"begin\" name=\"begin\" value=\"";
        // line 51
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "Y-m-d"), "html", null, true);
        yield "\">
                </div>
                <div>
                    <label for=\"end\">Date fin de recherche</label>
                    ";
        // line 55
        $context["nextDay"] = $this->extensions['Twig\Extension\CoreExtension']->modifyDate("now", "+6 months");
        // line 56
        yield "                     <input type=\"date\" id=\"end\" name=\"end\" value=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(($context["nextDay"] ?? null), "Y-m-d"), "html", null, true);
        yield "\">
                </div>
                <div>
                    <button class =\"button\" type=\"submit\">Valider</button>
                </div>
            </div>
        </form>
    </div>
    
    <div id=\"calendarList\">
        <div id=\"loadingIndicator\">
            <p>Veuillez patienter, nous lançons la recherche...</p>
            <div class=\"loader\"></div>
        </div>

    </div>

";
        yield from [];
    }

    // line 75
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 76
        yield "    
        
        <script src=\"";
        // line 78
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("assets/js/formsearchactivity.js"), "html", null, true);
        yield "\"></script>

    ";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "calendarFilter/index.html.twig";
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
        return array (  208 => 78,  204 => 76,  197 => 75,  173 => 56,  171 => 55,  164 => 51,  158 => 47,  152 => 46,  146 => 43,  141 => 42,  138 => 41,  134 => 40,  116 => 24,  105 => 21,  99 => 20,  96 => 19,  92 => 18,  82 => 10,  76 => 8,  74 => 7,  71 => 6,  64 => 5,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "calendarFilter/index.html.twig", "/var/www/symfony/templates/calendarFilter/index.html.twig");
    }
}
