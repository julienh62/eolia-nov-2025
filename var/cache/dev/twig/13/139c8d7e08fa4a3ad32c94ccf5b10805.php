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

/* admin/admin_payment/show.html.twig */
class __TwigTemplate_9bda3e1df2365d92c1e21c3b19b3324d extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/admin_payment/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/admin_payment/show.html.twig"));

        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/admin_payment/show.html.twig", 1);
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

        echo "payment ";
        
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
        echo "    <h1>paiement </h1>
<h1>Paiements de l'élément d'achat</h1>

<table>
    <tr>
    
        <th>Paiement Effectué</th>
        <th>Date du paiment</th>
    </tr>
    ";
        // line 15
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable((isset($context["paymentDetails"]) || array_key_exists("paymentDetails", $context) ? $context["paymentDetails"] : (function () { throw new RuntimeError('Variable "paymentDetails" does not exist.', 15, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["payment"]) {
            // line 16
            echo "        <tr>
       
            <td>";
            // line 18
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["payment"], "value", [], "any", false, false, false, 18), "html", null, true);
            echo "</td>
            <td>";
            // line 19
            echo twig_escape_filter($this->env, twig_date_format_filter($this->env, twig_get_attribute($this->env, $this->source, $context["payment"], "created", [], "any", false, false, false, 19), "Y-m-d H:i:s"), "html", null, true);
            echo "</td>
        </tr>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['payment'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 22
        echo "</table>

<table>
    <tr>
        <th>Activité</th>
        <th>Prix Unitaire</th>
          <th>Quantité</th>
        <th>  Somme totale des paiements:</th>
         <th> Solde à payer</th>
           <th> Statut</th>
    </tr>

        <tr>
           
            <td>";
        // line 36
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 36, $this->source); })()), "activityName", [], "any", false, false, false, 36), "html", null, true);
        echo "</td>
            <td>";
        // line 37
        echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount(twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 37, $this->source); })()), "activityPrice", [], "any", false, false, false, 37)), "html", null, true);
        echo "</td>
            <td>";
        // line 38
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 38, $this->source); })()), "quantity", [], "any", false, false, false, 38), "html", null, true);
        echo "</td>
            <td>";
        // line 39
        echo twig_escape_filter($this->env, (isset($context["totalPayments"]) || array_key_exists("totalPayments", $context) ? $context["totalPayments"] : (function () { throw new RuntimeError('Variable "totalPayments" does not exist.', 39, $this->source); })()), "html", null, true);
        echo " </td>
            <td>";
        // line 40
        echo twig_escape_filter($this->env, (isset($context["remainingBalance"]) || array_key_exists("remainingBalance", $context) ? $context["remainingBalance"] : (function () { throw new RuntimeError('Variable "remainingBalance" does not exist.', 40, $this->source); })()), "html", null, true);
        echo "</td>
            <td>Statut: ";
        // line 41
        echo twig_escape_filter($this->env, (isset($context["purchaseStatus"]) || array_key_exists("purchaseStatus", $context) ? $context["purchaseStatus"] : (function () { throw new RuntimeError('Variable "purchaseStatus" does not exist.', 41, $this->source); })()), "html", null, true);
        echo "</td>
        </tr>
  
</table>



<a href=\"";
        // line 48
        echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_payment", ["purchaseItemId" => twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 48, $this->source); })()), "id", [], "any", false, false, false, 48)]), "html", null, true);
        echo "\">Ajouter un paiement</a>


<a href=\"";
        // line 51
        echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_allPayments_show", ["userId" => (isset($context["userId"]) || array_key_exists("userId", $context) ? $context["userId"] : (function () { throw new RuntimeError('Variable "userId" does not exist.', 51, $this->source); })())]), "html", null, true);
        echo "\">Voir tous les paiements</a>


    <a href=\"";
        // line 54
        echo $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_payment");
        echo "\">Retour à la liste</a>

";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "admin/admin_payment/show.html.twig";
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
        return array (  178 => 54,  172 => 51,  166 => 48,  156 => 41,  152 => 40,  148 => 39,  144 => 38,  140 => 37,  136 => 36,  120 => 22,  111 => 19,  107 => 18,  103 => 16,  99 => 15,  88 => 6,  78 => 5,  59 => 3,  36 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'base.admin.html.twig' %}

{% block title %}payment {% endblock %}

{% block body %}
    <h1>paiement </h1>
<h1>Paiements de l'élément d'achat</h1>

<table>
    <tr>
    
        <th>Paiement Effectué</th>
        <th>Date du paiment</th>
    </tr>
    {% for payment in paymentDetails %}
        <tr>
       
            <td>{{ payment.value }}</td>
            <td>{{ payment.created |date('Y-m-d H:i:s')}}</td>
        </tr>
    {% endfor %}
</table>

<table>
    <tr>
        <th>Activité</th>
        <th>Prix Unitaire</th>
          <th>Quantité</th>
        <th>  Somme totale des paiements:</th>
         <th> Solde à payer</th>
           <th> Statut</th>
    </tr>

        <tr>
           
            <td>{{ purchaseItem.activityName  }}</td>
            <td>{{ purchaseItem.activityPrice | amount }}</td>
            <td>{{ purchaseItem.quantity }}</td>
            <td>{{ totalPayments }} </td>
            <td>{{ remainingBalance }}</td>
            <td>Statut: {{ purchaseStatus }}</td>
        </tr>
  
</table>



<a href=\"{{ path('add_payment', {'purchaseItemId': purchaseItem.id}) }}\">Ajouter un paiement</a>


<a href=\"{{ path('admin_allPayments_show', {'userId': userId}) }}\">Voir tous les paiements</a>


    <a href=\"{{ path('app_admin_payment') }}\">Retour à la liste</a>

{% endblock %}
", "admin/admin_payment/show.html.twig", "C:\\wamp64\\www\\symfony\\eolia-5.4\\templates\\admin\\admin_payment\\show.html.twig");
    }
}
