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
class __TwigTemplate_76955dbb97bddc5f97e6636eb7b8d281 extends Template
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

                

                      <th>Action</th>

                       <th>Action</th>

                        <th>Action</th>

                      ";
        // line 34
        echo "
                      <th>Action</th>

                       <th>supprimer commande  </th>
                  </tr>
                </thead>
      
                               ";
        // line 42
        echo "
          
                ";
        // line 44
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable((isset($context["purchasesItem"]) || array_key_exists("purchasesItem", $context) ? $context["purchasesItem"] : (function () { throw new RuntimeError('Variable "purchasesItem" does not exist.', 44, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["purchaseItem"]) {
            echo " 
                          <tr>
                            <td>";
            // line 46
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "title", [], "any", false, false, false, 46), "html", null, true);
            echo "</td>
                            <td>";
            // line 47
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "quantity", [], "any", false, false, false, 47), "html", null, true);
            echo "</td>
                           

                                      
                         ";
            // line 52
            echo "                            <td>";
            echo twig_escape_filter($this->env, twig_date_format_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "start", [], "any", false, false, false, 52), "Y-m-d H:i:s"), "html", null, true);
            echo "</td>
                            <td>";
            // line 53
            echo twig_escape_filter($this->env, twig_date_format_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "end", [], "any", false, false, false, 53), "Y-m-d H:i:s"), "html", null, true);
            echo "</td>
                            <td>";
            // line 54
            echo twig_escape_filter($this->env, ((twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "quantity", [], "any", false, false, false, 54) * twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "price", [], "any", false, false, false, 54)) / 100), "html", null, true);
            echo " €</td>
                          ";
            // line 56
            echo "                        

                          
                      ";
            // line 60
            echo "
                              <td>
                                <a href=\"";
            // line 62
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_purchase_item_show", ["id" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 62)]), "html", null, true);
            echo "\">modifier les quantités </a> 
                              </td>
                                   <td>
                                  <a href=\"";
            // line 65
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_purchase_item_update", ["id" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 65)]), "html", null, true);
            echo "\">Modifier la date</a>
                              </td>
                              <td>
                                  <a href=\"";
            // line 68
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_allPayments_show", ["purchaseId" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 68), "userId" => (isset($context["userId"]) || array_key_exists("userId", $context) ? $context["userId"] : (function () { throw new RuntimeError('Variable "userId" does not exist.', 68, $this->source); })())]), "html", null, true);
            echo "\" class=\"bouton-paiement\">Voir tous les paiement</a>
                              </td>

                            
                       
                            <td><a href=\"";
            // line 73
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_purchaseitem", ["id" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 73)]), "html", null, true);
            echo "\" data-confirm=\"Êtes-vous sûr de vouloir supprimer la commande de cet utilisateur?\">Supprimer </a></td>
         
                          </tr>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['purchaseItem'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 77
        echo "        
          </table>
      </div>  
     <div>
  <table class=\"tableau\">
    <thead>
  
            <th>Solde </th>
        </tr>
    </thead>
    <tbody>
        ";
        // line 88
        $context["previousStatus"] = null;
        // line 89
        echo "        ";
        $context["previousActionStatus"] = null;
        // line 90
        echo "        ";
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable((isset($context["purchasesItem"]) || array_key_exists("purchasesItem", $context) ? $context["purchasesItem"] : (function () { throw new RuntimeError('Variable "purchasesItem" does not exist.', 90, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["purchaseItem"]) {
            // line 91
            echo "            ";
            $context["currentStatus"] = twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "status", [], "any", false, false, false, 91);
            // line 92
            echo "            ";
            if (((isset($context["currentStatus"]) || array_key_exists("currentStatus", $context) ? $context["currentStatus"] : (function () { throw new RuntimeError('Variable "currentStatus" does not exist.', 92, $this->source); })()) != (isset($context["previousStatus"]) || array_key_exists("previousStatus", $context) ? $context["previousStatus"] : (function () { throw new RuntimeError('Variable "previousStatus" does not exist.', 92, $this->source); })()))) {
                // line 93
                echo "                <tr>
                    <td>
                        ";
                // line 95
                if (((isset($context["currentStatus"]) || array_key_exists("currentStatus", $context) ? $context["currentStatus"] : (function () { throw new RuntimeError('Variable "currentStatus" does not exist.', 95, $this->source); })()) == "PENDING")) {
                    // line 96
                    echo "                           Il vous reste un solde à régler 
                        ";
                } elseif ((                // line 97
(isset($context["currentStatus"]) || array_key_exists("currentStatus", $context) ? $context["currentStatus"] : (function () { throw new RuntimeError('Variable "currentStatus" does not exist.', 97, $this->source); })()) == "PAID")) {
                    // line 98
                    echo "                           Tout est payé
                        ";
                }
                // line 100
                echo "                    </td>
                </tr>
            ";
            }
            // line 103
            echo "            ";
            $context["previousStatus"] = (isset($context["currentStatus"]) || array_key_exists("currentStatus", $context) ? $context["currentStatus"] : (function () { throw new RuntimeError('Variable "currentStatus" does not exist.', 103, $this->source); })());
            // line 104
            echo "
            ";
            // line 105
            if (((isset($context["currentStatus"]) || array_key_exists("currentStatus", $context) ? $context["currentStatus"] : (function () { throw new RuntimeError('Variable "currentStatus" does not exist.', 105, $this->source); })()) != (isset($context["previousActionStatus"]) || array_key_exists("previousActionStatus", $context) ? $context["previousActionStatus"] : (function () { throw new RuntimeError('Variable "previousActionStatus" does not exist.', 105, $this->source); })()))) {
                // line 106
                echo "                <tr>
                    <td>
                        ";
                // line 108
                if ((twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "status", [], "any", false, false, false, 108) == "PENDING")) {
                    // line 109
                    echo "                            <a href=\"";
                    echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_lien_paiement", ["purchaseItemId" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 109), "userId" => (isset($context["userId"]) || array_key_exists("userId", $context) ? $context["userId"] : (function () { throw new RuntimeError('Variable "userId" does not exist.', 109, $this->source); })())]), "html", null, true);
                    echo "\" class=\"bouton-paiement\">Envoyer lien de paiement du solde</a>
                        ";
                }
                // line 111
                echo "                    </td>
                </tr>
            ";
            }
            // line 114
            echo "            ";
            $context["previousActionStatus"] = (isset($context["currentStatus"]) || array_key_exists("currentStatus", $context) ? $context["currentStatus"] : (function () { throw new RuntimeError('Variable "currentStatus" does not exist.', 114, $this->source); })());
            // line 115
            echo "        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['purchaseItem'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 116
        echo "    </tbody>
</table>

</div>

    <div class =\"purchasemobil\">
      <h1>Mes commandes</h1>

              
                 ";
        // line 125
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable((isset($context["purchasesItem"]) || array_key_exists("purchasesItem", $context) ? $context["purchasesItem"] : (function () { throw new RuntimeError('Variable "purchasesItem" does not exist.', 125, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["purchaseItem"]) {
            echo " 
              
                    <p  class=\"item-mobile\">Titre</p>
                    <p class=\"datatitem\">";
            // line 128
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "title", [], "any", false, false, false, 128), "html", null, true);
            echo "</p>
              
                    <p  class=\"item-mobile\">Date de début</p>
                    <p class=\"datatitem\">";
            // line 131
            echo twig_escape_filter($this->env, twig_date_format_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "start", [], "any", false, false, false, 131), "Y-m-d H:i:s"), "html", null, true);
            echo "</p>
              
                    <p  class=\"item-mobile\">Date de fin</h3>
                    <p class=\"datatitem\">";
            // line 134
            echo twig_escape_filter($this->env, twig_date_format_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "end", [], "any", false, false, false, 134), "Y-m-d H:i:s"), "html", null, true);
            echo "</p>
              
                      <p  class=\"item-mobile\">Unité</h3>
                    <p class=\"datatitem\">";
            // line 137
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "quantity", [], "any", false, false, false, 137), "html", null, true);
            echo "</p>
            
                    <p  class=\"item-mobile\">Total</h3>

                    <p class=\"datatitem\">";
            // line 141
            echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount(twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "total", [], "any", false, false, false, 141)), "html", null, true);
            echo "</p>
                    <p  class=\"item-mobile\">
                          <a href=\"";
            // line 143
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_purchase_item_show", ["id" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 143)]), "html", null, true);
            echo "\">Voir les détails commandes</a>
                     </p>     
                    <p  class=\"item-mobile\">";
            // line 145
            if ((twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "status", [], "any", false, false, false, 145) == "PENDING")) {
                // line 146
                echo "                            <a href=\"";
                echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_lien_paiement", ["purchaseItemId" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 146), "userId" => (isset($context["userId"]) || array_key_exists("userId", $context) ? $context["userId"] : (function () { throw new RuntimeError('Variable "userId" does not exist.', 146, $this->source); })())]), "html", null, true);
                echo "\" class=\"bouton-paiement\">Envoyer lien de paiement</a>
                        ";
            }
            // line 148
            echo "                    </p>
                    <hr>  



                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['purchaseItem'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 154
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
        return array (  361 => 154,  350 => 148,  344 => 146,  342 => 145,  337 => 143,  332 => 141,  325 => 137,  319 => 134,  313 => 131,  307 => 128,  299 => 125,  288 => 116,  282 => 115,  279 => 114,  274 => 111,  268 => 109,  266 => 108,  262 => 106,  260 => 105,  257 => 104,  254 => 103,  249 => 100,  245 => 98,  243 => 97,  240 => 96,  238 => 95,  234 => 93,  231 => 92,  228 => 91,  223 => 90,  220 => 89,  218 => 88,  205 => 77,  195 => 73,  187 => 68,  181 => 65,  175 => 62,  171 => 60,  166 => 56,  162 => 54,  158 => 53,  153 => 52,  146 => 47,  142 => 46,  135 => 44,  131 => 42,  122 => 34,  96 => 10,  88 => 4,  78 => 3,  59 => 2,  36 => 1,);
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

                

                      <th>Action</th>

                       <th>Action</th>

                        <th>Action</th>

                      {#  <th>PurchaseItemId</th> #}

                      <th>Action</th>

                       <th>supprimer commande  </th>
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
                          {#  <td>{{ purchase.created_at }}</td>#}
                        

                          
                      {#     <td>{{ purchase.id }}</td> #}

                              <td>
                                <a href=\"{{ path('app_purchase_item_show', {'id': purchaseItem.id}) }}\">modifier les quantités </a> 
                              </td>
                                   <td>
                                  <a href=\"{{ path('app_purchase_item_update', {'id': purchaseItem.id}) }}\">Modifier la date</a>
                              </td>
                              <td>
                                  <a href=\"{{ path('admin_allPayments_show', {'purchaseId': purchaseItem.id, 'userId':userId}) }}\" class=\"bouton-paiement\">Voir tous les paiement</a>
                              </td>

                            
                       
                            <td><a href=\"{{ path('delete_purchaseitem', {'id':purchaseItem.id} ) }}\" data-confirm=\"Êtes-vous sûr de vouloir supprimer la commande de cet utilisateur?\">Supprimer </a></td>
         
                          </tr>
                {% endfor %}
        
          </table>
      </div>  
     <div>
  <table class=\"tableau\">
    <thead>
  
            <th>Solde </th>
        </tr>
    </thead>
    <tbody>
        {% set previousStatus = null %}
        {% set previousActionStatus = null %}
        {% for purchaseItem in purchasesItem %}
            {% set currentStatus = purchaseItem.status %}
            {% if currentStatus != previousStatus %}
                <tr>
                    <td>
                        {% if currentStatus == 'PENDING' %}
                           Il vous reste un solde à régler 
                        {% elseif currentStatus == 'PAID' %}
                           Tout est payé
                        {% endif %}
                    </td>
                </tr>
            {% endif %}
            {% set previousStatus = currentStatus %}

            {% if currentStatus != previousActionStatus %}
                <tr>
                    <td>
                        {% if purchaseItem.status == \"PENDING\" %}
                            <a href=\"{{ path('admin_calendar_show_lien_paiement', {'purchaseItemId': purchaseItem.id, 'userId': userId}) }}\" class=\"bouton-paiement\">Envoyer lien de paiement du solde</a>
                        {% endif %}
                    </td>
                </tr>
            {% endif %}
            {% set previousActionStatus = currentStatus %}
        {% endfor %}
    </tbody>
</table>

</div>

    <div class =\"purchasemobil\">
      <h1>Mes commandes</h1>

              
                 {% for purchaseItem in purchasesItem %} 
              
                    <p  class=\"item-mobile\">Titre</p>
                    <p class=\"datatitem\">{{ purchaseItem.title  }}</p>
              
                    <p  class=\"item-mobile\">Date de début</p>
                    <p class=\"datatitem\">{{ purchaseItem.start|date('Y-m-d H:i:s')  }}</p>
              
                    <p  class=\"item-mobile\">Date de fin</h3>
                    <p class=\"datatitem\">{{ purchaseItem.end|date('Y-m-d H:i:s') }}</p>
              
                      <p  class=\"item-mobile\">Unité</h3>
                    <p class=\"datatitem\">{{ purchaseItem.quantity }}</p>
            
                    <p  class=\"item-mobile\">Total</h3>

                    <p class=\"datatitem\">{{ purchaseItem.total | amount }}</p>
                    <p  class=\"item-mobile\">
                          <a href=\"{{ path('app_purchase_item_show', {'id': purchaseItem.id}) }}\">Voir les détails commandes</a>
                     </p>     
                    <p  class=\"item-mobile\">{% if purchaseItem.status == \"PENDING\" %}
                            <a href=\"{{ path('admin_calendar_show_lien_paiement', {'purchaseItemId': purchaseItem.id, 'userId':userId}) }}\" class=\"bouton-paiement\">Envoyer lien de paiement</a>
                        {% endif %}
                    </p>
                    <hr>  



                {%  endfor %}

         



            
          
            
      </div>  
</main>
{% endblock %}", "admin/admin_user/show/purchaseuserid.html.twig", "C:\\wamp64\\www\\symfony\\eolia-5.4\\templates\\admin\\admin_user\\show\\purchaseuserid.html.twig");
    }
}
