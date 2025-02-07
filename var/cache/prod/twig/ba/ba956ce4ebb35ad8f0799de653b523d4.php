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

/* show/user/purchaseuserid.html.twig */
class __TwigTemplate_645453a3148977706153f25ec9dacef7 extends Template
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
        $this->parent = $this->loadTemplate("base.html.twig", "show/user/purchaseuserid.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 2
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Hello Allusershow!";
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
        <h1>Les commandes ";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["fullname"] ?? null), "html", null, true);
        yield "</h1>
          <table class=\"tableau\">
                <thead>
                  <tr>

                      <th>Titre  </th>
              
                      <th>Quantité  </th>

                      <th>Début de la séance</th>
              
                      <th>Fin de la séance</th>
                    
                      <th>Total </th>

                      <th>Statut</th>

                      ";
        // line 28
        yield "
                      <th>Action</th>

                       <th>supprimer commande  </th>
                  </tr>
                </thead>
      
                               ";
        // line 36
        yield "
          
                ";
        // line 38
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["purchases"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["purchase"]) {
            yield " 
                          <tr>
                            <td>";
            // line 40
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "title", [], "any", false, false, false, 40), "html", null, true);
            yield "</td>
                            <td>";
            // line 41
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "quantity", [], "any", false, false, false, 41), "html", null, true);
            yield "</td>
                           

                                      
                         ";
            // line 46
            yield "                            <td>";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "start", [], "any", false, false, false, 46), "Y-m-d H:i:s"), "html", null, true);
            yield "</td>
                            <td>";
            // line 47
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "end", [], "any", false, false, false, 47), "Y-m-d H:i:s"), "html", null, true);
            yield "</td>
                            <td>";
            // line 48
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "total", [], "any", false, false, false, 48)), "html", null, true);
            yield "</td>
                          ";
            // line 50
            yield "                            <td> ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "status", [], "any", false, false, false, 50) == "PENDING")) {
                // line 51
                yield "                                  Non payé
                                  ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 52
$context["purchase"], "status", [], "any", false, false, false, 52) == "PAID")) {
                // line 53
                yield "                                      Payé
                                  ";
            }
            // line 55
            yield "                            </td>
                      ";
            // line 57
            yield "
                              <td>";
            // line 58
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "status", [], "any", false, false, false, 58) == "PENDING")) {
                // line 59
                yield "                                      <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_lien_paiement", ["purchaseId" => CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "id", [], "any", false, false, false, 59), "id" => ($context["id"] ?? null)]), "html", null, true);
                yield "\" class=\"bouton-paiement\">Envoyer lien de paiement</a>
                                  ";
            }
            // line 61
            yield "                              </td>
                       
                            <td><a href=\"";
            // line 63
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_purchaseitem", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "id", [], "any", false, false, false, 63)]), "html", null, true);
            yield "\" data-confirm=\"Êtes-vous sûr de vouloir supprimer la commande de cet utilisateur?\">Supprimer </a></td>
         
                          </tr>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['purchase'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 67
        yield "        
          </table>
      </div>  

    <div class =\"purchasemobil\">
      <h1>Mes commandes</h1>

                ";
        // line 74
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["purchases"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["purchase"]) {
            // line 75
            yield "              
                    <p  class=\"item-mobile\">Titre</p>
                    <p class=\"datatitem\">";
            // line 77
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "title", [], "any", false, false, false, 77), "html", null, true);
            yield "</p>
              
                    <p  class=\"item-mobile\">Date de début</p>
                    <p class=\"datatitem\">";
            // line 80
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "start", [], "any", false, false, false, 80), "Y-m-d H:i:s"), "html", null, true);
            yield "</p>
              
                    <p  class=\"item-mobile\">Date de fin</h3>
                    <p class=\"datatitem\">";
            // line 83
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "end", [], "any", false, false, false, 83), "Y-m-d H:i:s"), "html", null, true);
            yield "</p>
              
                      <p  class=\"item-mobile\">Unité</h3>
                    <p class=\"datatitem\">";
            // line 86
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "quantity", [], "any", false, false, false, 86), "html", null, true);
            yield "</p>
            
                    <p  class=\"item-mobile\">Total</h3>

                    <p class=\"datatitem\">";
            // line 90
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "total", [], "any", false, false, false, 90)), "html", null, true);
            yield "</p>

                    <p  class=\"item-mobile\">";
            // line 92
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "status", [], "any", false, false, false, 92) == "PENDING")) {
                // line 93
                yield "                            <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_lien_paiement", ["purchaseId" => CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "id", [], "any", false, false, false, 93), "id" => ($context["id"] ?? null)]), "html", null, true);
                yield "\" class=\"bouton-paiement\">Envoyer lien de paiement</a>
                        ";
            }
            // line 95
            yield "                    </p>
                    <hr>  



                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['purchase'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 101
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
        return "show/user/purchaseuserid.html.twig";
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
        return array (  248 => 101,  237 => 95,  231 => 93,  229 => 92,  224 => 90,  217 => 86,  211 => 83,  205 => 80,  199 => 77,  195 => 75,  191 => 74,  182 => 67,  172 => 63,  168 => 61,  162 => 59,  160 => 58,  157 => 57,  154 => 55,  150 => 53,  148 => 52,  145 => 51,  142 => 50,  138 => 48,  134 => 47,  129 => 46,  122 => 41,  118 => 40,  111 => 38,  107 => 36,  98 => 28,  78 => 10,  70 => 4,  63 => 3,  52 => 2,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "show/user/purchaseuserid.html.twig", "/var/www/symfony/templates/show/user/purchaseuserid.html.twig");
    }
}
