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

/* admin/admin_user/show/purchaseuseridall.html.twig */
class __TwigTemplate_a4598d0175967d3ed747f9a7a1db9846 extends Template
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
        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/admin_user/show/purchaseuseridall.html.twig", 1);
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
        <h1>Les commandes de ";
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

                      ";
        // line 26
        yield "
                

                      <th>Action</th>

                         <th>Modifier</th>

                         <th>Modifier</th>

                      ";
        // line 36
        yield "
                      <th>Action</th>

                      <th>Action </th>

                       <th>Action </th>

                  </tr>
                </thead>
      
                               ";
        // line 47
        yield "
          
                ";
        // line 49
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["groupedItems"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            yield " 
                          <tr>
                            <td>";
            // line 51
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, false, 51), "html", null, true);
            yield "</td>
                            <td>";
            // line 52
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 52), "html", null, true);
            yield "</td>
                           

                                      
                         ";
            // line 57
            yield "                            <td>";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "start", [], "any", false, false, false, 57), "html", null, true);
            yield "</td>
                            <td>";
            // line 58
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "end", [], "any", false, false, false, 58), "html", null, true);
            yield "</td>
                            <td>";
            // line 59
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 59) * CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activityPrice", [], "any", false, false, false, 59)) / 100), "html", null, true);
            yield " €</td>
                            ";
            // line 61
            yield "                           <td>     ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "status", [], "any", false, false, false, 61) == "PENDING")) {
                // line 62
                yield "                              <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_lien_paiement", ["purchaseItemId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "unPayedPurchaseItemId", [], "any", false, false, false, 62), "userId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "userId", [], "any", false, false, false, 62)]), "html", null, true);
                yield "\"
                               >Lien de paiement </a>  
                        ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 64
$context["item"], "status", [], "any", false, false, false, 64) == "PAID")) {
                // line 65
                yield "                            <p>Tout est payé </p>
                        ";
            }
            // line 67
            yield "                        </td> 
                          ";
            // line 69
            yield "                              <td>      
                                 ";
            // line 70
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "status", [], "any", false, false, false, 70) == "PENDING")) {
                // line 71
                yield "                                    <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_payment", ["purchaseItemId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "purchaseItemId", [], "any", false, false, false, 71)]), "html", null, true);
                yield "\">Payer</a>
                                ";
            }
            // line 73
            yield "                          </td>

                          
                      ";
            // line 77
            yield "
                            <td>  
                                <a href=\"";
            // line 79
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("edit_purchase_item_quantity", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "purchaseItemId", [], "any", false, false, false, 79), "activityId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activityId", [], "any", false, false, false, 79)]), "html", null, true);
            yield "\">Quantité </a> 
                              </td>
                                   <td>
                                  <a href=\"";
            // line 82
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_purchase_item_update", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "purchaseItemId", [], "any", false, false, false, 82)]), "html", null, true);
            yield "\">Date</a>
                              </td>
                              <td>
                                  <a href=\"";
            // line 85
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_allPayments_show", ["purchaseId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "purchaseItemId", [], "any", false, false, false, 85), "userId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "userId", [], "any", false, false, false, 85)]), "html", null, true);
            yield "\" class=\"bouton-paiement\">Les paiements</a>
                              </td>

                            
                       
                            <td><a href=\"";
            // line 90
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_purchaseitem", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "purchaseItemId", [], "any", false, false, false, 90)]), "html", null, true);
            yield "\" data-confirm=\"Êtes-vous sûr de vouloir supprimer la commande de cet utilisateur?\">Supprimer </a></td>
         
                          </tr>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 94
        yield "        
          </table>
      </div>  
     <div>




</div>

    <div class =\"purchasemobil\">
      <h1>Mes commandes</h1>

              
                 ";
        // line 108
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["groupedItems"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            yield " 
              
                    <p class=\"item-mobile\">Activité</p>
                    <p class=\"datatitem\">";
            // line 111
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, false, 111), "html", null, true);
            yield "</p>
              
                    <p class=\"item-mobile\">Date de début</p>
                    <p class=\"datatitem\">";
            // line 114
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "start", [], "any", false, false, false, 114), "html", null, true);
            yield "</p>
              
                    <p class=\"item-mobile\">Date de fin</h3>
                    <p class=\"datatitem\">";
            // line 117
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "end", [], "any", false, false, false, 117), "html", null, true);
            yield "</p>
              
                    <p class=\"item-mobile\">Unité</h3>
                    <p class=\"datatitem\">";
            // line 120
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 120), "html", null, true);
            yield "</p>
            
                    <p class=\"datatitem\">
                         ";
            // line 123
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "status", [], "any", false, false, false, 123) == "PENDING")) {
                // line 124
                yield "                             <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_payment", ["purchaseItemId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "purchaseItemId", [], "any", false, false, false, 124)]), "html", null, true);
                yield "\">Payer</a>
                         ";
            }
            // line 126
            yield "                    </p>

                     <p class=\"item-mobile\">
                         ";
            // line 129
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "status", [], "any", false, false, false, 129) == "PENDING")) {
                // line 130
                yield "                              <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_lien_paiement", ["purchaseItemId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "unPayedPurchaseItemId", [], "any", false, false, false, 130), "userId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "userId", [], "any", false, false, false, 130)]), "html", null, true);
                yield "\"
                               >Lien de paiement </a> 
                         ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 132
$context["item"], "status", [], "any", false, false, false, 132) == "PAID")) {
                // line 133
                yield "                            <p class=\"datatitem\" >Tout est payé </p>
                         ";
            }
            // line 135
            yield "                     </p>        

                 ";
            // line 139
            yield "
                   <p class=\"item-mobile\">
                          <a href=\"";
            // line 141
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("edit_purchase_item_quantity", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "purchaseItemId", [], "any", false, false, false, 141), "activityId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activityId", [], "any", false, false, false, 141)]), "html", null, true);
            yield "\">Modifier quantité</a>
                     </p>     
                    <p  class=\"item-mobile\">
                          <a href=\"";
            // line 144
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_purchase_item_update", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "purchaseItemId", [], "any", false, false, false, 144)]), "html", null, true);
            yield "\">Modifier date</a>
                    </p>
                    <p  class=\"item-mobile\">
                        <a href=\"";
            // line 147
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_allPayments_show", ["purchaseId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "purchaseItemId", [], "any", false, false, false, 147), "userId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "userId", [], "any", false, false, false, 147)]), "html", null, true);
            yield "\" class=\"bouton-paiement\"> Les paiements</a>
                      </p>

                             
                    <hr>   


                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 155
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
        return "admin/admin_user/show/purchaseuseridall.html.twig";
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
        return array (  331 => 155,  317 => 147,  311 => 144,  305 => 141,  301 => 139,  297 => 135,  293 => 133,  291 => 132,  285 => 130,  283 => 129,  278 => 126,  272 => 124,  270 => 123,  264 => 120,  258 => 117,  252 => 114,  246 => 111,  238 => 108,  222 => 94,  212 => 90,  204 => 85,  198 => 82,  192 => 79,  188 => 77,  183 => 73,  177 => 71,  175 => 70,  172 => 69,  169 => 67,  165 => 65,  163 => 64,  157 => 62,  154 => 61,  150 => 59,  146 => 58,  141 => 57,  134 => 52,  130 => 51,  123 => 49,  119 => 47,  107 => 36,  96 => 26,  78 => 10,  70 => 4,  63 => 3,  52 => 2,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/admin_user/show/purchaseuseridall.html.twig", "/var/www/symfony/templates/admin/admin_user/show/purchaseuseridall.html.twig");
    }
}
