<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* admin/admin_user/show/purchaseuserid.html.twig */
class __TwigTemplate_2783bc82f99ee95156741041881b306e extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context)
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/admin_user/show/purchaseuserid.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/admin_user/show/purchaseuserid.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "admin/admin_user/show/purchaseuserid.html.twig", 1);
        $this->parent->display($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 2
    public function block_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        echo "Hello Allusershow!";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 3
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 4
        echo "

 <main class=\"container\">
    
                                
      <div class =\"purchasedesktop\">
        <h1>Les commandes ";
        // line 10
        echo twig_escape_filter($this->env, (isset($context["fullname"]) || array_key_exists("fullname", $context) ? $context["fullname"] : (function () { throw new RuntimeError('Variable "fullname" does not exist.', 10, $this->source); })()), "html", null, true);
        echo "</h1>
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
        echo "
                      <th>Action</th>

                      <th>Action </th>

                  </tr>
                </thead>
      
                               ";
        // line 45
        echo "
          
                ";
        // line 47
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable((isset($context["purchasesItem"]) || array_key_exists("purchasesItem", $context) ? $context["purchasesItem"] : (function () { throw new RuntimeError('Variable "purchasesItem" does not exist.', 47, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["purchaseItem"]) {
            echo " 
                          <tr>
                            <td>";
            // line 49
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "title", [], "any", false, false, false, 49), "html", null, true);
            echo "</td>
                            <td>";
            // line 50
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "quantity", [], "any", false, false, false, 50), "html", null, true);
            echo "</td>
                           

                                      
                         ";
            // line 55
            echo "                            <td>";
            echo twig_escape_filter($this->env, twig_date_format_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "start", [], "any", false, false, false, 55), "Y-m-d H:i:s"), "html", null, true);
            echo "</td>
                            <td>";
            // line 56
            echo twig_escape_filter($this->env, twig_date_format_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "end", [], "any", false, false, false, 56), "Y-m-d H:i:s"), "html", null, true);
            echo "</td>
                            <td>";
            // line 57
            echo twig_escape_filter($this->env, ((twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "quantity", [], "any", false, false, false, 57) * twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "price", [], "any", false, false, false, 57)) / 100), "html", null, true);
            echo " €</td>
                            <td>";
            // line 58
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "status", [], "any", false, false, false, 58), "html", null, true);
            echo "
                            <td>     ";
            // line 59
            if ((twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "status", [], "any", false, false, false, 59) == "PENDING")) {
                // line 60
                echo "                              <a href=\"";
                echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_lien_paiement", ["purchaseItemId" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 60), "userId" => (isset($context["userId"]) || array_key_exists("userId", $context) ? $context["userId"] : (function () { throw new RuntimeError('Variable "userId" does not exist.', 60, $this->source); })())]), "html", null, true);
                echo "\"
                               >Envoyer lien de paiement </a> 
                        ";
            } elseif ((twig_get_attribute($this->env, $this->source,             // line 62
$context["purchaseItem"], "status", [], "any", false, false, false, 62) == "PAID")) {
                // line 63
                echo "                            <p>Tout est payé </p>
                        ";
            }
            // line 65
            echo "                        </td>
                          ";
            // line 67
            echo "                        

                          
                      ";
            // line 71
            echo "
                              <td>  
                                <a href=\"";
            // line 73
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("edit_purchase_item_quantity", ["id" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 73), "activityId" => (isset($context["activityId"]) || array_key_exists("activityId", $context) ? $context["activityId"] : (function () { throw new RuntimeError('Variable "activityId" does not exist.', 73, $this->source); })())]), "html", null, true);
            echo "\">Quantité </a> 
                              </td>
                                   <td>
                                  <a href=\"";
            // line 76
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_purchase_item_update", ["id" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 76)]), "html", null, true);
            echo "\">Date</a>
                              </td>
                              <td>
                                  <a href=\"";
            // line 79
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_allPayments_show", ["purchaseId" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 79), "userId" => (isset($context["userId"]) || array_key_exists("userId", $context) ? $context["userId"] : (function () { throw new RuntimeError('Variable "userId" does not exist.', 79, $this->source); })())]), "html", null, true);
            echo "\" class=\"bouton-paiement\"> Tous les paiements</a>
                              </td>

                            
                       
                            <td><a href=\"";
            // line 84
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_purchaseitem", ["id" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 84)]), "html", null, true);
            echo "\" data-confirm=\"Êtes-vous sûr de vouloir supprimer la commande de cet utilisateur?\">Supprimer </a></td>
         
                          </tr>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['purchaseItem'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 88
        echo "        
          </table>
      </div>  
     <div>




</div>

    <div class =\"purchasemobil\">
      <h1>Mes commandes</h1>

              
                 ";
        // line 102
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable((isset($context["purchasesItem"]) || array_key_exists("purchasesItem", $context) ? $context["purchasesItem"] : (function () { throw new RuntimeError('Variable "purchasesItem" does not exist.', 102, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["purchaseItem"]) {
            echo " 
              
                    <p class=\"item-mobile\">Activité</p>
                    <p class=\"datatitem\">";
            // line 105
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "title", [], "any", false, false, false, 105), "html", null, true);
            echo "</p>
              
                    <p class=\"item-mobile\">Date de début</p>
                    <p class=\"datatitem\">";
            // line 108
            echo twig_escape_filter($this->env, twig_date_format_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "start", [], "any", false, false, false, 108), "Y-m-d H:i:s"), "html", null, true);
            echo "</p>
              
                    <p class=\"item-mobile\">Date de fin</h3>
                    <p class=\"datatitem\">";
            // line 111
            echo twig_escape_filter($this->env, twig_date_format_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "end", [], "any", false, false, false, 111), "Y-m-d H:i:s"), "html", null, true);
            echo "</p>
              
                    <p class=\"item-mobile\">Unité</h3>
                    <p class=\"datatitem\">";
            // line 114
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "quantity", [], "any", false, false, false, 114), "html", null, true);
            echo "</p>
            
                    <p class=\"item-mobile\">Total</h3>
                    <p class=\"datatitem\">";
            // line 117
            echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount(twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "total", [], "any", false, false, false, 117)), "html", null, true);
            echo "</p>

                    <p class=\"item-mobile\">Date de fin</p>
                    <p class=\"datatitem\">";
            // line 120
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "status", [], "any", false, false, false, 120), "html", null, true);
            echo "</p>

                    <p class=\"item-mobile\">
                          <a href=\"";
            // line 123
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("edit_purchase_item_quantity", ["id" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 123), "activityId" => (isset($context["activityId"]) || array_key_exists("activityId", $context) ? $context["activityId"] : (function () { throw new RuntimeError('Variable "activityId" does not exist.', 123, $this->source); })())]), "html", null, true);
            echo "\">Modifier quantité</a>
                     </p>     
                    <p  class=\"item-mobile\">
                          <a href=\"";
            // line 126
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_purchase_item_update", ["id" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 126)]), "html", null, true);
            echo "\">Modifier date</a>
                    </p>
                    <p  class=\"item-mobile\">
                        <a href=\"";
            // line 129
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_allPayments_show", ["purchaseId" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 129), "userId" => (isset($context["userId"]) || array_key_exists("userId", $context) ? $context["userId"] : (function () { throw new RuntimeError('Variable "userId" does not exist.', 129, $this->source); })())]), "html", null, true);
            echo "\" class=\"bouton-paiement\"> Tous les paiements</a>
                      </p>

                     <p class=\"item-mobile\">
                      ";
            // line 133
            if ((twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "status", [], "any", false, false, false, 133) == "PENDING")) {
                // line 134
                echo "                              <a href=\"";
                echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_lien_paiement", ["purchaseItemId" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 134), "userId" => (isset($context["userId"]) || array_key_exists("userId", $context) ? $context["userId"] : (function () { throw new RuntimeError('Variable "userId" does not exist.', 134, $this->source); })())]), "html", null, true);
                echo "\"
                               >Envoyer lien de paiement </a> 
                        ";
            } elseif ((twig_get_attribute($this->env, $this->source,             // line 136
$context["purchaseItem"], "status", [], "any", false, false, false, 136) == "PAID")) {
                // line 137
                echo "                            <p class=\"datatitem\" >Tout est payé </p>
                        ";
            }
            // line 139
            echo "                        </p>
                    <hr>  


                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['purchaseItem'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 144
        echo "

            
      </div>  
</main>



";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "admin/admin_user/show/purchaseuserid.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  332 => 144,  322 => 139,  318 => 137,  316 => 136,  310 => 134,  308 => 133,  301 => 129,  295 => 126,  289 => 123,  283 => 120,  277 => 117,  271 => 114,  265 => 111,  259 => 108,  253 => 105,  245 => 102,  229 => 88,  219 => 84,  211 => 79,  205 => 76,  199 => 73,  195 => 71,  190 => 67,  187 => 65,  183 => 63,  181 => 62,  175 => 60,  173 => 59,  169 => 58,  165 => 57,  161 => 56,  156 => 55,  149 => 50,  145 => 49,  138 => 47,  134 => 45,  124 => 36,  96 => 10,  88 => 4,  78 => 3,  59 => 2,  36 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'base.html.twig' %}
{% block title %}Hello Allusershow!{% endblock %}
{% block body %}


 <main class=\"container\">
    
                                
      <div class =\"purchasedesktop\">
        <h1>Les commandes {{ fullname }}</h1>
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

                      {#  <th>PurchaseItemId</th> #}

                      <th>Action</th>

                      <th>Action </th>

                  </tr>
                </thead>
      
                               {# {{ dump(purchases) }} #}

          
                {% for purchaseItem in purchasesItem %} 
                          <tr>
                            <td>{{ purchaseItem.title }}</td>
                            <td>{{ purchaseItem.quantity }}</td>
                           

                                      
                         {#  <td>{{ purchaseItem.calendarIds }}</td>#}
                            <td>{{ purchaseItem.start|date('Y-m-d H:i:s') }}</td>
                            <td>{{ purchaseItem.end|date('Y-m-d H:i:s') }}</td>
                            <td>{{ purchaseItem.quantity * purchaseItem.price /100 }} €</td>
                            <td>{{ purchaseItem.status }}
                            <td>     {% if  purchaseItem.status  == 'PENDING' %}
                              <a href=\"{{ path('admin_calendar_show_lien_paiement', {'purchaseItemId': purchaseItem.id, 'userId': userId}) }}\"
                               >Envoyer lien de paiement </a> 
                        {% elseif purchaseItem.status == 'PAID' %}
                            <p>Tout est payé </p>
                        {% endif %}
                        </td>
                          {#  <td>{{ purchase.created_at }}</td>#}
                        

                          
                      {#     <td>{{ purchase.id }}</td> #}

                              <td>  
                                <a href=\"{{ path('edit_purchase_item_quantity', {'id': purchaseItem.id, 'activityId': activityId }) }}\">Quantité </a> 
                              </td>
                                   <td>
                                  <a href=\"{{ path('app_purchase_item_update', {'id': purchaseItem.id}) }}\">Date</a>
                              </td>
                              <td>
                                  <a href=\"{{ path('admin_allPayments_show', {'purchaseId': purchaseItem.id, 'userId':userId}) }}\" class=\"bouton-paiement\"> Tous les paiements</a>
                              </td>

                            
                       
                            <td><a href=\"{{ path('delete_purchaseitem', {'id':purchaseItem.id} ) }}\" data-confirm=\"Êtes-vous sûr de vouloir supprimer la commande de cet utilisateur?\">Supprimer </a></td>
         
                          </tr>
                {% endfor %}
        
          </table>
      </div>  
     <div>




</div>

    <div class =\"purchasemobil\">
      <h1>Mes commandes</h1>

              
                 {% for purchaseItem in purchasesItem %} 
              
                    <p class=\"item-mobile\">Activité</p>
                    <p class=\"datatitem\">{{ purchaseItem.title  }}</p>
              
                    <p class=\"item-mobile\">Date de début</p>
                    <p class=\"datatitem\">{{ purchaseItem.start|date('Y-m-d H:i:s')  }}</p>
              
                    <p class=\"item-mobile\">Date de fin</h3>
                    <p class=\"datatitem\">{{ purchaseItem.end|date('Y-m-d H:i:s') }}</p>
              
                    <p class=\"item-mobile\">Unité</h3>
                    <p class=\"datatitem\">{{ purchaseItem.quantity }}</p>
            
                    <p class=\"item-mobile\">Total</h3>
                    <p class=\"datatitem\">{{ purchaseItem.total | amount }}</p>

                    <p class=\"item-mobile\">Date de fin</p>
                    <p class=\"datatitem\">{{ purchaseItem.status }}</p>

                    <p class=\"item-mobile\">
                          <a href=\"{{ path('edit_purchase_item_quantity', {'id': purchaseItem.id, 'activityId': activityId}) }}\">Modifier quantité</a>
                     </p>     
                    <p  class=\"item-mobile\">
                          <a href=\"{{ path('app_purchase_item_update', {'id': purchaseItem.id}) }}\">Modifier date</a>
                    </p>
                    <p  class=\"item-mobile\">
                        <a href=\"{{ path('admin_allPayments_show', {'purchaseId': purchaseItem.id, 'userId':userId}) }}\" class=\"bouton-paiement\"> Tous les paiements</a>
                      </p>

                     <p class=\"item-mobile\">
                      {% if  purchaseItem.status  == 'PENDING' %}
                              <a href=\"{{ path('admin_calendar_show_lien_paiement', {'purchaseItemId': purchaseItem.id, 'userId': userId}) }}\"
                               >Envoyer lien de paiement </a> 
                        {% elseif purchaseItem.status == 'PAID' %}
                            <p class=\"datatitem\" >Tout est payé </p>
                        {% endif %}
                        </p>
                    <hr>  


                {%  endfor %}


            
      </div>  
</main>



{% endblock %}", "admin/admin_user/show/purchaseuserid.html.twig", "/var/www/symfony/templates/admin/admin_user/show/purchaseuserid.html.twig");
    }
}
