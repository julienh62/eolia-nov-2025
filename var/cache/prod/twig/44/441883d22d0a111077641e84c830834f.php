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

/* admin/calendar/index.html.twig */
class __TwigTemplate_8203e7ae63b9402d38a9206c6dcc568c extends Template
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
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.admin.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/calendar/index.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Calendar index";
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
        yield "    <h1>Calendar indexs Back-office</h1>

    <div class=\"onlydesktop\">
     <table class=\"tableau\">
        <thead class=\"tableau\">
            <tr>
              
                <th>Catégorie</th>
                <th>Start</th>
                <th>End</th>
                <th>Prix</th>
                <th>Stock</th>
                <th>action</th>
                <th>action</th>
            </tr>
        </thead>
        <tbody>
        ";
        // line 23
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["calendars"] ?? null));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["calendar"]) {
            // line 24
            yield "            <tr>
               
                <td class=\"tableau\">";
            // line 26
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "category", [], "any", false, false, false, 26), "html", null, true);
            yield "</td>
                <td class=\"tableau\">";
            // line 27
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "start", [], "any", false, false, false, 27)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "start", [], "any", false, false, false, 27), "Y-m-d H:i:s"), "html", null, true)) : (""));
            yield "</td>
                <td class=\"tableau\">";
            // line 28
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "end", [], "any", false, false, false, 28)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "end", [], "any", false, false, false, 28), "Y-m-d H:i:s"), "html", null, true)) : (""));
            yield "</td>
                 <td class=\"tableau\">";
            // line 29
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "price", [], "any", false, false, false, 29)), "html", null, true);
            // line 30
            yield "</td>
                <td class=\"tableau\">";
            // line 31
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "stock", [], "any", false, false, false, 31), "html", null, true);
            yield "</td>
               
                <td class=\"tableau\">
                    <a href=\"";
            // line 34
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "id", [], "any", false, false, false, 34)]), "html", null, true);
            yield "\">show</a>
                 
                </td>
                  <td class=\"tableau\">
               
                    <a href=\"";
            // line 39
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "id", [], "any", false, false, false, 39)]), "html", null, true);
            yield "\">modifier ou supprimer</a>
                </td>
            </tr>




        ";
            $context['_iterated'] = true;
        }
        // line 50
        if (!$context['_iterated']) {
            // line 47
            yield "            <tr>
                <td class=\"tableau\">Aucune correspondance trouvée</td>
            </tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['calendar'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 51
        yield "        </tbody>
    </table>
   </div>



    <div class=\"onlymobil\">
     ";
        // line 58
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["calendars"] ?? null));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["calendar"]) {
            // line 59
            yield "           
           
                <h3>Catégorie</h3>
                  <p>";
            // line 62
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "category", [], "any", false, false, false, 62), "html", null, true);
            yield "</p>
          
                <h3>Start</h3>
                <p>";
            // line 65
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "start", [], "any", false, false, false, 65)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "start", [], "any", false, false, false, 65), "Y-m-d H:i:s"), "html", null, true)) : (""));
            yield "</p>
          
                <h3>End</h3>
                 <p>";
            // line 68
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "end", [], "any", false, false, false, 68)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "end", [], "any", false, false, false, 68), "Y-m-d H:i:s"), "html", null, true)) : (""));
            yield "</p>
           
                <h3>Prix</h3>
                 <p>";
            // line 71
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "price", [], "any", false, false, false, 71), "html", null, true);
            yield "</p>
            
                <h3>Stock</h3>
                 <p>";
            // line 74
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "stock", [], "any", false, false, false, 74), "html", null, true);
            yield "</p>
           
              <h3>Bcg</h3>
              <p>";
            // line 77
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "backgroundColor", [], "any", false, false, false, 77), "html", null, true);
            yield "</p>
            
                <h3>Border</h3>
                <p>";
            // line 80
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "borderColor", [], "any", false, false, false, 80), "html", null, true);
            yield "</p>
           
                <h3>Text</h3>
                <p>";
            // line 83
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "textColor", [], "any", false, false, false, 83), "html", null, true);
            yield "</p>
          
                <h3>action</h3>
                   <p>
                    <a href=\"";
            // line 87
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "id", [], "any", false, false, false, 87)]), "html", null, true);
            yield "\">show</a>
                </p>
            
                <h3>action</h3>
                <p> 
                    <a href=\"";
            // line 92
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["calendar"], "id", [], "any", false, false, false, 92)]), "html", null, true);
            yield "\">modifier ou supprimer</a>
                </p>
          
         <hr>


    
        ";
            $context['_iterated'] = true;
        }
        // line 103
        if (!$context['_iterated']) {
            // line 100
            yield "           
                <p>Aucune correspondance trouvée</p>
            
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['calendar'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 104
        yield "    
   </div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/calendar/index.html.twig";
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
        return array (  251 => 104,  242 => 100,  240 => 103,  228 => 92,  220 => 87,  213 => 83,  207 => 80,  201 => 77,  195 => 74,  189 => 71,  183 => 68,  177 => 65,  171 => 62,  166 => 59,  161 => 58,  152 => 51,  143 => 47,  141 => 50,  129 => 39,  121 => 34,  115 => 31,  112 => 30,  110 => 29,  106 => 28,  102 => 27,  98 => 26,  94 => 24,  89 => 23,  70 => 6,  63 => 5,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/calendar/index.html.twig", "/var/www/symfony/templates/admin/calendar/index.html.twig");
    }
}
