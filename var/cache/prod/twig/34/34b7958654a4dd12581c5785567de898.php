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

/* purchase/index.html.twig */
class __TwigTemplate_46509083bf0eb9dd1ae014c8ee160fc9 extends Template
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
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("base.html.twig", "purchase/index.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 2
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Hello user!";
        yield from [];
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 4
        yield "

 <main class=\"container\">
    
                                
      <div class =\"purchasedesktop\">
        <h1>Mes commandes ";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["fullname"] ?? null), "html", null, true);
        yield "</h1>
          <table class=\"tableau\">
                <thead>
                  <tr>

                      <th>Activité </th>
              
                      <th>Quantité  </th>

                      <th>Début de la séance</th>
              
                      <th>Fin de la séance</th>
                    
                      <th>Total </th>



                      ";
        // line 28
        yield "
                      <th>Action</th>

                   

                  </tr>
                </thead>
      
                               ";
        // line 37
        yield "
          
                ";
        // line 39
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["groupedItems"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            yield " 
                          <tr>
                            <td>";
            // line 41
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, false, 41), "html", null, true);
            yield "</td>
                            <td>";
            // line 42
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 42), "html", null, true);
            yield "</td>
                           

                                      
                         ";
            // line 47
            yield "                            <td>";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "start", [], "any", false, false, false, 47), "html", null, true);
            yield "</td>
                            <td>";
            // line 48
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "end", [], "any", false, false, false, 48), "html", null, true);
            yield "</td>
                            <td>";
            // line 49
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 49) * CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activityPrice", [], "any", false, false, false, 49)) / 100), "html", null, true);
            yield " €</td>
                           
                          
                          ";
            // line 53
            yield "                  

                          
                      ";
            // line 57
            yield "
                        
                            
                              <td>
                                  <a href=\"";
            // line 61
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_payment");
            yield "\" class=\"bouton-paiement\"> Mes paiements</a>
                              </td>

                            
                       
         
                          </tr>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 69
        yield "        
          </table>
      </div>  
     <div>




</div>

    <div class =\"purchasemobil\">
      <h1>Mes commandes</h1>

              
                 ";
        // line 83
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["groupedItems"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            yield " 
              
                    <p class=\"item-mobile\">Activité</p>
                    <p class=\"datatitem\">";
            // line 86
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, false, 86), "html", null, true);
            yield "</p>
              
                    <p class=\"item-mobile\">Date de début</p>
                    <p class=\"datatitem\">";
            // line 89
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "start", [], "any", false, false, false, 89), "html", null, true);
            yield "</p>
              
                    <p class=\"item-mobile\">Date de fin</h3>
                    <p class=\"datatitem\">";
            // line 92
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "end", [], "any", false, false, false, 92), "html", null, true);
            yield "</p>
              
                    <p class=\"item-mobile\">Unité</h3>
                    <p class=\"datatitem\">";
            // line 95
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 95), "html", null, true);
            yield "</p>
            
                    <p class=\"item-mobile\">Total</h3>
                    <p class=\"datatitem\">";
            // line 98
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "total", [], "any", false, false, false, 98)), "html", null, true);
            yield "</p>

                    <p class=\"item-mobile\">Date de fin</p>
                

                    <p  class=\"item-mobile\">
                        <a href=\"";
            // line 104
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_payment");
            yield "\" class=\"bouton-paiement\"> Mes paiements</a>
                      </p>

                  
                    <hr>   


                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 112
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
        return "purchase/index.html.twig";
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
        return array (  241 => 112,  227 => 104,  218 => 98,  212 => 95,  206 => 92,  200 => 89,  194 => 86,  186 => 83,  170 => 69,  156 => 61,  150 => 57,  145 => 53,  139 => 49,  135 => 48,  130 => 47,  123 => 42,  119 => 41,  112 => 39,  108 => 37,  98 => 28,  78 => 10,  70 => 4,  63 => 3,  52 => 2,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "purchase/index.html.twig", "/var/www/symfony/templates/purchase/index.html.twig");
    }
}
