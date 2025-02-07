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

/* admin/purchaseitem/index.html.twig */
class __TwigTemplate_7fb7723713e5cd1d519ef1780261869b extends Template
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
        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/purchaseitem/index.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "purchaseItem index";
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
        yield "    <h1>purchaseItem index Back-office</h1>

    <div class=\"onlydesktop\">
     <table class=\"tableau\">
        <thead class=\"tableau\">
            <tr>
              

            
                <th>PurchaseId</th>
                 <th>PurchaseItemId</th>
                <th>Activité</th>
                <th>Status</th>
                <th>Prix</th>
                <th>total</th>
                <th>action</th>
            </tr>
        </thead>
        <tbody>
        ";
        // line 25
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["purchaseItems"] ?? null));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["purchaseItem"]) {
            // line 26
            yield "            <tr>
               
             
                <td class=\"tableau\">";
            // line 29
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 29), "html", null, true);
            yield "</td>
                <td class=\"tableau\">";
            // line 30
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "purchase", [], "any", false, false, false, 30), "id", [], "any", false, false, false, 30), "html", null, true);
            yield "</td>
                <td class=\"tableau\">";
            // line 31
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "activityName", [], "any", false, false, false, 31), "html", null, true);
            yield "</td>
                <td class=\"tableau\">";
            // line 32
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "purchase", [], "any", false, false, false, 32), "status", [], "any", false, false, false, 32), "html", null, true);
            yield "</td>
                 <td class=\"tableau\">";
            // line 33
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "activityPrice", [], "any", false, false, false, 33)), "html", null, true);
            // line 34
            yield "</td>
                <td class=\"tableau\">";
            // line 35
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "total", [], "any", false, false, false, 35)), "html", null, true);
            yield "</td>
               

                  <td class=\"tableau\">
                    <a href=\"";
            // line 39
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_purchaseitem", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 39)]), "html", null, true);
            yield "\" data-confirm=\"Êtes-vous sûr de vouloir supprimer la commande de cette commande?\">Supprimer la commande</a>

                </td>
            </tr>

      ";
            $context['_iterated'] = true;
        }
        // line 48
        if (!$context['_iterated']) {
            // line 45
            yield "           
                <p>Aucune correspondance trouvée</p>
            
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['purchaseItem'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 49
        yield "

        </tbody>
    </table>
   </div>



   <div class=\"onlymobil\">

       ";
        // line 59
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["purchaseItems"] ?? null));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["purchaseItem"]) {
            // line 60
            yield "           
                <h3>Activité</h3>
                  <p>";
            // line 62
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "activityName", [], "any", false, false, false, 62), "html", null, true);
            yield "</p>
          
                <h3>Statut</h3>
                <p>";
            // line 65
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "purchase", [], "any", false, false, false, 65), "status", [], "any", false, false, false, 65), "html", null, true);
            yield "</p>
          
                <h3>Prix</h3>
                 <p>";
            // line 68
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "activityPrice", [], "any", false, false, false, 68)), "html", null, true);
            // line 69
            yield "</p>

                <h3>Total</h3>
                <p>";
            // line 72
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "total", [], "any", false, false, false, 72)), "html", null, true);
            yield "  </p>

            
                <h3>action</h3>
                <p>
                    <a href=\"";
            // line 77
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_purchaseitem", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 77)]), "html", null, true);
            yield "\" data-confirm=\"Êtes-vous sûr de vouloir supprimer la commande de cette commande?\">Supprimer la commande</a>
                </p>
          
         <hr>


    
        ";
            $context['_iterated'] = true;
        }
        // line 88
        if (!$context['_iterated']) {
            // line 85
            yield "           
                <p>Aucune correspondance trouvée</p>
            
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['purchaseItem'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 89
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
        return "admin/purchaseitem/index.html.twig";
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
        return array (  221 => 89,  212 => 85,  210 => 88,  198 => 77,  190 => 72,  185 => 69,  183 => 68,  177 => 65,  171 => 62,  167 => 60,  162 => 59,  150 => 49,  141 => 45,  139 => 48,  129 => 39,  122 => 35,  119 => 34,  117 => 33,  113 => 32,  109 => 31,  105 => 30,  101 => 29,  96 => 26,  91 => 25,  70 => 6,  63 => 5,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/purchaseitem/index.html.twig", "/var/www/symfony/templates/admin/purchaseitem/index.html.twig");
    }
}
