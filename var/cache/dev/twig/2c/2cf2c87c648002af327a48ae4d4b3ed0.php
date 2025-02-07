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

/* admin/admin_payment/showAll.html.twig */
class __TwigTemplate_eb0e02ed55eed6dcad320bcae5656fc8 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/admin_payment/showAll.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/admin_payment/showAll.html.twig"));

        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/admin_payment/showAll.html.twig", 1);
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

        echo "Allpayment ";
        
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
        echo " <h1>All Payments for ";
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 6, $this->source); })()), "username", [], "any", false, false, false, 6), "html", null, true);
        echo "</h1>

  <table border=\"1\">
    <thead>
      <tr>
        <th>Activity Name</th>
        <th>Activity Start</th>
        <th>Activity End</th>
         <th>Activity Price</th>
         <th>Quantité</th>
        <th>Total</th>
         <th>Action</th>
        
  
       
       
      </tr>
    </thead>
    <tbody>
      ";
        // line 25
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable((isset($context["userPurchase"]) || array_key_exists("userPurchase", $context) ? $context["userPurchase"] : (function () { throw new RuntimeError('Variable "userPurchase" does not exist.', 25, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["purchase"]) {
            // line 26
            echo "        <tr>
          <td>";
            // line 27
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchase"], "activityName", [], "any", false, false, false, 27), "html", null, true);
            echo "</td>
          <td>";
            // line 28
            echo twig_escape_filter($this->env, twig_date_format_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchase"], "activityStart", [], "any", false, false, false, 28), "Y-m-d H:i:s"), "html", null, true);
            echo "</td>
          <td>";
            // line 29
            echo twig_escape_filter($this->env, twig_date_format_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchase"], "activityEnd", [], "any", false, false, false, 29), "Y-m-d H:i:s"), "html", null, true);
            echo "</td>
             <td>";
            // line 30
            echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount(twig_get_attribute($this->env, $this->source, $context["purchase"], "activityPrice", [], "any", false, false, false, 30)), "html", null, true);
            echo "</td>
              <td>";
            // line 31
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["purchase"], "quantity", [], "any", false, false, false, 31), "html", null, true);
            echo "</td>
              <td>";
            // line 32
            echo twig_escape_filter($this->env, ((twig_get_attribute($this->env, $this->source, $context["purchase"], "activityPrice", [], "any", false, false, false, 32) / 100) * twig_get_attribute($this->env, $this->source, $context["purchase"], "quantity", [], "any", false, false, false, 32)), "html", null, true);
            echo "</td>
            ";
            // line 34
            echo "         <td>
             <a href=\"";
            // line 35
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_payment", ["purchaseItemId" => twig_get_attribute($this->env, $this->source, $context["purchase"], "purchaseItemId", [], "any", false, false, false, 35)]), "html", null, true);
            echo "\">Ajouter paiement</a>
       </td>

         
       
        </tr>
      ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['purchase'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 42
        echo "    </tbody>
  </table>
  

    ";
        // line 46
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable((isset($context["paymentDetails"]) || array_key_exists("paymentDetails", $context) ? $context["paymentDetails"] : (function () { throw new RuntimeError('Variable "paymentDetails" does not exist.', 46, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["payment"]) {
            // line 47
            echo "        <h3> Paiement : ";
            echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount(twig_get_attribute($this->env, $this->source, $context["payment"], "value", [], "any", false, false, false, 47)), "html", null, true);
            echo " Date : ";
            echo twig_escape_filter($this->env, twig_date_format_filter($this->env, twig_get_attribute($this->env, $this->source, $context["payment"], "created", [], "any", false, false, false, 47), "Y-m-d H:i:s"), "html", null, true);
            echo " Payé avec : ";
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["payment"], "title", [], "any", false, false, false, 47), "html", null, true);
            echo "</h3>  
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['payment'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 49
        echo "
  <h2>Total des commandes  ";
        // line 50
        echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount((isset($context["totalAllPurchase"]) || array_key_exists("totalAllPurchase", $context) ? $context["totalAllPurchase"] : (function () { throw new RuntimeError('Variable "totalAllPurchase" does not exist.', 50, $this->source); })())), "html", null, true);
        echo "</h2>
  <h2>Total des paiements ";
        // line 51
        echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount((isset($context["sommeTotalPayment"]) || array_key_exists("sommeTotalPayment", $context) ? $context["sommeTotalPayment"] : (function () { throw new RuntimeError('Variable "sommeTotalPayment" does not exist.', 51, $this->source); })())), "html", null, true);
        echo "</h2>
  <h2>Reste à payer ";
        // line 52
        echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount((isset($context["restToPay"]) || array_key_exists("restToPay", $context) ? $context["restToPay"] : (function () { throw new RuntimeError('Variable "restToPay" does not exist.', 52, $this->source); })())), "html", null, true);
        echo "</h2>


       
 


    <a href=\"";
        // line 59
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
        return "admin/admin_payment/showAll.html.twig";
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
        return array (  202 => 59,  192 => 52,  188 => 51,  184 => 50,  181 => 49,  168 => 47,  164 => 46,  158 => 42,  145 => 35,  142 => 34,  138 => 32,  134 => 31,  130 => 30,  126 => 29,  122 => 28,  118 => 27,  115 => 26,  111 => 25,  88 => 6,  78 => 5,  59 => 3,  36 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'base.admin.html.twig' %}

{% block title %}Allpayment {% endblock %}

{% block body %}
 <h1>All Payments for {{ user.username }}</h1>

  <table border=\"1\">
    <thead>
      <tr>
        <th>Activity Name</th>
        <th>Activity Start</th>
        <th>Activity End</th>
         <th>Activity Price</th>
         <th>Quantité</th>
        <th>Total</th>
         <th>Action</th>
        
  
       
       
      </tr>
    </thead>
    <tbody>
      {% for purchase in userPurchase %}
        <tr>
          <td>{{ purchase.activityName }}</td>
          <td>{{ purchase.activityStart|date('Y-m-d H:i:s') }}</td>
          <td>{{ purchase.activityEnd|date('Y-m-d H:i:s') }}</td>
             <td>{{ purchase.activityPrice | amount }}</td>
              <td>{{ purchase.quantity }}</td>
              <td>{{ (purchase.activityPrice /100 ) * purchase.quantity  }}</td>
            {#  <td>{{ purchase.value }}</td> #}
         <td>
             <a href=\"{{ path('add_payment', {'purchaseItemId': purchase.purchaseItemId}) }}\">Ajouter paiement</a>
       </td>

         
       
        </tr>
      {% endfor %}
    </tbody>
  </table>
  

    {% for payment in paymentDetails %}
        <h3> Paiement : {{ payment.value | amount }} Date : {{ payment.created |date('Y-m-d H:i:s') }} Payé avec : {{ payment.title  }}</h3>  
    {% endfor %}

  <h2>Total des commandes  {{ totalAllPurchase | amount }}</h2>
  <h2>Total des paiements {{ sommeTotalPayment | amount }}</h2>
  <h2>Reste à payer {{ restToPay | amount }}</h2>


       
 


    <a href=\"{{ path('app_admin_payment') }}\">Retour à la liste</a>

{% endblock %}
", "admin/admin_payment/showAll.html.twig", "C:\\wamp64\\www\\symfony\\eolia-5.4\\templates\\admin\\admin_payment\\showAll.html.twig");
    }
}
