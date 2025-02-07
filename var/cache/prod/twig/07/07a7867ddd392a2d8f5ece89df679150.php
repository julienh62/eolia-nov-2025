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

/* admin/admin_user/show/purchaseuserid.html.twig */
class __TwigTemplate_cc22ffa766b0fb076d648349a745b453 extends Template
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
        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/admin_user/show/purchaseuserid.html.twig", 1);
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
        <h1>Les commandess ";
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

                      <th> Status </th>

                

                      <th>Action</th>

                         <th>Modifier</th>

                         <th>Modifier</th>

                      ";
        // line 36
        yield "
                      <th>Action</th>

                      <th>Action </th>

                  </tr>
                </thead>
      
                               ";
        // line 45
        yield "
          
                ";
        // line 47
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["purchasesItems"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["purchaseItem"]) {
            yield " 
                          <tr>
                            <td>";
            // line 49
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "title", [], "any", false, false, false, 49), "html", null, true);
            yield "</td>
                            <td>";
            // line 50
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "quantity", [], "any", false, false, false, 50), "html", null, true);
            yield "</td>
                           

                                      
                         ";
            // line 55
            yield "                            <td>";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "start", [], "any", false, false, false, 55), "html", null, true);
            yield "</td>
                            <td>";
            // line 56
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "end", [], "any", false, false, false, 56), "html", null, true);
            yield "</td>
                            <td>";
            // line 57
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "quantity", [], "any", false, false, false, 57) * CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "price", [], "any", false, false, false, 57)) / 100), "html", null, true);
            yield " €</td>
                            <td>";
            // line 58
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "status", [], "any", false, false, false, 58), "html", null, true);
            yield "
                            <td>     ";
            // line 59
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "status", [], "any", false, false, false, 59) == "PENDING")) {
                // line 60
                yield "                              <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_lien_paiement", ["purchaseItemId" => CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 60), "userId" => ($context["userId"] ?? null)]), "html", null, true);
                yield "\"
                               >Envoyer lien de paiement </a> 
                        ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 62
$context["purchaseItem"], "status", [], "any", false, false, false, 62) == "PAID")) {
                // line 63
                yield "                            <p>Tout est payé </p>
                        ";
            }
            // line 65
            yield "                        </td>
                          ";
            // line 67
            yield "                        

                          
                      ";
            // line 71
            yield "
                              <td>  
                                <a href=\"";
            // line 73
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("edit_purchase_item_quantity", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 73), "activityId" => ($context["activityId"] ?? null)]), "html", null, true);
            yield "\">Quantité </a> 
                              </td>
                                   <td>
                                  <a href=\"";
            // line 76
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_purchase_item_update", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 76)]), "html", null, true);
            yield "\">Date</a>
                              </td>
                              <td>
                                  <a href=\"";
            // line 79
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_allPayments_show", ["purchaseId" => CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 79), "userId" => ($context["userId"] ?? null)]), "html", null, true);
            yield "\" class=\"bouton-paiement\"> Tous les paiements</a>
                              </td>

                            
                       
                            <td><a href=\"";
            // line 84
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_purchaseitem", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 84)]), "html", null, true);
            yield "\" data-confirm=\"Êtes-vous sûr de vouloir supprimer la commande de cet utilisateur?\">Supprimer </a></td>
         
                          </tr>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['purchaseItem'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 88
        yield "        
          </table>
      </div>  
     <div>




</div>

    <div class =\"purchasemobil\">
      <h1>Mes commandes</h1>

              
                 ";
        // line 102
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["purchasesItems"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["purchaseItem"]) {
            yield " 
              
                    <p class=\"item-mobile\">Activité</p>
                    <p class=\"datatitem\">";
            // line 105
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "title", [], "any", false, false, false, 105), "html", null, true);
            yield "</p>
              
                    <p class=\"item-mobile\">Date de début</p>
                    <p class=\"datatitem\">";
            // line 108
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "start", [], "any", false, false, false, 108), "html", null, true);
            yield "</p>
              
                    <p class=\"item-mobile\">Date de fin</h3>
                    <p class=\"datatitem\">";
            // line 111
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "end", [], "any", false, false, false, 111), "html", null, true);
            yield "</p>
              
                    <p class=\"item-mobile\">Unité</h3>
                    <p class=\"datatitem\">";
            // line 114
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "quantity", [], "any", false, false, false, 114), "html", null, true);
            yield "</p>
            
                    <p class=\"item-mobile\">Total</h3>
                    <p class=\"datatitem\">";
            // line 117
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "total", [], "any", false, false, false, 117)), "html", null, true);
            yield "</p>

                    <p class=\"item-mobile\">Date de fin</p>
                    <p class=\"datatitem\">";
            // line 120
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "status", [], "any", false, false, false, 120), "html", null, true);
            yield "</p>

                    <p class=\"item-mobile\">
                          <a href=\"";
            // line 123
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("edit_purchase_item_quantity", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 123), "activityId" => ($context["activityId"] ?? null)]), "html", null, true);
            yield "\">Modifier quantité</a>
                     </p>     
                    <p  class=\"item-mobile\">
                          <a href=\"";
            // line 126
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_purchase_item_update", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 126)]), "html", null, true);
            yield "\">Modifier date</a>
                    </p>
                    <p  class=\"item-mobile\">
                        <a href=\"";
            // line 129
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_allPayments_show", ["purchaseId" => CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 129), "userId" => ($context["userId"] ?? null)]), "html", null, true);
            yield "\" class=\"bouton-paiement\"> Tous les paiements</a>
                      </p>

                     <p class=\"item-mobile\">
                      ";
            // line 133
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "status", [], "any", false, false, false, 133) == "PENDING")) {
                // line 134
                yield "                              <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_lien_paiement", ["purchaseItemId" => CoreExtension::getAttribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 134), "userId" => ($context["userId"] ?? null)]), "html", null, true);
                yield "\"
                               >Envoyer lien de paiement </a> 
                        ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 136
$context["purchaseItem"], "status", [], "any", false, false, false, 136) == "PAID")) {
                // line 137
                yield "                            <p class=\"datatitem\" >Tout est payé </p>
                        ";
            }
            // line 139
            yield "                        </p>
                    <hr>  


                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['purchaseItem'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 144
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
        return "admin/admin_user/show/purchaseuserid.html.twig";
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
        return array (  314 => 144,  304 => 139,  300 => 137,  298 => 136,  292 => 134,  290 => 133,  283 => 129,  277 => 126,  271 => 123,  265 => 120,  259 => 117,  253 => 114,  247 => 111,  241 => 108,  235 => 105,  227 => 102,  211 => 88,  201 => 84,  193 => 79,  187 => 76,  181 => 73,  177 => 71,  172 => 67,  169 => 65,  165 => 63,  163 => 62,  157 => 60,  155 => 59,  151 => 58,  147 => 57,  143 => 56,  138 => 55,  131 => 50,  127 => 49,  120 => 47,  116 => 45,  106 => 36,  78 => 10,  70 => 4,  63 => 3,  52 => 2,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/admin_user/show/purchaseuserid.html.twig", "/var/www/symfony/templates/admin/admin_user/show/purchaseuserid.html.twig");
    }
}
