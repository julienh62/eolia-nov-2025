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

/* admin/admin_user/show_purchase.html.twig */
class __TwigTemplate_e76c77d2a62cfb85d585e7d99b7ba2a6 extends Template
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
        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/admin_user/show_purchase.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Commande user";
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
        // line 10
        yield "<div class =\"purchasedesktop\">
  <h1>Commandes ";
        // line 11
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "fullName", [], "any", false, false, false, 11), "html", null, true);
        yield "</h1>
    <table class=\"tableau\">
    <thead>
    <tr>

      <th>Titre  </th>
       
       <th>Quantité  </th>

        <th>Début de la séance</th>
       
        <th>Fin de la séance</th>

        <th>Statut</th>
        <th>Total à payer </th>
        <th>Action</th>
    </tr>
    </thead>
   
";
        // line 31
        yield "
       
             ";
        // line 33
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["purchases"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["purchase"]) {
            // line 34
            yield "            <tr>
                 
              <td>";
            // line 36
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "title", [], "any", false, false, false, 36), "html", null, true);
            yield "</td>
                <td>";
            // line 37
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "quantity", [], "any", false, false, false, 37), "html", null, true);
            yield "</td>
                <td>";
            // line 38
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "start", [], "any", false, false, false, 38), "Y-m-d H:i:s"), "html", null, true);
            yield "</td>
                <td>";
            // line 39
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "end", [], "any", false, false, false, 39), "Y-m-d H:i:s"), "html", null, true);
            yield "</td>
                 <td> ";
            // line 40
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "status", [], "any", false, false, false, 40) == "PENDING")) {
                // line 41
                yield "                        Non payé
                    ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 42
$context["purchase"], "status", [], "any", false, false, false, 42) == "PAID")) {
                // line 43
                yield "                        Payé
                    ";
            }
            // line 44
            yield "</td>
                    <td>";
            // line 45
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "total", [], "any", false, false, false, 45)), "html", null, true);
            yield "</td>
                  <td><a href=\"";
            // line 46
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_payments_show", ["purchaseItemId" => CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "purchaseItemId", [], "any", false, false, false, 46)]), "html", null, true);
            yield "\">Ajouter un paiement</a></td>
            </tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['purchase'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 49
        yield "   
    
    </table>
  </div>  

 <div class =\"purchasemobil\">
   <h1>Mes commandes</h1>

            ";
        // line 57
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["purchases"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["purchase"]) {
            // line 58
            yield "          
                <p  class=\"item-mobile\">Titre</p>
                <p class=\"datatitem\">";
            // line 60
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "title", [], "any", false, false, false, 60), "html", null, true);
            yield "</p>
           
                <p  class=\"item-mobile\">Début</p>
                <p class=\"datatitem\">";
            // line 63
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "start", [], "any", false, false, false, 63), "Y-m-d H:i:s"), "html", null, true);
            yield "</p>
           
                <p  class=\"item-mobile\">Fin</h3>
                <p class=\"datatitem\">";
            // line 66
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "end", [], "any", false, false, false, 66), "Y-m-d H:i:s"), "html", null, true);
            yield "</p>
          
                  <p  class=\"item-mobile\">Unité</h3>
                <p class=\"datatitem\">";
            // line 69
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "quantity", [], "any", false, false, false, 69), "html", null, true);
            yield "</p>
         
                <p  class=\"item-mobile\">Total</h3>

                <p class=\"datatitem\">";
            // line 73
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "total", [], "any", false, false, false, 73)), "html", null, true);
            yield "</p>

                  <p  class=\"item-mobile\">Date de création</h3>

                <p  class=\"item-mobile\">Statut</h3>

                <p class=\"datatitem\">";
            // line 79
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "status", [], "any", false, false, false, 79) == "PENDING")) {
                // line 80
                yield "                        Non payé
                    ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 81
$context["purchase"], "status", [], "any", false, false, false, 81) == "PAID")) {
                // line 82
                yield "                        Payé
                    ";
            }
            // line 83
            yield "</p>
                 <hr>  



         ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['purchase'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 89
        yield "

 
";
        // line 94
        yield "         
       
        
  </div>  
</main>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/admin_user/show_purchase.html.twig";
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
        return array (  232 => 94,  227 => 89,  216 => 83,  212 => 82,  210 => 81,  207 => 80,  205 => 79,  196 => 73,  189 => 69,  183 => 66,  177 => 63,  171 => 60,  167 => 58,  163 => 57,  153 => 49,  144 => 46,  140 => 45,  137 => 44,  133 => 43,  131 => 42,  128 => 41,  126 => 40,  122 => 39,  118 => 38,  114 => 37,  110 => 36,  106 => 34,  102 => 33,  98 => 31,  76 => 11,  73 => 10,  70 => 6,  63 => 5,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/admin_user/show_purchase.html.twig", "/var/www/symfony/templates/admin/admin_user/show_purchase.html.twig");
    }
}
