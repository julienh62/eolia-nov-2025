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
class __TwigTemplate_b292aebf7b75925f294b32d82625e82a extends Template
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
        echo "    <h1>Détails de la commande</h1>

    <div class=\"onlydesktop\">
        <table class=\"tableau\">
            <thead class=\"tableau\">
                <tr>
                    <th>PurchaseItemId</th>
                    <th>Activité</th>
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
        // line 25
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 25, $this->source); })()), "id", [], "any", false, false, false, 25), "html", null, true);
        echo "</td>
                    <td class=\"tableau\">";
        // line 26
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 26, $this->source); })()), "activityName", [], "any", false, false, false, 26), "html", null, true);
        echo "</td>
                    <td class=\"tableau\">";
        // line 27
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 27, $this->source); })()), "purchase", [], "any", false, false, false, 27), "status", [], "any", false, false, false, 27), "html", null, true);
        echo "</td>
                    <td class=\"tableau\">";
        // line 28
        echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount(twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 28, $this->source); })()), "activityPrice", [], "any", false, false, false, 28)), "html", null, true);
        echo "</td>
                      <td class=\"tableau\">";
        // line 29
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 29, $this->source); })()), "quantity", [], "any", false, false, false, 29), "html", null, true);
        echo "</td>
                    <td class=\"tableau\">";
        // line 30
        echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount(twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 30, $this->source); })()), "total", [], "any", false, false, false, 30)), "html", null, true);
        echo "</td>
                    <td class=\"tableau\">
                        <a href=\"";
        // line 32
        echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_payment", ["purchaseItemId" => twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 32, $this->source); })()), "id", [], "any", false, false, false, 32)]), "html", null, true);
        echo "\">Ajouter un paiement</a>
                    </td>
                    <td class=\"tableau\">
                        <a href=\"";
        // line 35
        echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_purchaseitem", ["id" => twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 35, $this->source); })()), "id", [], "any", false, false, false, 35)]), "html", null, true);
        echo "\" data-confirm=\"Êtes-vous sûr de vouloir supprimer cette commande?\">Supprimer la commande</a>
                    </td>
                   
              
                <td class=\"tableau\">
                 <form id=\"quantity-form-";
        // line 40
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 40, $this->source); })()), "id", [], "any", false, false, false, 40), "html", null, true);
        echo "\" action=\"";
        echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("increase_purchase_item_quantity", ["id" => twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 40, $this->source); })()), "id", [], "any", false, false, false, 40)]), "html", null, true);
        echo "\" method=\"post\">
                  <input type=\"number\" name=\"add_quantity\" id=\"add_quantity-";
        // line 41
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 41, $this->source); })()), "id", [], "any", false, false, false, 41), "html", null, true);
        echo "\" placeholder=\"+ -\" required>
                   <button type=\"submit\">Modifier la quantité</button>
                </form>
                </td>
              </tr>

            </tbody>
        </table>
    </div>

    <div class=\"onlymobil\">
        <h3>Activité</h3>
        <p>";
        // line 53
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 53, $this->source); })()), "activityName", [], "any", false, false, false, 53), "html", null, true);
        echo "</p>
    
        <h3>Statut</h3>
        <p>";
        // line 56
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 56, $this->source); })()), "purchase", [], "any", false, false, false, 56), "status", [], "any", false, false, false, 56), "html", null, true);
        echo "</p>
    
        <h3>Prix</h3>
        <p>";
        // line 59
        echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount(twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 59, $this->source); })()), "activityPrice", [], "any", false, false, false, 59)), "html", null, true);
        echo "</p>
    
        <h3>Total</h3>
             <p>";
        // line 62
        echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount(twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 62, $this->source); })()), "total", [], "any", false, false, false, 62)), "html", null, true);
        echo "</p>
        
        <h3>Action</h3>
             <p>
                <a href=\"";
        // line 66
        echo "\">Ajouter un paiement</a>
             </p>

        <h3>Action</h3>
        <p>
            <a href=\"";
        // line 71
        echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_purchaseitem", ["id" => twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 71, $this->source); })()), "id", [], "any", false, false, false, 71)]), "html", null, true);
        echo "\" data-confirm=\"Êtes-vous sûr de vouloir supprimer cette commande?\">Supprimer la commande</a>
        </p>
        
    </div>
  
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
        return array (  201 => 71,  194 => 66,  187 => 62,  181 => 59,  175 => 56,  169 => 53,  154 => 41,  148 => 40,  140 => 35,  134 => 32,  129 => 30,  125 => 29,  121 => 28,  117 => 27,  113 => 26,  109 => 25,  88 => 6,  78 => 5,  59 => 3,  36 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'base.admin.html.twig' %}

{% block title %}Détails de la commande{% endblock %}

{% block body %}
    <h1>Détails de la commande</h1>

    <div class=\"onlydesktop\">
        <table class=\"tableau\">
            <thead class=\"tableau\">
                <tr>
                    <th>PurchaseItemId</th>
                    <th>Activité</th>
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
                    <td class=\"tableau\">{{ purchaseItem.id }}</td>
                    <td class=\"tableau\">{{ purchaseItem.activityName }}</td>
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
                 <form id=\"quantity-form-{{ purchaseItem.id }}\" action=\"{{ path('increase_purchase_item_quantity', {'id': purchaseItem.id}) }}\" method=\"post\">
                  <input type=\"number\" name=\"add_quantity\" id=\"add_quantity-{{ purchaseItem.id }}\" placeholder=\"+ -\" required>
                   <button type=\"submit\">Modifier la quantité</button>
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
  
{% endblock %}


", "admin/purchaseitem/show.html.twig", "C:\\wamp64\\www\\symfony\\eolia-5.4\\templates\\admin\\purchaseitem\\show.html.twig");
    }
}
