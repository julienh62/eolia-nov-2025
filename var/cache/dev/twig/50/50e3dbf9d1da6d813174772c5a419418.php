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
class __TwigTemplate_b1f6f59b7b323c86a63b3c0e0f7c940c extends Template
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

                      <th>Statut</th>

                      <th>Action</th>

                        <th>Action</th>

                      ";
        // line 32
        echo "
                      <th>Action</th>

                       <th>supprimer commande  </th>
                  </tr>
                </thead>
      
                               ";
        // line 40
        echo "
          
                ";
        // line 42
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable((isset($context["purchasesItem"]) || array_key_exists("purchasesItem", $context) ? $context["purchasesItem"] : (function () { throw new RuntimeError('Variable "purchasesItem" does not exist.', 42, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["purchaseItem"]) {
            echo " 
                          <tr>
                            <td>";
            // line 44
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "title", [], "any", false, false, false, 44), "html", null, true);
            echo "</td>
                            <td>";
            // line 45
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "quantity", [], "any", false, false, false, 45), "html", null, true);
            echo "</td>
                           

                                      
                         ";
            // line 50
            echo "                            <td>";
            echo twig_escape_filter($this->env, twig_date_format_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "start", [], "any", false, false, false, 50), "Y-m-d H:i:s"), "html", null, true);
            echo "</td>
                            <td>";
            // line 51
            echo twig_escape_filter($this->env, twig_date_format_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "end", [], "any", false, false, false, 51), "Y-m-d H:i:s"), "html", null, true);
            echo "</td>
                            <td>";
            // line 52
            echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount(twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "total", [], "any", false, false, false, 52)), "html", null, true);
            echo "</td>
                          ";
            // line 54
            echo "                            <td> ";
            if ((twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "status", [], "any", false, false, false, 54) == "PENDING")) {
                // line 55
                echo "                                  Non payé
                                  ";
            } elseif ((twig_get_attribute($this->env, $this->source,             // line 56
$context["purchaseItem"], "status", [], "any", false, false, false, 56) == "PAID")) {
                // line 57
                echo "                                      Payé
                                  ";
            }
            // line 59
            echo "                            </td>

                          
                      ";
            // line 63
            echo "
                              <td>
                                  <a href=\"";
            // line 65
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_purchase_item_show", ["id" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 65)]), "html", null, true);
            echo "\">Voir les détails commandes</a>

                              <td>
                                  <a href=\"";
            // line 68
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_allPayments_show", ["purchaseId" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 68), "userId" => (isset($context["userId"]) || array_key_exists("userId", $context) ? $context["userId"] : (function () { throw new RuntimeError('Variable "userId" does not exist.', 68, $this->source); })())]), "html", null, true);
            echo "\" class=\"bouton-paiement\">Voir tous les paiement</a>
                              </td>

                              <td>";
            // line 71
            if ((twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "status", [], "any", false, false, false, 71) == "PENDING")) {
                // line 72
                echo "                                      <a href=\"";
                echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_lien_paiement", ["purchaseItemId" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 72), "userId" => (isset($context["userId"]) || array_key_exists("userId", $context) ? $context["userId"] : (function () { throw new RuntimeError('Variable "userId" does not exist.', 72, $this->source); })())]), "html", null, true);
                echo "\" class=\"bouton-paiement\">Envoyer lien de paiement</a>
                                  ";
            }
            // line 74
            echo "                              </td>
                       
                            <td><a href=\"";
            // line 76
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_purchaseitem", ["id" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 76)]), "html", null, true);
            echo "\" data-confirm=\"Êtes-vous sûr de vouloir supprimer la commande de cet utilisateur?\">Supprimer </a></td>
         
                          </tr>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['purchaseItem'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 80
        echo "        
          </table>
      </div>  
    <div class =\"purchasemobil\">
      <h1>Mes commandes</h1>

              
                 ";
        // line 87
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable((isset($context["purchasesItem"]) || array_key_exists("purchasesItem", $context) ? $context["purchasesItem"] : (function () { throw new RuntimeError('Variable "purchasesItem" does not exist.', 87, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["purchaseItem"]) {
            echo " 
              
                    <p  class=\"item-mobile\">Titre</p>
                    <p class=\"datatitem\">";
            // line 90
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "title", [], "any", false, false, false, 90), "html", null, true);
            echo "</p>
              
                    <p  class=\"item-mobile\">Date de début</p>
                    <p class=\"datatitem\">";
            // line 93
            echo twig_escape_filter($this->env, twig_date_format_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "start", [], "any", false, false, false, 93), "Y-m-d H:i:s"), "html", null, true);
            echo "</p>
              
                    <p  class=\"item-mobile\">Date de fin</h3>
                    <p class=\"datatitem\">";
            // line 96
            echo twig_escape_filter($this->env, twig_date_format_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "end", [], "any", false, false, false, 96), "Y-m-d H:i:s"), "html", null, true);
            echo "</p>
              
                      <p  class=\"item-mobile\">Unité</h3>
                    <p class=\"datatitem\">";
            // line 99
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "quantity", [], "any", false, false, false, 99), "html", null, true);
            echo "</p>
            
                    <p  class=\"item-mobile\">Total</h3>

                    <p class=\"datatitem\">";
            // line 103
            echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount(twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "total", [], "any", false, false, false, 103)), "html", null, true);
            echo "</p>
                    <p  class=\"item-mobile\">
                          <a href=\"";
            // line 105
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_purchase_item_show", ["id" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 105)]), "html", null, true);
            echo "\">Voir les détails commandes</a>
                     </p>     
                    <p  class=\"item-mobile\">";
            // line 107
            if ((twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "status", [], "any", false, false, false, 107) == "PENDING")) {
                // line 108
                echo "                            <a href=\"";
                echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_show_lien_paiement", ["purchaseItemId" => twig_get_attribute($this->env, $this->source, $context["purchaseItem"], "id", [], "any", false, false, false, 108), "userId" => (isset($context["userId"]) || array_key_exists("userId", $context) ? $context["userId"] : (function () { throw new RuntimeError('Variable "userId" does not exist.', 108, $this->source); })())]), "html", null, true);
                echo "\" class=\"bouton-paiement\">Envoyer lien de paiement</a>
                        ";
            }
            // line 110
            echo "                    </p>
                    <hr>  



                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['purchaseItem'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 116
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
        return array (  290 => 116,  279 => 110,  273 => 108,  271 => 107,  266 => 105,  261 => 103,  254 => 99,  248 => 96,  242 => 93,  236 => 90,  228 => 87,  219 => 80,  209 => 76,  205 => 74,  199 => 72,  197 => 71,  191 => 68,  185 => 65,  181 => 63,  176 => 59,  172 => 57,  170 => 56,  167 => 55,  164 => 54,  160 => 52,  156 => 51,  151 => 50,  144 => 45,  140 => 44,  133 => 42,  129 => 40,  120 => 32,  96 => 10,  88 => 4,  78 => 3,  59 => 2,  36 => 1,);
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

                      <th>Statut</th>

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
                            <td>{{ purchaseItem.total | amount }}</td>
                          {#  <td>{{ purchase.created_at }}</td>#}
                            <td> {% if purchaseItem.status == 'PENDING' %}
                                  Non payé
                                  {% elseif purchaseItem.status == 'PAID' %}
                                      Payé
                                  {% endif %}
                            </td>

                          
                      {#     <td>{{ purchase.id }}</td> #}

                              <td>
                                  <a href=\"{{ path('app_purchase_item_show', {'id': purchaseItem.id}) }}\">Voir les détails commandes</a>

                              <td>
                                  <a href=\"{{ path('admin_allPayments_show', {'purchaseId': purchaseItem.id, 'userId':userId}) }}\" class=\"bouton-paiement\">Voir tous les paiement</a>
                              </td>

                              <td>{% if purchaseItem.status == \"PENDING\" %}
                                      <a href=\"{{ path('admin_calendar_show_lien_paiement', {'purchaseItemId': purchaseItem.id, 'userId':userId}) }}\" class=\"bouton-paiement\">Envoyer lien de paiement</a>
                                  {% endif %}
                              </td>
                       
                            <td><a href=\"{{ path('delete_purchaseitem', {'id':purchaseItem.id} ) }}\" data-confirm=\"Êtes-vous sûr de vouloir supprimer la commande de cet utilisateur?\">Supprimer </a></td>
         
                          </tr>
                {% endfor %}
        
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
