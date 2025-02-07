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

/* admin/purchaseitem/show.html.twig */
class __TwigTemplate_69ba7200c637fd3ece35a730a4babcb0 extends Template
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
        return "base.admin.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/purchaseitem/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/purchaseitem/show.html.twig"));

        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/purchaseitem/show.html.twig", 1);
        $this->parent->display($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    public function block_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        echo "Détails de la commande";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 5
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 6
        echo "    <h1>Modifier la quantité de la commande </h1>
        <h2> places disponibles : ";
        // line 7
        echo twig_escape_filter($this->env, (isset($context["stock"]) || array_key_exists("stock", $context) ? $context["stock"] : (function () { throw new RuntimeError('Variable "stock" does not exist.', 7, $this->source); })()), "html", null, true);
        echo "  </h2>
    <div class=\"onlydesktop\">
        <table class=\"tableau\">
            <thead class=\"tableau\">
                <tr>
                  
                    <th>Activité</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Total</th>
                    <th>Action</th>
                    <th>Action</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                
                    <td class=\"tableau\">";
        // line 27
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 27, $this->source); })()), "activityName", [], "any", false, false, false, 27), "html", null, true);
        echo "</td>
                    <td class=\"tableau\">";
        // line 28
        echo twig_escape_filter($this->env, twig_date_format_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 28, $this->source); })()), "activityStart", [], "any", false, false, false, 28), "Y-m-d H:i"), "html", null, true);
        echo "
                    <br>
                    <td> ";
        // line 30
        echo twig_escape_filter($this->env, twig_date_format_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 30, $this->source); })()), "activityEnd", [], "any", false, false, false, 30), "Y-m-d H:i"), "html", null, true);
        echo "</td>
                    <td class=\"tableau\">";
        // line 31
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 31, $this->source); })()), "purchase", [], "any", false, false, false, 31), "status", [], "any", false, false, false, 31), "html", null, true);
        echo "</td>
                    <td class=\"tableau\">";
        // line 32
        echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount(twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 32, $this->source); })()), "activityPrice", [], "any", false, false, false, 32)), "html", null, true);
        echo "</td>
                    <td class=\"tableau\">";
        // line 33
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 33, $this->source); })()), "quantity", [], "any", false, false, false, 33), "html", null, true);
        echo "</td>
                    <td class=\"tableau\">";
        // line 34
        echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount(twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 34, $this->source); })()), "total", [], "any", false, false, false, 34)), "html", null, true);
        echo "</td>
                    <td class=\"tableau\">
                        <a href=\"";
        // line 36
        echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_payment", ["purchaseItemId" => twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 36, $this->source); })()), "id", [], "any", false, false, false, 36)]), "html", null, true);
        echo "\">Ajouter un paiement</a>
                    </td>
                    <td class=\"tableau\">
                        <a href=\"";
        // line 39
        echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_purchaseitem", ["id" => twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 39, $this->source); })()), "id", [], "any", false, false, false, 39)]), "html", null, true);
        echo "\" data-confirm=\"Êtes-vous sûr de vouloir supprimer cette commande?\">Supprimer la commande</a>
                    </td>
                   
               
                    <td class=\"tableau\">
                    <form id=\"quantity-form-";
        // line 44
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 44, $this->source); })()), "id", [], "any", false, false, false, 44), "html", null, true);
        echo "\" action=\"";
        echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("increase_purchase_item_quantity", ["id" => twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 44, $this->source); })()), "id", [], "any", false, false, false, 44)]), "html", null, true);
        echo "\" method=\"post\" data-stock=\"";
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["activity"]) || array_key_exists("activity", $context) ? $context["activity"] : (function () { throw new RuntimeError('Variable "activity" does not exist.', 44, $this->source); })()), "stock", [], "any", false, false, false, 44), "html", null, true);
        echo "\">
                        <input type=\"number\" name=\"add_quantity\" id=\"add_quantity-";
        // line 45
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 45, $this->source); })()), "id", [], "any", false, false, false, 45), "html", null, true);
        echo "\" placeholder=\"+ -\" required>
                        <button type=\"submit\" id=\"modify-quantity-btn-";
        // line 46
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 46, $this->source); })()), "id", [], "any", false, false, false, 46), "html", null, true);
        echo "\">Modifier la quantité</button>
                        <p id=\"error-message-";
        // line 47
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 47, $this->source); })()), "id", [], "any", false, false, false, 47), "html", null, true);
        echo "\" style=\"color: red; display: none;\">Stock insuffisant</p>
                    </form>

                    </td>
              </tr>

            </tbody>
        </table>
    </div>


    <div class=\"onlymobil\">
        <h3>Activité</h3>
        <p>";
        // line 60
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 60, $this->source); })()), "activityName", [], "any", false, false, false, 60), "html", null, true);
        echo "</p>
    
        <h3>Statut</h3>
        <p>";
        // line 63
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 63, $this->source); })()), "purchase", [], "any", false, false, false, 63), "status", [], "any", false, false, false, 63), "html", null, true);
        echo "</p>
    
        <h3>Prix</h3>
        <p>";
        // line 66
        echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount(twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 66, $this->source); })()), "activityPrice", [], "any", false, false, false, 66)), "html", null, true);
        echo "</p>
    
        <h3>Total</h3>
             <p>";
        // line 69
        echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount(twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 69, $this->source); })()), "total", [], "any", false, false, false, 69)), "html", null, true);
        echo "</p>
        
        <h3>Action</h3>
             <p>
                <a href=\"";
        // line 73
        echo "\">Ajouter un paiement</a>
             </p>

        <h3>Action</h3>
        <p>
            <a href=\"";
        // line 78
        echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_purchaseitem", ["id" => twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 78, $this->source); })()), "id", [], "any", false, false, false, 78)]), "html", null, true);
        echo "\" data-confirm=\"Êtes-vous sûr de vouloir supprimer cette commande?\">Supprimer la commande</a>
        </p>
        
    </div>
 

 <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('quantity-form-";
        // line 86
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 86, $this->source); })()), "id", [], "any", false, false, false, 86), "html", null, true);
        echo "');
        const addQuantityInput = document.getElementById('add_quantity-";
        // line 87
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 87, $this->source); })()), "id", [], "any", false, false, false, 87), "html", null, true);
        echo "');
        const modifyQuantityBtn = document.getElementById('modify-quantity-btn-";
        // line 88
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 88, $this->source); })()), "id", [], "any", false, false, false, 88), "html", null, true);
        echo "');
        const errorMessage = document.getElementById('error-message-";
        // line 89
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 89, $this->source); })()), "id", [], "any", false, false, false, 89), "html", null, true);
        echo "');
        const stock = parseInt(form.getAttribute('data-stock'));

        addQuantityInput.addEventListener('input', function() {
            const addQuantity = parseInt(addQuantityInput.value);

            if (isNaN(addQuantity)  || addQuantity > stock) {
                modifyQuantityBtn.disabled = true;
                if (addQuantity > stock) {
                    errorMessage.style.display = 'block';
                } else {
                    errorMessage.style.display = 'none';
                }
            } else {
                modifyQuantityBtn.disabled = false;
                errorMessage.style.display =
                'none';
                       }
               });
            });
</script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "admin/purchaseitem/show.html.twig";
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
        return array (  245 => 89,  241 => 88,  237 => 87,  233 => 86,  222 => 78,  215 => 73,  208 => 69,  202 => 66,  196 => 63,  190 => 60,  174 => 47,  170 => 46,  166 => 45,  158 => 44,  150 => 39,  144 => 36,  139 => 34,  135 => 33,  131 => 32,  127 => 31,  123 => 30,  118 => 28,  114 => 27,  91 => 7,  88 => 6,  78 => 5,  59 => 3,  36 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'base.admin.html.twig' %}

{% block title %}Détails de la commande{% endblock %}

{% block body %}
    <h1>Modifier la quantité de la commande </h1>
        <h2> places disponibles : {{ stock }}  </h2>
    <div class=\"onlydesktop\">
        <table class=\"tableau\">
            <thead class=\"tableau\">
                <tr>
                  
                    <th>Activité</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Total</th>
                    <th>Action</th>
                    <th>Action</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                
                    <td class=\"tableau\">{{ purchaseItem.activityName }}</td>
                    <td class=\"tableau\">{{ purchaseItem.activityStart |date('Y-m-d H:i')}}
                    <br>
                    <td> {{ purchaseItem.activityEnd |date('Y-m-d H:i')}}</td>
                    <td class=\"tableau\">{{ purchaseItem.purchase.status }}</td>
                    <td class=\"tableau\">{{ purchaseItem.activityPrice | amount }}</td>
                    <td class=\"tableau\">{{ purchaseItem.quantity  }}</td>
                    <td class=\"tableau\">{{ purchaseItem.total | amount }}</td>
                    <td class=\"tableau\">
                        <a href=\"{{ path('add_payment', {'purchaseItemId': purchaseItem.id}) }}\">Ajouter un paiement</a>
                    </td>
                    <td class=\"tableau\">
                        <a href=\"{{ path('delete_purchaseitem', {'id': purchaseItem.id}) }}\" data-confirm=\"Êtes-vous sûr de vouloir supprimer cette commande?\">Supprimer la commande</a>
                    </td>
                   
               
                    <td class=\"tableau\">
                    <form id=\"quantity-form-{{ purchaseItem.id }}\" action=\"{{ path('increase_purchase_item_quantity', {'id': purchaseItem.id}) }}\" method=\"post\" data-stock=\"{{ activity.stock }}\">
                        <input type=\"number\" name=\"add_quantity\" id=\"add_quantity-{{ purchaseItem.id }}\" placeholder=\"+ -\" required>
                        <button type=\"submit\" id=\"modify-quantity-btn-{{ purchaseItem.id }}\">Modifier la quantité</button>
                        <p id=\"error-message-{{ purchaseItem.id }}\" style=\"color: red; display: none;\">Stock insuffisant</p>
                    </form>

                    </td>
              </tr>

            </tbody>
        </table>
    </div>


    <div class=\"onlymobil\">
        <h3>Activité</h3>
        <p>{{ purchaseItem.activityName }}</p>
    
        <h3>Statut</h3>
        <p>{{ purchaseItem.purchase.status }}</p>
    
        <h3>Prix</h3>
        <p>{{ purchaseItem.activityPrice | amount }}</p>
    
        <h3>Total</h3>
             <p>{{ purchaseItem.total | amount }}</p>
        
        <h3>Action</h3>
             <p>
                <a href=\"{#{ path('add_payment', {'purchaseItemId': purchaseItem.id}) }#}\">Ajouter un paiement</a>
             </p>

        <h3>Action</h3>
        <p>
            <a href=\"{{ path('delete_purchaseitem', {'id': purchaseItem.id}) }}\" data-confirm=\"Êtes-vous sûr de vouloir supprimer cette commande?\">Supprimer la commande</a>
        </p>
        
    </div>
 

 <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('quantity-form-{{ purchaseItem.id }}');
        const addQuantityInput = document.getElementById('add_quantity-{{ purchaseItem.id }}');
        const modifyQuantityBtn = document.getElementById('modify-quantity-btn-{{ purchaseItem.id }}');
        const errorMessage = document.getElementById('error-message-{{ purchaseItem.id }}');
        const stock = parseInt(form.getAttribute('data-stock'));

        addQuantityInput.addEventListener('input', function() {
            const addQuantity = parseInt(addQuantityInput.value);

            if (isNaN(addQuantity)  || addQuantity > stock) {
                modifyQuantityBtn.disabled = true;
                if (addQuantity > stock) {
                    errorMessage.style.display = 'block';
                } else {
                    errorMessage.style.display = 'none';
                }
            } else {
                modifyQuantityBtn.disabled = false;
                errorMessage.style.display =
                'none';
                       }
               });
            });
</script>
{% endblock %}", "admin/purchaseitem/show.html.twig", "C:\\wamp64\\www\\symfony\\eolia-5.4\\templates\\admin\\purchaseitem\\show.html.twig");
    }
}
