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

/* admin/admin_agenda/detail.html.twig */
class __TwigTemplate_70a203455d2e91c2b95f560e61ae3f29 extends Template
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
        return "base.admin.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/admin_agenda/detail.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Calendar";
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
        if (($context["activitie"] ?? null)) {
            // line 8
            yield "    
 <div class=\"calendaraccueil\">
        <h1>Détail de la séance ";
            // line 10
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "title", [], "any", false, false, false, 10), "html", null, true);
            yield "</h1>
        <h2>";
            // line 11
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["formattedStartDate"] ?? null), "html", null, true);
            yield "</h2>
        ";
            // line 12
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "staffs", [], "any", false, false, false, 12));
            foreach ($context['_seq'] as $context["_key"] => $context["staff"]) {
                // line 13
                yield "            <h2> Staff: ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["staff"], "fullName", [], "any", false, false, false, 13), "html", null, true);
                yield " </h2>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['staff'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 15
            yield "  </div>
       
    <div class=\"calendaraccueil\">
            <a style=\"margin-left:6rem;\" href=\"";
            // line 18
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_add_user", ["id" => ($context["activityId"] ?? null)]), "html", null, true);
            yield "\">Ajouter un client</a>
            <a style=\"margin-left:6rem;\" href=\"";
            // line 19
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_agenda");
            yield "\">Retour au calendrier</a>
            <a style=\"margin-left:6rem;\" href=\"";
            // line 20
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_activity_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "id", [], "any", false, false, false, 20)]), "html", null, true);
            yield "\">Modifier</a>
            ";
            // line 22
            yield "      </div>
       <h2><a href=\"";
            // line 23
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_agenda_list_print", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "id", [], "any", false, false, false, 23)]), "html", null, true);
            yield "\">Liste clients à imprimer</a></h2>
        <div class =\"purchasedesktop\">
            <table class=\"tableau\">
                <thead>
                  <tr>
                       <th>Nom </th>

                      <th>Quantité  </th>

                      <th>Début de la séance</th>
              
                      <th>Total </th>

                       <th>Solde/encours  </th>

                      <th>Action </th>
  

                      <th>Action</th>

                         <th>Modifier</th>

                         <th>Modifier</th>

                      ";
            // line 48
            yield "
                      <th>Action</th>

                      <th>Action </th>

                  </tr>
                </thead>
               ";
            // line 57
            yield "
          
                ";
            // line 59
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["groupedItems"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                yield " 
                          <tr>
                            <td style=\"font-weight: 600;\">";
                // line 61
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "fullName", [], "any", false, false, false, 61), "html", null, true);
                yield "</td>
                            <td>";
                // line 62
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 62), "html", null, true);
                yield "</td>
                   
                         ";
                // line 65
                yield "                            <td>";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "start", [], "any", false, false, false, 65), "html", null, true);
                yield "</td>
                         
                            <td>";
                // line 67
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 67) * CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activityPrice", [], "any", false, false, false, 67)) / 100), "html", null, true);
                yield " €</td>

                              <td  style=\"font-weight: 600;\">";
                // line 69
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "remainingPaymentsByUser", [], "any", false, false, false, 69)), "html", null, true);
                yield "</td> 
                          ";
                // line 71
                yield "
                          <td>      
                                 ";
                // line 73
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "remainingPaymentsByUser", [], "any", false, false, false, 73) > 0)) {
                    // line 74
                    yield "                                    <a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_payment", ["purchaseItemId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "purchaseItemId", [], "any", false, false, false, 74)]), "html", null, true);
                    yield "\">Payer</a>
                                ";
                }
                // line 76
                yield "                          </td>

                          <td>  
                             ";
                // line 79
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "remainingPaymentsByUser", [], "any", false, false, false, 79) > 0)) {
                    // line 80
                    yield "                         
                                       ";
                    // line 81
                    $context["userIdsSet"] = [];
                    // line 82
                    yield "
                                            ";
                    // line 83
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "unPayedPurchaseItemIdByEmail", [], "any", false, false, false, 83));
                    foreach ($context['_seq'] as $context["email"] => $context["purchaseItemIds"]) {
                        // line 84
                        yield "                                                ";
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable($context["purchaseItemIds"]);
                        foreach ($context['_seq'] as $context["_key"] => $context["purchaseItemId"]) {
                            // line 85
                            yield "                                                    ";
                            if (!CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "userId", [], "any", false, false, false, 85), ($context["userIdsSet"] ?? null))) {
                                // line 86
                                yield "                                                        ";
                                $context["userIdsSet"] = Twig\Extension\CoreExtension::merge(($context["userIdsSet"] ?? null), [CoreExtension::getAttribute($this->env, $this->source, $context["item"], "userId", [], "any", false, false, false, 86)]);
                                // line 87
                                yield "                                                             <a class=\"liendepaiement\" href=\"";
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_lien_paiement", ["purchaseItemId" =>                                 // line 88
$context["purchaseItemId"], "userId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "userId", [], "any", false, false, false, 88)]), "html", null, true);
                                yield "\"
                                                               data-userId=\"";
                                // line 89
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "userId", [], "any", false, false, false, 89), "html", null, true);
                                yield "\"> lien de paiement</a>                              
                                                         ";
                            }
                            // line 91
                            yield "                                                ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['purchaseItemId'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 92
                        yield "                                            ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['email'], $context['purchaseItemIds'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 93
                    yield "

                                       
                            
                                    ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 97
$context["item"], "remainingPaymentsByUser", [], "any", false, false, false, 97) <= 0)) {
                    // line 98
                    yield "                                        <p>Tout est payé </p>
                                    ";
                }
                // line 100
                yield "                        </td>
                          ";
                // line 102
                yield "                        

                          
                      

                            <td>  
                                <a href=\"";
                // line 108
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("edit_purchase_item_quantity", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "purchaseItemId", [], "any", false, false, false, 108), "activityId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activityId", [], "any", false, false, false, 108)]), "html", null, true);
                yield "\">Quantité </a> 
                              </td>
                                   <td>
                                  <a href=\"";
                // line 111
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_purchase_item_update", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "purchaseItemId", [], "any", false, false, false, 111)]), "html", null, true);
                yield "\">Date</a>
                              </td>
                              <td>
                                  <a href=\"";
                // line 114
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_allPayments_show", ["purchaseId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "purchaseItemId", [], "any", false, false, false, 114), "userId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "userId", [], "any", false, false, false, 114)]), "html", null, true);
                yield "\" class=\"bouton-paiement\"> Tous les paiements</a>
                              </td>

                            
                       
                            <td><a href=\"";
                // line 119
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_purchaseitem", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "purchaseItemId", [], "any", false, false, false, 119)]), "html", null, true);
                yield "\" data-confirm=\"Êtes-vous sûr de vouloir supprimer la commande de cet utilisateur?\">Supprimer </a></td>
         
                          </tr>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 123
            yield "        
          </table>
        </div>

       








                 

            <div class =\"purchasemobil\">





              ";
            // line 144
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["groupedItems"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                yield " 
                        
                            <p class=\"item-mobile\">Activité </p>
                            <p class=\"datatitem\">";
                // line 147
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, false, 147), "html", null, true);
                yield " </p>

                            <p class=\"item-mobile\">Quantité  </p>
                             <p class=\"datatitem\">";
                // line 150
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 150), "html", null, true);
                yield " </p>

                            <p class=\"item-mobile\">Nom </p>
                            <p class=\"datatitem\">";
                // line 153
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "fullName", [], "any", false, false, false, 153), "html", null, true);
                yield " </p>

                              <p class=\"item-mobile\">Début de la séance</p>
                             <p class=\"datatitem\">";
                // line 156
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "start", [], "any", false, false, false, 156), "html", null, true);
                yield " </p>
                         
                             <p class=\"item-mobile\">Total </p>
                             <p class=\"datatitem\">";
                // line 159
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 159) * CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activityPrice", [], "any", false, false, false, 159)) / 100), "html", null, true);
                yield " € </p>

                             
                             <p class=\"item-mobile\">Reste à payer </p>
                             <p class=\"datatitem\">";
                // line 163
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "remainingPaymentsByUser", [], "any", false, false, false, 163)), "html", null, true);
                yield " € </p>


                           <p class=\"datatitem\">      
                                 ";
                // line 167
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "remainingPaymentsByUser", [], "any", false, false, false, 167) > 0)) {
                    // line 168
                    yield "                                    <a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_payment", ["purchaseItemId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "purchaseItemId", [], "any", false, false, false, 168)]), "html", null, true);
                    yield "\">Payer</a>
                                ";
                }
                // line 170
                yield "                           </p>

                           <p class=\"datatitem\">  
                             ";
                // line 173
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "remainingPaymentsByUser", [], "any", false, false, false, 173) > 0)) {
                    // line 174
                    yield "                         
                                       ";
                    // line 175
                    $context["userIdsSet"] = [];
                    // line 176
                    yield "
                                            ";
                    // line 177
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "unPayedPurchaseItemIdByEmail", [], "any", false, false, false, 177));
                    foreach ($context['_seq'] as $context["email"] => $context["purchaseItemIds"]) {
                        // line 178
                        yield "                                                ";
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable($context["purchaseItemIds"]);
                        foreach ($context['_seq'] as $context["_key"] => $context["purchaseItemId"]) {
                            // line 179
                            yield "                                                    ";
                            if (!CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "userId", [], "any", false, false, false, 179), ($context["userIdsSet"] ?? null))) {
                                // line 180
                                yield "                                                        ";
                                $context["userIdsSet"] = Twig\Extension\CoreExtension::merge(($context["userIdsSet"] ?? null), [CoreExtension::getAttribute($this->env, $this->source, $context["item"], "userId", [], "any", false, false, false, 180)]);
                                // line 181
                                yield "                                                             <a class=\"liendepaiement\" href=\"";
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_lien_paiement", ["purchaseItemId" =>                                 // line 182
$context["purchaseItemId"], "userId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "userId", [], "any", false, false, false, 182)]), "html", null, true);
                                yield "\"
                                                               data-userId=\"";
                                // line 183
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "userId", [], "any", false, false, false, 183), "html", null, true);
                                yield "\"> lien de paiement</a>                              
                                                         ";
                            }
                            // line 185
                            yield "                                                ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['purchaseItemId'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 186
                        yield "                                            ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['email'], $context['purchaseItemIds'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 187
                    yield "
                                     ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 188
$context["item"], "remainingPaymentsByUser", [], "any", false, false, false, 188) <= 0)) {
                    // line 189
                    yield "                                        <p>Tout est payé </p>
                                    ";
                }
                // line 191
                yield "                           </p>
                      
                        

                             <p class=\"datatitem\">  
                                <a href=\"";
                // line 196
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("edit_purchase_item_quantity", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "purchaseItemId", [], "any", false, false, false, 196), "activityId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activityId", [], "any", false, false, false, 196)]), "html", null, true);
                yield "\">Quantité </a> 
                               </p>
                                    <p class=\"datatitem\">
                                  <a href=\"";
                // line 199
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_purchase_item_update", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "purchaseItemId", [], "any", false, false, false, 199)]), "html", null, true);
                yield "\">Date</a>
                               </p>
                               <p class=\"datatitem\">
                                  <a href=\"";
                // line 202
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_allPayments_show", ["purchaseId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "purchaseItemId", [], "any", false, false, false, 202), "userId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "userId", [], "any", false, false, false, 202)]), "html", null, true);
                yield "\" class=\"bouton-paiement\"> Tous les paiements</a>
                               </p>
                       
                             <p class=\"datatitem\"><a href=\"";
                // line 205
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_purchaseitem", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "purchaseItemId", [], "any", false, false, false, 205)]), "html", null, true);
                yield "\" data-confirm=\"Êtes-vous sûr de vouloir supprimer la commande de cet utilisateur?\">Supprimer </a> </p>
         
                       

                            <hr>  
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 211
            yield "        

         </div>


     

    ";
        } else {
            // line 219
            yield "        <table class=\"table\">
            <tbody>
                <tr>
                    <th>Titre</th>
                    <td>";
            // line 223
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "title", [], "any", false, false, false, 223), "html", null, true);
            yield "</td>
                </tr>
                <tr>
                    <th>Date de début</th>
                    <td>";
            // line 227
            yield ((($context["formattedStartDate"] ?? null)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(($context["formattedStartDate"] ?? null)), "html", null, true)) : (""));
            yield "</td>
                </tr>
                <tr>
                    <th>Date de fin</th>
                    <td>";
            // line 231
            yield ((($context["formattedEndDate"] ?? null)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(($context["formattedEndDate"] ?? null)), "html", null, true)) : (""));
            yield "</td>
                </tr>
            </tbody>
        </table>

        <div class=\"action\">
            <a href=\"";
            // line 237
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_agenda");
            yield "\">Retour au calendrier</a>
            <a href=\"";
            // line 238
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_staffschedule_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "id", [], "any", false, false, false, 238)]), "html", null, true);
            yield "\">Modifier staffSchedule</a>
        </div>
    ";
        }
        // line 241
        yield "





";
        yield from [];
    }

    // line 249
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 250
        yield "<script>
// Sélectionnez tous les liens avec la classe \"liendepaiement\"
const liensPaiement = document.querySelectorAll('.liendepaiement');

// Parcourir tous les liens de paiement
liensPaiement.forEach(lien => {
    // Obtenir la valeur de data-userId de chaque lien
    const userId = lien.dataset.userId;

    // Afficher la valeur de data-userId dans la console
    console.log(\"userId:\", userId);

   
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
        return "admin/admin_agenda/detail.html.twig";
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
        return array (  553 => 250,  546 => 249,  535 => 241,  529 => 238,  525 => 237,  516 => 231,  509 => 227,  502 => 223,  496 => 219,  486 => 211,  474 => 205,  468 => 202,  462 => 199,  456 => 196,  449 => 191,  445 => 189,  443 => 188,  440 => 187,  434 => 186,  428 => 185,  423 => 183,  419 => 182,  417 => 181,  414 => 180,  411 => 179,  406 => 178,  402 => 177,  399 => 176,  397 => 175,  394 => 174,  392 => 173,  387 => 170,  381 => 168,  379 => 167,  372 => 163,  365 => 159,  359 => 156,  353 => 153,  347 => 150,  341 => 147,  333 => 144,  310 => 123,  300 => 119,  292 => 114,  286 => 111,  280 => 108,  272 => 102,  269 => 100,  265 => 98,  263 => 97,  257 => 93,  251 => 92,  245 => 91,  240 => 89,  236 => 88,  234 => 87,  231 => 86,  228 => 85,  223 => 84,  219 => 83,  216 => 82,  214 => 81,  211 => 80,  209 => 79,  204 => 76,  198 => 74,  196 => 73,  192 => 71,  188 => 69,  183 => 67,  177 => 65,  172 => 62,  168 => 61,  161 => 59,  157 => 57,  148 => 48,  121 => 23,  118 => 22,  114 => 20,  110 => 19,  106 => 18,  101 => 15,  92 => 13,  88 => 12,  84 => 11,  80 => 10,  76 => 8,  74 => 7,  71 => 6,  64 => 5,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/admin_agenda/detail.html.twig", "/var/www/symfony/templates/admin/admin_agenda/detail.html.twig");
    }
}
